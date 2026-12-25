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
        foreach (['Fiction', 'Science', 'Poetry', 'History', 'Reference', 'Drama', 'Politics', 'Folklore', 'Biography', 'Filipiniana'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
