<?php

namespace App\Http\Middleware;

use App\Models\Wallet;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsureWalletSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->session()->get('token_identifier');

        if (! $token) {
            $token = (string) Str::uuid();
            $request->session()->put('token_identifier', $token);
        }

        $wallet = Wallet::firstOrCreate(
            ['token_identifier' => $token]
        );

        $request->merge(['wallet' => $wallet]);
        $request->setUserResolver(fn () => $wallet);

        return $next($request);
    }
}
