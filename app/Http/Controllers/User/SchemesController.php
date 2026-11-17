<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Dps;
use App\Models\DpsPlan;
use App\Models\Fdr;
use App\Models\FdrPlan;
use App\Models\Loan;
use App\Models\LoanPlan;
use App\Services\BankException;
use App\Services\SchemeService;
use Illuminate\Http\Request;

class SchemesController extends Controller
{
    private function authMode(): array
    {
        return ['auth_mode' => 'required|in:email,sms,pin'];
    }

    /* ---------------- FDR ---------------- */

    public function fdrPlans()
    {
        return view('user.fdr-plans', ['plans' => FdrPlan::where('status', true)->orderBy('min_amount')->get()]);
    }

    public function fdrApply(Request $request)
    {
        $data = $request->validate(['plan_id' => 'required|exists:fdr_plans,id', 'amount' => 'required|numeric|gt:0'] + $this->authMode());
        $plan = FdrPlan::findOrFail($data['plan_id']);
        if ($data['amount'] < $plan->min_amount || $data['amount'] > $plan->max_amount) {
            return back()->withInput()->with('error', __('Amount must be between :min and :max.', ['min' => money($plan->min_amount), 'max' => money($plan->max_amount)]));
        }
        if ($request->user()->balance < $data['amount']) {
            return back()->withInput()->with('error', __('Insufficient balance.'));
        }

        return AuthorizeController::begin($request, 'fdr.open', ['plan_id' => $plan->id, 'amount' => $data['amount']], __('Open :p FDR', ['p' => $plan->name]), (float) $data['amount']);
    }

    public function fdrIndex(Request $request)
    {
        $q = Fdr::with('plan')->where('user_id', $request->user()->id);
        if ($request->filled('search')) {
            $q->where('fdr_number', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $q->where('status', (int) $request->status);
        }
        $this->dateRange($q, $request);

        return view('user.fdr', ['fdrs' => $q->latest()->paginate(15)->withQueryString()]);
    }

    public function fdrShow(Request $request, Fdr $fdr)
    {
        abort_unless($fdr->user_id === $request->user()->id, 404);

        return view('user.fdr-show', ['fdr' => $fdr->load('plan'), 'installments' => $fdr->installments()->latest('due_date')->paginate(15)]);
    }

    public function fdrClose(Request $request, Fdr $fdr)
    {
        abort_unless($fdr->user_id === $request->user()->id, 404);
        try {
            SchemeService::closeFdr($fdr);
        } catch (BankException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('FDR closed. :a was returned to your balance.', ['a' => money($fdr->amount)]));
    }

    /* ---------------- DPS ---------------- */

    public function dpsPlans()
    {
        return view('user.dps-plans', ['plans' => DpsPlan::where('status', true)->orderBy('per_installment')->get()]);
    }

    public function dpsApply(Request $request)
    {
        $data = $request->validate(['plan_id' => 'required|exists:dps_plans,id'] + $this->authMode());
        $plan = DpsPlan::findOrFail($data['plan_id']);
        if ($request->user()->balance < $plan->per_installment) {
            return back()->withInput()->with('error', __('Insufficient balance for the first installment of :a.', ['a' => money($plan->per_installment)]));
        }

        return AuthorizeController::begin($request, 'dps.open', ['plan_id' => $plan->id], __('Open :p DPS', ['p' => $plan->name]), (float) $plan->per_installment);
    }

    public function dpsIndex(Request $request)
    {
        $q = Dps::with('plan')->where('user_id', $request->user()->id);
        if ($request->filled('search')) {
            $q->where('dps_number', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $q->where('status', (int) $request->status);
        }
        $this->dateRange($q, $request);

        return view('user.dps', ['list' => $q->latest()->paginate(15)->withQueryString()]);
    }

    public function dpsShow(Request $request, Dps $dps)
    {
        abort_unless($dps->user_id === $request->user()->id, 404);

        return view('user.dps-show', ['dps' => $dps->load('plan'), 'installments' => $dps->installments()->latest('number')->paginate(15)]);
    }

    public function dpsPay(Request $request, Dps $dps)
    {
        abort_unless($dps->user_id === $request->user()->id, 404);
        try {
            SchemeService::payDpsInstallment($dps);
        } catch (BankException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Installment paid.'));
    }

    public function dpsWithdraw(Request $request, Dps $dps)
    {
        abort_unless($dps->user_id === $request->user()->id, 404);
        try {
            $amount = SchemeService::withdrawDps($dps);
        } catch (BankException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('user.dps.index')->with('success', __(':a was returned to your balance.', ['a' => money($amount)]));
    }

    /* ---------------- Loans ---------------- */

    public function loanPlans()
    {
        return view('user.loan-plans', ['plans' => LoanPlan::where('status', true)->orderBy('min_amount')->get()]);
    }

    public function loanApply(Request $request)
    {
        $data = $request->validate(['plan_id' => 'required|exists:loan_plans,id', 'amount' => 'required|numeric|gt:0']);
        try {
            $loan = SchemeService::applyLoan($request->user(), LoanPlan::findOrFail($data['plan_id']), (float) $data['amount']);
        } catch (BankException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('user.loans.index')->with('success', __('Loan application :n submitted. We will review it shortly.', ['n' => $loan->loan_number]));
    }

    public function loanIndex(Request $request)
    {
        $q = Loan::with('plan')->where('user_id', $request->user()->id);
        if ($request->filled('search')) {
            $q->where('loan_number', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $q->where('status', (int) $request->status);
        }
        $this->dateRange($q, $request);

        return view('user.loans', ['loans' => $q->latest()->paginate(15)->withQueryString()]);
    }

    public function loanShow(Request $request, Loan $loan)
    {
        abort_unless($loan->user_id === $request->user()->id, 404);

        return view('user.loan-show', ['loan' => $loan->load('plan'), 'installments' => $loan->installments()->latest('number')->paginate(15)]);
    }

    public function loanPay(Request $request, Loan $loan)
    {
        abort_unless($loan->user_id === $request->user()->id, 404);
        try {
            SchemeService::payLoanInstallment($loan);
        } catch (BankException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('Installment paid.'));
    }
}
