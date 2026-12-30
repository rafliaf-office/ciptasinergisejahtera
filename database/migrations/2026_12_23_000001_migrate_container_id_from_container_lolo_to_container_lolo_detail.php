<?php

use App\Support\MigrationForeignKeyHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('container_lolo_detail')) {
            Schema::create('container_lolo_detail', function (Blueprint $table) {
                $table->integer('lolo_detail_id', true);
                $table->integer('lolo_id')->nullable();
                $table->integer('container_id')->nullable();
                $table->string('status')->nullable();
                $table->string('tonase')->nullable();
                $table->string('seal')->nullable();
                $table->timestamps();
            });
        }

        MigrationForeignKeyHelper::addForeignKey(
            'container_lolo_detail',
            'lolo_id',
            'container_lolo',
            'lolo_id',
            'FK_container_lolo_detail_21739132',
            'CASCADE',
            'CASCADE'
        );

        MigrationForeignKeyHelper::addForeignKey(
            'container_lolo_detail',
            'container_id',
            'container',
            'container_id',
            'FK_container_lolo_detail_1237983712301',
            'CASCADE',
            'CASCADE'
        );

        if (!Schema::hasTable('container_lolo') || !Schema::hasColumn('container_lolo', 'container_id')) {
            return;
        }

        $loloFkCol = null;
        if (Schema::hasColumn('container_lolo_detail', 'lolo_id')) {
            $loloFkCol = 'lolo_id';
        } elseif (Schema::hasColumn('container_lolo_detail', 'container_lolo_id')) {
            $loloFkCol = 'container_lolo_id';
        } else {
            Schema::table('container_lolo_detail', function (Blueprint $table) {
                $table->unsignedBigInteger('lolo_id')->nullable()->index();
            });
            $loloFkCol = 'lolo_id';
        }

        if (!Schema::hasColumn('container_lolo_detail', 'container_id')) {
            Schema::table('container_lolo_detail', function (Blueprint $table) {
                $table->unsignedBigInteger('container_id')->nullable()->index();
            });
        }

        $detailHasCreatedAt = Schema::hasColumn('container_lolo_detail', 'created_at');
        $detailHasUpdatedAt = Schema::hasColumn('container_lolo_detail', 'updated_at');
        $loloHasCreatedAt = Schema::hasColumn('container_lolo', 'created_at');
        $loloHasUpdatedAt = Schema::hasColumn('container_lolo', 'updated_at');

        $selectCols = ['lolo_id', 'container_id'];
        if ($loloHasCreatedAt) {
            $selectCols[] = 'created_at';
        }
        if ($loloHasUpdatedAt) {
            $selectCols[] = 'updated_at';
        }

        $now = now();

        DB::table('container_lolo')
            ->select($selectCols)
            ->whereNotNull('container_id')
            ->where('container_id', '>', 0)
            ->chunkById(500, function ($rows) use (
                $loloFkCol,
                $detailHasCreatedAt,
                $detailHasUpdatedAt,
                $loloHasCreatedAt,
                $loloHasUpdatedAt,
                $now
            ) {
                foreach ($rows as $row) {
                    $loloId = (int) $row->lolo_id;
                    $containerId = (int) $row->container_id;

                    $alreadyExact = DB::table('container_lolo_detail')
                        ->where($loloFkCol, $loloId)
                        ->where('container_id', $containerId)
                        ->exists();

                    if ($alreadyExact) {
                        continue;
                    }

                    $emptyDetailExists = DB::table('container_lolo_detail')
                        ->where($loloFkCol, $loloId)
                        ->where(function ($q) {
                            $q->whereNull('container_id')
                                ->orWhere('container_id', 0);
                        })
                        ->exists();

                    if ($emptyDetailExists) {
                        $updatePayload = ['container_id' => $containerId];
                        if ($detailHasUpdatedAt) {
                            $updatePayload['updated_at'] = ($loloHasUpdatedAt && !empty($row->updated_at))
                                ? $row->updated_at
                                : $now;
                        }

                        DB::table('container_lolo_detail')
                            ->where($loloFkCol, $loloId)
                            ->where(function ($q) {
                                $q->whereNull('container_id')
                                    ->orWhere('container_id', 0);
                            })
                            ->update($updatePayload);

                        continue;
                    }

                    $insertPayload = [
                        $loloFkCol => $loloId,
                        'container_id' => $containerId,
                    ];

                    if ($detailHasCreatedAt) {
                        $insertPayload['created_at'] = ($loloHasCreatedAt && !empty($row->created_at))
                            ? $row->created_at
                            : $now;
                    }

                    if ($detailHasUpdatedAt) {
                        $insertPayload['updated_at'] = ($loloHasUpdatedAt && !empty($row->updated_at))
                            ? $row->updated_at
                            : $now;
                    }

                    DB::table('container_lolo_detail')->insert($insertPayload);
                }
            }, 'lolo_id');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (
            !Schema::hasTable('container_lolo')
            || !Schema::hasColumn('container_lolo', 'container_id')
            || !Schema::hasTable('container_lolo_detail')
            || !Schema::hasColumn('container_lolo_detail', 'container_id')
        ) {
            return;
        }

        $loloFkCol = null;
        if (Schema::hasColumn('container_lolo_detail', 'lolo_id')) {
            $loloFkCol = 'lolo_id';
        } elseif (Schema::hasColumn('container_lolo_detail', 'container_lolo_id')) {
            $loloFkCol = 'container_lolo_id';
        } else {
            return;
        }

        $rows = DB::table('container_lolo_detail')
            ->select([$loloFkCol . ' as lolo_id', 'container_id'])
            ->whereNotNull($loloFkCol)
            ->whereNotNull('container_id')
            ->where('container_id', '>', 0)
            ->orderBy($loloFkCol, 'asc')
            ->get();

        foreach ($rows as $row) {
            DB::table('container_lolo')
                ->where('lolo_id', (int) $row->lolo_id)
                ->whereNull('container_id')
                ->update(['container_id' => (int) $row->container_id]);
        }
    }
};
