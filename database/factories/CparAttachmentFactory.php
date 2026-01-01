<?php

namespace Database\Factories;

use App\Models\Cpar;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CparAttachment>
 */
class CparAttachmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $extensions = ['pdf', 'jpg', 'png', 'docx', 'xlsx'];
        $extension = fake()->randomElement($extensions);
        $fileName = fake()->word().'.'.$extension;

        return [
            'cpar_id' => Cpar::factory(),
            'file_name' => $fileName,
            'file_path' => 'cpar-attachments/'.fake()->uuid().'/'.$fileName,
            'file_type' => 'application/'.$extension,
            'file_size' => fake()->numberBetween(1024, 5242880), // 1KB to 5MB
            'uploaded_by' => User::factory(),
        ];
    }
}
