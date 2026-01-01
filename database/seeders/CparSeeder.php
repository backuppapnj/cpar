<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Cpar;
use App\Models\CparApproval;
use App\Models\CparComment;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class CparSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing data
        $users = User::all();
        $departments = Department::whereNotNull('parent_id')->get(); // Get child departments
        $categories = Category::all();

        if ($users->isEmpty() || $departments->isEmpty() || $categories->isEmpty()) {
            $this->command->warn('Please run DepartmentSeeder, CategorySeeder, and create users first.');

            return;
        }

        // Create 10 sample CPARs
        Cpar::factory(10)
            ->create([
                'category_id' => fn () => $categories->random()->id,
                'reporter_id' => fn () => $users->random()->id,
                'department_id' => fn () => $departments->random()->id,
                'assigned_to' => fn () => $users->random()->id,
            ])
            ->each(function (Cpar $cpar) use ($users) {
                // Add 1-3 comments per CPAR
                CparComment::factory(rand(1, 3))->create([
                    'cpar_id' => $cpar->id,
                    'user_id' => fn () => $users->random()->id,
                ]);

                // Add 0-2 approvals per CPAR
                CparApproval::factory(rand(0, 2))->create([
                    'cpar_id' => $cpar->id,
                    'user_id' => fn () => $users->random()->id,
                ]);
            });
    }
}
