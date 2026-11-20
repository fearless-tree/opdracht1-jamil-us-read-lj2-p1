<?php

namespace App\Http\Controllers;

use App\Models\Leverancier;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeverancierController extends Controller
{
    public function overzicht(): View
    {
        $leveranciers = Leverancier::magazijnOverzicht();

        return view('magazijn.leveranciers.overzicht', compact('leveranciers'));
    }

    public function producten(Leverancier $leverancier): View
    {
        abort_unless($leverancier->IsActief, 404);
        $producten = $leverancier->productenPagina();

        return view('magazijn.leveranciers.producten', compact('leverancier', 'producten'));
    }

    public function levering(Leverancier $leverancier, Product $product): View
    {
        abort_unless($leverancier->IsActief && $leverancier->leveringProduct($product), 404);

        return view('magazijn.leveranciers.levering', compact('leverancier', 'product'));
    }

    public function opslaanLevering(Request $request, Leverancier $leverancier, Product $product): RedirectResponse
    {
        abort_unless($leverancier->IsActief && $leverancier->leveringProduct($product), 404);

        $gegevens = $request->validate([
            'Aantal' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'DatumEerstvolgendeLevering' => ['required', 'date_format:Y-m-d'],
        ], [
            'Aantal.required' => 'Vul het aantal producteenheden in.',
            'Aantal.integer' => 'Het aantal producteenheden moet een heel getal zijn.',
            'Aantal.min' => 'Het aantal producteenheden moet minimaal 1 zijn.',
            'Aantal.max' => 'Het aantal producteenheden is te groot.',
            'DatumEerstvolgendeLevering.required' => 'Vul de datum van de eerstvolgende levering in.',
            'DatumEerstvolgendeLevering.date_format' => 'Vul een geldige leverdatum in.',
        ]);

        if (! $leverancier->toevoegenLevering($product, $gegevens)) {
            return redirect()->route('magazijn.leveranciers.levering', [$leverancier, $product])
                ->withInput()
                ->with('levering_fout', "Het product {$product->Naam} van de leverancier {$leverancier->Naam} wordt niet meer geproduceerd");
        }

        return redirect()->route('magazijn.leveranciers.producten', $leverancier)
            ->with('status', 'Levering opgeslagen.');
    }
}
