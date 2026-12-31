<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ContainerTableService
{
    public static function getFilterOptions(): array
    {
        $empty = [
            'customers' => [],
            'ownerships' => [],
            'grades' => [],
            'categories' => [],
            'mlos' => [],
        ];

        try {
            DB::connection()->getPdo();
        } catch (\Throwable $e) {
            return $empty;
        }

        $customers = [];
        if (Schema::hasTable('customer')) {
            $customers = DB::table('customer')
                ->orderByRaw("COALESCE(NULLIF(TRIM(short_name), ''), name) ASC")
                ->get(['customer_id', 'short_name', 'name'])
                ->map(static fn ($r) => [
                    'id' => (int) $r->customer_id,
                    'label' => trim((string) ($r->short_name ?? '')) ?: trim((string) ($r->name ?? '')),
                ])
                ->filter(static fn ($r) => $r['id'] > 0 && $r['label'] !== '')
                ->values()
                ->all();
        }

        $ownerships = [];
        if (Schema::hasTable('container_ownership')) {
            $ownerships = DB::table('container_ownership')
                ->orderBy('ownership_name', 'asc')
                ->get(['container_ownership_id', 'ownership_name'])
                ->map(static fn ($r) => [
                    'id' => (int) $r->container_ownership_id,
                    'label' => trim((string) ($r->ownership_name ?? '')),
                ])
                ->filter(static fn ($r) => $r['id'] > 0 && $r['label'] !== '')
                ->values()
                ->all();
        }

        $grades = [];
        if (Schema::hasTable('container_grade')) {
            $grades = DB::table('container_grade')
                ->select([
                    'container_grade_id',
                    DB::raw("COALESCE(NULLIF(TRIM(container_grade_name), ''), NULLIF(TRIM(container_grade_second_name), ''), container_grade_code) as label"),
                ])
                ->orderBy('sort_order', 'asc')
                ->orderBy('container_grade_id', 'asc')
                ->get()
                ->map(static fn ($r) => [
                    'id' => (int) $r->container_grade_id,
                    'label' => trim((string) ($r->label ?? '')),
                ])
                ->filter(static fn ($r) => $r['id'] > 0 && $r['label'] !== '')
                ->values()
                ->all();
        }

        $categories = [];
        if (Schema::hasTable('container_categories')) {
            $categories = DB::table('container_categories')
                ->orderBy('sort_order', 'asc')
                ->orderBy('container_category_name', 'asc')
                ->get(['container_category_id', 'container_category_name'])
                ->map(static fn ($r) => [
                    'id' => (int) $r->container_category_id,
                    'label' => trim((string) ($r->container_category_name ?? '')),
                ])
                ->filter(static fn ($r) => $r['id'] > 0 && $r['label'] !== '')
                ->values()
                ->all();
        }

        $mlos = [];
        if (Schema::hasTable('container_mlo')) {
            $mlos = DB::table('container_mlo')
                ->orderBy('mlo_name', 'asc')
                ->get(['mlo_id', 'mlo_name'])
                ->map(static fn ($r) => [
                    'id' => (int) $r->mlo_id,
                    'label' => trim((string) ($r->mlo_name ?? '')),
                ])
                ->filter(static fn ($r) => $r['id'] > 0 && $r['label'] !== '')
                ->values()
                ->all();
        }

        return [
            'customers' => $customers,
            'ownerships' => $ownerships,
            'grades' => $grades,
            'categories' => $categories,
            'mlos' => $mlos,
        ];
    }

    public static function query(
        string $search,
        string $cyFilter,
        int $perPage,
        int $page,
        bool $includeCounts = false,
        array $filters = [],
        array $conditions = []
    ): array {
        $empty = [
            'records' => [
                'data' => [],
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => $perPage,
                'total' => 0,
                'from' => 0,
                'to' => 0,
            ],
            'counts' => ['all' => 0, 'active' => 0, 'inactive' => 0],
        ];

        try {
            DB::connection()->getPdo();
        } catch (\Throwable $e) {
            return $empty;
        }

        if (!Schema::hasTable('container')) {
            return $empty;
        }

        $counts = ['all' => 0, 'active' => 0, 'inactive' => 0];
        if ($includeCounts) {
            $countRows = DB::table('container')
                ->selectRaw("LOWER(TRIM(COALESCE(cy, ''))) as cy_val, COUNT(*) as total")
                ->groupByRaw("LOWER(TRIM(COALESCE(cy, '')))")
                ->get();

            foreach ($countRows as $cr) {
                $cnt = (int) $cr->total;
                $counts['all'] += $cnt;
                if ($cr->cy_val === 'active') {
                    $counts['active'] += $cnt;
                } elseif ($cr->cy_val === 'inactive') {
                    $counts['inactive'] += $cnt;
                }
            }
        }

        $hasCustomer = Schema::hasTable('customer');
        $hasDetail = Schema::hasTable('container_detail');
        $hasOwnership = $hasDetail && Schema::hasTable('container_ownership') && Schema::hasColumn('container_detail', 'container_ownership_id');
        $hasGrade = $hasDetail && Schema::hasTable('container_grade') && Schema::hasColumn('container_detail', 'container_grade_id');
        $hasCategory = $hasDetail && Schema::hasTable('container_categories') && Schema::hasColumn('container_detail', 'container_category_id');
        $hasMlo = $hasDetail && Schema::hasTable('container_mlo') && Schema::hasColumn('container_detail', 'container_mlo_id');

        $search = trim($search);
        $cyFilter = trim($cyFilter);
        $perPage = max(5, min(100, $perPage));
        $page = max(1, $page);

        $customerId = (int) ($filters['customer_id'] ?? 0);
        $ownershipId = (int) ($filters['ownership_id'] ?? 0);
        $gradeId = (int) ($filters['grade_id'] ?? 0);
        $categoryId = (int) ($filters['category_id'] ?? 0);
        $mloId = (int) ($filters['mlo_id'] ?? 0);

        $hasOwnershipFilter = $hasOwnership && $ownershipId > 0;
        $hasGradeFilter = $hasGrade && $gradeId > 0;
        $hasCategoryFilter = $hasCategory && $categoryId > 0;
        $hasMloFilter = $hasMlo && $mloId > 0;
        $hasDetailFilters = $hasDetail && ($hasOwnershipFilter || $hasGradeFilter || $hasCategoryFilter || $hasMloFilter);

        $normalizedConditions = array_values(array_unique(array_filter(array_map(
            static fn ($v) => strtolower(trim((string) $v)),
            $conditions
        ))));
        $hasConditionFilter = !empty($normalizedConditions) && Schema::hasColumn('container', 'condition');

        if ($search === '' && !$hasDetailFilters) {
            // Fast Path A: filter hanya pada tabel container (cy / condition / customer_id)
            $base = DB::table('container');
            if ($cyFilter !== '') {
                $base->where('cy', $cyFilter);
            }
            if ($hasConditionFilter) {
                $base->whereIn('condition', $normalizedConditions);
            }
            if ($customerId > 0) {
                $base->where('customer_id', $customerId);
            }

            $total = (int) (clone $base)->count();
            $lastPage = max(1, (int) ceil($total / $perPage));
            $safePage = min($page, $lastPage);
            $offset = ($safePage - 1) * $perPage;

            $pageContainerIds = $total > 0
                ? array_values(array_unique(array_filter(array_map(
                    static fn ($id) => (int) $id,
                    $base->orderByDesc('container_id')
                        ->offset($offset)
                        ->limit($perPage)
                        ->pluck('container_id')
                        ->all()
                ))))
                : [];

            $from = ($total > 0 && !empty($pageContainerIds)) ? $offset + 1 : 0;
            $to = ($total > 0 && !empty($pageContainerIds)) ? $offset + count($pageContainerIds) : 0;
        } elseif ($search === '' && $cyFilter === '' && !$hasConditionFilter && $customerId === 0 && $hasDetailFilters) {
            // Fast Path B: filter hanya pada FK terindeks container_detail (1:1 dengan container)
            $base = DB::table('container_detail');
            if ($hasOwnershipFilter) {
                $base->where('container_ownership_id', $ownershipId);
            }
            if ($hasGradeFilter) {
                $base->where('container_grade_id', $gradeId);
            }
            if ($hasCategoryFilter) {
                $base->where('container_category_id', $categoryId);
            }
            if ($hasMloFilter) {
                $base->where('container_mlo_id', $mloId);
            }

            $total = (int) (clone $base)->count();
            $lastPage = max(1, (int) ceil($total / $perPage));
            $safePage = min($page, $lastPage);
            $offset = ($safePage - 1) * $perPage;

            $pageContainerIds = $total > 0
                ? array_values(array_unique(array_filter(array_map(
                    static fn ($id) => (int) $id,
                    $base->orderByDesc('container_detail_id')
                        ->offset($offset)
                        ->limit($perPage)
                        ->pluck('container_id')
                        ->all()
                ))))
                : [];

            $from = ($total > 0 && !empty($pageContainerIds)) ? $offset + 1 : 0;
            $to = ($total > 0 && !empty($pageContainerIds)) ? $offset + count($pageContainerIds) : 0;
        } else {
            // General Path C: search atau kombinasi filter container + container_detail
            $q = DB::table('container as c');

            if ($cyFilter !== '') {
                $q->where('c.cy', $cyFilter);
            }
            if ($hasConditionFilter) {
                $q->whereIn('c.condition', $normalizedConditions);
            }
            if ($customerId > 0) {
                $q->where('c.customer_id', $customerId);
            }

            if ($hasDetailFilters) {
                $q->whereExists(function ($ex) use (
                    $hasOwnershipFilter,
                    $hasGradeFilter,
                    $hasCategoryFilter,
                    $hasMloFilter,
                    $ownershipId,
                    $gradeId,
                    $categoryId,
                    $mloId
                ) {
                    $ex->select(DB::raw(1))
                        ->from('container_detail as cdf')
                        ->whereColumn('cdf.container_id', 'c.container_id');

                    if ($hasOwnershipFilter) {
                        $ex->where('cdf.container_ownership_id', $ownershipId);
                    }
                    if ($hasGradeFilter) {
                        $ex->where('cdf.container_grade_id', $gradeId);
                    }
                    if ($hasCategoryFilter) {
                        $ex->where('cdf.container_category_id', $categoryId);
                    }
                    if ($hasMloFilter) {
                        $ex->where('cdf.container_mlo_id', $mloId);
                    }
                });
            }

            if ($search !== '') {
                if ($hasCustomer) {
                    $q->leftJoin('customer as cust', 'cust.customer_id', '=', 'c.customer_id');
                }
                $like = '%' . $search . '%';

                // Pre-resolve ID dari 4 tabel lookup kecil agar subquery memakai FK terindeks (tanpa 4x LEFT JOIN)
                $matchedOwnershipIds = $hasOwnership
                    ? DB::table('container_ownership')->where('ownership_name', 'like', $like)->pluck('container_ownership_id')->all()
                    : [];
                $matchedGradeIds = $hasGrade
                    ? DB::table('container_grade')->where('container_grade_name', 'like', $like)->pluck('container_grade_id')->all()
                    : [];
                $matchedCategoryIds = $hasCategory
                    ? DB::table('container_categories')->where('container_category_name', 'like', $like)->pluck('container_category_id')->all()
                    : [];
                $matchedMloIds = $hasMlo
                    ? DB::table('container_mlo')
                        ->where(function ($mq) use ($like) {
                            $mq->where('mlo_name', 'like', $like)
                                ->orWhere('mlo_second_name', 'like', $like);
                        })
                        ->pluck('mlo_id')
                        ->all()
                    : [];

                $hasMatchedDetailIds = $hasDetail && (
                    !empty($matchedOwnershipIds) ||
                    !empty($matchedGradeIds) ||
                    !empty($matchedCategoryIds) ||
                    !empty($matchedMloIds)
                );

                $q->where(function ($sub) use (
                    $like,
                    $hasCustomer,
                    $hasMatchedDetailIds,
                    $matchedOwnershipIds,
                    $matchedGradeIds,
                    $matchedCategoryIds,
                    $matchedMloIds
                ) {
                    $sub->where('c.container_number', 'like', $like);
                    if ($hasCustomer) {
                        $sub->orWhere('cust.name', 'like', $like)
                            ->orWhere('cust.short_name', 'like', $like);
                    }
                    if ($hasMatchedDetailIds) {
                        $sub->orWhereExists(function ($ex) use (
                            $matchedOwnershipIds,
                            $matchedGradeIds,
                            $matchedCategoryIds,
                            $matchedMloIds
                        ) {
                            $ex->select(DB::raw(1))
                                ->from('container_detail as cd')
                                ->whereColumn('cd.container_id', 'c.container_id')
                                ->where(function ($inner) use (
                                    $matchedOwnershipIds,
                                    $matchedGradeIds,
                                    $matchedCategoryIds,
                                    $matchedMloIds
                                ) {
                                    $started = false;
                                    $addIn = static function (string $col, array $ids) use ($inner, &$started) {
                                        if (empty($ids)) {
                                            return;
                                        }
                                        if (!$started) {
                                            $inner->whereIn($col, $ids);
                                            $started = true;
                                        } else {
                                            $inner->orWhereIn($col, $ids);
                                        }
                                    };

                                    $addIn('cd.container_ownership_id', $matchedOwnershipIds);
                                    $addIn('cd.container_grade_id', $matchedGradeIds);
                                    $addIn('cd.container_category_id', $matchedCategoryIds);
                                    $addIn('cd.container_mlo_id', $matchedMloIds);
                                });
                        });
                    }
                });
            }

            $paginator = $q->select('c.container_id')
                ->orderByDesc('c.container_id')
                ->paginate($perPage, ['*'], 'page', $page);

            $pageContainerIds = array_values(array_unique(array_filter(array_map(
                static fn ($r) => (int) ($r->container_id ?? 0),
                $paginator->items()
            ))));
            $total = (int) $paginator->total();
            $safePage = (int) $paginator->currentPage();
            $lastPage = (int) $paginator->lastPage();
            $from = (int) ($paginator->firstItem() ?? 0);
            $to = (int) ($paginator->lastItem() ?? 0);
        }

        $containerMap = [];
        $detailMap = [];
        if (!empty($pageContainerIds)) {
            $cq = DB::table('container as c')
                ->whereIn('c.container_id', $pageContainerIds);
            $cSelects = [
                'c.container_id',
                'c.container_slug',
                'c.container_number',
                'c.condition',
                'c.cy',
                'c.customer_id',
            ];
            if ($hasCustomer) {
                $cq->leftJoin('customer as cust', 'cust.customer_id', '=', 'c.customer_id');
                $cSelects[] = 'cust.name as customer_name';
                $cSelects[] = 'cust.short_name as customer_short_name';
            }
            foreach ($cq->select($cSelects)->get() as $cRow) {
                $containerMap[(int) $cRow->container_id] = $cRow;
            }

            if ($hasDetail) {
                $dq = DB::table('container_detail as cd')
                    ->whereIn('cd.container_id', $pageContainerIds);
                $dSelects = ['cd.container_id'];

                if ($hasOwnership) {
                    $dq->leftJoin('container_ownership as co', 'co.container_ownership_id', '=', 'cd.container_ownership_id');
                    $dSelects[] = 'co.ownership_name as ownership_name';
                }

                if ($hasGrade) {
                    $dq->leftJoin('container_grade as cg', 'cg.container_grade_id', '=', 'cd.container_grade_id');
                    $dSelects[] = DB::raw("COALESCE(NULLIF(TRIM(cg.container_grade_name), ''), NULLIF(TRIM(cg.container_grade_second_name), ''), cg.container_grade_code) as grade_name");
                    $dSelects[] = 'cg.badge_color as grade_badge_color';
                }

                if ($hasCategory) {
                    $dq->leftJoin('container_categories as cc', 'cc.container_category_id', '=', 'cd.container_category_id');
                    $dSelects[] = 'cc.container_category_name as category_name';
                    $dSelects[] = 'cc.color as category_color';
                }

                if ($hasMlo) {
                    $dq->leftJoin('container_mlo as cm', 'cm.mlo_id', '=', 'cd.container_mlo_id');
                    $dSelects[] = 'cm.mlo_name as mlo_name';
                }

                foreach ($dq->select($dSelects)->get() as $dRow) {
                    $cid = (int) $dRow->container_id;
                    if (!isset($detailMap[$cid])) {
                        $detailMap[$cid] = $dRow;
                    }
                }
            }
        }

        $rows = [];
        foreach ($pageContainerIds as $cid) {
            $row = $containerMap[$cid] ?? null;
            if (!$row) {
                continue;
            }
            $d = $detailMap[$cid] ?? null;

            $rows[] = [
                'container_id' => $cid,
                'container_slug' => (string) ($row->container_slug ?? ''),
                'container_number' => (string) ($row->container_number ?? '-'),
                'customer_id' => $row->customer_id ? (int) $row->customer_id : null,
                'customer_name' => (string) ($row->customer_name ?? ''),
                'customer_short_name' => (string) ($row->customer_short_name ?? ''),
                'ownership_name' => trim((string) ($d->ownership_name ?? '')),
                'grade_name' => trim((string) ($d->grade_name ?? '')),
                'grade_badge_color' => trim((string) ($d->grade_badge_color ?? 'blue')),
                'category_name' => trim((string) ($d->category_name ?? '')),
                'category_color' => trim((string) ($d->category_color ?? 'blue')),
                'mlo_name' => trim((string) ($d->mlo_name ?? '')),
                'condition' => (string) ($row->condition ?? '-'),
                'cy' => (string) ($row->cy ?? ''),
            ];
        }

        return [
            'records' => [
                'data' => $rows,
                'current_page' => $safePage,
                'last_page' => $lastPage,
                'per_page' => $perPage,
                'total' => $total,
                'from' => $from,
                'to' => $to,
            ],
            'counts' => $counts,
        ];
    }

    public static function queryByDetailForeignKey(
        string $fkColumn,
        int $fkValue,
        string $search = '',
        string $cyFilter = '',
        int $perPage = 10,
        int $page = 1
    ): array {
        $allowedColumns = [
            'container_mlo_id',
            'container_size_id',
            'container_grade_id',
            'container_category_id',
        ];

        $perPage = max(5, min(100, $perPage));
        $page = max(1, $page);

        $empty = [
            'records' => [
                'data' => [],
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => $perPage,
                'total' => 0,
                'from' => 0,
                'to' => 0,
            ],
        ];

        if (!in_array($fkColumn, $allowedColumns, true) || $fkValue <= 0) {
            return $empty;
        }

        try {
            DB::connection()->getPdo();
        } catch (\Throwable $e) {
            return $empty;
        }

        if (!Schema::hasTable('container') || !Schema::hasTable('container_detail') || !Schema::hasColumn('container_detail', $fkColumn)) {
            return $empty;
        }

        $hasCustomer = Schema::hasTable('customer');
        $hasSize = Schema::hasTable('container_size') && Schema::hasColumn('container_detail', 'container_size_id');
        $hasOwnership = Schema::hasTable('container_ownership') && Schema::hasColumn('container_detail', 'container_ownership_id');
        $hasGrade = Schema::hasTable('container_grade') && Schema::hasColumn('container_detail', 'container_grade_id');
        $hasCategory = Schema::hasTable('container_categories') && Schema::hasColumn('container_detail', 'container_category_id');
        $hasMlo = Schema::hasTable('container_mlo') && Schema::hasColumn('container_detail', 'container_mlo_id');

        $search = trim($search);
        $cyFilter = trim($cyFilter);

        if ($search === '' && $cyFilter === '') {
            // Fast covering-index path: secondary index on container_detail.<fk>
            // already includes container_detail_id PK in InnoDB.
            $total = (int) DB::table('container_detail')
                ->where($fkColumn, $fkValue)
                ->count();

            $lastPage = max(1, (int) ceil($total / $perPage));
            $safePage = min($page, $lastPage);
            $offset = ($safePage - 1) * $perPage;

            $detailIds = $total > 0
                ? array_values(array_map(
                    static fn ($id) => (int) $id,
                    DB::table('container_detail')
                        ->where($fkColumn, $fkValue)
                        ->orderByDesc('container_detail_id')
                        ->offset($offset)
                        ->limit($perPage)
                        ->pluck('container_detail_id')
                        ->all()
                ))
                : [];

            $from = ($total > 0 && !empty($detailIds)) ? $offset + 1 : 0;
            $to = ($total > 0 && !empty($detailIds)) ? $offset + count($detailIds) : 0;
        } else {
            $idQuery = DB::table('container_detail as cd')
                ->join('container as c', 'c.container_id', '=', 'cd.container_id')
                ->where("cd.{$fkColumn}", $fkValue);

            if ($cyFilter !== '') {
                $idQuery->where('c.cy', $cyFilter);
            }

            if ($search !== '') {
                if ($hasCustomer) {
                    $idQuery->leftJoin('customer as cust', 'cust.customer_id', '=', 'c.customer_id');
                }
                $like = '%' . $search . '%';
                $idQuery->where(function ($sub) use ($like, $hasCustomer) {
                    $sub->where('c.container_number', 'like', $like);
                    if ($hasCustomer) {
                        $sub->orWhere('cust.name', 'like', $like)
                            ->orWhere('cust.short_name', 'like', $like);
                    }
                });
            }

            $paginator = $idQuery->select('cd.container_detail_id')
                ->orderByDesc('cd.container_detail_id')
                ->paginate($perPage, ['*'], 'page', $page);

            $detailIds = array_values(array_unique(array_filter(array_map(
                static fn ($r) => (int) ($r->container_detail_id ?? 0),
                $paginator->items()
            ))));
            $total = (int) $paginator->total();
            $safePage = (int) $paginator->currentPage();
            $lastPage = (int) $paginator->lastPage();
            $from = (int) ($paginator->firstItem() ?? 0);
            $to = (int) ($paginator->lastItem() ?? 0);
        }

        $rows = [];
        if (!empty($detailIds)) {
            $hq = DB::table('container_detail as cd')
                ->join('container as c', 'c.container_id', '=', 'cd.container_id')
                ->whereIn('cd.container_detail_id', $detailIds);

            $hSelects = [
                'cd.container_detail_id',
                'c.container_id',
                'c.container_slug',
                'c.container_number',
                'c.condition',
                'c.cy',
                'c.customer_id',
            ];

            if ($hasCustomer) {
                $hq->leftJoin('customer as cust', 'cust.customer_id', '=', 'c.customer_id');
                $hSelects[] = 'cust.name as customer_name';
                $hSelects[] = 'cust.short_name as customer_short_name';
            }

            if ($hasSize) {
                $hq->leftJoin('container_size as cs', 'cs.container_size_id', '=', 'cd.container_size_id');
                $hSelects[] = 'cs.code as size_code';
                $hSelects[] = 'cs.badge_color as size_badge_color';
            }

            if ($hasOwnership) {
                $hq->leftJoin('container_ownership as co', 'co.container_ownership_id', '=', 'cd.container_ownership_id');
                $hSelects[] = 'co.ownership_name as ownership_name';
            }

            if ($hasGrade) {
                $hq->leftJoin('container_grade as cg', 'cg.container_grade_id', '=', 'cd.container_grade_id');
                $hSelects[] = DB::raw("COALESCE(NULLIF(TRIM(cg.container_grade_name), ''), NULLIF(TRIM(cg.container_grade_second_name), ''), cg.container_grade_code) as grade_name");
                $hSelects[] = 'cg.badge_color as grade_badge_color';
            }

            if ($hasCategory) {
                $hq->leftJoin('container_categories as cc', 'cc.container_category_id', '=', 'cd.container_category_id');
                $hSelects[] = 'cc.container_category_name as category_name';
                $hSelects[] = 'cc.color as category_color';
            }

            if ($hasMlo) {
                $hq->leftJoin('container_mlo as cm', 'cm.mlo_id', '=', 'cd.container_mlo_id');
                $hSelects[] = 'cm.mlo_name as mlo_name';
            }

            $hydrated = $hq->select($hSelects)
                ->orderByDesc('cd.container_detail_id')
                ->get();

            foreach ($hydrated as $row) {
                $rows[] = [
                    'container_detail_id' => (int) $row->container_detail_id,
                    'container_id' => (int) $row->container_id,
                    'container_slug' => (string) ($row->container_slug ?? ''),
                    'container_number' => (string) ($row->container_number ?? '-'),
                    'customer_id' => $row->customer_id ? (int) $row->customer_id : null,
                    'customer_name' => (string) ($row->customer_name ?? ''),
                    'customer_short_name' => (string) ($row->customer_short_name ?? ''),
                    'size_code' => trim((string) ($row->size_code ?? '')),
                    'size_badge_color' => trim((string) ($row->size_badge_color ?? 'blue')),
                    'ownership_name' => trim((string) ($row->ownership_name ?? '')),
                    'grade_name' => trim((string) ($row->grade_name ?? '')),
                    'grade_badge_color' => trim((string) ($row->grade_badge_color ?? 'emerald')),
                    'category_name' => trim((string) ($row->category_name ?? '')),
                    'category_color' => trim((string) ($row->category_color ?? 'blue')),
                    'mlo_name' => trim((string) ($row->mlo_name ?? '')),
                    'condition' => (string) ($row->condition ?? '-'),
                    'cy' => (string) ($row->cy ?? ''),
                ];
            }
        }

        return [
            'records' => [
                'data' => $rows,
                'current_page' => $safePage,
                'last_page' => $lastPage,
                'per_page' => $perPage,
                'total' => $total,
                'from' => $from,
                'to' => $to,
            ],
        ];
    }
}
