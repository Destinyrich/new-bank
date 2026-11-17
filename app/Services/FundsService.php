<?php

namespace App\Services;

use App\Models\Deposit;
use App\Models\DepositMethod;
use App\Models\User;
use App\Models\Withdrawal;
use App\Models\WithdrawMethod;
use Illuminate\Support\Facades\DB;

class FundsService
{
    public static function charge(float $amount, $method): float
    {
        return round((float) $method->fixed_charge + $amount * (float) $method->percent_charge / 100, 2);
    }

    private static function checkRange(float $amount, $method): void
    {
        if (! $method->status) {
            throw new BankException(__('This method is not available right now.'));
        }
        if ($amount < $method->min_amount || $amount > $method->max_amount) {
            throw new BankException(__('Amount must be between :min and :max.', ['min' => money($method->min_amount), 'max' => money($method->max_amount)]));
        }
    }

    /* ---------- deposits ---------- */

    public static function startDeposit(User $user, DepositMethod $method, float $amount): Deposit
    {
        self::checkRange($amount, $method);

        return Deposit::create([
            'user_id' => $user->id, 'method_id' => $method->id, 'trx' => trx_no(),
            'amount' => $amount, 'charge' => self::charge($amount, $method), 'status' => 0,
        ]);
    }

    public static function approveDeposit(Deposit $deposit): void
    {
        if (! in_array($deposit->status, [0, 2])) {
            throw new BankException(__('This deposit has already been processed.'));
        }
        DB::transaction(function () use ($deposit) {
            $user = $deposit->user;
            $deposit->update(['status' => 1, 'admin_feedback' => null]);
            Ledger::credit($user, $deposit->amount, 'Deposit via ' . $deposit->method->name, 'deposit', $deposit->trx, $deposit->charge);
            ReferralService::commission($user, (float) $deposit->amount);
        });
        notify_user($deposit->user, __('Deposit approved'), "Your deposit {$deposit->trx} of " . money($deposit->amount) . ' has been approved.');
    }

    public static function rejectDeposit(Deposit $deposit, string $feedback): void
    {
        if (! in_array($deposit->status, [0, 2])) {
            throw new BankException(__('This deposit has already been processed.'));
        }
        $deposit->update(['status' => 3, 'admin_feedback' => $feedback]);
        notify_user($deposit->user, __('Deposit rejected'), "Your deposit {$deposit->trx} was rejected. Reason: {$feedback}");
    }

    /* ---------- withdrawals ---------- */

    public static function requestWithdrawal(User $user, WithdrawMethod $method, float $amount, string $details): Withdrawal
    {
        self::checkRange($amount, $method);
        $charge = self::charge($amount, $method);
        if ($charge >= $amount) {
            throw new BankException(__('Amount is too small to cover the withdrawal charge.'));
        }

        return DB::transaction(function () use ($user, $method, $amount, $details, $charge) {
            $trx = trx_no();
            Ledger::debit($user, $amount, 'Withdraw request via ' . $method->name, 'withdraw', $trx, $charge);

            return Withdrawal::create([
                'user_id' => $user->id, 'method_id' => $method->id, 'trx' => $trx,
                'amount' => $amount, 'charge' => $charge, 'account_details' => $details, 'status' => 2,
            ]);
        });
    }

    public static function approveWithdrawal(Withdrawal $w): void
    {
        if ($w->status != 2) {
            throw new BankException(__('This withdrawal has already been processed.'));
        }
        $w->update(['status' => 1, 'admin_feedback' => null]);
        notify_user($w->user, __('Withdrawal approved'), "Your withdrawal {$w->trx} has been approved and is on its way.");
    }

    public static function rejectWithdrawal(Withdrawal $w, string $feedback): void
    {
        if ($w->status != 2) {
            throw new BankException(__('This withdrawal has already been processed.'));
        }
        DB::transaction(function () use ($w, $feedback) {
            $w->update(['status' => 3, 'admin_feedback' => $feedback]);
            Ledger::credit($w->user, $w->amount, 'Withdraw refund for ' . $w->trx, 'withdraw_refund', $w->trx);
        });
        notify_user($w->user, __('Withdrawal rejected'), "Your withdrawal {$w->trx} was rejected and refunded. Reason: {$feedback}");
    }
}
