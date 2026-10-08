<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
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
