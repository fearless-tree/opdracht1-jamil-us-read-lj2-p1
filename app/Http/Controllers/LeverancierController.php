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
}
