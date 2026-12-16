<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Listrik' => '#C9952B',
            'Wifi' => '#4A6FA5',
            'Air & Galon' => '#2E8B8B',
            'Gas' => '#C2683A',
            'Kebersihan' => '#7A8B3A',
            'Belanja Dapur' => '#8E3B46',
            'Lainnya' => '#7D7870',
        ];

        foreach ($categories as $name => $color) {
            Category::updateOrCreate(['name' => $name], ['color' => $color]);
        }
    }
}
