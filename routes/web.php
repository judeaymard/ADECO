<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Routes principales
Route::get('/', [HomeController::class, 'index'])->name('home');

// Pages institutionnelles et programmation
Route::get('/formations', [PageController::class, 'formations'])->name('formations');
Route::get('/programme', [PageController::class, 'programme'])->name('programme');
Route::get('/speakers', [PageController::class, 'speakers'])->name('speakers');
Route::get('/reservations', [PageController::class, 'reservations'])->name('reservations');
Route::get('/identifiant-perdu', [PageController::class, 'identifiantPerdu'])->name('identifiant.perdu');
Route::post('/identifiant-perdu', [RegistrationController::class, 'recover'])->name('identifiant.recover');
Route::get('/confidentialite', [PageController::class, 'confidentialite'])->name('confidentialite');

// Tunnel d'inscription (Stepper multi-étapes)
Route::get('/inscription', [RegistrationController::class, 'create'])->name('inscription');
Route::post('/inscription', [RegistrationController::class, 'store'])->name('inscription.store');

// Aliases préfixés /fr pour compatibilité 1:1 avec le site officiel https://simaonline.net/fr
Route::prefix('fr')->group(function () {
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/formations', [PageController::class, 'formations']);
    Route::get('/programme', [PageController::class, 'programme']);
    Route::get('/speakers', [PageController::class, 'speakers']);
    Route::get('/reservations', [PageController::class, 'reservations']);
    Route::get('/identifiant-perdu', [PageController::class, 'identifiantPerdu']);
    Route::post('/identifiant-perdu', [RegistrationController::class, 'recover']);
    Route::get('/confidentialite', [PageController::class, 'confidentialite']);
    Route::get('/inscription', [RegistrationController::class, 'create']);
    Route::post('/inscription', [RegistrationController::class, 'store']);
});
