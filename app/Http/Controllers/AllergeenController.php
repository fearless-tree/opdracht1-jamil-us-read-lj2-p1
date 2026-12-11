<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AllergeenController extends Controller
{
    private Allergeen $allergeenModel;

    public function __construct(Allergeen $allergeenModel)
    {
        $this->allergeenModel = $allergeenModel;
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
}
