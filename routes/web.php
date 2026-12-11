<?php

use App\Http\Controllers\AllergeenController;
use App\Http\Controllers\LeverancierController;
use App\Http\Controllers\LeverancierWijzigController;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/admin', function () {
    return view('roles.admin');
})->middleware(['auth', 'verified', 'role:admin'])->name('admin.dashboard');

Route::get('/klant', function () {
    return view('roles.klant');
})->middleware(['auth', 'verified', 'role:klant'])->name('klant.dashboard');

Route::middleware(['auth', 'verified', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::view('/', 'roles.manager')->name('dashboard');
    Route::resource('leveranciers', LeverancierWijzigController::class)
        ->only(['index', 'show', 'edit', 'update'])
        ->parameters(['leveranciers' => 'leverancier']);
    Route::get('/allergenen', [AllergeenController::class, 'index'])->name('allergenen.index');
    Route::get('/allergenen/{product}/leverancier', [AllergeenController::class, 'leverancier'])->name('allergenen.leverancier');
});

Route::middleware(['auth', 'verified', 'role:magazijn_medewerker'])->prefix('magazijn')->name('magazijn.')->group(function () {
    Route::get('/', [MagazijnController::class, 'overzicht'])->name('overzicht');
    Route::get('/leveranciers', [LeverancierController::class, 'overzicht'])->name('leveranciers.overzicht');
    Route::get('/leveranciers/{leverancier}/producten', [LeverancierController::class, 'producten'])->name('leveranciers.producten');
    Route::get('/leveranciers/{leverancier}/producten/{product}/levering', [LeverancierController::class, 'levering'])->name('leveranciers.levering');
    Route::post('/leveranciers/{leverancier}/producten/{product}/levering', [LeverancierController::class, 'opslaanLevering'])->name('leveranciers.levering.opslaan');
    Route::get('/{product}/levering-info', [MagazijnController::class, 'leveringInfo'])->name('levering-info');
    Route::get('/{product}/allergenen-info', [MagazijnController::class, 'allergenenInfo'])->name('allergenen-info');
});

require __DIR__.'/auth.php';
