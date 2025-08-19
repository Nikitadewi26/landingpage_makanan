<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::create([
            'title' => 'Soup Bowl',
            'price' => 24.00,
            'image' => 'images/ricebowl.png',
        ]);

        Menu::create([
            'title' => 'Rice Bowl',
            'price' => 24.00,
            'image' => 'images/ricebowl.png',
        ]);

        Menu::create([
            'title' => 'Salad Bowl',
            'price' => 24.00,
            'image' => 'images/ricebowl.png',
        ]);
    }
}


