<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AeEventController;
use App\Http\Controllers\AeCategoryController;
use App\Http\Controllers\AeRegistrationController;
use App\Http\Controllers\AeDashboardController;
use App\Http\Controllers\Auth\AeAuthController;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/
Route::get('/', [AeEventController::class, 'index'])->name('Ae.events.index');
Route::get('/events/{event}', [AeEventController::class, 'show'])->name('Ae.events.show');

/*
|--------------------------------------------------------------------------
| Authentification (guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AeAuthController::class, 'showLogin'])->name('Ae.login');
    Route::post('/login', [AeAuthController::class, 'login'])->name('Ae.login.post');

    Route::get('/register', [AeAuthController::class, 'showRegister'])->name('Ae.register');
    Route::post('/register', [AeAuthController::class, 'register'])->name('Ae.register.post');
});

/*
|--------------------------------------------------------------------------
| Déconnexion
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AeAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('Ae.logout');

/*
|--------------------------------------------------------------------------
| Utilisateur authentifié
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/registrations', [AeRegistrationController::class, 'store'])
        ->name('Ae.registrations.store');

    Route::delete('/registrations/{event}', [AeRegistrationController::class, 'destroy'])
        ->name('Ae.registrations.destroy');

    Route::get('/my-registrations', [AeRegistrationController::class, 'myRegistrations'])
        ->name('Ae.user.registrations');
});

/*
|--------------------------------------------------------------------------
| Administration
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'Ae.admin'])
    ->prefix('admin')
    ->name('Ae.admin.')
    ->group(function () {

        Route::get('/dashboard', [AeDashboardController::class, 'index'])->name('dashboard');
        Route::get('/registrations', [AeDashboardController::class, 'allRegistrations'])->name('registrations');

        Route::get('/events', [AeEventController::class, 'adminIndex'])->name('events.index');
        Route::get('/events/create', [AeEventController::class, 'create'])->name('events.create');
        Route::post('/events', [AeEventController::class, 'store'])->name('events.store');
        Route::get('/events/{event}/edit', [AeEventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [AeEventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [AeEventController::class, 'destroy'])->name('events.destroy');

        Route::resource('categories', AeCategoryController::class)->except(['show']);
    });

/*
|--------------------------------------------------------------------------
| Enboyer un message
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\AeContactController;

// Route pour afficher le formulaire (si besoin d'une page séparée, sinon le layout suffit)
// Route pour envoyer le message
Route::post('/contact-send', [AeContactController::class, 'send'])->name('contact.send');