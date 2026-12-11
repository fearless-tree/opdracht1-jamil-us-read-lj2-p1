<?php

namespace Tests\Unit\jamin;

use App\Http\Controllers\AllergeenController;
use App\Http\Requests\OverzichtAllergenenRequest;
use App\Models\Allergeen;
use App\Models\Leverancier;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Mockery;
use Tests\TestCase;

class AllergeenControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_index_returns_correct_view_with_producten_met_lactose()
    {
        // Arrange: nep request waarin het allergeen Lactose (Id 4) is gekozen
        $requestMock = Mockery::mock(OverzichtAllergenenRequest::class);
        $requestMock->shouldReceive('allergeenId')
            ->once()
            ->andReturn(4);

        // Arrange: nep data alsof het uit de DB kwam
        $fakeAllergenen = [
            (object) ['Id' => 4, 'Naam' => 'Lactose'],
            (object) ['Id' => 5, 'Naam' => 'Soja'],
        ];
        $fakeProducten = new LengthAwarePaginator([
            (object) ['ProductId' => 3, 'ProductNaam' => 'Honingdrop', 'AllergeenNaam' => 'Lactose', 'Omschrijving' => 'Dit product bevat lactose', 'AantalAanwezig' => 1],
            (object) ['ProductId' => 12, 'ProductNaam' => 'Kruis Drop', 'AllergeenNaam' => 'Lactose', 'Omschrijving' => 'Dit product bevat lactose', 'AantalAanwezig' => 467],
        ], 2, 4, 1);

        // Arrange: mock van het Allergeen model
        $allergeenModelMock = Mockery::mock(Allergeen::class);
        $allergeenModelMock->shouldReceive('actieveAllergenen')
            ->once()
            ->andReturn($fakeAllergenen);
        $allergeenModelMock->shouldReceive('productenMetAllergeen')
            ->once()
            ->with(4)
            ->andReturn($fakeProducten);

        // Controller met mocks injected
        $controller = new AllergeenController($allergeenModelMock, Mockery::mock(Leverancier::class));

        // Act
        $response = $controller->index($requestMock);

        // Assert: view naam
        $this->assertEquals('manager.allergenen.overzicht', $response->getName());

        // Assert: view data
        $data = $response->getData();
        $this->assertEquals('Overzicht Allergenen', $data['title']);
        $this->assertEquals($fakeAllergenen, $data['allergenen']);
        $this->assertEquals($fakeProducten, $data['producten']);
        $this->assertEquals(4, $data['gekozenAllergeen']);
        $this->assertNull($data['foutmelding']);
    }

    public function test_leverancier_returns_correct_view_zonder_adresgegevens()
    {
        // Arrange: het product Drop ninja's (Id 14)
        $product = new Product;
        $product->setRawAttributes(['Id' => 14, 'Naam' => 'Drop ninja\'s', 'IsActief' => 1]);

        // Arrange: nep data van Hom Ken Food, zonder adresgegevens
        $fakeLeverancier = (object) [
            'Naam' => 'Hom Ken Food',
            'ContactPersoon' => 'Hom Ken',
            'Mobiel' => '06-23458477',
            'Stad' => null,
            'Straat' => null,
            'Huisnummer' => null,
        ];

        // Arrange: mock van het Leverancier model
        $leverancierModelMock = Mockery::mock(Leverancier::class);
        $leverancierModelMock->shouldReceive('gegevensVanProduct')
            ->once()
            ->with(14)
            ->andReturn($fakeLeverancier);

        // Controller met mocks injected
        $controller = new AllergeenController(Mockery::mock(Allergeen::class), $leverancierModelMock);

        // Act
        $response = $controller->leverancier($product);

        // Assert: view naam
        $this->assertEquals('manager.allergenen.leverancier', $response->getName());

        // Assert: view data
        $data = $response->getData();
        $this->assertEquals('Overzicht Leverancier gegevens', $data['title']);
        $this->assertEquals($fakeLeverancier, $data['leverancier']);
        $this->assertNull($data['leverancier']->Stad);
        $this->assertNull($data['foutmelding']);
    }
}
