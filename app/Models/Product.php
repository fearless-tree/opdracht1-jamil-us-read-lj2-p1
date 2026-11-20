<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Pagination\LengthAwarePaginator;

class Product extends Model
{
    protected $table = 'Product';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $casts = ['IsActief' => 'boolean'];

    protected $fillable = ['Naam', 'Barcode', 'IsActief', 'Opmerking', 'DatumAangemaakt', 'DatumGewijzigd'];

    public static function magazijnOverzicht(): LengthAwarePaginator
    {
        return static::where('IsActief', 1)
            ->with('voorraad')
            ->orderBy('Barcode')
            ->paginate(10);
    }

    public function laadVoorraad(): void
    {
        $this->load('voorraad');
    }

    public function actieveLeveringen(): LengthAwarePaginator
    {
        return $this->actieveLeveringenQuery()->paginate(10);
    }

    public function laatsteLevering(): ?Levering
    {
        return $this->actieveLeveringenQuery()->reorder()
            ->orderByDesc('DatumLevering')
            ->orderByDesc('ProductPerLeverancier.Id')
            ->first();
    }

    public function eersteLevering(): ?Levering
    {
        return $this->actieveLeveringenQuery()->first();
    }

    private function actieveLeveringenQuery(): HasMany
    {
        return $this->leveringen()
            ->leftJoin('Leverancier', 'ProductPerLeverancier.LeverancierId', '=', 'Leverancier.Id')
            ->select('ProductPerLeverancier.*', 'Leverancier.Naam as LeverancierNaam',
                'Leverancier.ContactPersoon', 'Leverancier.LeverancierNummer', 'Leverancier.Mobiel')
            ->where('ProductPerLeverancier.IsActief', 1)
            ->orderBy('DatumLevering')
            ->orderBy('ProductPerLeverancier.Id');
    }

    public function actieveAllergenen(): LengthAwarePaginator
    {
        return $this->allergenen()
            ->wherePivot('IsActief', 1)
            ->where('Allergeen.IsActief', 1)
            ->paginate(10);
    }

    /**
     * @param  array{Naam: string, Barcode: string, VerpakkingsEenheidinKilogram: int|float|string, AantalAanwezig?: int|string|null}  $gegevens
     */
    public static function aanmakenMetVoorraad(array $gegevens): static
    {
        return (new static)->getConnection()->transaction(function () use ($gegevens): static {
            $now = now();

            $product = static::create([
                'Naam' => $gegevens['Naam'],
                'Barcode' => $gegevens['Barcode'],
                'IsActief' => 1,
                'DatumAangemaakt' => $now,
                'DatumGewijzigd' => $now,
            ]);

            $product->voorraad()->create([
                'VerpakkingsEenheidinKilogram' => $gegevens['VerpakkingsEenheidinKilogram'],
                'AantalAanwezig' => $gegevens['AantalAanwezig'] ?? null,
                'IsActief' => 1,
                'DatumAangemaakt' => $now,
                'DatumGewijzigd' => $now,
            ]);

            return $product;
        });
    }

    /**
     * @param  array{Naam: string, Barcode: string, VerpakkingsEenheidinKilogram: int|float|string, AantalAanwezig?: int|string|null}  $gegevens
     */
    public function bijwerkenMetVoorraad(array $gegevens): void
    {
        $this->getConnection()->transaction(function () use ($gegevens): void {
            $now = now();

            $this->update([
                'Naam' => $gegevens['Naam'],
                'Barcode' => $gegevens['Barcode'],
                'DatumGewijzigd' => $now,
            ]);

            $voorraad = $this->voorraad()->first();
            $voorraadGegevens = [
                'VerpakkingsEenheidinKilogram' => $gegevens['VerpakkingsEenheidinKilogram'],
                'AantalAanwezig' => $gegevens['AantalAanwezig'] ?? null,
                'DatumGewijzigd' => $now,
            ];

            if ($voorraad) {
                $voorraad->update($voorraadGegevens);
            } else {
                $this->voorraad()->create(array_merge($voorraadGegevens, [
                    'IsActief' => 1,
                    'DatumAangemaakt' => $now,
                ]));
            }
        });
    }

    public function deactiverenMetVoorraad(): void
    {
        $this->getConnection()->transaction(function (): void {
            $gegevens = ['IsActief' => 0, 'DatumGewijzigd' => now()];

            $this->update($gegevens);
            $this->voorraad()->update($gegevens);
        });
    }

    public function voorraad(): HasOne
    {
        return $this->hasOne(Voorraad::class, 'ProductId', 'Id');
    }

    public function allergenen(): BelongsToMany
    {
        return $this->belongsToMany(Allergeen::class, 'ProductPerAllergeen', 'ProductId', 'AllergeenId')
            ->orderBy('Naam');
    }

    public function leveringen(): HasMany
    {
        return $this->hasMany(Levering::class, 'ProductId', 'Id');
    }
}
