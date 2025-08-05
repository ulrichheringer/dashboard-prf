<?php

namespace App\Http\Controllers\Interno;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RelatorioController extends Controller
{
    public function semanal(Request $request): Response
    {
        // 1. Valida se a data recebida é válida.
        $validated = $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
        ]);
        $selectedDate = $validated['date'] ?? null;

        // 2. Define o período do relatório.
        if ($selectedDate) {
            // Se uma data foi fornecida, calcula a semana contendo essa data.
            $baseDate = Carbon::parse($selectedDate);
            $startOfWeek = $baseDate->copy()->startOfWeek(CarbonInterface::MONDAY);
            $endOfWeek = $baseDate->copy()->endOfWeek(CarbonInterface::SUNDAY);
        } else {
            // Comportamento padrão: pega a semana anterior completa.
            $startOfWeek = Carbon::now()->subWeek()->startOfWeek(CarbonInterface::MONDAY);
            $endOfWeek = Carbon::now()->subWeek()->endOfWeek(CarbonInterface::SUNDAY);
        }

        // 3. O resto da lógica de busca e processamento continua a mesma.
        $membros = User::with([
            'submissions' => fn($q) => $q->where('status', 'Aprovada')->whereBetween('created_at', [$startOfWeek, $endOfWeek]),
            'absences' => fn($q) => $q->where('status', 'Aprovada')->where('start_date', '<=', $endOfWeek)->where('end_date', '>=', $startOfWeek),
        ])->get();

        $relatorioIndividual = $membros->map(function ($membro) use ($startOfWeek, $endOfWeek) {
            $diasDeAusencia = 0;
            $periodoRelatorio = CarbonPeriod::create($startOfWeek, $endOfWeek);
            foreach ($membro->absences as $absence) {
                $periodoAusencia = CarbonPeriod::create($absence->start_date, $absence->end_date);
                foreach ($periodoRelatorio as $dia) {
                    if ($periodoAusencia->contains($dia) && !$dia->isSunday()) {
                        $diasDeAusencia++;
                    }
                }
            }

            $diasUteis = 6 - $diasDeAusencia;
            $metaSemanal = $membro->required_prints * ($diasUteis > 0 ? $diasUteis : 0);
            $printsAprovados = $membro->submissions->count();

            $desempenho = 'Insuficiente';
            if ($metaSemanal === 0) { $desempenho = 'N/A'; }
            elseif ($printsAprovados >= $metaSemanal) { $desempenho = 'Excelente'; }
            elseif ($printsAprovados >= $metaSemanal * 0.7) { $desempenho = 'Bom'; }
            elseif ($printsAprovados > 0) { $desempenho = 'Regular'; }

            return [ 'name' => $membro->name, 'rank' => $membro->rank, 'meta_semanal' => $metaSemanal, 'prints_aprovados' => $printsAprovados, 'desempenho' => $desempenho ];
        });

        $textoFormatado = $this->formatarRelatorioEmMarkdown($relatorioIndividual->sortBy('name'), $startOfWeek, $endOfWeek);

        return Inertia::render('Interno/Relatorios/Gerar', [
            'relatorioTexto' => $textoFormatado,
            // Envia a data selecionada de volta para o frontend.
            'selectedDate' => $startOfWeek->format('Y-m-d'),
        ]);
    }

    private function formatarRelatorioEmMarkdown($relatorio, $inicio, $fim): string
    {
        // ... (esta função não precisa de alterações) ...
        $texto = "## 📋 RELATÓRIO SEMANAL DE DESEMPENHO 📋\n";
        $texto .= "**Período:** " . $inicio->format('d/m/Y') . " a " . $fim->format('d/m/Y') . "\n";
        $texto .= "--------------------------------------------------\n\n";

        $grupos = $relatorio->groupBy('desempenho');
        $categorias = ['Excelente', 'Bom', 'Regular', 'Insuficiente', 'N/A'];

        foreach ($categorias as $categoria) {
            if ($grupos->has($categoria)) {
                $texto .= "### ✅ Desempenho: $categoria\n";
                foreach ($grupos[$categoria] as $membro) {
                    $texto .= "- **" . $membro['rank'] . " " . $membro['name'] . "**";
                    if ($categoria !== 'N/A') {
                        $texto .= " | Prints: " . $membro['prints_aprovados'] . "/" . $membro['meta_semanal'] . "\n";
                    } else {
                        $texto .= " | Meta: N/A\n";
                    }
                }
                $texto .= "\n";
            }
        }

        $texto .= "--------------------------------------------------\n";
        $texto .= "*Relatório gerado automaticamente em: " . Carbon::now()->format('d/m/Y H:i:s') . "*\n";

        return $texto;
    }
}
