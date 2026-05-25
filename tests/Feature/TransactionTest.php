<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\Wallet;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    private function withWallet(Wallet $wallet): static
    {
        return $this->withSession(['token_identifier' => $wallet->token_identifier]);
    }

    public function test_can_create_income_transaction(): void
    {
        $wallet = Wallet::factory()->create();

        $response = $this->withWallet($wallet)->post('/transactions', [
            'type' => 'income',
            'category' => 'Gaji',
            'amount' => 5000000,
            'description' => 'Gaji bulan Mei',
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('transactions', [
            'wallet_id' => $wallet->id,
            'type' => 'income',
            'amount' => 5000000,
        ]);
    }

    public function test_can_create_expense_transaction(): void
    {
        $wallet = Wallet::factory()->create();

        $response = $this->withWallet($wallet)->post('/transactions', [
            'type' => 'expense',
            'category' => 'Makan/Minum',
            'amount' => 50000,
            'description' => 'Makan siang',
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    public function test_amount_must_be_positive(): void
    {
        $wallet = Wallet::factory()->create();

        $response = $this->withWallet($wallet)->postJson('/transactions', [
            'type' => 'expense',
            'category' => 'Lainnya',
            'amount' => -100,
            'description' => 'Test',
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(422);
    }

    public function test_description_max_100_chars(): void
    {
        $wallet = Wallet::factory()->create();

        $response = $this->withWallet($wallet)->postJson('/transactions', [
            'type' => 'expense',
            'category' => 'Lainnya',
            'amount' => 1000,
            'description' => str_repeat('a', 101),
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(422);
    }

    public function test_category_must_be_whitelisted(): void
    {
        $wallet = Wallet::factory()->create();

        $response = $this->withWallet($wallet)->postJson('/transactions', [
            'type' => 'expense',
            'category' => 'InvalidCategory',
            'amount' => 1000,
            'description' => 'Test',
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(422);
    }

    public function test_can_delete_transaction(): void
    {
        $wallet = Wallet::factory()->create();
        $transaction = Transaction::factory()->create([
            'wallet_id' => $wallet->id,
        ]);

        $response = $this->withWallet($wallet)->delete("/transactions/{$transaction->id}");

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
    }

    public function test_balance_updates_after_transaction(): void
    {
        $wallet = Wallet::factory()->create();
        $this->withWallet($wallet);

        $this->post('/transactions', [
            'type' => 'income',
            'category' => 'Gaji',
            'amount' => 1000000,
            'description' => null,
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $this->post('/transactions', [
            'type' => 'expense',
            'category' => 'Makan/Minum',
            'amount' => 200000,
            'description' => null,
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $wallet->refresh();
        $this->assertEquals(800000, $wallet->balance_cache);
    }

    public function test_xss_sanitized_in_description(): void
    {
        $wallet = Wallet::factory()->create();

        $response = $this->withWallet($wallet)->post('/transactions', [
            'type' => 'expense',
            'category' => 'Lainnya',
            'amount' => 1000,
            'description' => '<script>alert("xss")</script>',
            'transaction_date' => now()->format('Y-m-d'),
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('transactions', [
            'description' => '<script>alert("xss")</script>',
        ]);
    }

    public function test_cannot_access_other_wallet_transactions(): void
    {
        $wallet1 = Wallet::factory()->create();
        $wallet2 = Wallet::factory()->create();
        $transaction = Transaction::factory()->create([
            'wallet_id' => $wallet2->id,
        ]);

        $response = $this->withWallet($wallet1)->delete("/transactions/{$transaction->id}");

        $response->assertStatus(404);
    }

    public function test_rate_limiter_blocks_excessive_requests(): void
    {
        $wallet = Wallet::factory()->create();

        $payload = [
            'type' => 'expense',
            'category' => 'Lainnya',
            'amount' => 1000,
            'description' => 'Test',
            'transaction_date' => now()->format('Y-m-d'),
        ];

        for ($i = 0; $i < 4; $i++) {
            $response = $this->withWallet($wallet)->post('/transactions', $payload);
        }

        $response->assertStatus(429);
    }
}
