<?php

namespace App\Services;

use App\Models\Dps;
use App\Models\DpsPlan;
use App\Models\Fdr;
use App\Models\FdrPlan;
use App\Models\Installment;
use App\Models\Loan;
use App\Models\LoanPlan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/** Fixed deposits (FDR), deposit pension schemes (DPS) and loans. */
class SchemeService
{
    /* ================= FDR ================= */

    public static function openFdr(User $user, FdrPlan $plan, float $amount): Fdr
    {
        if (! $plan->status) {
            throw new BankException(__('This plan is not available.'));
        }
        if ($amount < $plan->min_amount || $amount > $plan->max_amount) {
            throw new BankException(__('Amount must be between :min and :max.', ['min' => money($plan->min_amount), 'max' => money($plan->max_amount)]));
        }

        return DB::transaction(function () use ($user, $plan, $amount) {
            $fdr = Fdr::create([
                'user_id' => $user->id, 'plan_id' => $plan->id, 'fdr_number' => num_no('FDR'),
                'amount' => $amount, 'interest_rate' => $plan->interest_rate, 'interval_days' => $plan->interval_days,
                'locked_days' => $plan->locked_days, 'status' => 1, 'locked_until' => today()->addDays($plan->locked_days),
                'next_installment_date' => today()->addDays($plan->interval_days),
            ]);
            Ledger::debit($user, $amount, "Opened {$plan->name} FDR {$fdr->fdr_number}", 'fdr_open');

            return $fdr;
        });
    }

    public static function closeFdr(Fdr $fdr): void
    {
        if ($fdr->status != 1) {
            throw new BankException(__('This FDR is already closed.'));
        }
        if ($fdr->is_locked) {
            throw new BankException(__('This FDR is locked until :d.', ['d' => fmt_date($fdr->locked_until)]));
        }
        DB::transaction(function () use ($fdr) {
            $fdr->update(['status' => 2, 'closed_at' => now(), 'next_installment_date' => null]);
            Ledger::credit($fdr->user, $fdr->amount, "Closed FDR {$fdr->fdr_number}", 'fdr_closed');
        });
    }

    public static function processFdrs(): int
    {
        $n = 0;
        Fdr::where('status', 1)->whereDate('next_installment_date', '<=', today())->each(function (Fdr $fdr) use (&$n) {
            DB::transaction(function () use ($fdr, &$n) {
                $count = $fdr->installments()->count();
                while ($fdr->next_installment_date && $fdr->next_installment_date->lte(today())) {
                    $profit = $fdr->profit_per_interval;
                    $fdr->installments()->create([
                        'number' => ++$count, 'due_date' => $fdr->next_installment_date, 'amount' => $profit, 'given_at' => now(),
                    ]);
                    Ledger::credit($fdr->user, $profit, "Profit from FDR {$fdr->fdr_number}", 'fdr_installment');
                    $fdr->profit_paid += $profit;
                    $fdr->next_installment_date = $fdr->next_installment_date->copy()->addDays($fdr->interval_days);
                    $n++;
                }
                $fdr->save();
            });
        });

        return $n;
    }

    /* ================= DPS ================= */

    public static function openDps(User $user, DpsPlan $plan): Dps
    {
        if (! $plan->status) {
            throw new BankException(__('This plan is not available.'));
        }

        return DB::transaction(function () use ($user, $plan) {
            $dps = Dps::create([
                'user_id' => $user->id, 'plan_id' => $plan->id, 'dps_number' => num_no('DPS'),
                'per_installment' => $plan->per_installment, 'interval_days' => $plan->interval_days,
                'total_installment' => $plan->total_installment, 'interest_rate' => $plan->interest_rate,
                'given_installment' => 0, 'status' => 1, 'next_installment_date' => today(),
            ]);
            self::payDpsInstallment($dps, 'dps_open');

            return $dps;
        });
    }

    private static function lateFee(float $installment, $dueDate): float
    {
        $grace = (int) setting('grace_days', 3);
        $percent = (float) setting('late_fee_percent', 2);
        if ($percent <= 0 || ! $dueDate || $dueDate->copy()->addDays($grace)->gte(today())) {
            return 0;
        }

        return round($installment * $percent / 100, 2);
    }

    /** Charge the next DPS instalment (including any late fee). */
    public static function payDpsInstallment(Dps $dps, string $remark = 'dps_installment'): void
    {
        if ($dps->status != 1 || $dps->is_matured) {
            throw new BankException(__('Nothing to pay on this DPS.'));
        }
        $fee = self::lateFee((float) $dps->per_installment, $dps->next_installment_date);
        $due = $dps->next_installment_date;

        DB::transaction(function () use ($dps, $fee, $due, $remark) {
            Ledger::debit($dps->user, $dps->per_installment + $fee, "DPS {$dps->dps_number} installment " . ($dps->given_installment + 1), $remark, null, $fee);
            $dps->given_installment++;
            $dps->installments()->create([
                'number' => $dps->given_installment, 'due_date' => $due, 'amount' => $dps->per_installment,
                'delay_charge' => $fee, 'given_at' => now(),
            ]);
            if ($dps->is_matured) {
                $dps->status = 2;
                $dps->next_installment_date = null;
            } else {
                $dps->next_installment_date = $due->copy()->addDays($dps->interval_days);
            }
            $dps->save();
        });
    }

