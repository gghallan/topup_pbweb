<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            [
                'name' => 'Mobile Legends',
                'slug' => 'mobile-legends',
                'logo' => 'logos/mobile-legends.png',
                'products' => [
                    ['name' => '86 Diamonds', 'price' => 22000],
                    ['name' => '172 Diamonds', 'price' => 44000],
                    ['name' => '257 Diamonds', 'price' => 65000],
                    ['name' => '706 Diamonds', 'price' => 175000],
                ],
            ],
            [
                'name' => 'Free Fire',
                'slug' => 'free-fire',
                'logo' => 'logos/free-fire.png',
                'products' => [
                    ['name' => '70 Diamonds', 'price' => 10000],
                    ['name' => '140 Diamonds', 'price' => 20000],
                    ['name' => '355 Diamonds', 'price' => 50000],
                    ['name' => '720 Diamonds', 'price' => 100000],
                ],
            ],
            [
                'name' => 'Genshin Impact',
                'slug' => 'genshin-impact',
                'logo' => 'logos/genshin-impact.png',
                'products' => [
                    ['name' => '60 Genesis Crystals', 'price' => 16000],
                    ['name' => '330 Genesis Crystals', 'price' => 79000],
                    ['name' => '1090 Genesis Crystals', 'price' => 249000],
                    ['name' => '2240 Genesis Crystals', 'price' => 479000],
                ],
            ],
        ];

        foreach ($catalog as $data) {
            $products = $data['products'];
            unset($data['products']);

            $game = Game::updateOrCreate(['slug' => $data['slug']], $data);

            foreach ($products as $product) {
                $game->products()->updateOrCreate(
                    ['name' => $product['name']],
                    ['price' => $product['price']]
                );
            }
        }
    }
}
