<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Wallet;
use Tests\TestCase;

class BudgetTest extends TestCase
{
    private function withWallet(Wallet $wallet): static
    {
        return $this->withSession(['token_identifier' => $wallet->token_identifier]);
    }

    public function test_can_create_budget(): void
    {
        $wallet = Wallet::factory()->create();

        $response = $this->withWallet($wallet)->post('/budgets', [
            'category' => 'Makan/Minum',
            'amount_limit' => 2000000,
            'period' => now()->format('Y-m'),
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('budgets', [
            'wallet_id' => $wallet->id,
            'category' => 'Makan/Minum',
            'amount_limit' => 2000000,
        ]);
    }

    public function test_can_update_budget(): void
    {
        $wallet = Wallet::factory()->create();

        $this->withWallet($wallet)->post('/budgets', [
            'category' => 'Transportasi',
            'amount_limit' => 1000000,
            'period' => now()->format('Y-m'),
        ]);

        $this->withWallet($wallet)->post('/budgets', [
            'category' => 'Transportasi',
            'amount_limit' => 1500000,
            'period' => now()->format('Y-m'),
        ]);

        $budgets = Budget::where('wallet_id', $wallet->id)
            ->where('category', 'Transportasi')
            ->get();

        $this->assertCount(1, $budgets);
        $this->assertEquals(1500000, $budgets->first()->amount_limit);
    }

    public function test_utilization_percentage(): void
    {
        $wallet = Wallet::factory()->create();
        $this->withWallet($wallet);

        $this->post('/budgets', [
            'category' => 'Makan/Minum',
            'amount_limit' => 1000000,
            'period' => now()->format('Y-m'),
        ]);

        $this->post('/transactions', [
            'type' => 'expense',
            'category' => 'Makan/Minum',
            'amount' => 250000,
            'description' => null,
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $response = $this->get('/api/dashboard');
        $response->assertStatus(200);
        $budgets = $response->json('budgets');

        $this->assertNotEmpty($budgets);
        $makanBudget = collect($budgets)->firstWhere('category', 'Makan/Minum');
        $this->assertNotNull($makanBudget);
        $this->assertEquals(25, $makanBudget['utilization']);
    }
}
