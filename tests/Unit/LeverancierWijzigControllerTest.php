<?php

use App\Http\Controllers\LeverancierWijzigController;
use App\Http\Requests\WijzigLeverancierRequest;
use App\Models\Leverancier;
use Tests\TestCase;

uses(TestCase::class);

test('stuurt na een geslaagde wijziging de successtatus mee', function () {
    $gegevens = ['Mobiel' => '06-39398825'];
    $request = Mockery::mock(WijzigLeverancierRequest::class);
    $request->shouldReceive('validated')->once()->andReturn($gegevens);
    $request->shouldReceive('integer')->with('page', 1)->andReturn(1);
    $leverancier = Mockery::mock(Leverancier::class)->makePartial();
    $leverancier->setRawAttributes(['Id' => 2, 'IsActief' => 1]);
    $leverancier->shouldReceive('wijzigen')->once()->with($gegevens)->andReturnTrue();

    $response = (new LeverancierWijzigController)->update($request, $leverancier);

    expect($response->getTargetUrl())->toBe(route('manager.leveranciers.edit', [2, 'page' => 1]));
    expect(session('wijziging_opgeslagen'))->toBeTrue();
});

test('stuurt na een geweigerde wijziging de foutstatus mee', function () {
    $gegevens = ['Mobiel' => '06-39398825'];
    $request = Mockery::mock(WijzigLeverancierRequest::class);
    $request->shouldReceive('validated')->once()->andReturn($gegevens);
    $request->shouldReceive('integer')->with('page', 1)->andReturn(2);
    $leverancier = Mockery::mock(Leverancier::class)->makePartial();
    $leverancier->setRawAttributes(['Id' => 5, 'IsActief' => 1]);
    $leverancier->shouldReceive('wijzigen')->once()->with($gegevens)->andReturnFalse();

    $response = (new LeverancierWijzigController)->update($request, $leverancier);

    expect($response->getTargetUrl())->toBe(route('manager.leveranciers.edit', [5, 'page' => 2]));
    expect(session('wijziging_opgeslagen'))->toBeFalse();
});
