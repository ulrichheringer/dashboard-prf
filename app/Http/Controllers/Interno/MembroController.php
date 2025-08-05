<?php

namespace App\Http\Controllers\Interno;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\DailyGoal;
use App\Models\Submission;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class MembroController extends Controller
{
    public function index(): Response
    {
        // 1. Definir o período da semana e a ordem dos cargos
        $startOfWeek = Carbon::now()->startOfWeek(CarbonInterface::MONDAY);
        $endOfWeek = Carbon::now()->endOfWeek(CarbonInterface::SUNDAY);
        $todayString = Carbon::today()->toDateString();
        $rankOrder = [
            'Coronel', 'Tenente-Coronel', 'Major', 'Capitão', 'Tenente', 'Sub-Tenente',
            '1º Sargento', '2º Sargento', '3º Sargento', 'Cabo', 'Soldado', 'Aluno Soldado'
        ];

        // 2. Buscar TODOS os usuários e suas ausências da semana de uma vez.
        $membros = User::with(['absences' => function ($query) use ($startOfWeek, $endOfWeek) {
            $query->where('status', 'Aprovada')
                ->where('start_date', '<=', $endOfWeek)
                ->where('end_date', '>=', $startOfWeek);
        }])->get();

        $membrosProcessados = [];

        // 3. Loop principal: Passar por CADA membro.
        foreach ($membros as $membro) {
            $membroArray = $membro->toArray();
            $weeklyStatus = [];

            // 4. Loop secundário: Passar por CADA um dos 7 dias da semana.
            for ($i = 0; $i < 7; $i++) {
                $currentDay = $startOfWeek->copy()->addDays($i);
                $currentDateString = $currentDay->toDateString();
                $status = '-';

                // =================================================================
                // LÓGICA DE AUSÊNCIA CORRIGIDA E EFICIENTE
                // =================================================================
                // Verifica se o dia atual está dentro de ALGUMA das ausências já carregadas.
                $isAbsent = $membro->absences->first(function ($absence) use ($currentDay) {
                    // O 'between' do Carbon é inclusivo, perfeito para isso.
                    return $currentDay->between($absence->start_date, $absence->end_date);
                });

                if ($isAbsent) {
                    $status = 'Ausente';
                } else {
                    $requiredPrints = $membro->required_prints;

                    if ($requiredPrints > 0) {
                        $approvedCount = Submission::where('user_id', $membro->id)
                            ->where('status', 'Aprovada')
                            ->whereDate('created_at', $currentDay)
                            ->count();

                        if ($currentDateString < $todayString) {
                            $status = ($approvedCount >= $requiredPrints) ? 'Batida' : 'Não Batida';
                        } elseif ($currentDateString == $todayString) {
                            $status = ($approvedCount >= $requiredPrints) ? 'Batida' : 'Pendente';
                        }
                    }
                }

                $weeklyStatus[] = ['date' => $currentDateString, 'status' => $status];
            }

            $membroArray['weekly_status'] = $weeklyStatus;
            $membrosProcessados[] = $membroArray;
        }

        // 6. Ordenar a coleção final pelo cargo
        $membrosOrdenados = collect($membrosProcessados)->sortBy(fn($membro) => array_search($membro['rank'], $rankOrder));

        return Inertia::render('Interno/Membros', [
            'membros' => $membrosOrdenados->values()->all(),
            'dataSemana' => [
                'inicio' => $startOfWeek->format('d/m/Y'),
                'fim' => $endOfWeek->format('d/m/Y'),
            ]
        ]);
    }
}
