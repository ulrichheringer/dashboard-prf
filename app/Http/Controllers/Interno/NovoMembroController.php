<?php

namespace App\Http\Controllers\Interno;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class NovoMembroController extends Controller
{
    /**
     * Mostra o formulário de cadastro de novo membro.
     */
    public function create(): Response
    {
        // Listas de opções para os menus suspensos no formulário.
        $ranks = [
            'Coronel', 'Tenente-Coronel', 'Major', 'Capitão', 'Tenente', 'Sub-Tenente',
            '1º Sargento', '2º Sargento', '3º Sargento', 'Cabo', 'Soldado', 'Aluno Soldado'
        ];

        $roles = [
            'Admin', 'Alto Comando', 'Baixo Comando', 'Corregedoria', 'Supervisão', 'Membro'
        ];

        return Inertia::render('Interno/Membros/Create', [
            'ranks' => $ranks,
            'roles' => $roles,
        ]);
    }

    /**
     * Salva o novo membro no banco de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'rank' => 'required|string',
            'role' => 'required|string',
            'discord_id' => 'nullable|string|max:255',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rank' => $request->rank,
            'role' => $request->role,
            'discord_id' => $request->discord_id,
        ]);

        return redirect()->route('interno.membros.index')->with('success', 'Novo membro cadastrado com sucesso!');
    }
}
