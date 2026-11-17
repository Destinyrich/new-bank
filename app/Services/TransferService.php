<?php

namespace App\Services;

use App\Models\Beneficiary;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TransferService
{
    public static function charge(float $amount, float $fixed, float $percent): float
    {
        return round($fixed + $amount * $percent / 100, 2);
    }

    public static function ownLimits(): array
    {
        return [
            'min' => (float) setting('own_min', 1), 'max' => (float) setting('own_max', 5000),
            'daily' => (float) setting('own_daily', 10000), 'monthly' => (float) setting('own_monthly', 50000),
            'dcount' => (int) setting('own_daily_count', 20), 'mcount' => (int) setting('own_monthly_count', 100),
            'fixed' => (float) setting('own_fixed', 1), 'percent' => (float) setting('own_percent', 1),
        ];
    }

    public static function wireLimits(): array
    {
        return [
            'min' => (float) setting('wire_min', 1), 'max' => (float) setting('wire_max', 10000),
            'daily' => (float) setting('wire_daily', 100000), 'monthly' => (float) setting('wire_monthly', 100000),
            'dcount' => (int) setting('wire_daily_count', 10), 'mcount' => (int) setting('wire_monthly_count', 50),
            'fixed' => (float) setting('wire_fixed', 0), 'percent' => (float) setting('wire_percent', 2),
        ];
    }

    public static function bankLimits($bank): array
    {
        return [
            'min' => (float) $bank->min_limit, 'max' => (float) $bank->max_limit,
            'daily' => (float) $bank->daily_limit, 'monthly' => (float) $bank->monthly_limit,
            'dcount' => (int) $bank->daily_count, 'mcount' => (int) $bank->monthly_count,
            'fixed' => (float) $bank->fixed_charge, 'percent' => (float) $bank->percent_charge,
        ];
    }

    private static function check(User $user, string $type, ?int $bankId, float $amount, array $lim): float
    {
        if ($amount < $lim['min'] || $amount > $lim['max']) {
            throw new BankException(__('Amount must be between :min and :max.', ['min' => money($lim['min']), 'max' => money($lim['max'])]));
        }
        $q = Transfer::where('user_id', $user->id)->where('type', $type)->where('status', '!=', 2);
        if ($bankId) {
            $q->where('bank_id', $bankId);
        }
        $day = (clone $q)->whereDate('created_at', today());
        $month = (clone $q)->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month);

        if ($day->count() >= $lim['dcount'] || $month->count() >= $lim['mcount']) {
            throw new BankException(__('You have reached the transfer count limit.'));
        }
        if ((float) $day->sum('amount') + $amount > $lim['daily']) {
            throw new BankException(__('This would exceed your daily transfer limit of :n.', ['n' => money($lim['daily'])]));
        }
        if ((float) $month->sum('amount') + $amount > $lim['monthly']) {
            throw new BankException(__('This would exceed your monthly transfer limit of :n.', ['n' => money($lim['monthly'])]));
        }

        $charge = self::charge($amount, $lim['fixed'], $lim['percent']);
        if ((float) $user->balance < $amount + $charge) {
            throw new BankException(__('Insufficient balance. You need :n including the charge.', ['n' => money($amount + $charge)]));
        }

        return $charge;
    }

    /** Instant transfer to another account at this bank. */
    public static function own(User $user, Beneficiary $b, float $amount): Transfer
    {
        $receiver = User::where('account_number', $b->account_number)->first();
        if (! $receiver || $receiver->id === $user->id || ! $receiver->status) {
            throw new BankException(__('The recipient account is not available.'));
        }
        $charge = self::check($user, 'own', null, $amount, self::ownLimits());

        return DB::transaction(function () use ($user, $receiver, $b, $amount, $charge) {
            $trx = trx_no();
            Ledger::debit($user, $amount + $charge, "Transferred to {$receiver->name} ({$receiver->account_number})", 'own_bank_transfer', $trx, $charge);
            Ledger::credit($receiver, $amount, "Received from {$user->name} ({$user->account_number})", 'received_money', $trx);
            notify_user($receiver, __('Money received'), 'You received ' . money($amount) . " from {$user->name}.");

            return Transfer::create([
                'user_id' => $user->id, 'type' => 'own', 'receiver_id' => $receiver->id, 'trx' => $trx,
                'amount' => $amount, 'charge' => $charge, 'recipient_name' => $receiver->name,
                'account_number' => $receiver->account_number, 'bank_name' => setting('site_name', 'Online Bank'), 'status' => 1,
            ]);
        });
    }

    /** Transfer to another bank: debited now, completed by an admin. */
    public static function other(User $user, Beneficiary $b, float $amount): Transfer
    {
        $bank = $b->bank;
        if (! $bank || ! $bank->status) {
            throw new BankException(__('This bank is not available right now.'));
        }
        $charge = self::check($user, 'other', $bank->id, $amount, self::bankLimits($bank));

        return DB::transaction(function () use ($user, $b, $bank, $amount, $charge) {
            $trx = trx_no();
            Ledger::debit($user, $amount + $charge, "Transfer to {$b->account_name} at {$bank->name}", 'other_bank_transfer', $trx, $charge);

            return Transfer::create([
                'user_id' => $user->id, 'type' => 'other', 'bank_id' => $bank->id, 'trx' => $trx,
                'amount' => $amount, 'charge' => $charge, 'recipient_name' => $b->account_name,
                'account_number' => $b->account_number, 'bank_name' => $bank->name, 'status' => 0,
            ]);
        });
    }

    public static function wire(User $user, array $d, float $amount): Transfer
    {
        $charge = self::check($user, 'wire', null, $amount, self::wireLimits());

        return DB::transaction(function () use ($user, $d, $amount, $charge) {
            $trx = trx_no();
            Ledger::debit($user, $amount + $charge, "Wire transfer to {$d['full_name']}", 'wire_transfer', $trx, $charge);

            return Transfer::create([
                'user_id' => $user->id, 'type' => 'wire', 'trx' => $trx, 'amount' => $amount, 'charge' => $charge,
                'recipient_name' => $d['full_name'], 'account_number' => $d['account_number'], 'bank_name' => $d['swift_code_or_iban_number'],
                'details' => $d, 'status' => 0,
            ]);
        });
    }

    public static function approve(Transfer $t): void
    {
        if ($t->status != 0) {
            throw new BankException(__('This transfer has already been processed.'));
        }
        $t->update(['status' => 1, 'admin_feedback' => null]);
        $user = User::find($t->user_id);
        notify_user($user, __('Transfer completed'), "Your transfer {$t->trx} of " . money($t->amount) . ' has been completed.');
    }

    public static function reject(Transfer $t, string $feedback): void
    {
        if ($t->status != 0) {
            throw new BankException(__('This transfer has already been processed.'));
        }
        DB::transaction(function () use ($t, $feedback) {
            $t->update(['status' => 2, 'admin_feedback' => $feedback]);
            Ledger::credit(User::find($t->user_id), $t->amount + $t->charge, "Refund for transfer {$t->trx}", 'transfer_refund', $t->trx);
        });
        notify_user(User::find($t->user_id), __('Transfer rejected'), "Your transfer {$t->trx} was rejected and refunded. Reason: {$feedback}");
    }
}
