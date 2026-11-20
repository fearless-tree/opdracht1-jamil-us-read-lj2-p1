<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Pagination\LengthAwarePaginator;
use PDO;

class Leverancier extends Model
{
    protected $table = 'Leverancier';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $casts = ['IsActief' => 'boolean'];

    /** @return list<object> */
    public static function overzicht(): array
    {
        return static::procedure('CALL sp_overzicht_leveranciers()');
    }

    /** @return list<object> */
    public function geleverdeProducten(): array
    {
        return static::procedure('CALL sp_geleverde_producten(?)', [$this->Id]);
    }

    public static function wijzigOverzicht(): LengthAwarePaginator
    {
        return static::leveranciersPagina('CALL sp_wijzigbare_leveranciers(?, ?)');
    }

    public static function magazijnOverzicht(): LengthAwarePaginator
    {
        return static::leveranciersPagina('CALL sp_magazijn_leveranciers_pagina(?, ?)');
    }

    private static function leveranciersPagina(string $procedure): LengthAwarePaginator
    {
        $perPagina = 4;
        $totaal = static::where('IsActief', 1)->count();
        $pagina = min(LengthAwarePaginator::resolveCurrentPage(), max(1, (int) ceil($totaal / $perPagina)));
        $gegevens = static::procedure($procedure, [($pagina - 1) * $perPagina, $perPagina]);

        return new LengthAwarePaginator($gegevens, $totaal, $perPagina, $pagina, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]);
    }

    public function productenPagina(): LengthAwarePaginator
    {
        $perPagina = 10;
        $totaal = $this->leveringen()->where('IsActief', 1)->distinct()->count('ProductId');
        $pagina = min(LengthAwarePaginator::resolveCurrentPage(), max(1, (int) ceil($totaal / $perPagina)));
        $producten = static::procedure('CALL sp_geleverde_producten_pagina(?, ?, ?)', [
            $this->Id, ($pagina - 1) * $perPagina, $perPagina,
        ]);

        return new LengthAwarePaginator($producten, $totaal, $perPagina, $pagina, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]);
    }

    public function wijzigDetails(): ?object
    {
        return static::procedure('CALL sp_leverancier_details(?)', [$this->Id])[0] ?? null;
    }

    /** @param array{Naam: string, ContactPersoon: string, LeverancierNummer: string, Mobiel: string, Straat: string, Huisnummer: string, Postcode: string, Stad: string} $gegevens */
    public function wijzigen(array $gegevens): bool
    {
        return $this->getConnection()->transaction(function () use ($gegevens): bool {
            $resultaat = static::procedure('CALL sp_wijzig_leverancier(?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $this->Id,
                $gegevens['Naam'],
                $gegevens['ContactPersoon'],
                $gegevens['LeverancierNummer'],
                $gegevens['Mobiel'],
                $gegevens['Straat'],
                $gegevens['Huisnummer'],
                $gegevens['Postcode'],
                $gegevens['Stad'],
            ]);

            return (bool) ($resultaat[0]->Opgeslagen ?? false);
        });
    }

    public function leveringProduct(Product $product): ?object
    {
        return static::procedure('CALL sp_levering_product(?, ?)', [$this->Id, $product->Id])[0] ?? null;
    }

    /**
     * @param  array{Aantal: int|string, DatumEerstvolgendeLevering: string}  $gegevens
     */
    public function toevoegenLevering(Product $product, array $gegevens): bool
    {
        return $this->getConnection()->transaction(function () use ($product, $gegevens): bool {
            $resultaat = static::procedure('CALL sp_toevoegen_levering(?, ?, ?, ?)', [
                $this->Id,
                $product->Id,
                $gegevens['Aantal'],
                $gegevens['DatumEerstvolgendeLevering'],
            ]);

            return (bool) $resultaat[0]->Opgeslagen;
        });
    }

    /**
     * @param  list<int|string|null>  $parameters
     * @return list<object>
     */
    private static function procedure(string $sql, array $parameters = []): array
    {
        $statement = (new static)->getConnection()->getPdo()->prepare($sql);

        try {
            $statement->execute($parameters);

            return $statement->fetchAll(PDO::FETCH_OBJ);
        } finally {
            $statement->closeCursor();
        }
    }

    public function leveringen(): HasMany
    {
        return $this->hasMany(Levering::class, 'LeverancierId', 'Id');
    }
}
