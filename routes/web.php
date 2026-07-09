<?php
use App\Http\Controllers\PesajeController;
use App\Http\Controllers\InstitucionController;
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

// Rutas Públicas
Route::get('/torneo/bracket/{categoria_id}', TournamentBracket::class)->name('public.bracket');

// Grupo protegido: Solo usuarios Logueados
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Vista común para todos al iniciar sesión
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // -------------------------------------------------------------
    // 1. ZONA DE ADMINISTRADORES Y ORGANIZADORES
    // Pueden crear torneos, configurar categorías y aprobar pagos
    // -------------------------------------------------------------
    Route::middleware(['role:admin|organizador'])->group(function () {
        // Catálogo global
        Route::resource('instituciones', InstitucionController::class);

        // Gestión de Torneos
        Route::resource('torneos', TorneoController::class);
        Route::post('torneos/{torneo}/abrir', [TorneoController::class, 'abrirInscripciones']);
        Route::post('torneos/{torneo}/cerrar', [TorneoController::class, 'cerrarInscripciones']);
        Route::post('torneos/{torneo}/generar-brackets', [TorneoController::class, 'generarBrackets']);
        
        // Importación de competidores (Excel)
        Route::get('torneos/{torneo}/importar-excel', [CompetidorController::class, 'importarForm'])->name('torneos.competidores.importar.form');
        Route::post('torneos/{torneo}/importar-excel', [CompetidorController::class, 'importar'])->name('torneos.competidores.importar');

        // Configuración de infraestructura y categorías
        Route::resource('torneos.categorias', CategoriaController::class)->shallow();
        Route::resource('torneos.tatamis', TatamiController::class)->shallow();
        Route::post('torneos/{torneo}/categorias/{categoria}/bracket/generar', [BracketController::class, 'generar'])->name('brackets.generar');;

        // Pagos
        Route::post('pagos/{pago}/verificar', [PagoController::class, 'verificar'])->name('pagos.verificar');
    });

    // -------------------------------------------------------------
    // 2. ZONA DE ÁRBITROS Y MESA DE CONTROL (Y Admins)
    // Enfocados en el flujo del evento: Báscula y Combates
    // -------------------------------------------------------------
    Route::middleware(['role:admin|organizador|arbitro'])->group(function () {
        // Báscula / Check-in
        Route::post('torneos/{torneo}/checkin', [CompetidorController::class, 'checkin']);
        
        // Control de Tatami y Combates
        Route::get('tatamis/{tatami}/activo', [TatamiController::class, 'combateActivo']);
        Route::resource('combates', CombateController::class)->only(['show']);
        Route::post('combates/{combate}/iniciar', [CombateController::class, 'iniciar']);
        Route::post('combates/{combate}/cerrar', [CombateController::class, 'cerrar']);
        Route::post('combates/{combate}/activar', [CombateController::class, 'activar']);
        
        // Ver brackets internamente
        Route::get('torneos/{torneo}/categorias/{categoria}/bracket', [BracketController::class, 'show'])->name('torneos.brackets');
        // Ejemplo: Ruta que recibe el ID del torneo
        Route::get('/torneo/{torneoId}/check-in', function ($torneoId) {
            return view('torneos.checkin', ['torneoId' => $torneoId]);
        })->name('check-in.index');
        Route::post('/pesaje/competidor/{competidor}', [PesajeController::class, 'confirmar'])->name('pesaje.confirmar');
        Route::get('/competidores/{competidor}/imprimir', [CompetidorController::class, 'imprimirCredencial'])->name('competidores.imprimir');
    });

    // -------------------------------------------------------------
    // 3. ZONA DE COACHES (Y Admins)
    // Enfocados en registrar a su equipo y pagar
    // -------------------------------------------------------------
    Route::middleware(['role:admin|coach'])->group(function () {
        Route::resource('torneos.competidores', CompetidorController::class)->shallow();
        
        // Cambiamos el resource plano por rutas que sí le hereden el {torneo} al index
        Route::get('torneos/{torneo}/pagos', [PagoController::class, 'index'])->name('pagos.index');
        Route::post('torneos/{torneo}/pagos', [PagoController::class, 'store'])->name('pagos.store');
        Route::get('pagos/{pago}', [PagoController::class, 'show'])->name('pagos.show');
    });

    // -------------------------------------------------------------
    // ZONA COMÚN (Settings de Perfil para cualquier usuario)
    // -------------------------------------------------------------
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
