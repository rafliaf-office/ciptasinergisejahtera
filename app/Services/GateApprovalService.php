<?php

namespace App\Services;

use App\Models\GateLoloApproval;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GateApprovalService
{
    public const ACTIONS = ['edit', 'delete'];
    public const STATUSES = ['pending', 'approved', 'rejected', 'used'];

    /**
     * Create a new single-use edit/delete approval request from Admin Gate.
     *
     * @return array{ok: bool, message: string, approval?: array<string, mixed>}
     */
    public static function requestApproval(int $userId, string $userName, int $loloId, string $actionType, string $reason): array
    {
        if (!in_array($actionType, self::ACTIONS, true)) {
            return ['ok' => false, 'message' => 'Jenis aksi pengajuan tidak valid.'];
        }

        $reason = trim($reason);
        if (mb_strlen($reason) < 5) {
            return ['ok' => false, 'message' => 'Alasan pengajuan minimal 5 karakter.'];
        }

        if (!Schema::hasTable('gate_lolo_approvals')) {
            return ['ok' => false, 'message' => 'Tabel gate_lolo_approvals belum tersedia.'];
        }

        $loloRow = DB::table('container_lolo')->where('lolo_id', $loloId)->first();
        if (!$loloRow) {
            return ['ok' => false, 'message' => 'Data LOLO tidak ditemukan.'];
        }

        $existingApproved = self::findApprovedUnused($userId, $loloId, $actionType);
        if ($existingApproved) {
            $actionLabel = $actionType === 'edit' ? 'Edit' : 'Hapus';
            return [
                'ok' => false,
                'message' => "Izin {$actionLabel} untuk data LOLO ini sudah disetujui dan siap digunakan.",
            ];
        }

        $existingPending = GateLoloApproval::where('requested_by', $userId)
            ->where('lolo_id', $loloId)
            ->where('action_type', $actionType)
            ->where('status', 'pending')
            ->first();
        if ($existingPending) {
            $actionLabel = $actionType === 'edit' ? 'Edit' : 'Hapus';
            return [
                'ok' => false,
                'message' => "Pengajuan {$actionLabel} untuk data LOLO ini masih menunggu persetujuan SuperAdmin.",
            ];
        }

        $snapshotLabel = self::buildSnapshotLabel($loloId, $loloRow);

        $approval = GateLoloApproval::create([
            'lolo_id' => $loloId,
            'action_type' => $actionType,
            'status' => 'pending',
            'requested_by' => $userId,
            'requested_by_name' => mb_substr($userName ?: 'Admin Gate', 0, 120),
            'reason' => $reason,
            'lolo_snapshot_label' => mb_substr($snapshotLabel, 0, 255),
        ]);

        $actionLabel = $actionType === 'edit' ? 'Edit' : 'Hapus';

        return [
            'ok' => true,
            'message' => "Pengajuan izin {$actionLabel} berhasil dikirim ke SuperAdmin.",
            'approval' => self::formatItem($approval, true),
        ];
    }

    /**
     * Find an unused approved single-use request for a specific user, LOLO record, and action.
     */
    public static function findApprovedUnused(int $userId, int $loloId, string $actionType): ?GateLoloApproval
    {
        if (!Schema::hasTable('gate_lolo_approvals')) {
            return null;
        }

        return GateLoloApproval::where('requested_by', $userId)
            ->where('lolo_id', $loloId)
            ->where('action_type', $actionType)
            ->where('status', 'approved')
            ->whereNull('used_at')
            ->orderByDesc('approval_id')
            ->first();
    }

    public static function markUsed(GateLoloApproval $approval): void
    {
        $approval->update([
            'status' => 'used',
            'used_at' => now(),
        ]);
    }

    /**
     * Map latest relevant approval status per [lolo_id => ['edit' => ?array, 'delete' => ?array]].
     * Priority: approved (unused) > pending > most recent rejected > most recent used.
     *
     * @param  array<int, int|string>  $loloIds
     * @return array<int, array{edit: ?array<string, mixed>, delete: ?array<string, mixed>}>
     */
    public static function getLatestStatusesForLoloIds(int $userId, array $loloIds): array
    {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $loloIds))));
        if (empty($cleanIds) || !Schema::hasTable('gate_lolo_approvals')) {
            return [];
        }

        $rows = GateLoloApproval::where('requested_by', $userId)
            ->whereIn('lolo_id', $cleanIds)
            ->orderByDesc('approval_id')
            ->get();

        $priority = [
            'approved' => 4,
            'pending' => 3,
            'rejected' => 2,
            'used' => 1,
        ];

        $map = [];
        foreach ($cleanIds as $cid) {
            $map[$cid] = ['edit' => null, 'delete' => null];
        }

        foreach ($rows as $row) {
            $loloId = (int) $row->lolo_id;
            $action = (string) $row->action_type;
            if (!isset($map[$loloId][$action])) {
                $map[$loloId][$action] = null;
            }
            $rowPriority = ($row->status === 'approved' && $row->used_at === null)
                ? $priority['approved']
                : ($priority[$row->status] ?? 0);

            $current = $map[$loloId][$action];
            $currentPriority = $current
                ? (($current['status'] === 'approved' && empty($current['used_at_label'])) ? $priority['approved'] : ($priority[$current['status']] ?? 0))
                : -1;

            if ($rowPriority > $currentPriority) {
                $map[$loloId][$action] = self::formatItem($row, true);
            }
        }

        return $map;
    }

    /**
     * @return array{ok: bool, message: string, approval?: array<string, mixed>}
     */
    public static function approve(int $approvalId, int $reviewerId, string $reviewerName, ?string $note = null): array
    {
        $approval = GateLoloApproval::find($approvalId);
        if (!$approval) {
            return ['ok' => false, 'message' => 'Data pengajuan approval tidak ditemukan.'];
        }

        if ($approval->status !== 'pending') {
            return ['ok' => false, 'message' => 'Hanya pengajuan berstatus Menunggu yang dapat disetujui.'];
        }

        $loloExists = DB::table('container_lolo')->where('lolo_id', (int) $approval->lolo_id)->exists();
        if (!$loloExists) {
            return ['ok' => false, 'message' => 'Data LOLO terkait sudah tidak aktif atau berada di Sampah.'];
        }

        $approval->update([
            'status' => 'approved',
            'reviewed_by' => $reviewerId,
            'reviewed_by_name' => mb_substr($reviewerName ?: 'Super Admin', 0, 120),
            'review_note' => $note !== null && trim($note) !== '' ? trim($note) : null,
            'reviewed_at' => now(),
        ]);

        $actionLabel = $approval->action_type === 'edit' ? 'Edit' : 'Hapus';

        return [
            'ok' => true,
            'message' => "Pengajuan izin {$actionLabel} untuk {$approval->lolo_snapshot_label} telah disetujui (1x pakai).",
            'approval' => self::formatItem($approval->fresh(), true),
        ];
    }

    /**
     * Reject a pending request or revoke an unused approved request.
     *
     * @return array{ok: bool, message: string, approval?: array<string, mixed>}
     */
    public static function reject(int $approvalId, int $reviewerId, string $reviewerName, ?string $note = null): array
    {
        $approval = GateLoloApproval::find($approvalId);
        if (!$approval) {
            return ['ok' => false, 'message' => 'Data pengajuan approval tidak ditemukan.'];
        }

        if (!in_array($approval->status, ['pending', 'approved'], true)) {
            return ['ok' => false, 'message' => 'Pengajuan ini sudah tidak dapat ditolak atau dibatalkan.'];
        }

        $wasApproved = $approval->status === 'approved';
        $finalNote = $note !== null && trim($note) !== ''
            ? trim($note)
            : ($wasApproved ? 'Izin dibatalkan oleh SuperAdmin.' : null);

        $approval->update([
            'status' => 'rejected',
            'reviewed_by' => $reviewerId,
            'reviewed_by_name' => mb_substr($reviewerName ?: 'Super Admin', 0, 120),
            'review_note' => $finalNote,
            'reviewed_at' => now(),
        ]);

        $loloExists = DB::table('container_lolo')->where('lolo_id', (int) $approval->lolo_id)->exists();

        return [
            'ok' => true,
            'message' => $wasApproved
                ? 'Izin yang sebelumnya disetujui telah dibatalkan.'
                : 'Pengajuan approval berhasil ditolak.',
            'approval' => self::formatItem($approval->fresh(), $loloExists),
        ];
    }

    public static function pendingCount(): int
    {
        if (!Schema::hasTable('gate_lolo_approvals')) {
            return 0;
        }
        return GateLoloApproval::where('status', 'pending')->count();
    }

    /**
     * @return array{all: int, pending: int, approved: int, used: int, rejected: int}
     */
    public static function counts(?int $requestedBy = null): array
    {
        if (!Schema::hasTable('gate_lolo_approvals')) {
            return ['all' => 0, 'pending' => 0, 'approved' => 0, 'used' => 0, 'rejected' => 0];
        }

        $base = GateLoloApproval::query();
        if ($requestedBy !== null) {
            $base->where('requested_by', $requestedBy);
        }

        $grouped = $base
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $pending = (int) ($grouped['pending'] ?? 0);
        $approved = (int) ($grouped['approved'] ?? 0);
        $used = (int) ($grouped['used'] ?? 0);
        $rejected = (int) ($grouped['rejected'] ?? 0);

        return [
            'all' => $pending + $approved + $used + $rejected,
            'pending' => $pending,
            'approved' => $approved,
            'used' => $used,
            'rejected' => $rejected,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function listApprovals(?int $requestedBy, string $status = 'all', string $search = '', int $perPage = 10, int $page = 1): array
    {
        $counts = self::counts($requestedBy);

        if (!Schema::hasTable('gate_lolo_approvals')) {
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
                'counts' => $counts,
            ];
        }

        $perPage = max(5, min(100, $perPage));
        $page = max(1, $page);

        $query = GateLoloApproval::query()->orderByDesc('approval_id');
        if ($requestedBy !== null) {
            $query->where('requested_by', $requestedBy);
        }

        if ($status !== '' && $status !== 'all' && in_array($status, self::STATUSES, true)) {
            $query->where('status', $status);
        }

        $search = trim($search);
        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('lolo_snapshot_label', 'like', $like)
                    ->orWhere('lolo_id', 'like', $like)
                    ->orWhere('requested_by_name', 'like', $like)
                    ->orWhere('reason', 'like', $like)
                    ->orWhere('review_note', 'like', $like);
            });
        }

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);
        $items = $paginator->items();

        $loloIds = array_values(array_unique(array_map(static fn ($a) => (int) $a->lolo_id, $items)));
        $existingLoloIds = (!empty($loloIds) && Schema::hasTable('container_lolo'))
            ? DB::table('container_lolo')->whereIn('lolo_id', $loloIds)->pluck('lolo_id')->map(static fn ($v) => (int) $v)->all()
            : [];
        $existingLookup = array_flip($existingLoloIds);

        $data = array_map(
            static fn (GateLoloApproval $item) => self::formatItem($item, isset($existingLookup[(int) $item->lolo_id])),
            $items
        );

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
            'counts' => $counts,
        ];
    }

    private static function buildSnapshotLabel(int $loloId, object $loloRow): string
    {
        $containerNumbers = [];
        if (Schema::hasTable('container_lolo_detail') && Schema::hasTable('container')) {
            $containerNumbers = DB::table('container_lolo_detail as d')
                ->join('container as c', 'c.container_id', '=', 'd.container_id')
                ->where('d.lolo_id', $loloId)
                ->pluck('c.container_number')
                ->filter()
                ->values()
                ->all();
        }

        $base = !empty($containerNumbers)
            ? implode(', ', $containerNumbers)
            : ($loloRow->lolo_code ?: "LOLO #{$loloId}");

        $meta = array_filter([
            $loloRow->movement_type ? strtoupper((string) $loloRow->movement_type) : null,
            $loloRow->tanggal_shift ? (string) $loloRow->tanggal_shift : null,
        ]);

        return !empty($meta) ? "{$base} (" . implode(' • ', $meta) . ')' : $base;
    }

    /**
     * @return array<string, mixed>
     */
    public static function formatItem(GateLoloApproval $item, bool $loloExists): array
    {
        $createdAt = $item->created_at ? Carbon::parse($item->created_at)->format('d/m/Y H:i') . ' WIB' : '-';
        $reviewedAt = $item->reviewed_at ? Carbon::parse($item->reviewed_at)->format('d/m/Y H:i') . ' WIB' : null;
        $usedAt = $item->used_at ? Carbon::parse($item->used_at)->format('d/m/Y H:i') . ' WIB' : null;

        return [
            'approval_id' => $item->approval_id,
            'lolo_id' => (int) $item->lolo_id,
            'action_type' => $item->action_type,
            'status' => $item->status,
            'requested_by' => (int) $item->requested_by,
            'requested_by_name' => $item->requested_by_name,
            'reason' => $item->reason,
            'lolo_snapshot_label' => $item->lolo_snapshot_label ?: "LOLO #{$item->lolo_id}",
            'reviewed_by_name' => $item->reviewed_by_name,
            'review_note' => $item->review_note,
            'created_at_label' => $createdAt,
            'reviewed_at_label' => $reviewedAt,
            'used_at_label' => $usedAt,
            'lolo_exists' => $loloExists,
        ];
    }
}
