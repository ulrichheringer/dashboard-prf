<?php
namespace Database\Seeders;

use App\Models\Absence;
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
        // Limpeza inicial
        Submission::query()->delete();
        DailyGoal::query()->delete();
        User::query()->delete();
        ActionType::query()->delete();

        // Tipos de Ação
        $abordagem = ActionType::create(['name' => 'Abordagem']);
        $perseguicao = ActionType::create(['name' => 'Perseguição']);
        $patrulhamento = ActionType::create(['name' => 'Patrulhamento']);

        // Usuários com cargos e metas variadas
        $admin = User::factory()->create(['name' => 'Admin Chefe', 'email' => 'admin@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Coronel', 'role' => 'Admin']);
        $tenente = User::factory()->create(['name' => 'Tenente-Coronel Ana', 'email' => 'tenente@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Tenente-Coronel', 'role' => 'Alto Comando']);
        $sargento = User::factory()->create(['name' => 'Sargento Silva', 'email' => 'sargento@exemplo.com', 'password' => Hash::make('password'), 'rank' => '1º Sargento', 'role' => 'Supervisão']);
        $cabo = User::factory()->create(['name' => 'Cabo Borges', 'email' => 'cabo@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Cabo', 'role' => 'Membro']);
        $soldado = User::factory()->create(['name' => 'Soldado K.', 'email' => 'soldado@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Soldado', 'role' => 'Membro']);
        $aluno = User::factory()->create(['name' => 'Aluno-Soldado J.', 'email' => 'aluno@exemplo.com', 'password' => Hash::make('password'), 'rank' => 'Aluno Soldado', 'role' => 'Membro']);

        // Datas para referência
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $twoDaysAgo = Carbon::today()->subDays(2);

        // =====================================================================
        // CENÁRIOS DE TESTE DETALHADOS
        // =====================================================================

        // --- Sargento Silva (Meta: 5) ---
        // Cenário: Quase bateu a meta hoje, com alguns prints já aprovados e outros pendentes.
        DailyGoal::factory()->create(['user_id' => $sargento->id, 'date' => $today, 'status' => 'Pendente']);
        // 3 já aprovados
        Submission::factory(3)->create(['user_id' => $sargento->id, 'created_at' => $today, 'status' => 'Aprovada', 'action_type_id' => $abordagem->id]);
        // 2 pendentes para o supervisor analisar
        Submission::factory(2)->create(['user_id' => $sargento->id, 'created_at' => $today, 'status' => 'Pendente', 'action_type_id' => $perseguicao->id]);

        // --- Cabo Borges (Meta: 6) ---
        // Cenário: Bateu a meta ontem, e hoje tem um print negado e um pendente.
        DailyGoal::factory()->create(['user_id' => $cabo->id, 'date' => $yesterday, 'status' => 'Batida']);
        Submission::factory(6)->create(['user_id' => $cabo->id, 'created_at' => $yesterday, 'status' => 'Aprovada', 'action_type_id' => $patrulhamento->id]);

        DailyGoal::factory()->create(['user_id' => $cabo->id, 'date' => $today, 'status' => 'Pendente']);
        // 1 negado
        Submission::factory(1)->create(['user_id' => $cabo->id, 'created_at' => $today, 'status' => 'Negada', 'action_type_id' => $abordagem->id]);
        // 1 pendente para análise
        Submission::factory(1)->create(['user_id' => $cabo->id, 'created_at' => $today, 'status' => 'Pendente', 'action_type_id' => $perseguicao->id]);

        // --- Soldado K. (Meta: 6) ---
        // Cenário: Não enviou nada há 2 dias. O comando agendado deve pegar essa meta.
        DailyGoal::factory()->create(['user_id' => $soldado->id, 'date' => $twoDaysAgo, 'status' => 'Pendente']);

        // --- Tenente-Coronel Ana (Meta: 0) ---
        // Cenário: Não precisa enviar metas, mas enviou uma por engano.
        DailyGoal::factory()->create(['user_id' => $tenente->id, 'date' => $today, 'status' => 'Pendente']);
        Submission::factory(1)->create(['user_id' => $tenente->id, 'created_at' => $today, 'status' => 'Pendente', 'action_type_id' => $patrulhamento->id]);


        Absence::factory()->create([
            'user_id' => $cabo->id,
            'start_date' => Carbon::yesterday(),
            'end_date' => Carbon::today(),
            'reason' => 'Motivos pessoais.',
            'status' => 'Aprovada',
            'approved_by' => $admin->id, // Aprovado pelo Admin
        ]);
        // --- Aluno-Soldado J. (Meta: 7) ---
        // Cenário: Novo membro, nenhuma atividade ainda.
    }
}
