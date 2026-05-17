<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Optional Lab 7 partitioning migration.
     *
     * MySQL partitioning can conflict with foreign keys and local XAMPP setups. To avoid breaking
     * existing Lab 4/Lab 6 features, this migration documents and safely gates the partitioning step.
     * Enable only after verifying the database engine supports the required partitioning design:
     * LAB7_ENABLE_PARTITIONING=true php artisan migrate
     */
    public function up(): void
    {
        if (! env('LAB7_ENABLE_PARTITIONING', false)) {
            return;
        }

        if (! Schema::hasTable('books') || DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement(<<<'SQL'
ALTER TABLE books
PARTITION BY RANGE (YEAR(published_at)) (
    PARTITION p_old VALUES LESS THAN (2000),
    PARTITION p2000 VALUES LESS THAN (2005),
    PARTITION p2005 VALUES LESS THAN (2010),
    PARTITION p2010 VALUES LESS THAN (2015),
    PARTITION p2015 VALUES LESS THAN (2020),
    PARTITION p2020 VALUES LESS THAN (2025),
    PARTITION p_future VALUES LESS THAN MAXVALUE
)
SQL);
    }

    public function down(): void
    {
        if (! env('LAB7_ENABLE_PARTITIONING', false)) {
            return;
        }

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE books REMOVE PARTITIONING');
        }
    }
};
