<?php

namespace App\Models;

use App\Models\Concerns\RoeptStoredProceduresAan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Pagination\LengthAwarePaginator;

class Allergeen extends Model
{
    use RoeptStoredProceduresAan;

    private const PER_PAGINA = 4;

    protected $table = 'Allergeen';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    /** @return list<object> */
    public function actieveAllergenen(): array
    {
        return static::procedure('CALL sp_actieve_allergenen()');
    }

    /**
     * Producten met allergenen, gesorteerd op naam product. Zonder allergeen
     * worden alle producten met allergenen getoond.
     */
    public function productenMetAllergeen(?int $allergeenId): LengthAwarePaginator
    {
        $totaal = (int) static::procedure('CALL sp_aantal_producten_met_allergeen(?)', [$allergeenId])[0]->Aantal;
        $laatstePagina = max(1, (int) ceil($totaal / self::PER_PAGINA));
        $pagina = min(LengthAwarePaginator::resolveCurrentPage(), $laatstePagina);

        $producten = static::procedure('CALL sp_producten_met_allergeen(?, ?, ?)', [
            $allergeenId,
            ($pagina - 1) * self::PER_PAGINA,
            self::PER_PAGINA,
        ]);

        return new LengthAwarePaginator($producten, $totaal, self::PER_PAGINA, $pagina, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]);
    }

    public function producten(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'ProductPerAllergeen', 'AllergeenId', 'ProductId');
    }
}
