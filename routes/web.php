<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PlatformController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [GameController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
    // Create
    Route::post('/games', [GameController::class, 'store'])->name('games.store');
    // Update (PUT/PATCH method for Resource Controllers)
    Route::put('/games/{game}', [GameController::class, 'update'])->name('games.update');
    // Delete
    Route::delete('/games/{game}', [GameController::class, 'destroy'])->name('games.destroy');



Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/platforms', [PlatformController::class, 'index'])->name('platforms.index');
    // List & Add Form (index, store)
    Route::resource('platforms', PlatformController::class)->except(['show', 'create', 'edit']);
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
