<?php

namespace App\Models;

use Database\Factories\WalletFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    /** @use HasFactory<WalletFactory> */
    use HasFactory;

    protected $fillable = ['token_identifier', 'balance_cache'];

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeByToken($query, string $token)
    {
        return $query->where('token_identifier', $token);
    }

    public function recalculateBalance(): void
    {
        $this->balance_cache = $this->transactions()
            ->selectRaw(
                "SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END) as balance"
            )
            ->value('balance') ?? 0;

        $this->saveQuietly();
    }
}
