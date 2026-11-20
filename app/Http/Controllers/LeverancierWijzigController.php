<?php

namespace App\Http\Controllers;

use App\Http\Requests\WijzigLeverancierRequest;
use App\Models\Leverancier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use PDOException;

class LeverancierWijzigController extends Controller
{
    private const VELDEN = [
        'Naam' => 'Naam',
        'ContactPersoon' => 'Contactpersoon',
        'LeverancierNummer' => 'Leveranciernummer',
        'Mobiel' => 'Mobiel',
        'Straat' => 'Straatnaam',
        'Huisnummer' => 'Huisnummer',
        'Postcode' => 'Postcode',
        'Stad' => 'Stad',
    ];

    public function index(): View
    {
        return view('manager.leveranciers.overzicht', ['leveranciers' => Leverancier::wijzigOverzicht()]);
    }

    public function show(Request $request, Leverancier $leverancier): View
    {
        $gegevens = $leverancier->wijzigDetails();
        abort_if($gegevens === null, 404);

        return view('manager.leveranciers.details', [
            'gegevens' => $gegevens,
            'velden' => self::VELDEN,
            'pagina' => $request->integer('page', 1),
        ]);
    }

    public function edit(Request $request, Leverancier $leverancier): View
    {
        abort_unless($leverancier->IsActief, 404);
        $pagina = $request->integer('page', 1);

        if ($request->session()->has('wijziging_opgeslagen')) {
            return view('manager.leveranciers.resultaat', [
                'opgeslagen' => $request->session()->get('wijziging_opgeslagen'),
                'detailUrl' => route('manager.leveranciers.show', ['leverancier' => $leverancier, 'page' => $pagina]),
            ]);
        }

        $gegevens = $leverancier->wijzigDetails();
        abort_if($gegevens === null, 404);

        return view('manager.leveranciers.wijzigen', [
            'gegevens' => $gegevens,
            'velden' => self::VELDEN,
            'pagina' => $pagina,
        ]);
    }

    public function update(WijzigLeverancierRequest $request, Leverancier $leverancier): RedirectResponse
    {
        abort_unless($leverancier->IsActief, 404);

        try {
            $opgeslagen = $leverancier->wijzigen($request->validated());
        } catch (PDOException $exception) {
            report($exception);
            $opgeslagen = false;
        }

        return redirect()->route('manager.leveranciers.edit', [
            'leverancier' => $leverancier,
            'page' => $request->integer('page', 1),
        ])->with('wijziging_opgeslagen', $opgeslagen);
    }
}
