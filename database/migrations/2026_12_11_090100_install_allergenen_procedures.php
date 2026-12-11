<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const PROCEDURES = [
        'sp_actieve_allergenen',
        'sp_aantal_producten_met_allergeen',
        'sp_producten_met_allergeen',
        'sp_leverancier_van_product',
    ];

    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        $sql = file_get_contents(database_path('migrations/allergenen-procedures.sql'));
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

        foreach (self::PROCEDURES as $procedure) {
            DB::unprepared("DROP PROCEDURE IF EXISTS `$procedure`");
        }
    }
};
