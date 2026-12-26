<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/lang/{locale}', [PortfolioController::class, 'switchLocale'])
    ->whereIn('locale', ['id', 'en'])
    ->name('portfolio.locale');
Route::post('/contact', [PortfolioController::class, 'sendContact'])->name('portfolio.contact');
