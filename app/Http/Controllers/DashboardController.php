<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Retorna a meta de prints diários com base no cargo.
     */
    private function getRequiredPrintsByRank(string $rank): int
    {
        // Usamos o 'match' do PHP 8, que é uma versão mais limpa do 'switch'.
        return match ($rank) {
            'Coronel', 'Tenente-Coronel', 'Major' => 0, // R5 e R4 (exemplo) não precisam
            'Capitão', 'Tenente', 'Sub-Tenente' => 3, // R3
            '1º Sargento', '2º Sargento', '3º Sargento' => 5, // R2
            'Cabo', 'Soldado' => 6, // R1
            'Aluno Soldado' => 7, // R1 (meta diferente)
            default => 0,
        };
    }

    /**
     * Exibe a dashboard pessoal do usuário.
     */
    public function index(): Response
    {
        $user = Auth::user();
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY);

        // 1. Buscar as metas e a contagem de prints aprovados da semana em uma única consulta.
        $weeklyDataFromDb = DB::table('daily_goals')
            ->leftJoin(DB::raw('(SELECT DATE(created_at) as submission_date, user_id, COUNT(*) as approved_count
                                FROM submissions
                                WHERE status = "Aprovada" AND deleted_at IS NULL
                                GROUP BY submission_date, user_id) as subs'), function ($join) {
                $join->on('daily_goals.date', '=', 'subs.submission_date')
                    ->on('daily_goals.user_id', '=', 'subs.user_id');
            })
            ->where('daily_goals.user_id', $user->id)
            ->whereBetween('daily_goals.date', [$startOfWeek, $endOfWeek])
            ->select('daily_goals.date', 'daily_goals.status', 'subs.approved_count')
            ->get()
            ->keyBy('date'); // Transforma a coleção em um array associativo pela data.

        // 2. Montar a estrutura final dos 7 dias da semana.
        $weeklyGoals = [];
        $requiredPrints = $this->getRequiredPrintsByRank($user->rank);

        for ($i = 0; $i < 7; $i++) {
            $currentDay = $startOfWeek->copy()->addDays($i);
            $currentDateString = $currentDay->format('Y-m-d');
            $goalForDay = $weeklyDataFromDb->get($currentDateString);

            $weeklyGoals[] = [
                'dayName' => $currentDay->translatedFormat('D'), // ex: Seg, Ter
                'date' => $currentDay->format('d/m'),
                'status' => $goalForDay->status ?? 'Pendente',
                'required' => $requiredPrints,
                'approved' => (int) ($goalForDay->approved_count ?? 0),
            ];
        }

        // 3. Buscar estatísticas gerais.
        $totalApprovedSubmissions = DB::table('submissions')
            ->where('user_id', $user->id)
            ->where('status', 'Aprovada')
            ->count();

        $overallStats = [
            'totalApprovedSubmissions' => $totalApprovedSubmissions,
            'rank' => $user->rank,
        ];

        // 4. Retornar a view do Inertia com os dados processados.
        return Inertia::render('Dashboard2', [
            'weeklyGoals' => $weeklyGoals,
            'overallStats' => $overallStats,
        ]);
    }
}
