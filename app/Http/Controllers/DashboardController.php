<?php

namespace App\Http\Controllers;

use App\Models\DailyGoal;
use App\Models\Submission;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();
        $startOfWeek = Carbon::now()->startOfWeek(CarbonInterface::MONDAY);
        $todayString = Carbon::today()->toDateString();

        $weeklyGoalsData = [];
        $requiredPrints = $user->required_prints;

        // Loop para cada dia da semana, fazendo consultas simples e diretas
        for ($i = 0; $i < 7; $i++) {
            $currentDay = $startOfWeek->copy()->addDays($i);
            $currentDateString = $currentDay->toDateString();

            // CONTA apenas os prints APROVADOS para o dia
            $approvedCount = Submission::where('user_id', $user->id)
                ->where('status', 'Aprovada')
                ->whereDate('created_at', $currentDay)
                ->count();

            // =================================================================
            // LÓGICA DE CÁLCULO DE STATUS EM TEMPO REAL
            // =================================================================
            $status = 'Pendente'; // Começa como pendente por padrão

            if ($requiredPrints > 0) {
                if ($approvedCount >= $requiredPrints) {
                    $status = 'Batida';
                }
            } else {
                $status = '-'; // Se não há meta, o status é neutro
            }

            // Pega o status do banco APENAS se for 'Ausente' ou 'Não Batida', que são definitivos
            $finalStatus = DailyGoal::where('user_id', $user->id)
                ->where('date', $currentDateString)
                ->whereIn('status', ['Ausente', 'Não Batida'])
                ->value('status');

            // Se encontrou um status definitivo, usa ele. Senão, usa o que calculamos.
            $status = $finalStatus ?? $status;


            $weeklyGoalsData[] = [
                'dayName' => $currentDay->translatedFormat('D'),
                'date' => $currentDay->format('d/m'),
                'status' => $status,
                'required' => $requiredPrints,
                'approved' => $approvedCount,
            ];
        }

        // Busca estatísticas gerais (apenas aprovadas)
        $totalApprovedSubmissions = Submission::where('user_id', $user->id)
            ->where('status', 'Aprovada')
            ->count();

        $overallStats = [
            'totalApprovedSubmissions' => $totalApprovedSubmissions,
            'rank' => $user->rank,
        ];

        return Inertia::render('Dashboard2', [
            'weeklyGoals' => $weeklyGoalsData,
            'overallStats' => $overallStats,
        ]);
    }
}
