<?php

use App\Http\Controllers\BracketController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CombateController;
use App\Http\Controllers\CompetidorController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\TatamiController;
use App\Http\Controllers\TorneoController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Livewire\TournamentBracket;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/torneo/bracket/{categoria_id}', TournamentBracket::class)->name('public.bracket');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::resource('torneos', TorneoController::class);
    Route::post('torneos/{torneo}/abrir', [TorneoController::class, 'abrirInscripciones']);
    Route::post('torneos/{torneo}/cerrar', [TorneoController::class, 'cerrarInscripciones']);
    Route::post('torneos/{torneo}/generar-brackets', [TorneoController::class, 'generarBrackets']);
    Route::get('torneos/{torneo}/importar-excel', [CompetidorController::class, 'importarForm'])->name('torneos.competidores.importar.form');
    Route::post('torneos/{torneo}/importar-excel', [CompetidorController::class, 'importar']);
    Route::post('torneos/{torneo}/checkin', [CompetidorController::class, 'checkin']);
    Route::resource('torneos.competidores', CompetidorController::class)->shallow();
    Route::resource('torneos.categorias', CategoriaController::class)->shallow();
    Route::resource('torneos.tatamis', TatamiController::class)->shallow();
    Route::get('tatamis/{tatami}/activo', [TatamiController::class, 'combateActivo']);
    Route::get('torneos/{torneo}/categorias/{categoria}/bracket', [BracketController::class, 'show'])->name('torneos.categorias.bracket');
    Route::post('torneos/{torneo}/categorias/{categoria}/bracket/generar', [BracketController::class, 'generar']);
    Route::resource('pagos', PagoController::class)->only(['index', 'store', 'show']);
    Route::post('pagos/{pago}/verificar', [PagoController::class, 'verificar']);
    Route::resource('combates', CombateController::class)->only(['show']);
    Route::post('combates/{combate}/iniciar', [CombateController::class, 'iniciar']);
    Route::post('combates/{combate}/cerrar', [CombateController::class, 'cerrar']);
    Route::post('combates/{combate}/activar', [CombateController::class, 'activar']);

    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
