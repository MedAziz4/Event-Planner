<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AeEvent;
use App\Models\User;
use App\Models\AeCategory;
use Carbon\Carbon;

class AeEventSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $categories = AeCategory::all();

        $events = [
            [
                'title' => 'Conférence Tech 2025',
                'description' => 'Découvrez les dernières innovations technologiques lors de cette conférence exceptionnelle réunissant les meilleurs experts du domaine.',
                'start_date' => Carbon::now()->addDays(15)->setTime(9, 0),
                'end_date' => Carbon::now()->addDays(15)->setTime(17, 0),
                'place' => 'Centre de Congrès Paris',
                'price' => 150.00,
                'is_free' => false,
                'capacity' => 200,
                'status' => 'active',
            ],
            [
                'title' => 'Atelier Laravel Avancé',
                'description' => 'Apprenez les techniques avancées de développement avec Laravel. Session pratique avec exercices et projets réels.',
                'start_date' => Carbon::now()->addDays(7)->setTime(14, 0),
                'end_date' => Carbon::now()->addDays(7)->setTime(18, 0),
                'place' => 'École du Web, Lyon',
                'price' => 0,
                'is_free' => true,
                'capacity' => 30,
                'status' => 'active',
            ],
            [
                'title' => 'Concert Jazz Night',
                'description' => 'Soirée jazz avec les meilleurs musiciens internationaux. Ambiance chaleureuse garantie.',
                'start_date' => Carbon::now()->addDays(20)->setTime(20, 0),
                'end_date' => Carbon::now()->addDays(20)->setTime(23, 30),
                'place' => 'Le Blue Note, Marseille',
                'price' => 45.00,
                'is_free' => false,
                'capacity' => 150,
                'status' => 'active',
            ],
            [
                'title' => 'Marathon de Toulouse',
                'description' => 'Participez au marathon annuel de Toulouse. Parcours de 42km à travers la ville rose.',
                'start_date' => Carbon::now()->addDays(30)->setTime(8, 0),
                'end_date' => Carbon::now()->addDays(30)->setTime(14, 0),
                'place' => 'Toulouse Centre',
                'price' => 35.00,
                'is_free' => false,
                'capacity' => 500,
                'status' => 'active',
            ],
            [
                'title' => 'Festival des Arts',
                'description' => 'Week-end dédié aux arts visuels et performances artistiques. Entrée libre pour tous.',
                'start_date' => Carbon::now()->addDays(45)->setTime(10, 0),
                'end_date' => Carbon::now()->addDays(47)->setTime(22, 0),
                'place' => 'Parc des Expositions, Bordeaux',
                'price' => 0,
                'is_free' => true,
                'capacity' => 1000,
                'status' => 'active',
            ],
        ];

        foreach ($events as $index => $eventData) {
            AeEvent::create(array_merge($eventData, [
                'category_id' => $categories->random()->id,
                'created_by' => $admin->id,
            ]));
        }
    }
}