<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AeCategory;

class AeCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Conférence',
            'Atelier',
            'Concert',
            'Sport',
            'Festival',
            'Exposition',
            'Networking',
            'Formation',
        ];

        foreach ($categories as $category) {
            AeCategory::create(['name' => $category]);
        }
    }
}