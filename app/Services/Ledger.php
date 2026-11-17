<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Every balance movement goes through here so each one leaves a transaction record.
 * Call inside DB::transaction() when combining several moves.
 */
class Ledger
{
    public static function credit(User $user, float $amount, string $details, string $remark, ?string $trx = null, float $charge = 0): Transaction
    {
        return self::move($user, '+', $amount, $details, $remark, $trx, $charge);
    }

    public static function debit(User $user, float $amount, string $details, string $remark, ?string $trx = null, float $charge = 0): Transaction
    {
        return self::move($user, '-', $amount, $details, $remark, $trx, $charge);
    }

    private static function move(User $user, string $type, float $amount, string $details, string $remark, ?string $trx, float $charge): Transaction
    {
        $amount = round($amount, 2);

        return DB::transaction(function () use ($user, $type, $amount, $details, $remark, $trx, $charge) {
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($type === '-' && (float) $locked->balance < $amount) {
                throw new BankException(__('Insufficient balance.'));
            }

            $locked->balance = $type === '+'
                ? round((float) $locked->balance + $amount, 2)
                : round((float) $locked->balance - $amount, 2);
            $locked->save();

            $tx = Transaction::create([
                'user_id' => $locked->id,
                'amount' => $amount,
                'charge' => $charge,
                'post_balance' => $locked->balance,
                'trx_type' => $type,
                'trx' => $trx ?: trx_no(),
                'details' => $details,
                'remark' => $remark,
            ]);

            $user->balance = $locked->balance;

            return $tx;
        });
    }
}
