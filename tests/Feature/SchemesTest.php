<?php

namespace Tests\Feature;

use App\Models\Dps;
use App\Models\DpsPlan;
use App\Models\Fdr;
use App\Models\FdrPlan;
use App\Models\LoanPlan;
use App\Services\BankException;
use App\Services\SchemeService;

class SchemesTest extends BankTestCase
{
    public function test_fdr_pays_profit_on_schedule_and_cannot_close_while_locked(): void
    {
        $u = $this->customer([], 1000);
        $plan = FdrPlan::where('name', 'Basic')->first();   // 10% every 30 days, 150 days lock-in
        $fdr = SchemeService::openFdr($u, $plan, 100);
        $this->assertSame('900.00', $u->fresh()->balance);

        $fdr->update(['next_installment_date' => today()->subDays(65)]);   // three payments are overdue
        $this->assertSame(3, SchemeService::processFdrs());
        $this->assertSame('930.00', $u->fresh()->balance);
        $this->assertSame(0, SchemeService::processFdrs(), 'running again must not pay twice');

        $this->expectException(BankException::class);
        SchemeService::closeFdr($fdr->fresh());
    }

    public function test_fdr_can_be_closed_after_the_lock_in(): void
    {
        $u = $this->customer([], 1000);
        $fdr = SchemeService::openFdr($u, FdrPlan::where('name', 'Basic')->first(), 100);
        $fdr->update(['locked_until' => today()->subDay()]);

        SchemeService::closeFdr($fdr->fresh());
        $this->assertSame('1000.00', $u->fresh()->balance);
        $this->assertSame(2, $fdr->fresh()->status);
    }

    public function test_fdr_amount_must_be_within_the_plan_limits(): void
    {
        $u = $this->customer([], 100000);
        $this->expectException(BankException::class);
        SchemeService::openFdr($u, FdrPlan::where('name', 'Basic')->first(), 5000);
    }

    public function test_dps_charges_first_installment_matures_and_pays_interest(): void
    {
        $u = $this->customer([], 1000);
        $plan = DpsPlan::create(['name' => 'T', 'per_installment' => 100, 'interval_days' => 30, 'total_installment' => 2, 'interest_rate' => 10]);
        $dps = SchemeService::openDps($u, $plan);
        $this->assertSame('900.00', $u->fresh()->balance);
        $this->assertSame(1, $dps->fresh()->given_installment);

        $dps->update(['next_installment_date' => today()]);
        $this->assertSame(1, SchemeService::processDps());
        $dps = $dps->fresh();
        $this->assertSame(2, $dps->status);                          // matured
        $this->assertSame(220.0, $dps->maturity_amount);             // 200 + 10%

        SchemeService::withdrawDps($dps);
        $this->assertSame('1020.00', $u->fresh()->balance);          // 800 left + 220
    }

    public function test_dps_late_installment_attracts_the_late_fee(): void
    {
        $u = $this->customer([], 1000);
        $dps = SchemeService::openDps($u, DpsPlan::create(['name' => 'T', 'per_installment' => 100, 'interval_days' => 30, 'total_installment' => 5, 'interest_rate' => 5]));
        $dps->update(['next_installment_date' => today()->subDays(10)]);   // past the 3-day grace

        SchemeService::processDps();
        $this->assertSame('798.00', $u->fresh()->balance);           // 900 - 100 - 2% fee
    }

    public function test_dps_early_withdrawal_returns_only_what_was_deposited(): void
    {
        $u = $this->customer([], 1000);
        $dps = SchemeService::openDps($u, DpsPlan::create(['name' => 'T', 'per_installment' => 100, 'interval_days' => 30, 'total_installment' => 5, 'interest_rate' => 50]));
        SchemeService::withdrawDps($dps);

        $this->assertSame('1000.00', $u->fresh()->balance);
    }

    public function test_loan_lifecycle_apply_approve_repay(): void
    {
        $u = $this->customer([], 500);
        $plan = LoanPlan::create(['name' => 'T', 'min_amount' => 100, 'max_amount' => 5000, 'per_installment_percent' => 50, 'interval_days' => 30, 'total_installment' => 2]);
        $loan = SchemeService::applyLoan($u, $plan, 1000);
        $this->assertSame(0, $loan->status);
        $this->assertSame('500.00', $u->fresh()->balance, 'nothing is paid out before approval');

        SchemeService::approveLoan($loan);
        $this->assertSame('1500.00', $u->fresh()->balance);

        SchemeService::payLoanInstallment($loan->fresh());
        SchemeService::payLoanInstallment($loan->fresh());
        $this->assertSame(2, $loan->fresh()->status);                // paid off
        $this->assertSame('500.00', $u->fresh()->balance);
    }

    public function test_loan_outside_plan_limits_is_refused_and_rejection_pays_nothing(): void
    {
        $u = $this->customer();
        $plan = LoanPlan::first();
        try {
            SchemeService::applyLoan($u, $plan, 1);
            $this->fail('expected BankException');
        } catch (BankException $e) {
            $this->assertStringContainsString('between', $e->getMessage());
        }
        $loan = SchemeService::applyLoan($u, $plan, $plan->min_amount);
        SchemeService::rejectLoan($loan, 'no');
        $this->assertSame('0.00', $u->fresh()->balance);
    }
}
