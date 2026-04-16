<?php

use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SeriesController;
use App\Http\Controllers\TopUpController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::controller(SeriesController::class)->group(function () {
    Route::get('/series/{series:slug}/show', 'show')->name('series.show');
    Route::get('/series/{slug}/play/{episodeId}', 'play')->name('series.play')->middleware(['auth']);
    Route::post('/series/{slug}/unlock/{episodeId}', 'unLockEpisode')->name('series.unlock')->middleware(['auth']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/pr', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/logout', [LogoutController::class, '__invoke'])->name('logout');
    Route::controller(TopUpController::class)->group(function () {
        Route::get('/topup', 'index')->name('topup.index');
        Route::post('/topup', 'store')->name('topup.store');
    });
});

require __DIR__.'/auth.php';
