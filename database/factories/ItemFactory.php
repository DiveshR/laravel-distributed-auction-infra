<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->words(3, true) . ' ' . $this->faker->randomElement(['Watch', 'Painting', 'Card', 'Comic', 'Guitar']),
            'description' => $this->faker->paragraph(2),
            'initial_price' => $this->faker->numberBetween(5000, 1000000), // Prices between $50 and $10,000 (in cents)
            'current_bid' => 0,
        ];
    }
}
