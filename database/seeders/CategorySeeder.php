<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    \App\Models\Category::create(['name' => 'Perfumes Masculinos', 'color' => 'blue']);
    \App\Models\Category::create(['name' => 'Perfumes Femininos', 'color' => 'pink']);
    \App\Models\Category::create(['name' => 'Açaí e Cremes', 'color' => 'purple']);
    \App\Models\Category::create(['name' => 'Adicionais/Doces', 'color' => 'orange']);
}
}
