<?php

use App\Http\Controllers\FundraisingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('fundraisings.index');
});

Route::resource('fundraisings', FundraisingController::class);

// Ruta adicional para donaciones
Route::post('/fundraisings/{id}/donation', [FundraisingController::class, 'addDonation'])
    ->name('fundraisings.addDonation');