<?php

namespace App\Services;

use App\Models\Topup;
use App\Models\TopupOperator;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TopupService
{
    public static function request(User $user, TopupOperator $op, string $mobile, float $amount): Topup
    {
        if (! $op->status || ! $op->country->status) {
            throw new BankException(__('This operator is not available.'));
        }
        if ($amount < $op->min_amount || $amount > $op->max_amount) {
            throw new BankException(__('Amount must be between :min and :max.', ['min' => money($op->min_amount), 'max' => money($op->max_amount)]));
        }

        return DB::transaction(function () use ($user, $op, $mobile, $amount) {
            $trx = trx_no();
            Ledger::debit($user, $amount, "Mobile top up to {$mobile} ({$op->name})", 'top_up', $trx);

            return Topup::create([
                'user_id' => $user->id, 'operator_id' => $op->id, 'trx' => $trx, 'mobile' => $mobile, 'amount' => $amount, 'status' => 2,
            ]);
        });
    }

    public static function approve(Topup $t): void
    {
        if ($t->status != 2) {
            throw new BankException(__('This top up has already been processed.'));
        }
        $t->update(['status' => 1, 'admin_feedback' => null]);
    }

    public static function reject(Topup $t, string $feedback): void
    {
        if ($t->status != 2) {
            throw new BankException(__('This top up has already been processed.'));
        }
        DB::transaction(function () use ($t, $feedback) {
            $t->update(['status' => 3, 'admin_feedback' => $feedback]);
            Ledger::credit($t->user, $t->amount, "Refund for top up {$t->trx}", 'top_up_refund', $t->trx);
        });
    }
}
