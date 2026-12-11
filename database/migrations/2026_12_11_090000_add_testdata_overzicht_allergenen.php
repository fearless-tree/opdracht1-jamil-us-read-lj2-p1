<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Zet de testdata gelijk aan de tabellen van opdracht 4.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::transaction(function (): void {
            // Nieuwe leverancier zonder contactgegevens (scenario_03).
            DB::table('Leverancier')->insertOrIgnore([
                'Id' => 7,
                'Naam' => 'Hom Ken Food',
                'ContactPersoon' => 'Hom Ken',
                'LeverancierNummer' => 'L1029234599',
                'Mobiel' => '06-23458477',
                'ContactId' => null,
            ]);

            DB::table('Product')->insertOrIgnore([
                'Id' => 14,
                'Naam' => 'Drop ninja\'s',
                'Barcode' => '8719587323277',
            ]);

            DB::table('ProductPerAllergeen')->insertOrIgnore([
                'Id' => 13,
                'ProductId' => 14,
                'AllergeenId' => 5,
            ]);

            DB::table('ProductPerLeverancier')->insertOrIgnore([
                'Id' => 18,
                'LeverancierId' => 7,
                'ProductId' => 14,
                'DatumLevering' => '2023-04-14',
                'Aantal' => 20,
                'DatumEerstvolgendeLevering' => null,
            ]);

            // In de testdata van opdracht 4 zijn alle producten actief.
            DB::table('Product')->where('Id', 10)->update(['IsActief' => 1]);
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::transaction(function (): void {
            DB::table('Product')->where('Id', 10)->update(['IsActief' => 0]);
            DB::table('ProductPerLeverancier')->where('Id', 18)->delete();
            DB::table('ProductPerAllergeen')->where('Id', 13)->delete();
            DB::table('Product')->where('Id', 14)->delete();
            DB::table('Leverancier')->where('Id', 7)->delete();
        });
    }
};
