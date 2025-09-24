<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SumaController;
use Illuminate\Http\Request;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConvenioController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('inicio');
});

Route::get('/inicio', function () {
    return view('inicio');
});

Route::get('/suma', [SumaController::class, 'index']);
Route::post('/suma', [SumaController::class, 'sumar']);
Route::get('/productos', [ProductoController::class, 'index']);

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/convenios/crear', [ConvenioController::class, 'create'])->name('convenio.create');


