<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'wallet_id' => Wallet::factory(),
            'type' => fake()->randomElement(['income', 'expense']),
            'category' => fake()->randomElement([
                'Makan/Minum', 'Listrik/Air', 'Gaji', 'Investasi', 'Transportasi', 'Lainnya',
            ]),
            'amount' => fake()->numberBetween(1000, 10000000),
            'description' => fake()->optional()->sentence(5),
            'transaction_date' => fake()->date(),
        ];
    }
}
