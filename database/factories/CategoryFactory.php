<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            ['name' => 'Layanan', 'description' => 'Terkait pelayanan kepada pencari keadilan'],
            ['name' => 'Sarana dan Prasarana', 'description' => 'Terkait fasilitas dan infrastruktur'],
            ['name' => 'Sumber Daya Manusia', 'description' => 'Terkait kepegawaian dan kompetensi'],
        ];

        $category = fake()->randomElement($categories);

        return [
            'name' => $category['name'],
            'description' => $category['description'],
        ];
    }
}
