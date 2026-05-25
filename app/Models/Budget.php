<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = ['wallet_id', 'category', 'amount_limit', 'period'];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function utilizationPercentage(): float
    {
        [$year, $month] = explode('-', $this->period);

        $spent = Transaction::where('wallet_id', $this->wallet_id)
            ->where('category', $this->category)
            ->where('type', 'expense')
            ->whereYear('transaction_date', (int) $year)
            ->whereMonth('transaction_date', (int) $month)
            ->sum('amount');

        if ($this->amount_limit <= 0) {
            return 0;
        }

        return round(($spent / $this->amount_limit) * 100, 2);
    }
}
