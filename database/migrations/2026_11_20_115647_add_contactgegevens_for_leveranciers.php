<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABELLEN = ['Product', 'Allergeen', 'Leverancier', 'Magazijn', 'ProductPerAllergeen', 'ProductPerLeverancier'];

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'klant', 'magazijn_medewerker', 'manager'])->default('klant')->change();
        });

        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        foreach (self::TABELLEN as $tabel) {
            DB::statement("ALTER TABLE `$tabel` MODIFY Opmerking VARCHAR(250) NULL");
        }

        Schema::create('Contact', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Straat', 50);
            $table->string('Huisnummer', 10);
            $table->string('Postcode', 10);
            $table->string('Stad', 50);
            $table->rawColumn('IsActief', "BIT(1) NOT NULL DEFAULT b'1'");
            $table->string('Opmerking', 250)->nullable();
            $table->dateTime('DatumAangemaakt', 6)->useCurrent();
            $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();
        });

        Schema::table('Leverancier', function (Blueprint $table) {
            $table->unsignedInteger('ContactId')->nullable()->unique();
            $table->foreign('ContactId')->references('Id')->on('Contact')->restrictOnDelete();
        });

        $contacten = [
            1 => ['L1029384719', 'Van Gilslaan', '34', '1045CB', 'Hilvarenbeek'],
            2 => ['L1029284315', 'Den Dolderpad', '2', '1067RC', 'Utrecht'],
            3 => ['L1029324748', 'Fredo Raalteweg', '257', '1236OP', 'Nijmegen'],
            4 => ['L1023845773', 'Bertrand Russellhof', '21', '2034AP', 'Den Haag'],
            5 => ['L1023857736', 'Leon van Bonstraat', '213', '145XC', 'Lunteren'],
            6 => ['L1029234586', 'Bea van Lingenlaan', '234', '2197FG', 'Sint Pancras'],
        ];

        DB::transaction(function () use ($contacten): void {
            foreach ($contacten as $id => [$nummer, $straat, $huisnummer, $postcode, $stad]) {
                DB::table('Contact')->insert([
                    'Id' => $id, 'Straat' => $straat, 'Huisnummer' => $huisnummer,
                    'Postcode' => $postcode, 'Stad' => $stad,
                ]);

                DB::table('Leverancier')->where('Id', $id)->where('LeverancierNummer', $nummer)
                    ->update(['ContactId' => $id]);
            }
        });
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'manager')->update(['role' => 'klant']);
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'klant', 'magazijn_medewerker'])->default('klant')->change();
        });

        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('Leverancier', function (Blueprint $table) {
            $table->dropForeign(['ContactId']);
            $table->dropUnique(['ContactId']);
            $table->dropColumn('ContactId');
        });
        Schema::dropIfExists('Contact');

        foreach (self::TABELLEN as $tabel) {
            DB::statement("ALTER TABLE `$tabel` MODIFY Opmerking VARCHAR(255) NULL");
        }
    }
};
