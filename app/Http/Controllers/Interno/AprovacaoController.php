<?php

namespace App\Http\Controllers\Interno;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Submission;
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
}
