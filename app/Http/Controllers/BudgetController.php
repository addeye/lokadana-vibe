<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBudgetRequest;
use App\Models\Budget;
use Illuminate\Http\JsonResponse;

class BudgetController extends Controller
{
    public function store(StoreBudgetRequest $request): JsonResponse
    {
        $wallet = $request->get('wallet');

        $budget = Budget::updateOrCreate(
            [
                'wallet_id' => $wallet->id,
                'category' => $request->category,
                'period' => $request->period,
            ],
            ['amount_limit' => $request->amount_limit]
        );

        return response()->json([
            'success' => true,
            'message' => 'Anggaran berhasil disimpan',
            'budget' => [
                'category' => $budget->category,
                'limit' => (float) $budget->amount_limit,
                'period' => $budget->period,
                'utilization' => $budget->utilizationPercentage(),
            ],
        ]);
    }
}
