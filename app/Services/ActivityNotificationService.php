<?php

namespace App\Services;

use App\Models\ActivityNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ActivityNotificationService
{
    protected static bool $tracking = false;
    protected static array $events = [];
    protected static ?bool $tableExists = null;

    protected const IGNORED_MODELS = [
        'ActivityNotification',
        'ContainerLog',
        'UserLog',
        'ContainerTracking',
        'PersonalAccessToken',
        'Session',
    ];

    protected const CHILD_MODELS = [
        'ContainerDetail',
        'ContainerLoloDetail',
        'UserProfile',
        'ContainerWashingFile',
        'InvoiceItem',
        'ContainerBlockDetail',
        'SuperTrashItem',
    ];

    protected const REDACTED_FIELDS = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        '_token',
    ];

    protected const MODEL_MODULE_MAP = [
        'ContainerLolo' => 'Transaksi LOLO',
        'ContainerLoloDetail' => 'Transaksi LOLO',
        'Container' => 'Master Kontainer',
        'ContainerDetail' => 'Master Kontainer',
        'ContainerReceiving' => 'Receiving',
        'ContainerDelivery' => 'Delivery',
        'ContainerDamage' => 'Damage Kontainer',
        'ContainerWashing' => 'Washing Kontainer',
        'ContainerWashingFile' => 'Washing Kontainer',
        'ContainerMlo' => 'MLO Kontainer',
        'ContainerSize' => 'Size Kontainer',
        'ContainerGrade' => 'Grade Kontainer',
        'ContainerCategory' => 'Kategori Kontainer',
        'ContainerOwnership' => 'Ownership Kontainer',
        'ContainerType' => 'Tipe Kontainer',
        'ContainerBlock' => 'Yard / Blok',
        'ContainerBlockDetail' => 'Yard / Blok',
        'ContainerBlockPlot' => 'Yard / Blok',
        'ContainerBlockFifoVessel' => 'Yard / Blok',
        'ContainerYard' => 'Yard / Blok',
        'YardBlock' => 'Yard / Blok',
        'GateLoloApproval' => 'Approval Gate',
        'Customer' => 'Pelanggan',
        'CustomerContract' => 'Kontrak Pelanggan',
        'CustomerContainerCategory' => 'Kategori Kontainer',
        'CustomerContainerGrade' => 'Grade Kontainer',
        'User' => 'Pengguna',
        'UserProfile' => 'Pengguna',
        'UserLevel' => 'User Level',
        'UserWashing' => 'User Washing',
        'Komoditi' => 'Komoditi',
        'Vessel' => 'Kapal',
        'Invoice' => 'Keuangan',
        'InvoiceItem' => 'Keuangan',
        'Payment' => 'Keuangan',
        'Tariff' => 'Keuangan',
        'FinancialSetting' => 'Keuangan',
        'FinancialTransaction' => 'Keuangan',
        'Warehouse' => 'Gudang',
        'WarehouseItem' => 'Gudang',
        'WarehouseLease' => 'Gudang',
        'WarehouseLocation' => 'Gudang',
        'WarehouseMovement' => 'Gudang',
        'SuperTrashItem' => 'Sampah',
        'News' => 'Berita',
        'JobApplication' => 'Karir',
    ];

    public static function startTracking(): void
    {
        self::$tracking = true;
        self::$events = [];
    }

    public static function stopTracking(): void
    {
        self::$tracking = false;
        self::$events = [];
    }

    public static function reset(): void
    {
        self::$events = [];
    }

    public static function tableExists(): bool
    {
        if (self::$tableExists !== null) {
            return self::$tableExists;
        }

        try {
            self::$tableExists = Schema::hasTable('activity_notifications');
        } catch (\Throwable $e) {
            self::$tableExists = false;
        }

        return self::$tableExists;
    }

    public static function resetTableCache(): void
    {
        self::$tableExists = null;
    }

    public static function unreadCount(): int
    {
        if (!self::tableExists()) {
            return 0;
        }

        try {
            return (int) ActivityNotification::where('is_read', false)->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function recentSummary(int $limit = 6): array
    {
        if (!self::tableExists()) {
            return [
                'unread_count' => 0,
                'recent' => [],
            ];
        }

        try {
            $unread = (int) ActivityNotification::where('is_read', false)->count();
            $recent = ActivityNotification::orderByDesc('id')
                ->limit($limit)
                ->get()
                ->map(fn (ActivityNotification $n) => $n->toArrayForFrontend())
                ->values()
                ->all();

            return [
                'unread_count' => $unread,
                'recent' => $recent,
            ];
        } catch (\Throwable $e) {
            return [
                'unread_count' => 0,
                'recent' => [],
            ];
        }
    }

    public static function captureModelEvent(string $eventType, Model $model): void
    {
        if (!self::$tracking || count(self::$events) >= 250) {
            return;
        }

        $baseClass = class_basename($model);
        if (in_array($baseClass, self::IGNORED_MODELS, true)) {
            return;
        }

        $id = $model->getKey();
        $label = self::extractModelLabel($model);
        $changes = [];

        if ($eventType === 'updated') {
            $rawChanges = $model->getChanges();
            unset($rawChanges['updated_at'], $rawChanges['remember_token']);
            if (empty($rawChanges)) {
                return;
            }

            $count = 0;
            foreach ($rawChanges as $field => $newVal) {
                if ($count >= 20) {
                    break;
                }
                if (in_array($field, self::REDACTED_FIELDS, true)) {
                    $changes[$field] = ['old' => '***', 'new' => '***'];
                } else {
                    $oldVal = $model->getOriginal($field);
                    $changes[$field] = [
                        'old' => self::stringifyValue($oldVal),
                        'new' => self::stringifyValue($newVal),
                    ];
                }
                $count++;
            }
        } elseif ($eventType === 'created') {
            $attrs = $model->getAttributes();
            $count = 0;
            foreach ($attrs as $field => $val) {
                if ($count >= 15) {
                    break;
                }
                if (in_array($field, ['created_at', 'updated_at', 'deleted_at'], true)) {
                    continue;
                }
                if ($val === null || $val === '') {
                    continue;
                }
                if (in_array($field, self::REDACTED_FIELDS, true)) {
                    $changes[$field] = ['old' => null, 'new' => '***'];
                } else {
                    $changes[$field] = ['old' => null, 'new' => self::stringifyValue($val)];
                }
                $count++;
            }
        } elseif ($eventType === 'deleted') {
            $attrs = $model->getOriginal() ?: $model->getAttributes();
            $count = 0;
            foreach ($attrs as $field => $val) {
                if ($count >= 15) {
                    break;
                }
                if (in_array($field, ['created_at', 'updated_at', 'deleted_at'], true)) {
                    continue;
                }
                if ($val === null || $val === '') {
                    continue;
                }
                if (in_array($field, self::REDACTED_FIELDS, true)) {
                    $changes[$field] = ['old' => '***', 'new' => null];
                } else {
                    $changes[$field] = ['old' => self::stringifyValue($val), 'new' => null];
                }
                $count++;
            }
        }

        self::$events[] = [
            'event' => $eventType,
            'model' => $baseClass,
            'id' => $id !== null ? (string) $id : '',
            'label' => $label,
            'changes' => $changes,
            'is_child' => in_array($baseClass, self::CHILD_MODELS, true),
        ];
    }

    public static function recordFromRequest(Request $request, $response): void
    {
        try {
            if (!self::tableExists()) {
                return;
            }

            $method = strtoupper($request->method());
            if (!in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
                return;
            }

            $user = $request->user();
            if (!$user) {
                return;
            }

            $path = trim($request->path(), '/');
            $routeName = (string) ($request->route()?->getName() ?? '');

            if (self::shouldExcludeRequest($path, $routeName)) {
                return;
            }

            // Skip failed responses
            $status = is_object($response) && method_exists($response, 'getStatusCode')
                ? (int) $response->getStatusCode()
                : 200;
            if ($status >= 400) {
                return;
            }

            $hasSession = $request->hasSession();
            $session = $hasSession ? $request->session() : null;

            // Skip validation error redirects
            if ($status >= 300 && $status < 400 && $session) {
                $errors = $session->get('errors');
                if ($errors && method_exists($errors, 'any') && $errors->any()) {
                    return;
                }
            }

            $flashSuccess = $session ? trim((string) ($session->get('success') ?? '')) : '';
            $flashError = $session ? trim((string) ($session->get('error') ?? '')) : '';
            $jsonMessage = '';

            if ($response instanceof JsonResponse) {
                $data = $response->getData(true);
                if (is_array($data)) {
                    if ((array_key_exists('ok', $data) && $data['ok'] === false)
                        || (array_key_exists('success', $data) && $data['success'] === false)) {
                        return;
                    }
                    $jsonMessage = trim((string) ($data['message'] ?? ''));
                }
            }

            if (empty(self::$events) && $flashError !== '' && $flashSuccess === '') {
                return;
            }

            // Determine action
            $action = self::resolveAction($method, $path, $routeName, self::$events);

            // Pick headline event
            $primary = self::pickPrimaryEvent(self::$events, $action);

            // If no Eloquent event was captured and no success message either, check if it's a pure query/noop POST
            if (!$primary && $flashSuccess === '' && $jsonMessage === '' && $action !== 'delete') {
                return;
            }

            $module = $primary
                ? (self::MODEL_MODULE_MAP[$primary['model']] ?? self::resolveModuleFromPath($path, $routeName))
                : self::resolveModuleFromPath($path, $routeName);

            $subjectType = $primary ? $primary['model'] : null;
            $subjectId = $primary ? ($primary['id'] ?: null) : null;
            $subjectLabel = $primary ? ($primary['label'] ?: ($primary['id'] ? "#{$primary['id']}" : null)) : null;
            $changes = $primary ? ($primary['changes'] ?? []) : [];
            $affectedCount = max(1, count(array_filter(self::$events, fn ($e) => !$e['is_child'])));

            if ($primary && $action === 'import') {
                $affectedCount = max(1, count(array_filter(self::$events, fn ($e) => $e['event'] === 'created' || $e['event'] === 'updated')));
            }

            $title = self::buildTitle($action, $module, $subjectLabel, $affectedCount);
            $description = self::buildDescription($flashSuccess ?: $jsonMessage, $changes, $action);
            $targetUrl = self::resolveTargetUrl($subjectType, $subjectId, $action, $path);

            $user->loadMissing('profile.userLevel');
            $actorRole = ($user->profile?->userLevel?->user_level_name)
                ?: (method_exists($user, 'getRoleNames') ? ($user->getRoleNames()->first() ?? 'User') : 'User');

            ActivityNotification::create([
                'actor_id' => $user->user_id ?? $user->id,
                'actor_name' => Str::limit((string) ($user->name ?: 'User'), 120, ''),
                'actor_email' => $user->email ? Str::limit((string) $user->email, 150, '') : null,
                'actor_role' => Str::limit((string) $actorRole, 60, ''),
                'action' => $action,
                'module' => Str::limit($module, 80, ''),
                'title' => Str::limit($title, 255, ''),
                'description' => $description !== '' ? Str::limit($description, 1500, '') : null,
                'subject_type' => $subjectType ? Str::limit($subjectType, 120, '') : null,
                'subject_id' => $subjectId ? Str::limit($subjectId, 64, '') : null,
                'subject_label' => $subjectLabel ? Str::limit($subjectLabel, 180, '') : null,
                'http_method' => $method,
                'route_name' => $routeName !== '' ? Str::limit($routeName, 140, '') : null,
                'url' => Str::limit('/' . $path, 500, ''),
                'target_url' => $targetUrl ? Str::limit($targetUrl, 500, '') : null,
                'changes' => !empty($changes) ? $changes : null,
                'affected_count' => $affectedCount,
                'ip_address' => $request->ip(),
                'is_read' => false,
            ]);
        } catch (\Throwable $e) {
            // Never break the user's request if notification logging fails
        }
    }

    protected static function shouldExcludeRequest(string $path, string $routeName): bool
    {
        $lowerPath = strtolower($path);
        $lowerRoute = strtolower($routeName);

        // Self-notification prevention
        if (str_starts_with($lowerPath, 'super/notifications')) {
            return true;
        }
        if (str_contains($lowerRoute, 'notifications.')) {
            return true;
        }

        // Read-only report endpoints
        if (str_starts_with($lowerPath, 'super/reports/') || str_starts_with($lowerPath, 'gate/reports/')) {
            return true;
        }

        // Auth endpoints
        $authPaths = ['login', 'logout', 'register', 'forgot-password', 'reset-password'];
        foreach ($authPaths as $ap) {
            if ($lowerPath === $ap || str_starts_with($lowerPath, $ap . '/')) {
                return true;
            }
        }
        if (str_starts_with($lowerPath, 'password/') || str_starts_with($lowerPath, 'sanctum/')) {
            return true;
        }

        // Non-mutating POST/AJAX endpoints
        $excludeSuffixes = [
            '/data',
            '/logs-data',
            '/trash/data',
            '/trash/count',
            '/check-analyze',
            '/check',
            '/summary',
            '/preview',
            '/search',
            '/options',
            '/report',
            '/report/export',
            '/export',
        ];
        foreach ($excludeSuffixes as $suffix) {
            if (str_ends_with($lowerPath, $suffix)) {
                return true;
            }
        }

        $excludeRouteParts = ['.data', '.summary', '.count', '.report', 'login', 'logout', 'register'];
        foreach ($excludeRouteParts as $part) {
            if ($lowerRoute !== '' && str_contains($lowerRoute, $part)) {
                return true;
            }
        }

        return false;
    }

    protected static function resolveAction(string $method, string $path, string $routeName, array $events): string
    {
        $haystack = strtolower($path . ' ' . $routeName);

        if (str_contains($haystack, 'restore')) {
            return 'restore';
        }
        if (str_contains($haystack, 'approve') && !str_contains($haystack, 'request-approval')) {
            return 'approve';
        }
        if (str_contains($haystack, 'reject')) {
            return 'reject';
        }
        if (str_contains($haystack, 'import') || str_contains($haystack, 'commit')) {
            return 'import';
        }
        if ($method === 'DELETE'
            || str_contains($haystack, 'destroy')
            || str_contains($haystack, '/delete')
            || str_contains($haystack, 'force-delete')
            || str_contains($haystack, 'revoke')) {
            return 'delete';
        }
        if (in_array($method, ['PUT', 'PATCH'], true)
            || str_contains($haystack, '/update')
            || str_contains($haystack, '/edit')
            || str_contains($haystack, 'toggle')
            || str_contains($haystack, 'status')
            || str_contains($haystack, 'password')) {
            return 'update';
        }

        // Infer from captured Eloquent events
        $nonChildEvents = array_values(array_filter($events, fn ($e) => !$e['is_child']));
        $pool = !empty($nonChildEvents) ? $nonChildEvents : $events;

        foreach ($pool as $ev) {
            if ($ev['event'] === 'deleted') {
                return 'delete';
            }
        }
        foreach ($pool as $ev) {
            if ($ev['event'] === 'created') {
                return 'insert';
            }
        }
        foreach ($pool as $ev) {
            if ($ev['event'] === 'updated') {
                return 'update';
            }
        }

        return $method === 'POST' ? 'insert' : 'other';
    }

    protected static function pickPrimaryEvent(array $events, string $action): ?array
    {
        if (empty($events)) {
            return null;
        }

        $preferredEventType = match ($action) {
            'delete' => 'deleted',
            'update' => 'updated',
            'insert', 'restore', 'import' => 'created',
            default => null,
        };

        $nonChild = array_values(array_filter($events, fn ($e) => !$e['is_child']));
        $pool = !empty($nonChild) ? $nonChild : $events;

        if ($preferredEventType) {
            foreach ($pool as $ev) {
                if ($ev['event'] === $preferredEventType) {
                    return $ev;
                }
            }
            foreach ($events as $ev) {
                if ($ev['event'] === $preferredEventType && $ev['model'] !== 'SuperTrashItem') {
                    return $ev;
                }
            }
        }

        return $pool[0];
    }

    protected static function resolveModuleFromPath(string $path, string $routeName): string
    {
        $p = strtolower($path . ' ' . $routeName);

        $map = [
            'gate-approvals' => 'Approval Gate',
            'request-approval' => 'Approval Gate',
            'transaction/lolo' => 'Transaksi LOLO',
            'gate/lolo' => 'Transaksi LOLO',
            'lolo' => 'Transaksi LOLO',
            'container/damage' => 'Damage Kontainer',
            'container/washing' => 'Washing Kontainer',
            'container/mlo' => 'MLO Kontainer',
            'mlo-import' => 'MLO Kontainer',
            'container/sizes' => 'Size Kontainer',
            'container/grades' => 'Grade Kontainer',
            'container/categories' => 'Kategori Kontainer',
            'container/yard' => 'Yard / Blok',
            'container/receiving' => 'Receiving',
            'container/delivery' => 'Delivery',
            'container/movement' => 'Movement Kontainer',
            'master-data/container' => 'Master Kontainer',
            'master-data/komoditi' => 'Komoditi',
            'komoditi' => 'Komoditi',
            'customer' => 'Pelanggan',
            'contract' => 'Kontrak Pelanggan',
            'user/level' => 'User Level',
            'user/washing' => 'User Washing',
            'super/user' => 'Pengguna',
            'profile' => 'Profil',
            'finance' => 'Keuangan',
            'warehouse' => 'Gudang',
            'trash' => 'Sampah',
            'news' => 'Berita',
            'document' => 'Dokumen',
            'settings' => 'Pengaturan',
        ];

        foreach ($map as $needle => $module) {
            if (str_contains($p, $needle)) {
                return $module;
            }
        }

        return 'Sistem';
    }

    protected static function buildTitle(string $action, string $module, ?string $label, int $count): string
    {
        $verb = match ($action) {
            'insert' => 'Menambahkan',
            'update' => 'Memperbarui',
            'delete' => 'Menghapus',
            'restore' => 'Memulihkan',
            'approve' => 'Menyetujui pengajuan pada',
            'reject' => 'Menolak pengajuan pada',
            'import' => 'Mengimport data',
            default => 'Memproses aktivitas pada',
        };

        $suffix = '';
        if ($count > 1 && in_array($action, ['import', 'insert', 'update', 'delete'], true)) {
            $suffix = " ({$count} data)";
        } elseif ($label && $label !== '-') {
            $suffix = " — {$label}";
        }

        return "{$verb} {$module}{$suffix}";
    }

    protected static function buildDescription(string $message, array $changes, string $action): string
    {
        if ($message !== '') {
            return $message;
        }

        if (empty($changes)) {
            return '';
        }

        $parts = [];
        foreach (array_slice($changes, 0, 5, true) as $field => $diff) {
            $old = $diff['old'] ?? null;
            $new = $diff['new'] ?? null;
            if ($action === 'update') {
                $parts[] = "{$field} (" . ($old !== null && $old !== '' ? $old : '-') . ' → ' . ($new !== null && $new !== '' ? $new : '-') . ')';
            } elseif ($action === 'insert' && $new !== null && $new !== '') {
                $parts[] = "{$field}: {$new}";
            } elseif ($action === 'delete' && $old !== null && $old !== '') {
                $parts[] = "{$field}: {$old}";
            }
        }

        if (empty($parts)) {
            return '';
        }

        $prefix = $action === 'update' ? 'Perubahan: ' : 'Data: ';
        return $prefix . implode(', ', $parts);
    }

    protected static function resolveTargetUrl(?string $subjectType, ?string $subjectId, string $action, string $path): ?string
    {
        $isDelete = ($action === 'delete');
        $hasId = $subjectId !== null && $subjectId !== '' && ctype_digit($subjectId);

        if ($subjectType) {
            $url = match ($subjectType) {
                'ContainerLolo', 'ContainerLoloDetail' => $hasId && !$isDelete ? "/super/transaction/lolo/{$subjectId}" : '/super/transaction/lolo',
                'Container', 'ContainerDetail' => $hasId && !$isDelete ? "/super/master-data/container/{$subjectId}/detail" : '/super/master-data/container',
                'ContainerDamage' => $hasId && !$isDelete ? "/super/container/damage/{$subjectId}" : '/super/container/damage',
                'ContainerWashing', 'ContainerWashingFile' => $hasId && !$isDelete ? "/super/container/washing/{$subjectId}" : '/super/container/washing',
                'ContainerMlo' => $hasId && !$isDelete ? "/super/container/mlo/{$subjectId}" : '/super/container/mlo',
                'ContainerSize' => $hasId && !$isDelete ? "/super/container/sizes/{$subjectId}" : '/super/container/sizes',
                'ContainerGrade' => $hasId && !$isDelete ? "/super/container/grades/{$subjectId}" : '/super/container/grades',
                'ContainerCategory' => $hasId && !$isDelete ? "/super/container/categories/{$subjectId}" : '/super/container/categories',
                'ContainerBlock', 'ContainerBlockDetail', 'ContainerBlockPlot', 'ContainerBlockFifoVessel', 'ContainerYard', 'YardBlock' => '/super/container/yard',
                'GateLoloApproval' => '/super/transaction/gate-approvals',
                'Customer' => '/super/customer',
                'CustomerContract' => '/super/contract',
                'User', 'UserProfile' => '/super/user',
                'UserLevel' => '/super/user/level',
                'Komoditi' => '/super/master-data/komoditi',
                'Invoice', 'InvoiceItem', 'Payment' => '/super/finance/invoices',
                'Tariff' => '/super/finance/tariffs',
                'FinancialSetting' => '/super/finance/settings',
                'Warehouse', 'WarehouseItem', 'WarehouseLease', 'WarehouseLocation', 'WarehouseMovement' => '/super/warehouse',
                'ContainerReceiving' => '/super/container/receiving',
                'ContainerDelivery' => '/super/container/delivery',
                'News' => '/super/news',
                default => null,
            };

            if ($url) {
                return $url;
            }
        }

        $p = strtolower($path);
        if (str_contains($p, 'gate-approvals') || str_contains($p, 'request-approval')) {
            return '/super/transaction/gate-approvals';
        }
        if (str_contains($p, 'lolo')) {
            return '/super/transaction/lolo';
        }
        if (str_contains($p, 'damage')) {
            return '/super/container/damage';
        }
        if (str_contains($p, 'washing')) {
            return '/super/container/washing';
        }
        if (str_contains($p, 'mlo')) {
            return '/super/container/mlo';
        }
        if (str_contains($p, 'container')) {
            return '/super/master-data/container';
        }
        if (str_contains($p, 'customer')) {
            return '/super/customer';
        }
        if (str_contains($p, 'user')) {
            return '/super/user';
        }

        return null;
    }

    protected static function extractModelLabel(Model $model): string
    {
        $candidates = [
            'container_number',
            'mlo_name',
            'container_grade_name',
            'container_category_name',
            'komoditi_name',
            'user_level_name',
            'short_name',
            'name',
            'code',
            'title',
            'invoice_number',
            'lease_number',
            'movement_number',
            'ro_number',
            'do_number',
            'vessel',
            'email',
            'item_label',
        ];

        foreach ($candidates as $attr) {
            $val = $model->getAttribute($attr);
            if ($val === null || $val === '') {
                $val = $model->getOriginal($attr);
            }
            if (is_scalar($val) && trim((string) $val) !== '') {
                return Str::limit(trim((string) $val), 120, '');
            }
        }

        $key = $model->getKey();
        return $key !== null ? '#' . $key : '';
    }

    protected static function stringifyValue($value): ?string
    {
        if ($value === null) {
            return null;
        }
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        if (is_scalar($value)) {
            return Str::limit((string) $value, 180, '...');
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }
        $encoded = @json_encode($value, JSON_UNESCAPED_UNICODE);
        return $encoded !== false ? Str::limit($encoded, 180, '...') : '[complex]';
    }
}
