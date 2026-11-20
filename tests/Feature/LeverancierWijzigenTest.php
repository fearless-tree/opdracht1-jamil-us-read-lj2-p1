<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

test('opent na inloggen de Jamin Manager homepage', function () {
    $manager = User::factory()->create(['role' => 'manager']);

    $this->post(route('login'), ['email' => $manager->email, 'password' => 'password'])
        ->assertRedirect(route('manager.dashboard', absolute: false));

    $this->get(route('manager.dashboard'))->assertOk()->assertSee('Wijzigen Leveranciers');
});

test('weigert bezoekers en magazijnmedewerkers bij de managerfunctie', function () {
    $this->get(route('manager.leveranciers.index'))->assertRedirect(route('login'));
    $medewerker = User::factory()->create(['role' => 'magazijn_medewerker']);

    $this->actingAs($medewerker)->get(route('manager.leveranciers.index'))->assertForbidden();
});

test('toont vier leveranciers op de eerste pagina en twee op de tweede', function () {
    if (DB::getDriverName() === 'sqlite') {
        $this->markTestSkipped('De leveranciersprocedures gebruiken MySQL.');
    }
    $this->actingAs(User::factory()->create(['role' => 'manager']));

    $this->get(route('manager.leveranciers.index'))->assertOk()
        ->assertSeeInOrder(['Astra Sweets', 'Basset', 'De Bron', 'Haribo'])
        ->assertDontSee('Quality Street')->assertDontSee('Venco');
    $this->get(route('manager.leveranciers.index', ['page' => 2]))->assertOk()
        ->assertSeeInOrder(['Quality Street', 'Venco'])->assertDontSee('Astra Sweets');
});

test('slaat bij Astra Sweets het mobiele nummer en de straat op', function () {
    if (DB::getDriverName() === 'sqlite') {
        $this->markTestSkipped('De leveranciersprocedures gebruiken MySQL.');
    }
    $this->actingAs(User::factory()->create(['role' => 'manager']));
    $gegevens = [
        'Naam' => 'Astra Sweets', 'ContactPersoon' => 'Jasper del Monte',
        'LeverancierNummer' => 'L1029284315', 'Mobiel' => '06-39398825',
        'Straat' => 'Den Dolderlaan', 'Huisnummer' => '2', 'Postcode' => '1067RC', 'Stad' => 'Utrecht',
    ];

    $this->get(route('manager.leveranciers.edit', 2))->assertOk()->assertSee('Den Dolderpad');
    $this->followingRedirects()->patch(route('manager.leveranciers.update', 2), $gegevens)
        ->assertOk()->assertSee('De wijzigingen zijn doorgevoerd')
        ->assertSee(route('manager.leveranciers.show', [2, 'page' => 1]));

    $this->assertDatabaseHas('Leverancier', ['Id' => 2, 'Mobiel' => '06-39398825']);
    $this->assertDatabaseHas('Contact', ['Id' => 2, 'Straat' => 'Den Dolderlaan']);
    $this->get(route('manager.leveranciers.show', 2))->assertOk()->assertSee('Den Dolderlaan')->assertSee('06-39398825');
});

test('toont bij De Bron de storing en behoudt de bestaande gegevens', function () {
    if (DB::getDriverName() === 'sqlite') {
        $this->markTestSkipped('De leveranciersprocedures gebruiken MySQL.');
    }
    $this->actingAs(User::factory()->create(['role' => 'manager']));
    $gegevens = [
        'Naam' => 'De Bron', 'ContactPersoon' => 'Remco Veenstra',
        'LeverancierNummer' => 'L1023857736', 'Mobiel' => '06-39398825',
        'Straat' => 'Leon van Bonstraat', 'Huisnummer' => '213', 'Postcode' => '145XC', 'Stad' => 'Lunteren',
    ];

    $this->followingRedirects()->patch(route('manager.leveranciers.update', 5), $gegevens)
        ->assertOk()->assertSee('Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens.')
        ->assertSee(route('manager.leveranciers.show', [5, 'page' => 1]));

    $this->assertDatabaseHas('Leverancier', ['Id' => 5, 'Mobiel' => '06-34291234']);
    $this->assertDatabaseHas('Contact', ['Id' => 5, 'Straat' => 'Leon van Bonstraat']);
    $this->get(route('manager.leveranciers.show', 5))->assertOk()->assertSee('06-34291234');
});

test('houdt het wijzigformulier open bij ontbrekende invoer', function () {
    if (DB::getDriverName() === 'sqlite') {
        $this->markTestSkipped('De leveranciersprocedures gebruiken MySQL.');
    }
    $formulier = route('manager.leveranciers.edit', 2);

    $this->actingAs(User::factory()->create(['role' => 'manager']))
        ->from($formulier)->patch(route('manager.leveranciers.update', 2), ['Naam' => 'Astra Sweets'])
        ->assertRedirect($formulier)->assertSessionHasErrors(['Mobiel', 'Straat']);

    $this->assertDatabaseHas('Leverancier', ['Id' => 2, 'Mobiel' => '06-39398734']);
});
