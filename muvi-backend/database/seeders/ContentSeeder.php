<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Content;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::query()->pluck('id')->values()->all();

        if (empty($categoryIds)) {
            $this->call(CategorySeeder::class);
            $categoryIds = Category::query()->pluck('id')->values()->all();
        }

        $contents = [
            [
                'title' => 'Neon Horizon',
                'description' => 'A near-future thriller where a rebel crew uncovers a hidden broadcast network.',
                'category_id' => $categoryIds[0],
                'release_year' => 2024,
                'duration' => 128,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-01/640/360',
            ],
            [
                'title' => 'City of Echoes',
                'description' => 'A detective drama that follows a city built on secrets, noise, and memory.',
                'category_id' => $categoryIds[1 % count($categoryIds)],
                'release_year' => 2023,
                'duration' => 52,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-02/640/360',
            ],
            [
                'title' => 'Wild Planet',
                'description' => 'Documentary series exploring remote ecosystems and the people protecting them.',
                'category_id' => $categoryIds[2 % count($categoryIds)],
                'release_year' => 2022,
                'duration' => 44,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-03/640/360',
            ],
            [
                'title' => 'Tiny Titans',
                'description' => 'A playful animated adventure made for kids with bright visuals and easy stories.',
                'category_id' => $categoryIds[3 % count($categoryIds)],
                'release_year' => 2021,
                'duration' => 24,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-04/640/360',
            ],
            [
                'title' => 'Final Whistle',
                'description' => 'A high-energy sports feature covering championship pressure and locker-room drama.',
                'category_id' => $categoryIds[4 % count($categoryIds)],
                'release_year' => 2024,
                'duration' => 96,
                'status' => 'inactive',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-05/640/360',
            ],
            [
                'title' => 'Metro Run',
                'description' => 'An action-packed chase through the underground rail system of a futuristic city.',
                'category_id' => $categoryIds[0],
                'release_year' => 2020,
                'duration' => 114,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-06/640/360',
            ],
            [
                'title' => 'Broken Signal',
                'description' => 'A limited series about a vanished analyst and the encrypted trail she left behind.',
                'category_id' => $categoryIds[1 % count($categoryIds)],
                'release_year' => 2024,
                'duration' => 48,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-07/640/360',
            ],
            [
                'title' => 'Ocean Depths',
                'description' => 'A visual documentary journey into deep-sea life and environmental preservation.',
                'category_id' => $categoryIds[2 % count($categoryIds)],
                'release_year' => 2023,
                'duration' => 55,
                'status' => 'inactive',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-08/640/360',
            ],
            [
                'title' => 'Rainbow Rocket',
                'description' => 'An upbeat kids comedy about a crew of friends building a backyard spaceship.',
                'category_id' => $categoryIds[3 % count($categoryIds)],
                'release_year' => 2022,
                'duration' => 27,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-09/640/360',
            ],
            [
                'title' => 'Arena Legends',
                'description' => 'Profiles of iconic athletes and the defining matches that shaped their careers.',
                'category_id' => $categoryIds[4 % count($categoryIds)],
                'release_year' => 2021,
                'duration' => 88,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-10/640/360',
            ],
            [
                'title' => 'Glass District',
                'description' => 'A stylish crime drama set inside a city tower where nobody is truly innocent.',
                'category_id' => $categoryIds[0],
                'release_year' => 2024,
                'duration' => 121,
                'status' => 'inactive',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-11/640/360',
            ],
            [
                'title' => 'Signal Lost',
                'description' => 'A mystery series where a late-night radio host receives calls from the past.',
                'category_id' => $categoryIds[1 % count($categoryIds)],
                'release_year' => 2020,
                'duration' => 46,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-12/640/360',
            ],
            [
                'title' => 'Nature Notes',
                'description' => 'Short-form documentary episodes focused on climate, wildlife, and conservation.',
                'category_id' => $categoryIds[2 % count($categoryIds)],
                'release_year' => 2024,
                'duration' => 32,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-13/640/360',
            ],
            [
                'title' => 'Bubble Town',
                'description' => 'A cheerful animated world with tiny heroes, silly inventions, and warm humor.',
                'category_id' => $categoryIds[3 % count($categoryIds)],
                'release_year' => 2023,
                'duration' => 22,
                'status' => 'inactive',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-14/640/360',
            ],
            [
                'title' => 'Match Point',
                'description' => 'A behind-the-scenes look at the pressure, strategy, and drama of elite tennis.',
                'category_id' => $categoryIds[4 % count($categoryIds)],
                'release_year' => 2022,
                'duration' => 90,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-15/640/360',
            ],
            [
                'title' => 'After Midnight',
                'description' => 'An urban thriller that follows one night and three lives colliding in real time.',
                'category_id' => $categoryIds[0],
                'release_year' => 2021,
                'duration' => 109,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-16/640/360',
            ],
            [
                'title' => 'The Long Game',
                'description' => 'A serialized drama about ambition, loyalty, and hidden rivalries inside a company.',
                'category_id' => $categoryIds[1 % count($categoryIds)],
                'release_year' => 2024,
                'duration' => 50,
                'status' => 'inactive',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-17/640/360',
            ],
            [
                'title' => 'Earth Makers',
                'description' => 'A documentary celebrating builders, makers, and sustainable design solutions.',
                'category_id' => $categoryIds[2 % count($categoryIds)],
                'release_year' => 2021,
                'duration' => 61,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-18/640/360',
            ],
            [
                'title' => 'Pocket Explorers',
                'description' => 'A fun kids travel series that turns everyday places into mini adventures.',
                'category_id' => $categoryIds[3 % count($categoryIds)],
                'release_year' => 2024,
                'duration' => 26,
                'status' => 'active',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-19/640/360',
            ],
            [
                'title' => 'Victory Lane',
                'description' => 'A sports documentary about rival teams, intense training, and final moments.',
                'category_id' => $categoryIds[4 % count($categoryIds)],
                'release_year' => 2023,
                'duration' => 95,
                'status' => 'inactive',
                'thumbnail_url' => 'https://picsum.photos/seed/muvi-20/640/360',
            ],
        ];

        foreach ($contents as $content) {
            Content::create($content);
        }
    }
}
