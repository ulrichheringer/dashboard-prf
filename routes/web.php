<?php

use App\Http\Controllers\Interno\AbsenceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Interno\AprovacaoController;
use App\Http\Controllers\Interno\MembroController;
use App\Http\Controllers\Interno\NovoMembroController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    if(Auth::check()) {
        // Se o usuário já está autenticado, redireciona para o dashboard
        return redirect()->route('dashboard');
    }
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard',
    [DashboardController
    ::class, 'index'])->middleware
(['auth',
    'verified'])->name('dashboard');

Route::get('/ausencias/create', [\App\Http\Controllers\AbsenceController::class, 'create'])->name('absences.create');
// Rota para PROCESSAR o pedido
Route::post('/ausencias', [\App\Http\Controllers\AbsenceController::class, 'store'])->name('absences.store');

Route::middleware(['auth', 'check.internal.role'])->prefix('painel-interno')->name('interno.')->group(function () {

    // Redireciona /painel-interno para /painel-interno/membros
    Route::get('/', function () {
        return redirect()->route('interno.membros.index');
    });

    // routes/web.php (dentro do grupo 'painel-interno')

// Rota para MOSTRAR o formulário de cadastro de novo membro
    Route::get('/membros/novo', [NovoMembroController::class, 'create'])->name('membros.create');
    Route::get('/membros/{user}/edit', [MembroController::class, 'edit'])->name('membros.edit');
// Rota para ATUALIZAR os dados de um membro
    Route::patch('/membros/{user}', [MembroController::class, 'update'])->name('membros.update');
// Rota para DELETAR um membro
    Route::delete('/membros/{user}', [MembroController::class, 'destroy'])->name('membros.destroy');

// Rota para SALVAR o novo membro no banco de dados
    Route::post('/membros', [NovoMembroController::class, 'store'])->name('membros.store');

    // Rota principal do painel: a lista de membros
    Route::get('/membros', [MembroController::class, 'index'])->name('membros.index');
    Route::get('/aprovacoes', [AprovacaoController::class, 'index'])->name('aprovacoes.index');

    Route::get('/aprovacoes/{submission}', [AprovacaoController::class, 'show'])->name('aprovacoes.show');

// Rota para APROVAR a submissão
    Route::patch('/aprovacoes/{submission}/approve', [AprovacaoController::class, 'approve'])->name('aprovacoes.approve');

// Rota para NEGAR a submissão
    Route::patch('/aprovacoes/{submission}/deny', [AprovacaoController::class, 'deny'])->name('aprovacoes.deny');

    Route::get('/ausencias', [AbsenceController::class, 'index'])
        ->name('ausencias.index');
    Route::patch('/ausencias/{absence}/approve', [AbsenceController::class, 'approve'])->name('ausencias.approve');
    Route::patch('/ausencias/{absence}/deny', [AbsenceController::class, 'deny'])->name('ausencias.deny');

    Route::get('/blacklist', [\App\Http\Controllers\Interno\BlacklistController::class, 'index'])->name('blacklist.index');
    Route::post('/blacklist', [\App\Http\Controllers\Interno\BlacklistController::class, 'store'])->name('blacklist.store');


    Route::get('/relatorios/semanal', [\App\Http\Controllers\Interno\RelatorioController::class, 'semanal'])->name('relatorios.semanal');
    // Aqui podemos adicionar outras rotas
    ///  internas no futuro, como:
    // Route::get('/membros/{id}', [MembroController::class, 'show'])->name('membros.show');
    // Route::get('/ausencias', [AusenciaController::class, 'index'])->name('ausencias.index');
});

Route::get('/submissions/create',
    [\App\Http\Controllers\SubmissionController::class, 'create'])->name('submissions.create');
// Rota para PROCESSAR o formulário de envio
Route::post('/submissions',
    [\App\Http\Controllers\SubmissionController::class, 'store'])->name('submissions.store');


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
