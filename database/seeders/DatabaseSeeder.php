<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed departments and categories first
        $this->call([
            DepartmentSeeder::class,
            CategorySeeder::class,
        ]);

        // Create test users with different roles
        User::firstOrCreate(
            ['email' => 'admin@papenajam.go.id'],
            [
                'name' => 'Administrator',
                'password' => 'password',
                'email_verified_at' => now(),
                'nip' => '199001012020121001',
                'role' => UserRole::Admin,
                'department_id' => 1,
            ]
        );

        User::firstOrCreate(
            ['email' => 'ketua@papenajam.go.id'],
            [
                'name' => 'Ketua PA Penajam',
                'password' => 'password',
                'email_verified_at' => now(),
                'nip' => '198505102010121001',
                'role' => UserRole::Head,
                'department_id' => 1,
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff@papenajam.go.id'],
            [
                'name' => 'Staff PA Penajam',
                'password' => 'password',
                'email_verified_at' => now(),
                'nip' => '199505152018011001',
                'role' => UserRole::Staff,
                'department_id' => 2,
            ]
        );

        // Create additional test users
        User::factory(7)->create();

        // Seed CPAR data
        $this->call([
            CparSeeder::class,
        ]);
    }
}
