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
        foreach (['General', 'Rust', 'C/C++', 'Golang', 'Web', 'NodeJS', 'Security', 'Hack', 'News'] as $category) {
            Category::create(['title' => $category]);
        }
    }
}
