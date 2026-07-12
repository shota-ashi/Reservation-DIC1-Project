<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Assets en mode dégradé
|--------------------------------------------------------------------------
| Quand le serveur de dev tourne avec public/index.php comme routeur
| (contournement de l'antivirus qui supprime les fichiers routeurs),
| TOUTES les requêtes passent par Laravel, y compris le CSS/JS.
| Ces routes ne sont jamais atteintes en mode normal (fichiers statiques
| servis avant Laravel par Apache / artisan serve).
*/
Route::get('/css/style.css', function () {
    return response(file_get_contents(public_path('css/style.css')))
        ->header('Content-Type', 'text/css');
});
Route::get('/js/app.js', function () {
    return response(file_get_contents(public_path('js/app.js')))
        ->header('Content-Type', 'application/javascript');
});

/*
|--------------------------------------------------------------------------
| Pages publiques
|--------------------------------------------------------------------------
*/
Route::get('/', [RoomController::class, 'home'])->name('home');
Route::get('/reservation', [RoomController::class, 'search'])->name('rooms.search');
Route::get('/chambres/{room}', [RoomController::class, 'show'])->name('rooms.show');
Route::view('/contact', 'contact')->name('contact');

// Bascule de langue FR / EN (mémorisée en session)
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['fr', 'en'], true)) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Authentification (sessions Laravel, Nom + Prénom séparés)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.post');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Réservations (client connecté)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/mes-reservations', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/reservations', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/reservations/{booking}/annuler', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

/*
|--------------------------------------------------------------------------
| API d'administration (JSON)
|--------------------------------------------------------------------------
*/
Route::prefix('api/admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/bookings', [AdminController::class, 'bookings']);
    Route::post('/rooms', [AdminController::class, 'storeRoom']);
    Route::put('/rooms/{room}', [AdminController::class, 'updateRoom']);
    Route::delete('/rooms/{room}', [AdminController::class, 'destroyRoom']);
    Route::get('/seasons', [AdminController::class, 'seasons']);
    Route::post('/seasons', [AdminController::class, 'storeSeason']);
    Route::delete('/seasons/{season}', [AdminController::class, 'destroySeason']);
});
