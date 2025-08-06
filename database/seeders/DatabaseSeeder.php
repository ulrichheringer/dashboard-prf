<?php

namespace Database\Seeders;

use App\Models\Absence;
use App\Models\ActionType;
use App\Models\DailyGoal;
use App\Models\Submission;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with a rich set of test data.
     */
    public function run(): void
    {
        // Limpeza inicial completa
        Absence::query()->delete();
        Submission::query()->delete();
        DailyGoal::query()->delete();
        User::query()->delete();
        ActionType::query()->delete();

        // Tipos de Ação
        $abordagem = ActionType::create(['name' => 'Abordagem']);
        $perseguicao = ActionType::create(['name' => 'Perseguição']);
        $patrulhamento = ActionType::create(['name' => 'Patrulhamento Ostensivo']);
        $relatorio = ActionType::create(['name' => 'Relatório de Ocorrência']);

        // Datas de referência
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $twoDaysAgo = Carbon::today()->subDays(2);
        $threeDaysAgo = Carbon::today()->subDays(3);

        // =====================================================================
        // CRIAÇÃO DE USUÁRIOS COM NOVOS CARGOS E ROLES
        // =====================================================================

        // --- Alto Comando e Administração ---
        $diretor = User::factory()->create(['name' => 'Diretor Ulrich', 'email' => 'diretor@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Diretor', 'role' => 'Admin']);
        $delegadoGeral = User::factory()->create(['name' => 'Delegado Geral Silva', 'email' => 'geral@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Delegado Geral', 'role' => 'Alto Comando']);
        $delegado = User::factory()->create(['name' => 'Delegado Borges', 'email' => 'delegado@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Delegado', 'role' => 'Alto Comando']);

        // --- Baixo Comando e Supervisão ---
        $capitao = User::factory()->create(['name' => 'Capitão Nascimento', 'email' => 'capitao@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Capitão', 'role' => 'Baixo Comando']);
        $tenente = User::factory()->create(['name' => 'Tenente Ana', 'email' => 'tenente@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Tenente', 'role' => 'Supervisão']);
        $subtenente = User::factory()->create(['name' => 'Sub-Tenente Matias', 'email' => 'subtenente@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Sub-Tenente', 'role' => 'Corregedoria']);

        // --- Aspirantes ---
        User::factory()->create(['name' => 'Aspirante I Mendes', 'email' => 'asp1@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Aspirante I', 'role' => 'Membro']);
        $aspirante2 = User::factory()->create(['name' => 'Aspirante II Costa', 'email' => 'asp2@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Aspirante II', 'role' => 'Membro']);
        User::factory()->create(['name' => 'Aspirante III Lima', 'email' => 'asp3@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Aspirante III', 'role' => 'Membro']);

        // --- Agentes ---
        $agentePatrulha = User::factory()->create(['name' => 'Agente de Patrulha K.', 'email' => 'agente@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Agente de Patrulha', 'role' => 'Membro']);
        $oficialTransito = User::factory()->create(['name' => 'Oficial de Trânsito J.', 'email' => 'oficial@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Oficial de Trânsito', 'role' => 'Membro']);
        $agenteEstagiario = User::factory()->create(['name' => 'Agente Estagiário Neto', 'email' => 'estagiario@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Agente Estagiário', 'role' => 'Membro']);

        // --- Mais Membros para Volume ---
        for ($i = 1; $i <= 8; $i++) {
            User::factory()->create(['name' => "Membro Extra $i", 'email' => "membro$i@exemplo.com", 'password' => Hash::make('password'), 'rank' => 'Agente de Patrulha', 'role' => 'Membro']);
        }

        // =====================================================================
        // CENÁRIOS DE TESTE DETALHADOS
        // =====================================================================

        // --- Cenário 1: Tenente Ana (Supervisão) ---
        // Meta: 3. Bateu a meta ontem e tem 1 print pendente hoje.
        DailyGoal::factory()->create(['user_id' => $tenente->id, 'date' => $yesterday, 'status' => 'Batida']);
        Submission::factory(3)->create(['user_id' => $tenente->id, 'created_at' => $yesterday, 'status' => 'Aprovada', 'action_type_id' => $relatorio->id]);
        DailyGoal::factory()->create(['user_id' => $tenente->id, 'date' => $today, 'status' => 'Pendente']);
        Submission::factory(1)->create(['user_id' => $tenente->id, 'created_at' => $today, 'status' => 'Pendente', 'action_type_id' => $abordagem->id]);

        // --- Cenário 2: Aspirante II Costa ---
        // Meta: 4. Não bateu a meta há 2 dias e tem uma ausência aprovada para hoje e amanhã.
        DailyGoal::factory()->create(['user_id' => $aspirante2->id, 'date' => $twoDaysAgo, 'status' => 'Não Batida']);
        Submission::factory(2)->create(['user_id' => $aspirante2->id, 'created_at' => $twoDaysAgo, 'status' => 'Aprovada', 'action_type_id' => $perseguicao->id]);
        Absence::factory()->create(['user_id' => $aspirante2->id, 'start_date' => $today, 'end_date' => $today->copy()->addDay(), 'status' => 'Aprovada', 'approved_by' => $tenente->id]);

        // --- Cenário 3: Agente de Patrulha K. ---
        // Meta: 6. Bateu a meta há 3 dias, mas tem um pedido de ausência pendente para a próxima semana.
        DailyGoal::factory()->create(['user_id' => $agentePatrulha->id, 'date' => $threeDaysAgo, 'status' => 'Batida']);
        Submission::factory(7)->create(['user_id' => $agentePatrulha->id, 'created_at' => $threeDaysAgo, 'status' => 'Aprovada', 'action_type_id' => $patrulhamento->id]);
        Absence::factory()->create(['user_id' => $agentePatrulha->id, 'start_date' => $today->copy()->addDays(3), 'end_date' => $today->copy()->addDays(5), 'status' => 'Pendente']);

        // --- Cenário 4: Agente Estagiário Neto ---
        // Meta: 7. Novo membro, enviou 2 prints hoje que estão pendentes.
        DailyGoal::factory()->create(['user_id' => $agenteEstagiario->id, 'date' => $today, 'status' => 'Pendente']);
        Submission::factory(2)->create(['user_id' => $agenteEstagiario->id, 'created_at' => $today, 'status' => 'Pendente', 'action_type_id' => $abordagem->id]);
    }
}
