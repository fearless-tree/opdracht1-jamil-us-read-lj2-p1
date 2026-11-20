<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MagazijnController extends Controller
{
    public function overzicht(): View
    {
        $producten = Product::magazijnOverzicht();

        return view('magazijn.overzicht', compact('producten'));
    }

    public function leveringInfo(Product $product): View
    {
        abort_unless($product->IsActief, 404);
        $product->laadVoorraad();
        $leveringen = $product->actieveLeveringen();
        $leverancier = $product->eersteLevering();
        $volgendeLevering = (int) $product->voorraad?->AantalAanwezig === 0
            ? $product->laatsteLevering()?->DatumEerstvolgendeLevering
            : null;

        return view('magazijn.levering-info', compact('product', 'leveringen', 'leverancier', 'volgendeLevering'));
    }

    public function allergenenInfo(Product $product): View
    {
        abort_unless($product->IsActief, 404);
        $allergenen = $product->actieveAllergenen();

        return view('magazijn.allergenen-info', compact('product', 'allergenen'));
    }

    public function create(): View
    {
        return view('magazijn.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        Product::aanmakenMetVoorraad($validated);

        return redirect()->route('magazijn.overzicht')->with('status', 'Product aangemaakt.');
    }

    public function edit(Product $product): View
    {
        $product->laadVoorraad();

        return view('magazijn.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);

        $product->bijwerkenMetVoorraad($validated);

        return redirect()->route('magazijn.overzicht')->with('status', 'Product bijgewerkt.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->deactiverenMetVoorraad();

        return redirect()->route('magazijn.overzicht')->with('status', 'Product verwijderd.');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'Naam' => ['required', 'string', 'max:50'],
            'Barcode' => [
                'required', 'digits:13',
                Rule::unique('Product', 'Barcode')->ignore($product?->Id, 'Id'),
            ],
            'VerpakkingsEenheidinKilogram' => ['required', 'numeric', 'gt:0'],
            'AantalAanwezig' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
