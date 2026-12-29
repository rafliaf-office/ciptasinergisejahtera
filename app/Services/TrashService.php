<?php

namespace App\Services;

use App\Models\SuperTrashItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TrashService
{
    public const RETENTION_DAYS = 30;

    public const MODULES = [
        'lolo' => 'Daftar LOLO',
        'container' => 'Master Kontainer',
        'mlo' => 'Kontainer MLO',
        'size' => 'Size Kontainer',
        'grade' => 'Grade Kontainer',
        'category' => 'Kategori Kontainer',
        'washing' => 'Container Washing',
        'damage' => 'Container Damage',
        'komoditi' => 'Master Komoditi',
        'customer' => 'Customer',
        'user' => 'Pengguna',
    ];

    private const SESSION_DELETED_MAP = [
        'container' => 'deleted_master_container_ids',
        'customer' => 'deleted_customer_ids',
        'user' => 'deleted_user_ids',
    ];

    /**
     * Permanently delete all trash items whose expires_at has passed.
     */
    public static function purgeExpired(): int
    {
        if (!Schema::hasTable('super_trash_items')) {
            return 0;
        }

        $expired = SuperTrashItem::where('expires_at', '<=', now())->get();
        $count = 0;

        foreach ($expired as $item) {
            self::unlinkStoredFiles($item->files_json);
            $item->delete();
            $count++;
        }

        return $count;
    }

    /**
     * Archive a record (and its child rows / file references) into super_trash_items
     * and run the delete callback inside a single DB transaction.
     *
     * @param  array{
     *   module_key: string,
     *   module_label?: string,
     *   table_name: string,
     *   primary_key: string,
     *   record_id: string|int,
     *   record_label: string,
     *   summary?: string|null,
     *   payload: array<string, mixed>,
     *   related_records?: array<int, array{table: string, rows: array<int, array<string, mixed>>}>,
     *   nullified_refs?: array<int, array{table: string, pk: string, fk_col: string, fk_val: mixed, ids: array<int, mixed>}>,
     *   files?: array<int, string>,
     *   delete_callback: callable
     * }  $spec
     */
    public static function moveToTrash(array $spec): SuperTrashItem
    {
        $moduleKey = (string) ($spec['module_key'] ?? '');
        $moduleLabel = (string) ($spec['module_label'] ?? (self::MODULES[$moduleKey] ?? $moduleKey));
        $related = array_values($spec['related_records'] ?? []);
        $nullifiedRefs = array_values($spec['nullified_refs'] ?? []);

        $relatedEnvelope = [
            'tables' => $related,
        ];
        if (!empty($nullifiedRefs)) {
            $relatedEnvelope['_nullified_refs'] = $nullifiedRefs;
        }

        $files = array_values(array_unique(array_filter(
            array_map(static fn ($f) => is_string($f) ? trim($f) : '', $spec['files'] ?? []),
            static fn ($f) => $f !== '' && !preg_match('#^https?://#i', $f)
        )));

        $now = now();
        $user = Auth::user();
        $deletedBy = Auth::id();
        $deletedByName = $user?->name ?? 'Super Admin';

        return DB::transaction(function () use ($spec, $moduleKey, $moduleLabel, $relatedEnvelope, $nullifiedRefs, $files, $now, $deletedBy, $deletedByName) {
            $trash = SuperTrashItem::create([
                'module_key' => $moduleKey,
                'module_label' => $moduleLabel,
                'table_name' => (string) $spec['table_name'],
                'primary_key' => (string) $spec['primary_key'],
                'record_id' => (string) $spec['record_id'],
                'record_label' => mb_substr((string) $spec['record_label'], 0, 255),
                'summary' => isset($spec['summary']) ? (string) $spec['summary'] : null,
                'payload_json' => json_encode($spec['payload'], JSON_UNESCAPED_UNICODE),
                'related_records_json' => json_encode($relatedEnvelope, JSON_UNESCAPED_UNICODE),
                'files_json' => !empty($files) ? json_encode($files, JSON_UNESCAPED_UNICODE) : null,
                'deleted_by' => $deletedBy ? (int) $deletedBy : null,
                'deleted_by_name' => mb_substr((string) $deletedByName, 0, 120),
                'deleted_at' => $now,
                'expires_at' => $now->copy()->addDays(self::RETENTION_DAYS),
            ]);

            // Nullify nullable FK references BEFORE deleting parent so ON DELETE CASCADE
            // does not wipe unrelated parent/sibling rows.
            foreach ($nullifiedRefs as $ref) {
                $refTable = (string) ($ref['table'] ?? '');
                $refPk = (string) ($ref['pk'] ?? '');
                $refFk = (string) ($ref['fk_col'] ?? '');
                $refIds = array_values($ref['ids'] ?? []);
                if ($refTable && $refPk && $refFk && !empty($refIds) && Schema::hasTable($refTable)) {
                    foreach (array_chunk($refIds, 2000) as $chunk) {
                        DB::table($refTable)->whereIn($refPk, $chunk)->update([$refFk => null]);
                    }
                }
            }

            $callback = $spec['delete_callback'];
            $callback();

            return $trash;
        });
    }

    /**
     * Restore a trashed record back to its original table(s).
     *
     * @return array{ok: bool, message: string, module_key: ?string, record_id: ?string}
     */
    public static function restore(int $trashId): array
    {
        self::purgeExpired();

        $item = SuperTrashItem::find($trashId);
        if (!$item) {
            return [
                'ok' => false,
                'message' => 'Data di Sampah tidak ditemukan atau sudah terhapus permanen.',
                'module_key' => null,
                'record_id' => null,
            ];
        }

        $table = $item->table_name;
        $pk = $item->primary_key;
        $payload = json_decode((string) $item->payload_json, true);

        if (!is_array($payload)) {
            return [
                'ok' => false,
                'message' => 'Snapshot data rusak dan tidak dapat dipulihkan.',
                'module_key' => $item->module_key,
                'record_id' => $item->record_id,
            ];
        }

        if (!Schema::hasTable($table)) {
            return [
                'ok' => false,
                'message' => "Tabel tujuan \"{$table}\" tidak ditemukan di database.",
                'module_key' => $item->module_key,
                'record_id' => $item->record_id,
            ];
        }

        // Check PK collision
        if (array_key_exists($pk, $payload) && DB::table($table)->where($pk, $payload[$pk])->exists()) {
            return [
                'ok' => false,
                'message' => "Gagal memulihkan: data dengan {$pk} = {$payload[$pk]} sudah ada di tabel aktif.",
                'module_key' => $item->module_key,
                'record_id' => $item->record_id,
            ];
        }

        // Module-specific parent / unique checks
        $conflict = self::checkRestoreConflicts($table, $payload);
        if ($conflict !== null) {
            return [
                'ok' => false,
                'message' => $conflict,
                'module_key' => $item->module_key,
                'record_id' => $item->record_id,
            ];
        }

        $envelope = json_decode((string) ($item->related_records_json ?? ''), true);
        $relatedTables = [];
        $nullifiedRefs = [];
        if (is_array($envelope)) {
            if (array_key_exists('tables', $envelope)) {
                $relatedTables = is_array($envelope['tables']) ? $envelope['tables'] : [];
                $nullifiedRefs = is_array($envelope['_nullified_refs'] ?? null) ? $envelope['_nullified_refs'] : [];
            } else {
                // Fallback if stored as flat list
                $relatedTables = array_filter($envelope, static fn ($v) => is_array($v) && isset($v['table'], $v['rows']));
            }
        }

        try {
            DB::transaction(function () use ($table, $payload, $relatedTables, $nullifiedRefs, $item) {
                $cols = Schema::getColumnListing($table);
                $filteredPayload = self::filterColumns($payload, $cols);
                DB::table($table)->insert($filteredPayload);

                // Cache column listings per child table
                $colCache = [];
                foreach ($relatedTables as $entry) {
                    $childTable = (string) ($entry['table'] ?? '');
                    $rows = $entry['rows'] ?? [];
                    if (!$childTable || !is_array($rows) || empty($rows) || !Schema::hasTable($childTable)) {
                        continue;
                    }

                    if (!isset($colCache[$childTable])) {
                        $colCache[$childTable] = Schema::getColumnListing($childTable);
                    }
                    $childCols = $colCache[$childTable];
                    $childPk = self::guessPrimaryKey($childTable, $childCols);

                    foreach ($rows as $row) {
                        if (!is_array($row)) {
                            continue;
                        }
                        if ($childPk && array_key_exists($childPk, $row) && DB::table($childTable)->where($childPk, $row[$childPk])->exists()) {
                            continue;
                        }
                        if (!self::secondaryForeignKeysExist($childTable, $row)) {
                            continue;
                        }
                        DB::table($childTable)->insert(self::filterColumns($row, $childCols));
                    }
                }

                // Re-link nullified FK references
                foreach ($nullifiedRefs as $ref) {
                    $refTable = (string) ($ref['table'] ?? '');
                    $refPk = (string) ($ref['pk'] ?? '');
                    $refFk = (string) ($ref['fk_col'] ?? '');
                    $refVal = $ref['fk_val'] ?? null;
                    $refIds = array_values($ref['ids'] ?? []);
                    if ($refTable && $refPk && $refFk && $refVal !== null && !empty($refIds) && Schema::hasTable($refTable)) {
                        foreach (array_chunk($refIds, 2000) as $chunk) {
                            DB::table($refTable)
                                ->whereIn($refPk, $chunk)
                                ->whereNull($refFk)
                                ->update([$refFk => $refVal]);
                        }
                    }
                }

                $item->delete();
            });
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => 'Gagal memulihkan data: ' . $e->getMessage(),
                'module_key' => $item->module_key,
                'record_id' => $item->record_id,
            ];
        }

        // Clean legacy session deleted-ID cache so restored records appear immediately
        self::removeFromSessionDeletedCache($item->module_key, $item->record_id);

        return [
            'ok' => true,
            'message' => "Data \"{$item->record_label}\" berhasil dipulihkan.",
            'module_key' => $item->module_key,
            'record_id' => $item->record_id,
        ];
    }

    /**
     * Permanently delete a single trash item and remove its physical files.
     *
     * @return array{ok: bool, message: string}
     */
    public static function forceDelete(int $trashId): array
    {
        $item = SuperTrashItem::find($trashId);
        if (!$item) {
            return [
                'ok' => false,
                'message' => 'Data di Sampah tidak ditemukan.',
            ];
        }

        $label = $item->record_label;
        self::unlinkStoredFiles($item->files_json);
        $item->delete();

        return [
            'ok' => true,
            'message' => "Data \"{$label}\" berhasil dihapus permanen.",
        ];
    }

    /**
     * Empty all trash items belonging to a specific module.
     */
    public static function emptyModule(string $moduleKey): int
    {
        if (!array_key_exists($moduleKey, self::MODULES) || !Schema::hasTable('super_trash_items')) {
            return 0;
        }

        $items = SuperTrashItem::where('module_key', $moduleKey)->get();
        $count = 0;

        foreach ($items as $item) {
            self::unlinkStoredFiles($item->files_json);
            $item->delete();
            $count++;
        }

        return $count;
    }

    /**
     * Paginated list of trash items for a module, also running lazy auto-purge.
     *
     * @return array<string, mixed>
     */
    public static function listByModule(string $moduleKey, string $search = '', int $perPage = 10, int $page = 1): array
    {
        self::purgeExpired();

        if (!Schema::hasTable('super_trash_items')) {
            return [
                'records' => [
                    'data' => [],
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => $perPage,
                    'total' => 0,
                    'from' => 0,
                    'to' => 0,
                ],
                'total_in_module' => 0,
                'retention_days' => self::RETENTION_DAYS,
            ];
        }

        $perPage = max(5, min(100, $perPage));
        $page = max(1, $page);

        $totalInModule = SuperTrashItem::where('module_key', $moduleKey)->count();

        $query = SuperTrashItem::where('module_key', $moduleKey)
            ->orderByDesc('deleted_at')
            ->orderByDesc('trash_id');

        $search = trim($search);
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $like = '%' . $search . '%';
                $q->where('record_label', 'like', $like)
                    ->orWhere('record_id', 'like', $like)
                    ->orWhere('summary', 'like', $like)
                    ->orWhere('deleted_by_name', 'like', $like);
            });
        }

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);
        $now = now();

        $data = collect($paginator->items())->map(static function (SuperTrashItem $item) use ($now) {
            $deletedAt = $item->deleted_at ? Carbon::parse($item->deleted_at) : null;
            $expiresAt = $item->expires_at ? Carbon::parse($item->expires_at) : null;
            $daysRemaining = $expiresAt
                ? max(0, (int) ceil($now->diffInSeconds($expiresAt, false) / 86400))
                : 0;

            return [
                'trash_id' => $item->trash_id,
                'module_key' => $item->module_key,
                'module_label' => $item->module_label,
                'table_name' => $item->table_name,
                'record_id' => $item->record_id,
                'record_label' => $item->record_label,
                'summary' => $item->summary ?: '-',
                'deleted_by_name' => $item->deleted_by_name ?: 'Super Admin',
                'deleted_at_label' => $deletedAt ? $deletedAt->format('d/m/Y H:i') . ' WIB' : '-',
                'expires_at_label' => $expiresAt ? $expiresAt->format('d/m/Y H:i') . ' WIB' : '-',
                'days_remaining' => $daysRemaining,
                'has_files' => !empty(json_decode((string) ($item->files_json ?? ''), true)),
            ];
        })->all();

        return [
            'records' => [
                'data' => $data,
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem() ?? 0,
                'to' => $paginator->lastItem() ?? 0,
            ],
            'total_in_module' => $totalInModule,
            'retention_days' => self::RETENTION_DAYS,
        ];
    }

    public static function countByModule(string $moduleKey): int
    {
        self::purgeExpired();
        if (!Schema::hasTable('super_trash_items')) {
            return 0;
        }
        return SuperTrashItem::where('module_key', $moduleKey)->count();
    }

    private static function checkRestoreConflicts(string $table, array $payload): ?string
    {
        if ($table === 'container_damage' && !empty($payload['container_lolo_id'])) {
            if (!DB::table('container_lolo')->where('lolo_id', $payload['container_lolo_id'])->exists()) {
                return 'Data induk LOLO #' . $payload['container_lolo_id'] . ' masih berada di Sampah atau sudah dihapus. Pulihkan data LOLO terlebih dahulu.';
            }
        }

        if ($table === 'container_washing_file' && !empty($payload['container_washing_id'])) {
            if (!DB::table('container_washing')->where('container_washing_id', $payload['container_washing_id'])->exists()) {
                return 'Data induk Container Washing #' . $payload['container_washing_id'] . ' masih berada di Sampah atau sudah dihapus. Pulihkan data Washing terlebih dahulu.';
            }
        }

        if ($table === 'container_washing' && !empty($payload['container_id'])) {
            if (!DB::table('container')->where('container_id', $payload['container_id'])->exists()) {
                return 'Data induk Kontainer #' . $payload['container_id'] . ' masih berada di Sampah atau sudah dihapus. Pulihkan data Kontainer terlebih dahulu.';
            }
        }

        if ($table === 'container') {
            if (!empty($payload['customer_id']) && !DB::table('customer')->where('customer_id', $payload['customer_id'])->exists()) {
                return 'Data induk Customer #' . $payload['customer_id'] . ' masih berada di Sampah atau sudah dihapus. Pulihkan data Customer terlebih dahulu.';
            }
            if (!empty($payload['container_number']) && DB::table('container')->where('container_number', $payload['container_number'])->exists()) {
                return 'Nomor kontainer "' . $payload['container_number'] . '" sudah digunakan oleh data kontainer aktif.';
            }
        }

        if ($table === 'users' && !empty($payload['email'])) {
            if (DB::table('users')->where('email', $payload['email'])->exists()) {
                return 'Email "' . $payload['email'] . '" sudah digunakan oleh akun pengguna aktif.';
            }
        }

        if ($table === 'customer' && !empty($payload['user_id'])) {
            if (!DB::table('users')->where('user_id', $payload['user_id'])->exists()) {
                // Allow restore with null user_id later; handled gracefully below
                return null;
            }
        }

        if ($table === 'container_size' && !empty($payload['code'])) {
            if (DB::table('container_size')->where('code', $payload['code'])->exists()) {
                return 'Kode size "' . $payload['code'] . '" sudah digunakan oleh data size kontainer aktif.';
            }
        }

        if ($table === 'container_grade') {
            if (!empty($payload['container_grade_code']) && DB::table('container_grade')->where('container_grade_code', $payload['container_grade_code'])->exists()) {
                return 'Kode grade "' . $payload['container_grade_code'] . '" sudah digunakan oleh data grade kontainer aktif.';
            }
            if (!empty($payload['customer_id']) && !DB::table('customer')->where('customer_id', $payload['customer_id'])->exists()) {
                return 'Data induk Customer #' . $payload['customer_id'] . ' masih berada di Sampah atau sudah dihapus. Pulihkan data Customer terlebih dahulu.';
            }
        }

        if ($table === 'container_categories' && !empty($payload['container_category_code'])) {
            if (DB::table('container_categories')->where('container_category_code', $payload['container_category_code'])->exists()) {
                return 'Kode kategori "' . $payload['container_category_code'] . '" sudah digunakan oleh data kategori kontainer aktif.';
            }
        }

        return null;
    }

    private static function secondaryForeignKeysExist(string $childTable, array $row): bool
    {
        if ($childTable === 'container_lolo_detail') {
            if (!empty($row['lolo_id']) && !DB::table('container_lolo')->where('lolo_id', $row['lolo_id'])->exists()) {
                return false;
            }
            if (!empty($row['container_id']) && !DB::table('container')->where('container_id', $row['container_id'])->exists()) {
                return false;
            }
        }

        if ($childTable === 'container_damage') {
            if (!empty($row['container_lolo_id']) && !DB::table('container_lolo')->where('lolo_id', $row['container_lolo_id'])->exists()) {
                return false;
            }
        }

        if ($childTable === 'container_washing') {
            if (!empty($row['container_id']) && !DB::table('container')->where('container_id', $row['container_id'])->exists()) {
                return false;
            }
            if (!empty($row['pic_washing_id']) && Schema::hasTable('user_washing') && !DB::table('user_washing')->where('user_washing_id', $row['pic_washing_id'])->exists()) {
                return false;
            }
        }

        if ($childTable === 'container_washing_file') {
            if (!empty($row['container_washing_id']) && !DB::table('container_washing')->where('container_washing_id', $row['container_washing_id'])->exists()) {
                return false;
            }
        }

        return true;
    }

    private static function filterColumns(array $row, array $allowedCols): array
    {
        $allowed = array_flip($allowedCols);
        $filtered = [];
        foreach ($row as $k => $v) {
            if (isset($allowed[$k])) {
                $filtered[$k] = $v;
            }
        }
        return $filtered;
    }

    private static function guessPrimaryKey(string $table, array $cols): ?string
    {
        $known = [
            'container_lolo_detail' => 'lolo_detail_id',
            'container_damage' => 'container_damage_id',
            'container_detail' => 'container_detail_id',
            'container_block_detail' => 'container_block_detail_id',
            'container_logs' => 'id',
            'container_trackings' => 'id',
            'container_washing' => 'container_washing_id',
            'container_washing_file' => 'container_washing_file_id',
            'container_grade' => 'container_grade_id',
            'container_ownership' => 'container_ownership_id',
            'user_profile' => 'user_profile_id',
            'user_washing' => 'user_washing_id',
            'user_logs' => 'user_log_id',
            'vessel' => 'vessel_id',
            'invoices' => 'invoice_id',
        ];
        if (isset($known[$table]) && in_array($known[$table], $cols, true)) {
            return $known[$table];
        }
        if (in_array($table . '_id', $cols, true)) {
            return $table . '_id';
        }
        if (in_array('id', $cols, true)) {
            return 'id';
        }
        return null;
    }

    private static function unlinkStoredFiles(?string $filesJson): void
    {
        if (!$filesJson) {
            return;
        }
        $files = json_decode($filesJson, true);
        if (!is_array($files) || empty($files)) {
            return;
        }

        $publicRoot = realpath(public_path());
        if ($publicRoot === false) {
            return;
        }
        $publicRootPrefix = rtrim($publicRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

        foreach ($files as $relPath) {
            if (!is_string($relPath) || trim($relPath) === '') {
                continue;
            }
            $cleanRel = ltrim(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, trim($relPath)), DIRECTORY_SEPARATOR);
            $candidate = public_path($cleanRel);
            $real = realpath($candidate);
            if ($real !== false && str_starts_with($real, $publicRootPrefix) && is_file($real)) {
                @unlink($real);
            }
        }
    }

    private static function removeFromSessionDeletedCache(string $moduleKey, string $recordId): void
    {
        if (!isset(self::SESSION_DELETED_MAP[$moduleKey]) || !app()->bound('session')) {
            return;
        }
        $sessionKey = self::SESSION_DELETED_MAP[$moduleKey];
        $deleted = session($sessionKey, []);
        if (!is_array($deleted) || empty($deleted)) {
            return;
        }
        $target = (int) $recordId;
        $updated = array_values(array_filter($deleted, static fn ($id) => (int) $id !== $target && (string) $id !== $recordId));
        session([$sessionKey => $updated]);
    }
}
