<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculoController;

/*
|--------------------------------------------------------------------------
| Rutas del módulo Vehículos
|--------------------------------------------------------------------------
| Si tu proyecto ya tiene un routes/web.php con otras rutas,
| NO reemplaces el archivo: solo copia el "use" de arriba y la
| línea Route::resource de abajo dentro de tu archivo existente.
*/

Route::get('/', function () {
    return redirect()->route('vehiculos.index');
});

// Registra automáticamente index, create, store, edit, update y destroy
Route::resource('vehiculos', VehiculoController::class);
