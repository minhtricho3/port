<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');

Route::put('/profile', [PortfolioController::class, 'updateProfile'])->name('portfolio.profile.update');

Route::post('/projects', [PortfolioController::class, 'storeProject'])->name('portfolio.projects.store');
Route::delete('/projects/{project}', [PortfolioController::class, 'destroyProject'])->name('portfolio.projects.destroy');
