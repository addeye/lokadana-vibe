<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;

class TransactionController extends Controller
{
    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $wallet = $request->get('wallet');

        $transaction = Transaction::create([
            'wallet_id' => $wallet->id,
            'type' => $request->type,
            'category' => $request->category,
            'amount' => $request->amount,
            'description' => $request->description,
            'transaction_date' => $request->transaction_date,
        ]);

        $wallet->recalculateBalance();

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil disimpan',
            'transaction' => [
                'id' => $transaction->id,
                'type' => $transaction->type,
                'category' => $transaction->category,
                'amount' => (float) $transaction->amount,
                'description' => $transaction->description,
                'date' => $transaction->transaction_date->format('Y-m-d'),
            ],
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $wallet = request()->get('wallet');

        $transaction = Transaction::where('wallet_id', $wallet->id)
            ->findOrFail($id);

        $transaction->delete();

        $wallet->recalculateBalance();

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dihapus',
        ]);
    }
}
