<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
/* Controllers criados */
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
/* Models usados */   /* 
use App\Models\Gestor;
use App\Models\Operador; */

Route::get('/', function () {
    return view('welcome');
});
/* Minhas rotas */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home'); // aqui fica o layout do dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');
});

