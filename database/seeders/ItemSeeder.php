<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Item::create([
            'title' => 'Vintage 1980s Arcade Machine',
            'description' => 'Fully functional classic Pac-Man arcade cabinet.',
            'initial_price' => 500,
            'current_bid' => 550,
        ]);
    }
}
