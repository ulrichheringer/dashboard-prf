<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Interno\AprovacaoController;
use App\Http\Controllers\Interno\MembroController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard',
    [DashboardController
    ::class, 'index'])->middleware
(['auth',
    'verified'])->name('dashboard');

Route::middleware(['auth', 'check.internal.role'])->prefix('painel-interno')->name('interno.')->group(function () {

    // Redireciona /painel-interno para /painel-interno/membros
    Route::get('/', function () {
        return redirect()->route('interno.membros.index');
    });

    // Rota principal do painel: a lista de membros
    Route::get('/membros', [MembroController::class, 'index'])->name('membros.index');

    // Aqui podemos adicionar outras rotas internas no futuro, como:
    // Route::get('/membros/{id}', [MembroController::class, 'show'])->name('membros.show');
    // Route::get('/ausencias', [AusenciaController::class, 'index'])->name('ausencias.index');
});

Route::get('/submissions/create',
    [\App\Http\Controllers\SubmissionController::class, 'create'])->name('submissions.create');
// Rota para PROCESSAR o formulário de envio
Route::post('/submissions',
    [\App\Http\Controllers\SubmissionController::class, 'store'])->name('submissions.store');

Route::get('/aprovacoes', [AprovacaoController::class, 'index'])->name('aprovacoes.index');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
