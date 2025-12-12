<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CriaturaController;
use App\Http\Controllers\MagoController;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\HabilidadController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

//main controller
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
Route::get('about', [HomeController::class, 'about'])->name('about');

//criatura controller
Route::get('criaturas', [CriaturaController::class, 'index'])->name('criaturas.index');
Route::get('criaturas/create', [CriaturaController::class, 'create'])->name('criaturas.create');
Route::post('criaturas', [CriaturaController::class, 'store'])->name('criaturas.store');
Route::get('criaturas/{criatura}', [CriaturaController::class, 'show'])->name('criaturas.show');
Route::get('criaturas/{criatura}/edit', [CriaturaController::class, 'edit'])->name('criaturas.edit');
Route::put('criaturas/{criatura}', [CriaturaController::class, 'update'])->name('criaturas.update');
Route::delete('criaturas/{criatura}', [CriaturaController::class, 'destroy'])->name('criaturas.destroy');

//mago controller
Route::get('magos', [MagoController::class, 'index'])->name('magos.index');
Route::get('magos/create', [MagoController::class, 'create'])->name('magos.create');
Route::post('magos', [MagoController::class, 'store'])->name('magos.store');
Route::get('magos/{mago}', [MagoController::class, 'show'])->name('magos.show');
Route::get('magos/{mago}/edit', [MagoController::class, 'edit'])->name('magos.edit');
Route::put('magos/{mago}', [MagoController::class, 'update'])->name('magos.update');
Route::delete('magos/{mago}', [MagoController::class, 'destroy'])->name('magos.destroy');

//contrato controller
Route::get('contratos', [ContratoController::class, 'index'])->name('contratos.index');
Route::get('contratos/create', [ContratoController::class, 'create'])->name('contratos.create');
Route::post('contratos', [ContratoController::class, 'store'])->name('contratos.store');
Route::get('contratos/{contrato}', [ContratoController::class, 'show'])->name('contratos.show');
Route::get('contratos/{contrato}/edit', [ContratoController::class, 'edit'])->name('contratos.edit');
Route::put('contratos/{contrato}', [ContratoController::class, 'update'])->name('contratos.update');
Route::delete('contratos/{contrato}', [ContratoController::class, 'destroy'])->name('contratos.destroy');

//habilidad controller
Route::get('habilidades', [HabilidadController::class, 'index'])->name('habilidades.index');
Route::get('habilidades/create', [HabilidadController::class, 'create'])->name('habilidades.create');
Route::post('habilidades', [HabilidadController::class, 'store'])->name('habilidades.store');
Route::get('habilidades/{habilidad}', [HabilidadController::class, 'show'])->name('habilidades.show');
Route::get('habilidades/{habilidad}/edit', [HabilidadController::class, 'edit'])->name('habilidades.edit');
Route::put('habilidades/{habilidad}', [HabilidadController::class, 'update'])->name('habilidades.update');
Route::delete('habilidades/{habilidad}', [HabilidadController::class, 'destroy'])->name('habilidades.destroy');

// Rutas de autenticación (EXACTAMENTE como las tienes)
Auth::routes(['verify' => true]);

// Home routes (mismo estilo que tu ejemplo)
Route::get('home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('home/edit', [App\Http\Controllers\HomeController::class, 'edit'])->name('home.edit');
Route::put('home', [App\Http\Controllers\HomeController::class, 'update'])->name('home.update');