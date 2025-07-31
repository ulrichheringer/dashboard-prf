<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DailyGoalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Pega um usuário aleatório que já exista no banco de dados.
        $user = User::inRandomOrder()->first();

        // Lista de status possíveis para sortear.
        $statuses = ['Batida', 'Não Batida', 'Pendente', 'Ausente'];

        return [
            // Associa a meta a um usuário.
            'user_id' => $user->id,

            // Define a data. Vamos preencher isso dinamicamente no Seeder.
            'date' => $this->faker->date(),

            // Define a meta de prints. Vamos usar a lógica de cargos aqui.
            'required_prints' => 6, // Um valor padrão, vamos melhorar isso.

            // Sorteia um dos status da lista.
            'status' => $this->faker->randomElement($statuses),
        ];
    }
}
