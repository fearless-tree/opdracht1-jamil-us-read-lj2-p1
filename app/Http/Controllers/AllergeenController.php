<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use App\Models\Leverancier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AllergeenController extends Controller
{
    private Allergeen $allergeenModel;

    private Leverancier $leverancierModel;

    public function __construct(Allergeen $allergeenModel, Leverancier $leverancierModel)
    {
        $this->allergeenModel = $allergeenModel;
        $this->leverancierModel = $leverancierModel;
    }

    public function index(Request $request): View
    {
        $allergeenId = $request->filled('allergeen') ? $request->integer('allergeen') : null;

        return view('manager.allergenen.overzicht', [
            'title' => 'Overzicht Allergenen',
            'allergenen' => $this->allergeenModel->actieveAllergenen(),
            'producten' => $this->allergeenModel->productenMetAllergeen($allergeenId),
            'gekozenAllergeen' => $allergeenId,
        ]);
    }

    public function leverancier(Product $product): View
    {
        return view('manager.allergenen.leverancier', [
            'title' => 'Overzicht Leverancier gegevens',
            'leverancier' => $this->leverancierModel->gegevensVanProduct($product->Id),
        ]);
    }
}
