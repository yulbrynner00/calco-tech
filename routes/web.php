<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Routes publiques (Visibles par tout le monde)
|--------------------------------------------------------------------------
*/

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Page des services
Route::get('/services', [ServiceController::class, 'index'])->name('services');
// Détail du service Développement Web
Route::get('/services/web-development', [ServiceController::class, 'webDevelopment'])->name('services.webdev');
// Détail du service Applications Mobiles
Route::get('/services/mobile-app', [ServiceController::class, 'mobileApp'])->name('services.mobile');

// Page portfolio
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio');

// Page À propos
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Page Contact + formulaire
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'sendMessage'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Routes Authentification Admin
|--------------------------------------------------------------------------
*/

Route::prefix('calco-secret-admin-2024')->name('admin.')->group(function () {
    // Page de connexion admin
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Routes protégées par authentification (Espace Administration)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:admin'])->prefix('calco-secret-admin-2024')->name('admin.')->group(function () {
    // Dashboard admin
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gestion des services
    Route::get('/services', [AdminController::class, 'services'])->name('services');
    Route::get('/services/create', [AdminController::class, 'createService'])->name('services.create');
    Route::post('/services', [AdminController::class, 'storeService'])->name('services.store');
    Route::get('/services/{id}/edit', [AdminController::class, 'editService'])->name('services.edit');
    Route::put('/services/{id}', [AdminController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{id}', [AdminController::class, 'destroyService'])->name('services.destroy');

    // Gestion du portfolio
    Route::get('/portfolio', [AdminController::class, 'portfolio'])->name('portfolio');
    Route::get('/portfolio/create', [AdminController::class, 'createProject'])->name('portfolio.create');
    Route::post('/portfolio', [AdminController::class, 'storeProject'])->name('portfolio.store');
    Route::get('/portfolio/{id}/edit', [AdminController::class, 'editProject'])->name('portfolio.edit');
    Route::put('/portfolio/{id}', [AdminController::class, 'updateProject'])->name('portfolio.update');
    Route::delete('/portfolio/{id}', [AdminController::class, 'destroyProject'])->name('portfolio.destroy');

    // Gestion des membres de l'équipe
    Route::get('/team', [AdminController::class, 'team'])->name('team');
    Route::get('/team/create', [AdminController::class, 'createTeamMember'])->name('team.create');
    Route::post('/team', [AdminController::class, 'storeTeamMember'])->name('team.store');
    Route::get('/team/{id}/edit', [AdminController::class, 'editTeamMember'])->name('team.edit');
    Route::put('/team/{id}', [AdminController::class, 'updateTeamMember'])->name('team.update');
    Route::delete('/team/{id}', [AdminController::class, 'destroyTeamMember'])->name('team.destroy');

    // Gestion des messages reçus
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
    Route::delete('/messages/{id}', [AdminController::class, 'destroyMessage'])->name('messages.destroy');
});
