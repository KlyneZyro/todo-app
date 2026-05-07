<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Create some starter categories
        $categories = [
            ['name' => 'School',   'color' => '#3b82f6'],
            ['name' => 'Personal', 'color' => '#10b981'],
            ['name' => 'Work',     'color' => '#f59e0b'],
            ['name' => 'Projects', 'color' => '#8b5cf6'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat); // Eloquent mass insert
        }
    }
}
