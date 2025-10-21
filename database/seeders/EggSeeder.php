<?php

namespace Database\Seeders;

use App\Models\Egg;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EggSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eggs = [
            [
                'name' => 'Basic Egg',
                'description' => 'A simple egg that cracks easily',
                'image_url' => '/images/eggs/basic-egg.png',
                'required_clicks' => 10,
                'coin_reward' => 5,
                'is_premium' => false,
                'unlock_order' => 1,
            ],
            [
                'name' => 'Silver Egg',
                'description' => 'A shiny silver egg with better rewards',
                'image_url' => '/images/eggs/silver-egg.png',
                'required_clicks' => 25,
                'coin_reward' => 15,
                'is_premium' => false,
                'unlock_order' => 2,
            ],
            [
                'name' => 'Golden Egg',
                'description' => 'A precious golden egg that requires watching an ad to unlock',
                'image_url' => '/images/eggs/golden-egg.png',
                'required_clicks' => 50,
                'coin_reward' => 50,
                'is_premium' => true,
                'unlock_order' => 3,
            ],
            [
                'name' => 'Diamond Egg',
                'description' => 'The ultimate egg with amazing rewards',
                'image_url' => '/images/eggs/diamond-egg.png',
                'required_clicks' => 100,
                'coin_reward' => 150,
                'is_premium' => true,
                'unlock_order' => 4,
            ],
        ];

        foreach ($eggs as $egg) {
            Egg::create($egg);
        }
    }
}
