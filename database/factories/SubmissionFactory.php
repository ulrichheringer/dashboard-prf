<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\ActionType;

class SubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'action_type_id' => 1, // Assume que o ActionType com ID 1 existe
            'file_path' => 'prints/placeholder.jpg',
            'status' => 'Aprovada',
        ];
    }
}
