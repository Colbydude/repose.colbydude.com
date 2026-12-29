<?php

use App\Http\Controllers\ArchipelagoGameArtworkController;
use App\Http\Controllers\ArchipelagoGameAssociationController;
use App\Http\Controllers\ArchipelagoGameController;
use App\Http\Controllers\ArchipelagoProfileController;
use App\Http\Controllers\ArchipelagoSessionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SecretSantaController;
use App\Http\Middleware\EnsureDiscordAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('login', [LoginController::class, 'redirectToProvider'])->name('login');
Route::get('login/callback', [LoginController::class, 'handleProviderCallback'])->name('login-callback');

Route::middleware('auth')->group(function () {
    Route::middleware(EnsureDiscordAdmin::class)->group(function () {
        Route::get('archipelago/games/associate', [ArchipelagoGameAssociationController::class, 'index'])->name('archipelago.games.associate');
        Route::get('archipelago/games/steamgrid-search', [ArchipelagoGameAssociationController::class, 'search'])->name('archipelago.games.steamgrid-search');
        Route::post('archipelago/games/{game}/associate', [ArchipelagoGameAssociationController::class, 'associate'])->name('archipelago.games.associate.update');
        Route::get('archipelago/games/{game}/artwork', [ArchipelagoGameArtworkController::class, 'edit'])->name('archipelago.games.artwork.edit');
        Route::post('archipelago/games/{game}/artwork', [ArchipelagoGameArtworkController::class, 'update'])->name('archipelago.games.artwork.update');
        Route::get('archipelago/games/{game}/artwork/results', [ArchipelagoGameArtworkController::class, 'results'])->name('archipelago.games.artwork.results');
    });

    Route::get('archipelago/games', [ArchipelagoGameController::class, 'index'])->name('archipelago.games.index');
    Route::get('archipelago/games/{game}', [ArchipelagoGameController::class, 'show'])->name('archipelago.games.show');
    Route::get('archipelago/players/{player}', [ArchipelagoProfileController::class, 'show'])->name('archipelago.players.show');
    Route::get('archipelago/players/{player}/games', [ArchipelagoGameController::class, 'playerIndex'])->name('archipelago.players.games.index');
    Route::get('archipelago/profile', [ArchipelagoProfileController::class, 'mine'])->name('archipelago.profile');
    Route::get('archipelago/sessions/{session}', [ArchipelagoSessionController::class, 'show'])->name('archipelago.sessions.show');

    Route::get('secret-santa', [SecretSantaController::class, 'index'])->name('secret-santa.index');
    Route::get('secret-santa/opt-in', [SecretSantaController::class, 'getOptIn'])->name('secret-santa.opt-in.get');
    Route::post('secret-santa/opt-in', [SecretSantaController::class, 'postOptIn'])->name('secret-santa.opt-in.post');

    Route::inertia('settings/appearance', 'settings/Appearance')->name('appearance.edit');
    Route::redirect('settings', '/settings/appearance');
});
