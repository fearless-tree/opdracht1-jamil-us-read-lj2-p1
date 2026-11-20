<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        $sql = file_get_contents(database_path('migrations/leverancier-wijzig-procedures.sql'));
        $sql = preg_replace('/^DELIMITER.*$/m', '', $sql);

        foreach (explode('$$', $sql) as $statement) {
            if (trim($statement) !== '') {
                DB::unprepared($statement);
            }
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        foreach (['sp_wijzig_leverancier', 'sp_leverancier_details', 'sp_wijzigbare_leveranciers',
            'sp_magazijn_leveranciers_pagina', 'sp_geleverde_producten_pagina'] as $procedure) {
            DB::unprepared("DROP PROCEDURE IF EXISTS `$procedure`");
        }
    }
};
