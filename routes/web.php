<?php

use Illuminate\Support\Facades\Route;

// Importation des contrôleurs
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TontineController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\CotisationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Ici on définis toutes les routes dus projet TontineBii
|
*/

// Page d’accueil
Route::get('/home', function () {
    return view('welcome');
})->name('home');


Route::get('/', function () {
    return redirect()->route('login');
});

// Authentification
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); //gestion des vues !!!!!!!!!!!!

/* // Profil utilisateur
Route::get('/profile', [UserController::class, 'show'])->name('profile.show');

// Paramètres utilisateur
Route::get('/settings', [UserController::class, 'settings'])->name('settings');

*/

// Gestion des utilisateurs (CRUD simple)
Route::resource('users', UserController::class);


// Profil et paramètres (pour tout utilisateur connecté)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])->name('profile.show');
    Route::get('/settings', [UserController::class, 'settings'])->name('settings');
});
// Déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    Route::get('/dashboard/gerant', [DashboardController::class, 'gerant'])->name('dashboard.gerant');
    Route::get('/dashboard/membre', [DashboardController::class, 'membre'])->name('dashboard.membre');
});



// Tontines
Route::resource('tontines', TontineController::class);
Route::post('/tontines/{id}/add-participant', [TontineController::class, 'addParticipant'])->name('tontines.addParticipant');
//retirer membre dans un tontines

Route::delete(
    '/tontines/{tontine_id}/remove-participant/{user_id}',
    [TontineController::class, 'removeParticipant']
)->name('tontines.removeParticipant');

// Tours
Route::resource('tours', TourController::class)->only(['index', 'store', 'update']);
Route::get('/tontines/{id}/generate-tours', [TourController::class, 'generateTours'])->name('tontines.generateTours');

// Prochains tours (Admin, Gérant, Membre)
Route::get('/tours/next', [TourController::class, 'nextTours'])->name('tours.next');

// Cotisations
Route::resource('cotisations', CotisationController::class);

Route::get('/tours/{tour}/cotisations', [CotisationController::class, 'showByTour'])
    ->name('cotisations.tour');
Route::get('/mes-cotisations', [CotisationController::class, 'mesCotisations'])
    ->name('cotisations.mes');
