<?php

namespace App\Http\Controllers\Interno;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use http\Client\Response;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MembroController extends Controller
{
    public function index(): \Inertia\Response
    {
        // 1. Definir a ordem hierárquica dos cargos para ordenação.
        $rankOrder = [
            'Coronel', 'Tenente-Coronel', 'Major', 'Capitão', 'Tenente', 'Sub-Tenente',
            '1º Sargento', '2º Sargento', '3º Sargento', 'Cabo', 'Soldado', 'Aluno Soldado'
        ];

        // 2. Determinar as datas da semana atual (Segunda a Domingo).
        $startOfWeek = Carbon::now()->startOfWeek(CarbonInterface::MONDAY);
        $endOfWeek = Carbon::now()->endOfWeek(CarbonInterface::SUNDAY);

        // 3. Buscar todos os usuários e carregar (eager load) suas metas diárias da semana.
        // O `with` evita o problema de N+1 queries, melhorando muito a performance.
        $membros = User::with(['dailyGoals' => function ($query) use ($startOfWeek, $endOfWeek) {
            $query->whereBetween('date', [$startOfWeek, $endOfWeek]);
        }])->get();

        // 4. Ordenar a coleção de membros com base na ordem de cargos definida.
        // Usamos `sortBy` na coleção, pois ordenar por uma lista customizada no SQL é mais complexo.
        $membrosOrdenados = $membros->sortBy(function ($membro) use ($rankOrder) {
            return array_search($membro->rank, $rankOrder);
        });

        // 5. Retornar a view do Inertia com a lista de membros.
        // O Laravel vai procurar por um arquivo em `resources/js/Pages/Interno/Membros.vue`
        return Inertia::render('Interno/Membros', [
            'membros' => $membrosOrdenados->values()->all(), // ->values()->all() para resetar as chaves do array
            'dataSemana' => [
                'inicio' =>
                    $startOfWeek->format('Y-m-d'),
                'fim' => $endOfWeek->format('d/m/Y'),
            ]
        ]);
    }
}
