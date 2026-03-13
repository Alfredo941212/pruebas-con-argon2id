<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthDemoController;

Route::get('/', function () {
    return redirect()->route('registro.demo');
});

Route::get('/registro-demo', [AuthDemoController::class, 'showRegistro'])->name('registro.demo');
Route::post('/registro-inseguro', [AuthDemoController::class, 'registroInseguro'])->name('registro.inseguro');
Route::post('/registro-seguro', [AuthDemoController::class, 'registroSeguro'])->name('registro.seguro');

Route::get('/login-inseguro', [AuthDemoController::class, 'showLoginInseguro'])->name('login.inseguro');
Route::post('/login-inseguro', [AuthDemoController::class, 'loginInseguro'])->name('login.inseguro.post');

Route::get('/login-seguro', [AuthDemoController::class, 'showLoginSeguro'])->name('login.seguro');
Route::post('/login-seguro', [AuthDemoController::class, 'loginSeguro'])->name('login.seguro.post');

Route::get('/panel-inseguro', function () {
    return view('panel-inseguro');
})->name('panel.inseguro');

Route::get('/panel-seguro', function () {
    return view('panel-seguro');
})->name('panel.seguro');