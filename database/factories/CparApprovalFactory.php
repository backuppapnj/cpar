<?php

namespace Database\Factories;

use App\Models\Cpar;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CparApproval>
 */
class CparApprovalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'approved', 'rejected']);

        return [
            'cpar_id' => Cpar::factory(),
            'user_id' => User::factory(),
            'status' => $status,
            'comments' => fake()->optional()->paragraph(),
            'approved_at' => $status !== 'pending' ? fake()->dateTimeBetween('-1 month', 'now') : null,
        ];
    }
}
