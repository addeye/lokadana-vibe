<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_dashboard_page_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('LokaDana');
    }

    public function test_dashboard_api_returns_json(): void
    {
        $response = $this->get('/api/dashboard');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'balance', 'income', 'expense', 'transactions', 'budgets',
        ]);
    }
}
