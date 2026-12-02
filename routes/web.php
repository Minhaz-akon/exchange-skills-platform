<?php

use App\Http\Controllers\ExchangeRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\SkillVideoController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Skill Management Routes
    Route::resource('skills', SkillController::class);

    // Skill Video Routes
    Route::get('/skills/{skill}/videos', [SkillVideoController::class, 'index'])
        ->name('skills.videos.index');

    Route::get('/skills/{skill}/videos/create', [SkillVideoController::class, 'create'])
        ->name('skills.videos.create');

    Route::post('/skills/{skill}/videos', [SkillVideoController::class, 'store'])
        ->name('skills.videos.store');

    Route::delete('/skills/{skill}/videos/{video}', [SkillVideoController::class, 'destroy'])
        ->name('skills.videos.destroy');

    // Category Management Routes
    Route::resource('categories', CategoryController::class);

    // Exchange Request Routes
    Route::post('/skills/{skill}/exchange-requests', [ExchangeRequestController::class, 'store'])
        ->name('exchange-requests.store');

    Route::get('/my-requests/sent', [ExchangeRequestController::class, 'sent'])
        ->name('exchange-requests.sent');

    Route::get('/my-requests/received', [ExchangeRequestController::class, 'received'])
        ->name('exchange-requests.received');

    Route::patch('/exchange-requests/{exchangeRequest}/accept', [ExchangeRequestController::class, 'accept'])
        ->name('exchange-requests.accept');

    Route::patch('/exchange-requests/{exchangeRequest}/reject', [ExchangeRequestController::class, 'reject'])
        ->name('exchange-requests.reject');

    Route::patch('/exchange-requests/{exchangeRequest}/complete', [ExchangeRequestController::class, 'complete'])
        ->name('exchange-requests.complete');

});

require __DIR__.'/auth.php';
