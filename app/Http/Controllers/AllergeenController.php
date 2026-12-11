<?php

namespace App\Http\Controllers;

use App\Models\Allergeen;
use Illuminate\View\View;

class AllergeenController extends Controller
{
    private Allergeen $allergeenModel;

    public function __construct(Allergeen $allergeenModel)
    {
        $this->allergeenModel = $allergeenModel;
    }

    public function index(): View
    {
        return view('manager.allergenen.overzicht', [
            'title' => 'Overzicht Allergenen',
            'producten' => $this->allergeenModel->productenMetAllergeen(null),
        ]);
    }
}
