<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';

// App management routes (no /admin prefix)
Route::middleware(['auth'])->name('admin.')->group(function () {
    Route::resource('apps', \App\Http\Controllers\Admin\AppController::class);
    Route::post('apps/{app}/versions', [\App\Http\Controllers\Admin\AppController::class, 'addVersion'])->name('apps.versions.store');
    Route::post('apps/{app}/specifications', [\App\Http\Controllers\Admin\AppController::class, 'addSpecification'])->name('apps.specifications.store');
    Route::delete('apps/{app}/specifications/{specification}', [\App\Http\Controllers\Admin\AppController::class, 'removeSpecification'])->name('apps.specifications.destroy');
});
