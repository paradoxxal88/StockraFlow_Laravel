<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'CPUs',         'icon' => 'cpu',        'description' => 'Processors and microchips'],
            ['name' => 'GPUs',         'icon' => 'monitor',    'description' => 'Graphics cards'],
            ['name' => 'RAM',          'icon' => 'layers',     'description' => 'Memory modules'],
            ['name' => 'Storage',      'icon' => 'hard-drive', 'description' => 'SSDs and HDDs'],
            ['name' => 'Motherboards', 'icon' => 'grid',       'description' => 'Main circuit boards'],
            ['name' => 'PSU',          'icon' => 'zap',        'description' => 'Power supply units'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
