<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'name' => 'Grand Theft Auto V',
                'description' => 'Open world action-adventure game set in Los Santos',
                'price_per_week' => 50000,
                'download_link' => 'https://itch.io/games/gta5/download',
                'itchio_link' => 'https://itch.io/games/gta5',
                'github_link' => 'https://github.com/games/gta5',
                'stock' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Minecraft',
                'description' => 'Sandbox building game',
                'price_per_week' => 35000,
                'download_link' => 'https://itch.io/games/minecraft/download',
                'itchio_link' => 'https://itch.io/games/minecraft',
                'github_link' => 'https://github.com/games/minecraft',
                'stock' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Valorant',
                'description' => 'Tactical first-person shooter',
                'price_per_week' => 40000,
                'download_link' => 'https://itch.io/games/valorant/download',
                'itchio_link' => 'https://itch.io/games/valorant',
                'github_link' => 'https://github.com/games/valorant',
                'stock' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($games as $game) {
            Game::create($game);
        }
    }
}