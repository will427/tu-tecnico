<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('auth.login');
});

Route::prefix('auth')->name('auth.')->group(function(){

    Route::get('/login', [UserController::class,'index'])->name('login');
    Route::get('/register', [UserController::class, 'register'])->name('register');
    Route::post('/validarLogin', [UserController::class, 'iniciarSesion'])->name('iniciarSesion');
    Route::post('/validarRegistro',[UserController::class, 'registrarUser'])->name('registrarse');
});

















