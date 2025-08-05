<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DailyGoal;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UpdateMissedGoals extends Command
{
    protected $signature = 'app:update-missed-goals';
    protected $description = 'Atualiza o status para "Não Batida" das metas pendentes do dia anterior.';

    public function handle(): void
    {
        $yesterday = Carbon::yesterday()->toDateString();

        $updatedCount = DailyGoal::where('date', $yesterday)
            ->where('status', 'Pendente')
            ->update(['status' => 'Não Batida']);

        if ($updatedCount > 0) {
            $this->info($updatedCount . ' metas pendentes de ontem foram atualizadas para "Não Batida".');
            Log::info($updatedCount . ' metas pendentes de ontem foram atualizadas para "Não Batida".');
        } else {
            $this->info('Nenhuma meta pendente de ontem para atualizar.');
            Log::info('Nenhuma meta pendente de ontem para atualizar.');
        }
    }
}
