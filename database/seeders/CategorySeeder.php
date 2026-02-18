<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    

    public function run(): void
    {
    Category::insert([
        ['name' => 'Pantai'],
        ['name' => 'Alam'],
        ['name' => 'Budaya'],
        ['name' => 'Kuliner'],
        ['name' => 'Diving'],
    ]);

}
}
