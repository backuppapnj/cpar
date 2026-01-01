<?php

namespace Database\Factories;

use App\Enums\CparStatus;
use App\Enums\UrgencyLevel;
use App\Models\Category;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cpar>
 */
class CparFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(CparStatus::cases());
        $urgency = fake()->randomElement(UrgencyLevel::cases());

        return [
            'ticket_number' => 'CPAR-'.fake()->unique()->numberBetween(1000, 9999),
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'root_cause' => fake()->optional()->paragraph(),
            'corrective_action' => fake()->optional()->paragraph(),
            'preventive_action' => fake()->optional()->paragraph(),
            'status' => $status,
            'urgency' => $urgency,
            'target_date' => fake()->dateTimeBetween('now', '+3 months'),
            'completed_at' => $status === CparStatus::Closed ? fake()->dateTimeBetween('-1 month', 'now') : null,
            'category_id' => Category::factory(),
            'reporter_id' => User::factory(),
            'department_id' => Department::factory(),
            'assigned_to' => fake()->boolean(70) ? User::factory() : null,
        ];
    }
}
