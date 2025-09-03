<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\EnderecoController;

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

Route::get('/', function () {
    return view('index');
})->name('home');

Route::prefix('login')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/', [LoginController::class, 'login'])->name('login.post');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/password/forgot', [LoginController::class, 'passwordForgot'])->name('password.request');
});

Route::prefix('client')->group(function () {
    Route::get('/', [ClientController::class, 'index'])->name('client.index');
    // Route::get('/create', [ClientController::class, 'create'])->name('client.create');
    Route::get('/{id}', [ClientController::class, 'show'])->name('client.show');
    Route::post('/', [ClientController::class, 'store'])->name('client.store');
    Route::put('/{id}', [ClientController::class, 'update'])->name('client.update');
    // Route::delete('/{id}', [ClientController::class, 'destroy'])->name('client.destroy');
});

Route::prefix('endereco')->group(function () {
    Route::get('/', [EnderecoController::class, 'index'])->name('endereco.index');
    Route::get('/{id}', [EnderecoController::class, 'show'])->name('endereco.show');
    Route::post('/', [EnderecoController::class, 'store'])->name('endereco.store');
    Route::put('/{id}', [EnderecoController::class, 'update'])->name('endereco.update');
    Route::delete('/{id}', [EnderecoController::class, 'destroy'])->name('endereco.destroy');
});