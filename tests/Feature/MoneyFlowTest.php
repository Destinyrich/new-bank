<?php

namespace Tests\Feature;

use App\Models\Beneficiary;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Services\BankException;
use App\Services\FundsService;
use App\Services\Ledger;

class MoneyFlowTest extends BankTestCase
{
    public function test_ledger_refuses_to_overdraw_and_records_balances(): void
    {
        $u = $this->customer([], 100);
        $this->expectException(BankException::class);
        try {
            Ledger::debit($u, 150, 'x', 'withdraw');
        } finally {
            $this->assertSame('100.00', $u->fresh()->balance);
            $this->assertDatabaseCount('transactions', 1);
        }
    }

    public function test_own_bank_transfer_moves_money_charges_fee_and_needs_the_pin(): void
    {
        $sender = $this->customer([], 1000);
        $receiver = $this->customer();
        $b = Beneficiary::create(['user_id' => $sender->id, 'type' => 'own', 'short_name' => 'R', 'account_number' => $receiver->account_number, 'account_name' => $receiver->name]);

        $this->actingAs($sender)->post(route('user.transfer.own.store'), ['beneficiary_id' => $b->id, 'amount' => 100, 'auth_mode' => 'pin'])->assertRedirect(route('user.authorize'));
        $this->post(route('user.authorize.confirm'), ['code' => '000000'])->assertSessionHasErrors('code');
        $this->assertSame('1000.00', $sender->fresh()->balance, 'nothing moves before authorization');

        $this->post(route('user.authorize.confirm'), ['code' => '123456'])->assertRedirect(route('user.transfer.history'));
        $this->assertSame('898.00', $sender->fresh()->balance);   // 100 + $1 fixed + 1%
        $this->assertSame('100.00', $receiver->fresh()->balance);
    }

    public function test_cannot_transfer_more_than_the_balance_or_the_limit(): void
    {
        $sender = $this->customer([], 50);
        $receiver = $this->customer();
        $b = Beneficiary::create(['user_id' => $sender->id, 'type' => 'own', 'short_name' => 'R', 'account_number' => $receiver->account_number, 'account_name' => 'R']);

        $this->actingAs($sender)->post(route('user.transfer.own.store'), ['beneficiary_id' => $b->id, 'amount' => 60, 'auth_mode' => 'pin'])->assertSessionHas('error');
        $this->actingAs($sender)->post(route('user.transfer.own.store'), ['beneficiary_id' => $b->id, 'amount' => 999999, 'auth_mode' => 'pin'])->assertSessionHas('error');
    }

    public function test_deposit_approval_credits_once_and_pays_referral_commission(): void
    {
        $referrer = $this->customer();
        $user = $this->customer(['ref_by' => $referrer->id]);
        $d = FundsService::startDeposit($user, \App\Models\DepositMethod::first(), 200);
        $d->update(['status' => 2, 'reference' => 'R']);

        $this->actingAs($this->admin(), 'admin')->post(route('admin.deposit.approve', $d))->assertSessionHas('success');
        $this->actingAs($this->admin(), 'admin')->post(route('admin.deposit.approve', $d))->assertSessionHas('error');

        $this->assertSame('200.00', $user->fresh()->balance);
        $this->assertSame('10.00', $referrer->fresh()->balance);    // level 1 = 5%
    }

    public function test_withdrawal_debits_then_refunds_when_rejected(): void
    {
        $u = $this->customer([], 500);
        $w = FundsService::requestWithdrawal($u, \App\Models\WithdrawMethod::first(), 200, 'acct');
        $this->assertSame('300.00', $u->fresh()->balance);

        FundsService::rejectWithdrawal($w, 'wrong details');
        $this->assertSame('500.00', $u->fresh()->balance);
        $this->assertSame(3, $w->fresh()->status);
    }

    public function test_other_bank_transfer_is_refunded_with_its_charge_when_rejected(): void
    {
        $u = $this->customer([], 500);
        $bank = \App\Models\OtherBank::first();
        $b = Beneficiary::create(['user_id' => $u->id, 'type' => 'other', 'bank_id' => $bank->id, 'short_name' => 'D', 'account_number' => '123', 'account_name' => 'Dad']);
        $t = \App\Services\TransferService::other($u, $b, 100);

        $this->assertLessThan(400, (float) $u->fresh()->balance);
        \App\Services\TransferService::reject($t, 'bank offline');
        $this->assertSame('500.00', $u->fresh()->balance);
    }
}
