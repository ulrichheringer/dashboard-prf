<?php

namespace App\Http\Controllers\Interno;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ManagesUserHierarchies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule; // Importe a classe Rule
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class NovoMembroController extends Controller
{
    // Hierarquias: Do mais alto (índice 0) para o mais baixo
    use ManagesUserHierarchies;
    /**
     * Mostra o formulário de cadastro de novo membro com opções filtradas.
     */
    public function create(): Response
    {
        $user = Auth::user();

        // Encontra a posição do usuário logado na hierarquia
        $userRankIndex = array_search($user->rank, $this->rankOrder);
        $userRoleIndex = array_search($user->role, $this->roleOrder);

        // Filtra os arrays para conter apenas os cargos/roles iguais ou inferiores ao do usuário
        $allowedRanks = array_slice($this->rankOrder, $userRankIndex);
        $allowedRoles = array_slice($this->roleOrder, $userRoleIndex);

        return Inertia::render('Interno/Membros/Create', [
            'ranks' => $allowedRanks,
            'roles' => $allowedRoles,
        ]);
    }

    /**
     * Salva o novo membro no banco de dados com validação de hierarquia.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Recria as listas de permissões para a validação
        $userRankIndex = array_search($user->rank, $this->rankOrder);
        $userRoleIndex = array_search($user->role, $this->roleOrder);
        $allowedRanks = array_slice($this->rankOrder, $userRankIndex);
        $allowedRoles = array_slice($this->roleOrder, $userRoleIndex);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            // Valida se o cargo/role enviado está DENTRO da lista de permissões do criador
            'rank' => ['required', 'string', Rule::in($allowedRanks)],
            'role' => ['required', 'string', Rule::in($allowedRoles)],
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
