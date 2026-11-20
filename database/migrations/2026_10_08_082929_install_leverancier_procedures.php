<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        $sql = file_get_contents(database_path('migrations/leverancier-procedures.sql'));
        $sql = preg_replace('/^DELIMITER.*$/m', '', $sql);

        foreach (explode('$$', $sql) as $statement) {
            if (trim($statement) !== '') {
                DB::unprepared($statement);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS sp_geleverde_producten');
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_overzicht_leveranciers');
    }
};
