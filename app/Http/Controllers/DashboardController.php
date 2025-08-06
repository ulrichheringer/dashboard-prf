<?php

namespace App\Http\Controllers;

use App\Models\Absence;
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

        for ($i = 0; $i < 7; $i++) {
            $currentDay = $startOfWeek->copy()->addDays($i);
            $currentDateString = $currentDay->toDateString();
            $status = 'Pendente'; // Status padrão
            // para dias futuros

            // Verifica primeiro por ausência, pois ela tem prioridade.
            $isAbsent = Absence::where('user_id', $user->id)
                ->where('status', 'Aprovada')
                ->whereDate('start_date', '<=', $currentDay)
                ->whereDate('end_date', '>=', $currentDay)
                ->exists();

            // Conta os prints aprovados para o dia.
            $approvedCount = Submission::where('user_id', $user->id)
                ->where('status', 'Aprovada')
                ->whereDate('created_at', $currentDay)
                ->count();

            if ($isAbsent) {
                $status = 'Ausente';
            } else {
                // Só calcula o status se o membro tiver uma meta a cumprir.
                if ($requiredPrints > 0) {
                    // CASO 1: O dia já terminou (está no passado)
                    if ($currentDateString < $todayString) {
                        $status = ($approvedCount >= $requiredPrints) ? 'Batida' : 'Não Batida';
                    }
                    // CASO 2: O dia é hoje
                    elseif ($currentDateString == $todayString) {
                        $status = ($approvedCount >= $requiredPrints) ? 'Batida' : 'Pendente';
                    }
                    // CASO 3: O dia é no futuro (o status continua como '-')
                }
            }

            $weeklyGoalsData[] = [
                'dayName' => $currentDay->translatedFormat('D'),
                'date' => $currentDay->format('d/m'),
                'status' => $status,
                'required' => $requiredPrints,
                'approved' => $approvedCount,
            ];
        }

        // Busca as estatísticas gerais (total de prints aprovados).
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
