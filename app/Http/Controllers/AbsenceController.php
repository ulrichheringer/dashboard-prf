<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class AbsenceController extends Controller
{
    /**
     * Mostra o formulário para criar um novo pedido de ausência.
     */
    public function create(): Response
    {
        return Inertia::render('Absences/Create');
    }

    /**
     * Armazena o novo pedido de ausência no banco de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10|max:255',
        ]);

        Absence::create([
            'user_id' => Auth::id(),
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'status' => 'Pendente',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pedido de ausência enviado com sucesso!');
    }
}
