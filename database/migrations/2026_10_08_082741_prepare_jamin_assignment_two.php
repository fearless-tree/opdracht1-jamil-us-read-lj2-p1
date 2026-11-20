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

        foreach (['Product', 'Allergeen', 'Leverancier', 'Magazijn', 'ProductPerAllergeen', 'ProductPerLeverancier'] as $table) {
            DB::statement("ALTER TABLE `$table` MODIFY Opmerking VARCHAR(255) NULL, MODIFY DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6), MODIFY DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)");
        }

        DB::table('Leverancier')->insertOrIgnore([
            'Id' => 6,
            'Naam' => 'Quality Street',
            'ContactPersoon' => 'Johan Nooij',
            'LeverancierNummer' => 'L1029234586',
            'Mobiel' => '06-23458456',
            'IsActief' => 1,
            'DatumAangemaakt' => now(),
            'DatumGewijzigd' => now(),
        ]);

        DB::table('Product')->where('Barcode', '8719587327527')->update([
            'IsActief' => 0,
            'DatumGewijzigd' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        foreach (['Product', 'Allergeen', 'Leverancier', 'Magazijn', 'ProductPerAllergeen', 'ProductPerLeverancier'] as $table) {
            DB::statement("ALTER TABLE `$table` MODIFY Opmerking VARCHAR(250) NULL, MODIFY DatumAangemaakt DATETIME(6) NOT NULL, MODIFY DatumGewijzigd DATETIME(6) NOT NULL");
        }
    }
};
