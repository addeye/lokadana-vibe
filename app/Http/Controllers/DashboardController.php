<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function data()
    {
        $wallet = request()->get('wallet');
        $now = Carbon::now();

        $income = Transaction::where('wallet_id', $wallet->id)
            ->where('type', 'income')
            ->whereYear('transaction_date', $now->year)
            ->whereMonth('transaction_date', $now->month)
            ->sum('amount');

        $expense = Transaction::where('wallet_id', $wallet->id)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $now->year)
            ->whereMonth('transaction_date', $now->month)
            ->sum('amount');

        $budgets = Budget::where('wallet_id', $wallet->id)
            ->where('period', $now->format('Y-m'))
            ->get()
            ->map(fn ($b) => [
                'category' => $b->category,
                'limit' => (float) $b->amount_limit,
                'utilization' => $b->utilizationPercentage(),
            ]);

        $transactions = Transaction::where('wallet_id', $wallet->id)
            ->latest()
            ->take(50)
            ->get()
            ->map(fn ($t) => [
                'id' => $t->id,
                'type' => $t->type,
                'category' => $t->category,
                'amount' => (float) $t->amount,
                'description' => $t->description,
                'date' => $t->transaction_date->format('Y-m-d'),
            ]);

        return response()->json([
            'balance' => (float) $wallet->balance_cache,
            'income' => (float) $income,
            'expense' => (float) $expense,
            'transactions' => $transactions,
            'budgets' => $budgets,
        ]);
    }

    public function exportCsv()
    {
        $wallet = request()->get('wallet');
        $now = Carbon::now();

        $transactions = Transaction::where('wallet_id', $wallet->id)
            ->whereYear('transaction_date', $now->year)
            ->whereMonth('transaction_date', $now->month)
            ->orderBy('transaction_date', 'desc')
            ->get();

        $label = $now->format('Y-m');

        $csv = "Tanggal,Tipe,Kategori,Jumlah,Catatan\n";

        foreach ($transactions as $t) {
            $desc = str_replace('"', '""', $t->description ?? '');
            $csv .= sprintf(
                "%s,%s,%s,%s,\"%s\"\n",
                $t->transaction_date->format('Y-m-d'),
                $t->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                $t->category,
                number_format($t->amount, 2, ',', '.'),
                $desc
            );
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-keuangan-'.$label.'.csv"',
        ]);
    }
}
