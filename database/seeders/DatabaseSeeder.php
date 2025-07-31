<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\DailyGoal;
use App\Models\Submission;
use App\Models\ActionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Limpar tabelas
        Submission::query()->delete();
        DailyGoal::query()->delete();
        User::query()->delete();
        ActionType::query()->delete();

        // Criar Tipos de Ação
        ActionType::create(['name' => 'Abordagem']);
        ActionType::create(['name' => 'Perseguição']);

        // Criar Usuários
        $admin = User::factory()->create([
            'name' => 'Admin Chefe', 'email' => 'admin@exemplo.com',
            'password' => Hash::make('password'), 'rank' => 'Coronel', 'role' => 'Admin'
        ]);
        $sargento = User::factory()->create([
            'name' => 'Sargento Silva', 'email' => 'sargento@exemplo.com', 'password' => Hash::make('password'),
            'rank' => '1º Sargento', 'role' => 'Supervisão'
        ]);
        $cabo = User::factory()->create([
            'name' => 'Cabo Borges', 'email' => 'cabo@exemplo.com', 'password' => Hash::make('password'),
            'rank' => 'Cabo', 'role' => 'Membro'
        ]);

        // Criar Metas e Prints para o Sargento Silva (Meta: 5)
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);

        // Segunda-feira: Meta Batida (6 prints)
        DailyGoal::factory()->create(['user_id' => $sargento->id, 'date' => $startOfWeek->copy()->addDays(0), 'status' => 'Batida']);
        Submission::factory(6)->create(['user_id' => $sargento->id, 'created_at' => $startOfWeek->copy()->addDays(0)]);

        // Terça-feira: Em Progresso (3 prints)
        DailyGoal::factory()->create(['user_id' => $sargento->id, 'date' => $startOfWeek->copy()->addDays(1), 'status' => 'Pendente']);
        Submission::factory(3)->create(['user_id' => $sargento->id, 'created_at' => $startOfWeek->copy()->addDays(1)]);

        // Quarta-feira: Ausente
        DailyGoal::factory()->create(['user_id' => $sargento->id, 'date' => $startOfWeek->copy()->addDays(2), 'status' => 'Ausente']);

        // Outras metas para os outros membros para a lista de membros funcionar
        DailyGoal::factory()->create(['user_id' => $admin->id, 'date' => $startOfWeek->copy()->addDays(0), 'status' => 'Batida']);
        DailyGoal::factory()->create(['user_id' => $cabo->id, 'date' => $startOfWeek->copy()->addDays(1), 'status' => 'Não Batida']);
    }
}
