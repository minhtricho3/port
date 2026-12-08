<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');

Route::post('/profile/avatar', [PortfolioController::class, 'updateAvatar'])->name('portfolio.avatar.update');
Route::delete('/profile/avatar', [PortfolioController::class, 'removeAvatar'])->name('portfolio.avatar.remove');
Route::put('/profile', [PortfolioController::class, 'updateProfile'])->name('portfolio.profile.update');

Route::post('/photos', [PortfolioController::class, 'storePhoto'])->name('portfolio.photos.store');
Route::post('/photos/{photo}/set-avatar', [PortfolioController::class, 'setPhotoAsAvatar'])->name('portfolio.photos.set-avatar');
Route::delete('/photos/{photo}', [PortfolioController::class, 'destroyPhoto'])->name('portfolio.photos.destroy');

Route::post('/projects', [PortfolioController::class, 'storeProject'])->name('portfolio.projects.store');
Route::delete('/projects/{project}', [PortfolioController::class, 'destroyProject'])->name('portfolio.projects.destroy');

Route::post('/messages', [PortfolioController::class, 'storeMessage'])->name('portfolio.messages.store');
Route::delete('/messages/{message}', [PortfolioController::class, 'destroyMessage'])->name('portfolio.messages.destroy');
