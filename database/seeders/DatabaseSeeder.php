<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->command->info('Starting mass database seeding for 30,000 items...');

        // We insert in 6 batches of 5,000 items to keep memory utilization low and fast
        for ($i = 0; $i < 6; $i++) {
            Item::factory()->count(5000)->create();
            $this->command->info('Inserted ' . (($i + 1) * 5000) . ' items...');
        }

        $this->command->info('🎉 Seeding successfully completed!');
    }
}
