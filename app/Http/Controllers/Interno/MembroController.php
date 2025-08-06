<?php

namespace App\Http\Controllers\Interno;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\DailyGoal;
use App\Models\Submission;
use App\Models\User;
use App\Traits\ManagesUserHierarchies;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class MembroController extends Controller
{
    use ManagesUserHierarchies;
    /**
     * Exibe a lista de membros.
     */
    public function index(): Response
    {
        $startOfWeek = Carbon::now()->startOfWeek(CarbonInterface::MONDAY);
        $endOfWeek = Carbon::now()->endOfWeek(CarbonInterface::SUNDAY);
        $todayString = Carbon::today()->toDateString();

        $loggedInUser = Auth::user();
        $loggedInUserRankIndex = array_search($loggedInUser->rank, $this->rankOrder);
        $loggedInUserRoleIndex = array_search($loggedInUser->role, $this->roleOrder);

        $membros = User::all();
        $membrosProcessados = [];

        foreach ($membros as $membro) {
            $membroArray = $membro->toArray();
            $weeklyStatus = [];

            for ($i = 0; $i < 7; $i++) {
                $currentDay = $startOfWeek->copy()->addDays($i);
                $currentDateString = $currentDay->toDateString();
                $status = '-';

                $isAbsent = Absence::where('user_id', $membro->id)->where('status', 'Aprovada')->whereDate('start_date', '<=', $currentDay)->whereDate('end_date', '>=', $currentDay)->exists();

                if ($isAbsent) {
                    $status = 'Ausente';
                } else {
                    $requiredPrints = $membro->required_prints;
                    if ($requiredPrints > 0) {
                        $approvedCount = Submission::where('user_id', $membro->id)->where('status', 'Aprovada')->whereDate('created_at', $currentDay)->count();
                        if ($currentDateString < $todayString) { $status = ($approvedCount >= $requiredPrints) ? 'Batida' : 'Não Batida'; }
                        elseif ($currentDateString == $todayString) { $status = ($approvedCount >= $requiredPrints) ? 'Batida' : 'Pendente'; }
                    }
                }
                $weeklyStatus[] = ['date' => $currentDateString, 'status' => $status];
            }
            $membroArray['weekly_status'] = $weeklyStatus;

            // Adiciona flags de permissão para o frontend
            $targetUserRankIndex = array_search($membro->rank, $this->rankOrder);
            $targetUserRoleIndex = array_search($membro->role, $this->roleOrder);

            // Um usuário pode editar/deletar a si mesmo ou alguém de hierarquia igual/inferior.
            $canManage = ($loggedInUserRankIndex <= $targetUserRankIndex && $loggedInUserRoleIndex <= $targetUserRoleIndex);
            $membroArray['can_edit'] = ($loggedInUser->id === $membro->id) || $canManage;
            $membroArray['can_delete'] = ($loggedInUser->id !== $membro->id) && $canManage;

            $membrosProcessados[] = $membroArray;
        }

        $membrosOrdenados = collect($membrosProcessados)->sortBy(fn($membro) => array_search($membro['rank'], $this->rankOrder));

        return Inertia::render('Interno/Membros/Index', [
            'membros' => $membrosOrdenados->values()->all(),
            'dataSemana' => ['inicio' => $startOfWeek->format('d/m/Y'), 'fim' => $endOfWeek->format('d/m/Y')]
        ]);
    }

    /**
     * Mostra o formulário para editar um membro existente.
     */
    public function edit(User $user): Response
    {
        $loggedInUser = Auth::user();
        $loggedInUserRankIndex = array_search($loggedInUser->rank, $this->rankOrder);
        $targetUserRankIndex = array_search($user->rank, $this->rankOrder);

        // REGRA DE SEGURANÇA: Aborta se o usuário logado tentar editar alguém com cargo superior.
        if ($loggedInUser->id !== $user->id && $loggedInUserRankIndex > $targetUserRankIndex) {
            abort(403, 'Você não tem permissão para editar este usuário.');
        }

        $userRoleIndex = array_search($loggedInUser->role, $this->roleOrder);
        $allowedRanks = array_slice($this->rankOrder, $loggedInUserRankIndex);
        $allowedRoles = array_slice($this->roleOrder, $userRoleIndex);

        return Inertia::render('Interno/Membros/Edit', [
            'membro' => $user, 'ranks' => $allowedRanks, 'roles' => $allowedRoles,
        ]);
    }

    /**
     * Atualiza os dados de um membro no banco.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $loggedInUser = Auth::user();
        $loggedInUserRankIndex = array_search($loggedInUser->rank, $this->rankOrder);
        $targetUserRankIndex = array_search($user->rank, $this->rankOrder);

        // REGRA DE SEGURANÇA: Validação dupla no momento de salvar.
        if ($loggedInUser->id !== $user->id && $loggedInUserRankIndex > $targetUserRankIndex) {
            abort(403, 'Você não tem permissão para editar este usuário.');
        }

        $userRoleIndex = array_search($loggedInUser->role, $this->roleOrder);
        $allowedRanks = array_slice($this->rankOrder, $loggedInUserRankIndex);
        $allowedRoles = array_slice($this->roleOrder, $userRoleIndex);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'rank' => ['required', 'string', Rule::in($allowedRanks)],
            'role' => ['required', 'string', Rule::in($allowedRoles)],
            'discord_id' => 'nullable|string|max:255',
        ]);

        $user->update($validatedData);
        return redirect()->route('interno.membros.index')->with('success', 'Membro atualizado com sucesso!');
    }

    /**
     * Remove um membro do banco de dados.
     */
    public function destroy(User $user): RedirectResponse
    {
        $loggedInUser = Auth::user();
        $loggedInUserRankIndex = array_search($loggedInUser->rank, $this->rankOrder);
        $targetUserRankIndex = array_search($user->rank, $this->rankOrder);

        // REGRA DE SEGURANÇA: Não pode deletar a si mesmo ou alguém com cargo superior.
        if ($user->id === $loggedInUser->id) {
            return back()->with('error', 'Você não pode deletar sua própria conta.');
        }
        if ($loggedInUserRankIndex > $targetUserRankIndex) {
            abort(403, 'Você não tem permissão para deletar este usuário.');
        }

        $user->delete();
        return redirect()->route('interno.membros.index')->with('success', 'Membro deletado com sucesso.');
    }
}
