<?php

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
        if (!Schema::hasTable('customer')) {
            Schema::create('customer', function (Blueprint $table) {
                $table->integer('customer_id', true);
                $table->integer('user_id')->nullable();
                $table->string('customer_code')->unique('customers_customer_code_unique');
                $table->string('name');
                $table->string('short_name')->nullable();
                $table->string('pic_name')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('city')->nullable();
                $table->text('address')->nullable();
                $table->string('status')->default('Aktif');
                $table->string('contract_number')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->foreign('user_id', 'FK_customer_8970798')
                    ->references('user_id')
                    ->on('users')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            });
        }

        if (Schema::hasTable('container') && Schema::hasColumn('container', 'customer_id')) {
            $exists = DB::select("
                SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'container'
                  AND CONSTRAINT_NAME = 'FK_container'
                  AND CONSTRAINT_TYPE = 'FOREIGN KEY'
            ");

            if (empty($exists)) {
                DB::statement("
                    ALTER TABLE `container`
                    ADD CONSTRAINT `FK_container`
                    FOREIGN KEY (`customer_id`)
                    REFERENCES `customer` (`customer_id`)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE
                ");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('container')) {
            $exists = DB::select("
                SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'container'
                  AND CONSTRAINT_NAME = 'FK_container'
                  AND CONSTRAINT_TYPE = 'FOREIGN KEY'
            ");

            if (!empty($exists)) {
                DB::statement("ALTER TABLE `container` DROP FOREIGN KEY `FK_container`");
            }
        }

        Schema::dropIfExists('customer');
    }
};
