<?php

namespace App\Http\Controllers\Interno;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class AbsenceController extends Controller
{
    /**
     * Lista todos os pedidos de ausência pendentes.
     */
    public function index(): Response
    {
        $absences = Absence::with('user:id,name')
            ->where('status', 'Pendente')
            ->orderBy('created_at')
            ->get();
        return Inertia::render('Interno/Ausencias/Index', ['absences' => $absences]);
    }

    /**
     * Aprova um pedido de ausência.
     */
    public function approve(Absence $absence): RedirectResponse
    {
        $absence->update([
            'status' => 'Aprovada',
            'approved_by' => Auth::id()
        ]);
        // MUDANÇA: Redireciona de volta para a lista, forçando a atualização dos dados.
        return redirect()->route('interno.ausencias.index')->with('success', 'Pedido de ausência aprovado.');
    }

    /**
     * Nega um pedido de ausência.
     */
    public function deny(Absence $absence): RedirectResponse
    {
        $absence->update([
            'status' => 'Negada',
            'approved_by' => Auth::id()
        ]);
        // MUDANÇA: Redireciona de volta para a lista, forçando a atualização dos dados.
        return redirect()->route('interno.ausencias.index')->with('success', 'Pedido de ausência negado.');
    }
}
