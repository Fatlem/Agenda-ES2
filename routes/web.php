<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\PejabatController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/agenda');

Route::middleware('auth')->group(function () {
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');

    Route::middleware('can:manage-agenda')->group(function () {
        Route::get('/agenda/create', [AgendaController::class, 'create'])->name('agenda.create');
        Route::get('/agenda/{agenda}/edit', [AgendaController::class, 'edit'])->name('agenda.edit');
        Route::post('/agenda', [AgendaController::class, 'store'])->name('agenda.store');
        Route::put('/agenda/{agenda}', [AgendaController::class, 'update'])->name('agenda.update');
        Route::delete('/agenda/{agenda}', [AgendaController::class, 'destroy'])->name('agenda.destroy');
    });

    Route::middleware('can:admin')->group(function () {
        Route::resource('pejabat', PejabatController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('pengguna', UserController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['pengguna' => 'user']);
    });
});

require __DIR__.'/auth.php';
