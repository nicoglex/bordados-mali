<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\AdminPedidoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('pedidos', PedidoController::class)->only(['index', 'create', 'store', 'edit', 'update']);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('pedidos', [AdminPedidoController::class, 'index'])->name('pedidos.index');
    Route::patch('pedidos/{pedido}/listo', [AdminPedidoController::class, 'marcarListo'])->name('pedidos.listo');
    Route::delete('pedidos/{pedido}', [AdminPedidoController::class, 'destroy'])->name('pedidos.destroy');
});

require __DIR__.'/auth.php';
