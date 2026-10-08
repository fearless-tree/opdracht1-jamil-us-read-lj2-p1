<?php

namespace App\Http\Controllers;

use App\Models\Leverancier;
use Illuminate\View\View;

class LeverancierController extends Controller
{
    public function overzicht(): View
    {
        $leveranciers = Leverancier::overzicht();

        return view('magazijn.leveranciers.overzicht', compact('leveranciers'));
    }

    public function producten(Leverancier $leverancier): View
    {
        abort_unless($leverancier->IsActief, 404);
        $producten = $leverancier->geleverdeProducten();

        return view('magazijn.leveranciers.producten', compact('leverancier', 'producten'));
    }
}
