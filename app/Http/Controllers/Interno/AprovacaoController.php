<?php

namespace App\Http\Controllers\Interno;

use App\Http\Controllers\Controller;
use App\Models\DailyGoal;
use Illuminate\Http\Request;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class AprovacaoController extends Controller
{
    /**
     * Exibe a lista de submissões pendentes para aprovação.
     */
    public function index(): Response
    {
        $submissions = Submission::with(['user:id,name,rank', 'actionType:id,name'])
            ->where('status', 'Pendente')
            ->orderBy('created_at', 'asc')
            ->get();

        return Inertia::render('Interno/Aprovacoes/Index', [
            'submissions' => $submissions,
        ]);
    }

    public function show(Submission $submission): Response
    {
        // O Laravel automaticamente busca a submissão pelo ID na URL.
        // Carregamos os dados relacionados para exibir na página.
        $submission->load(['user:id,name,rank', 'actionType:id,name']);

        return Inertia::render('Interno/Aprovacoes/Show', [
            'submission' => $submission,
        ]);
    }

    /**
     * Aprova uma submissão.
     */
    public function approve(Submission $submission)
    {
        // 1. Aprova a submissão atual
        $submission->update(['status' => 'Aprovada', 'supervisor_id' => Auth::id()]);

        $user = $submission->user;
        $submissionDate = $submission->created_at->toDateString();

        // 2. Conta quantos prints APROVADOS o usuário tem para aquele dia
        $approvedCount = Submission::where('user_id', $user->id)
            ->whereDate('created_at', $submissionDate)
            ->where('status', 'Aprovada')
            ->count();

        // 3. Pega a meta de prints do usuário
        $requiredPrints = $user->required_prints ?? 0;

        // 4. Verifica se a meta foi batida
        if ($requiredPrints > 0 && $approvedCount >= $requiredPrints) {
            // Se sim, atualiza o DailyGoal para 'Batida'
            DailyGoal::where('user_id', $user->id)
                ->where('date', $submissionDate)
                ->update(['status' => 'Batida']);
        }

        return redirect()->route('interno.aprovacoes.index')->with('success', 'Ação aprovada!');
    }

    /**
     * Nega uma submissão.
     */
    public function deny(Submission $submission)
    {
        $submission->update(['status' => 'Negada']);
        // Podemos adicionar um campo de "motivo" no futuro.

        return redirect()->route('interno.aprovacoes.index')->with('success', 'Ação negada.');
    }
}
