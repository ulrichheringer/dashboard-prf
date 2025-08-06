<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\ActionType;
use App\Models\Submission;
use App\Models\DailyGoal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class SubmissionController extends Controller
{
    /**
     * Mostra o formulário para criar uma nova submissão e o progresso do dia.
     */
    public function create(): Response
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Conta os prints aprovados do dia
        $approvedCount = Submission::where('user_id', $user->id)
            ->where('status', 'Aprovada')
            ->whereDate('created_at', $today)
            ->count();

        $requiredPrints = $user->required_prints;
        $status = 'Pendente';

        if ($requiredPrints > 0 && $approvedCount >= $requiredPrints) {
            $status = 'Batida';
        }

        // Verifica por ausência, que tem prioridade
        $isAbsent = Absence::where('user_id', $user->id)
            ->where('status', 'Aprovada')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->exists();

        if ($isAbsent) {
            $status = 'Ausente';
        }

        return Inertia::render('Submissions/Create', [
            'actionTypes' => ActionType::all(['id', 'name']),
            'dailyProgress' => [
                'approved' => $approvedCount,
                'required' => $requiredPrints,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Armazena uma nova submissão no banco de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        \Log::info('Recebido', $request->all());
        $validated = $request->validate([
            'action_type_id' => 'required|exists:action_types,id',
            'screenshot' => 'required|image|max:2048',
        ]);

        $path = $request->file('screenshot')->store('submissions', 'public');
        $user = Auth::user();

        Submission::create([
            'user_id' => $user->id,
            'action_type_id' => $validated['action_type_id'],
            'file_path' => $path,
            'status' => 'Pendente',
        ]);

        DailyGoal::firstOrCreate(
            ['user_id' => $user->id, 'date' => Carbon::today()->toDateString()],
            ['required_prints' => $user->required_prints, 'status' => 'Pendente']
        );

        return redirect()->route('submissions.create')->with('success', 'Ação enviada com sucesso!');
    }
}