    public static function dpsWithdrawAmount(Dps $dps): float
    {
        return $dps->is_matured ? $dps->maturity_amount : $dps->given_amount;
    }

    public static function withdrawDps(Dps $dps): float
    {
        if ($dps->status == 3) {
            throw new BankException(__('This DPS is already closed.'));
        }
        $amount = self::dpsWithdrawAmount($dps);
        DB::transaction(function () use ($dps, $amount) {
            $dps->update(['status' => 3, 'closed_at' => now(), 'next_installment_date' => null]);
            Ledger::credit($dps->user, $amount, "Withdrawn DPS {$dps->dps_number}", 'dps_withdraw');
        });

        return $amount;
    }

    public static function processDps(): int
    {
        $n = 0;
        Dps::where('status', 1)->whereDate('next_installment_date', '<=', today())->each(function (Dps $dps) use (&$n) {
            try {
                self::payDpsInstallment($dps);
                $n++;
            } catch (BankException $e) {
                // Insufficient balance: it will be retried on the next run and a late fee applies after the grace period.
            }
        });

        return $n;
    }

    /* ================= Loans ================= */

    public static function applyLoan(User $user, LoanPlan $plan, float $amount): Loan
    {
        if (! $plan->status) {
            throw new BankException(__('This plan is not available.'));
        }
        if ($amount < $plan->min_amount || $amount > $plan->max_amount) {
            throw new BankException(__('Amount must be between :min and :max.', ['min' => money($plan->min_amount), 'max' => money($plan->max_amount)]));
        }

        return Loan::create([
            'user_id' => $user->id, 'plan_id' => $plan->id, 'loan_number' => num_no('LN'), 'amount' => $amount,
            'per_installment' => round($amount * $plan->per_installment_percent / 100, 2), 'percent' => $plan->per_installment_percent,
            'interval_days' => $plan->interval_days, 'total_installment' => $plan->total_installment, 'status' => 0,
        ]);
    }

    public static function approveLoan(Loan $loan): void
    {
        if ($loan->status != 0) {
            throw new BankException(__('This loan has already been processed.'));
        }
        DB::transaction(function () use ($loan) {
            $loan->update([
                'status' => 1, 'approved_at' => now(), 'admin_feedback' => null,
                'next_installment_date' => today()->addDays($loan->interval_days),
            ]);
            Ledger::credit($loan->user, $loan->amount, "Loan {$loan->loan_number} disbursed", 'loan_taken');
        });
        notify_user($loan->user, __('Loan approved'), "Your loan {$loan->loan_number} of " . money($loan->amount) . ' has been approved and credited to your account.');
    }

    public static function rejectLoan(Loan $loan, string $feedback): void
    {
        if ($loan->status != 0) {
            throw new BankException(__('This loan has already been processed.'));
        }
        $loan->update(['status' => 3, 'admin_feedback' => $feedback]);
        notify_user($loan->user, __('Loan rejected'), "Your loan {$loan->loan_number} was rejected. Reason: {$feedback}");
    }

    public static function payLoanInstallment(Loan $loan): void
    {
        if ($loan->status != 1) {
            throw new BankException(__('Nothing to pay on this loan.'));
        }
        $due = $loan->next_installment_date;
        $fee = self::lateFee((float) $loan->per_installment, $due);

        DB::transaction(function () use ($loan, $due, $fee) {
            Ledger::debit($loan->user, $loan->per_installment + $fee, "Loan {$loan->loan_number} installment " . ($loan->given_installment + 1), 'loan_installment', null, $fee);
            $loan->given_installment++;
            $loan->installments()->create([
                'number' => $loan->given_installment, 'due_date' => $due, 'amount' => $loan->per_installment,
                'delay_charge' => $fee, 'given_at' => now(),
            ]);
            if ($loan->given_installment >= $loan->total_installment) {
                $loan->status = 2;
                $loan->next_installment_date = null;
            } else {
                $loan->next_installment_date = $due->copy()->addDays($loan->interval_days);
            }
            $loan->save();
        });
    }

    public static function processLoans(): int
    {
        $n = 0;
        Loan::where('status', 1)->whereDate('next_installment_date', '<=', today())->each(function (Loan $loan) use (&$n) {
            try {
                self::payLoanInstallment($loan);
                $n++;
            } catch (BankException $e) {
                // retried next run
            }
        });

        return $n;
    }

    /** Run everything the scheduler is responsible for. */
    public static function runAll(): array
    {
        $r = ['fdr_profits' => self::processFdrs(), 'dps_installments' => self::processDps(), 'loan_installments' => self::processLoans()];
        \App\Models\Setting::put('last_cron', now()->toDateTimeString());

        return $r;
    }
}
