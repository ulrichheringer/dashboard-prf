<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActionType;
use App\Models\Submission;
use App\Models\DailyGoal;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;

class SubmissionController extends Controller
{
    /**
     * Mostra o formulário para criar uma nova submissão.
     */
    public function create(): Response
    {
        return Inertia::render('Submissions/Create', [
            // Passa todos os tipos de ação para o formulário popular o select.
            'actionTypes' => ActionType::all(['id', 'name']),
        ]);
    }

    /**
     * Armazena uma nova submissão no banco de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validar os dados recebidos do formulário.
        $validated = $request->validate([
            'action_type_id' => 'required|exists:action_types,id',
            'screenshot' => 'required|image|max:2048', // 2MB Max
        ]);

        // 2. Salvar o arquivo no disco 'public'.
        // O arquivo será salvo em `storage/app/public/submissions`
        $path = $request->file('screenshot')->store('submissions', 'public');

        $user = Auth::user();

        // 3. Criar o registro na tabela `submissions`.
        Submission::create([
            'user_id' => $user->id,
            'action_type_id' => $validated['action_type_id'],
            'file_path' => $path,
            'status' => 'Pendente', // Toda nova submissão começa como pendente.
        ]);

        // 4. Garantir que uma meta diária exista para hoje.
        // Se o membro fizer o primeiro envio do dia, isso cria o registro de meta.
        DailyGoal::firstOrCreate(
            [
                'user_id' => $user->id,
                'date' => Carbon::today()->toDateString(),
            ],
            [
                // Estes valores só são usados se o registro for criado pela primeira vez.
                // A meta de prints será preenchida pelo controller da Dashboard.
                'required_prints' => 0,
                'status' => 'Pendente',
            ]
        );

        // 5. Redirecionar o usuário de volta para a dashboard com uma mensagem de sucesso.
        return redirect()->route('dashboard')->with('success', 'Ação enviada com sucesso! Aguardando aprovação.');
    }
}
