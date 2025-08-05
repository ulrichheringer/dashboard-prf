<?php

namespace App\Http\Controllers\Interno;

use App\Http\Controllers\Controller;
use App\Models\BlacklistedUser;
use App\Models\User; // Importe o Model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class BlacklistController extends Controller
{
    public function index(): Response
    {
        // Busca a lista de usuários que AINDA NÃO estão na blacklist
        $usersForSelect = User::query()
            ->whereNotIn('id', BlacklistedUser::pluck('user_id')->filter())
            ->orderBy('name')
            ->get(['id', 'name']);

        $blacklistedUsers = BlacklistedUser::with('addedBy:id,name')
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Interno/Blacklist/Index', [
            'usersForSelect' => $usersForSelect, // Envia a lista para o formulário
            'blacklistedUsers' => $blacklistedUsers
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Valida o user_id em vez do nome
            'user_id' => 'required|exists:users,id|unique:blacklisted_users,user_id',
            'reason' => 'required|string|min:5',
        ]);

        // Encontra o usuário selecionado para pegar o nome dele
        $userToBlacklist = User::find($validated['user_id']);

        BlacklistedUser::create([
            'user_id' => $userToBlacklist->id,
            'name' => $userToBlacklist->name, // Salva o nome para referência
            'reason' => $validated['reason'],
            'added_by_id' => Auth::id(),
        ]);

        return redirect()->route('interno.blacklist.index')->with('success', 'Membro adicionado à blacklist!');
    }
}
