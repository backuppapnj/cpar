<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Layanan',
                'description' => 'Corrective & Preventive Action terkait pelayanan kepada pencari keadilan',
            ],
            [
                'name' => 'Sarana dan Prasarana',
                'description' => 'Corrective & Preventive Action terkait fasilitas dan infrastruktur pengadilan',
            ],
            [
                'name' => 'Sumber Daya Manusia',
                'description' => 'Corrective & Preventive Action terkait kepegawaian dan kompetensi SDM',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
