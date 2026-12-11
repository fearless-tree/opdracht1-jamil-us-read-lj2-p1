<?php

namespace App\Http\Controllers;

use App\Http\Requests\OverzichtAllergenenRequest;
use App\Models\Allergeen;
use App\Models\Leverancier;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use PDOException;

class AllergeenController extends Controller
{
    private Allergeen $allergeenModel;

    private Leverancier $leverancierModel;

    public function __construct(Allergeen $allergeenModel, Leverancier $leverancierModel)
    {
        $this->allergeenModel = $allergeenModel;
        $this->leverancierModel = $leverancierModel;
    }

    public function index(OverzichtAllergenenRequest $request): View
    {
        $allergeenId = $request->allergeenId();
        $allergenen = [];
        $producten = new LengthAwarePaginator([], 0, Allergeen::PER_PAGINA);
        $foutmelding = null;

        try {
            $allergenen = $this->allergeenModel->actieveAllergenen();
            $producten = $this->allergeenModel->productenMetAllergeen($allergeenId);
        } catch (PDOException $exception) {
            report($exception);
            $foutmelding = 'Het overzicht kan op dit moment niet worden geladen. Probeer het later opnieuw.';
        }

        return view('manager.allergenen.overzicht', [
            'title' => 'Overzicht Allergenen',
            'allergenen' => $allergenen,
            'producten' => $producten,
            'gekozenAllergeen' => $allergeenId,
            'foutmelding' => $foutmelding,
        ]);
    }

    public function leverancier(Product $product): View
    {
        abort_unless($product->IsActief, 404);
        $leverancier = null;
        $foutmelding = null;

        try {
            $leverancier = $this->leverancierModel->gegevensVanProduct($product->Id);
        } catch (PDOException $exception) {
            report($exception);
            $foutmelding = 'De gegevens van de leverancier kunnen op dit moment niet worden geladen. Probeer het later opnieuw.';
        }

        return view('manager.allergenen.leverancier', [
            'title' => 'Overzicht Leverancier gegevens',
            'leverancier' => $leverancier,
            'foutmelding' => $foutmelding,
        ]);
    }
}
