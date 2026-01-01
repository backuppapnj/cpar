<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Kepaniteraan',
                'description' => 'Kepaniteraan Pengadilan Agama Penajam',
                'children' => [
                    ['name' => 'Panitera Muda Permohonan', 'description' => 'Menangani perkara permohonan'],
                    ['name' => 'Panitera Muda Gugatan', 'description' => 'Menangani perkara gugatan'],
                    ['name' => 'Panitera Muda Hukum', 'description' => 'Menangani administrasi hukum'],
                ],
            ],
            [
                'name' => 'Kesekretariatan',
                'description' => 'Kesekretariatan Pengadilan Agama Penajam',
                'children' => [
                    ['name' => 'Sub Bagian Umum dan Keuangan', 'description' => 'Mengelola administrasi umum dan keuangan'],
                    ['name' => 'Sub Bagian Kepegawaian', 'description' => 'Mengelola kepegawaian'],
                ],
            ],
        ];

        foreach ($departments as $dept) {
            $parent = Department::create([
                'name' => $dept['name'],
                'description' => $dept['description'],
            ]);

            if (isset($dept['children'])) {
                foreach ($dept['children'] as $child) {
                    Department::create([
                        'name' => $child['name'],
                        'description' => $child['description'],
                        'parent_id' => $parent->id,
                    ]);
                }
            }
        }
    }
}
