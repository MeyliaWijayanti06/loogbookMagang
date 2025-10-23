<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LogbookPrintController;

// 🔐 Override login POST untuk panel "user"
Route::post('/user/login', [LoginController::class, 'authenticate'])
    ->name('filament.user.auth.login.post');

// 🔓 Logout untuk user
Route::post('/user/logout', [LoginController::class, 'logout'])
    ->name('filament.user.auth.logout');

// 🌐 Login umum via SSO
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::get('/logbook/{logbook}/print', [LogbookPrintController::class, 'print'])->name('logbook.print');
Route::get('/logbook/print-all', [LogbookPrintController::class, 'printAll'])->name('logbook.printAll');

// 🏠 Root diarahkan ke dashboard user (atau ke login kalau belum login)
Route::get('/', function () {
    return redirect()->route('filament.user.auth.login');
});
