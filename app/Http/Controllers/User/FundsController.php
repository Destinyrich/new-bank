<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\DepositMethod;
use App\Models\WithdrawMethod;
use App\Models\Withdrawal;
use App\Services\BankException;
use App\Services\FundsService;
use Illuminate\Http\Request;

class FundsController extends Controller
{
    /* ---------------- deposit ---------------- */

    public function depositForm()
    {
        return view('user.deposit', ['methods' => DepositMethod::where('status', true)->get()]);
    }

    public function depositInsert(Request $request)
    {
        $data = $request->validate(['method_id' => 'required|exists:deposit_methods,id', 'amount' => 'required|numeric|gt:0']);
        try {
            $d = FundsService::startDeposit($request->user(), DepositMethod::findOrFail($data['method_id']), (float) $data['amount']);
        } catch (BankException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('user.deposit.manual', $d->trx);
    }

    public function depositManual(Request $request, string $trx)
    {
        $d = Deposit::where('user_id', $request->user()->id)->where('trx', $trx)->whereIn('status', [0, 3])->firstOrFail();

        return view('user.deposit-manual', ['deposit' => $d->load('method')]);
    }

    public function depositManualSubmit(Request $request, string $trx)
    {
        $d = Deposit::where('user_id', $request->user()->id)->where('trx', $trx)->whereIn('status', [0, 3])->firstOrFail();
        $data = $request->validate([
            'reference' => 'required|string|max:150', 'note' => 'nullable|string|max:1000',
            'proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);
        if ($request->hasFile('proof')) {
            $data['proof'] = $request->file('proof')->store('proofs', 'public');
        }
        $d->update($data + ['status' => 2, 'admin_feedback' => null]);

        return redirect()->route('user.deposit.history')->with('success', __('Deposit submitted. We will credit your account once the payment is confirmed.'));
    }

    public function depositHistory(Request $request)
    {
        $q = Deposit::with('method')->where('user_id', $request->user()->id)->where('status', '!=', 0);
        if ($request->filled('search')) {
            $q->where('trx', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $q->where('status', (int) $request->status);
        }

        return view('user.deposit-history', ['deposits' => $q->latest()->paginate(15)->withQueryString()]);
    }

    /* ---------------- withdraw ---------------- */

    public function withdrawForm()
    {
        return view('user.withdraw', ['methods' => WithdrawMethod::where('status', true)->get()]);
    }

    public function withdrawSubmit(Request $request)
    {
        $data = $request->validate([
            'method_id' => 'required|exists:withdraw_methods,id', 'amount' => 'required|numeric|gt:0',
            'account_details' => 'required|string|max:1000', 'pin' => 'required|digits:6',
        ]);
        if (! \Illuminate\Support\Facades\Hash::check($data['pin'], $request->user()->pin)) {
            return back()->withInput()->withErrors(['pin' => __('That PIN is not correct.')]);
        }
        try {
            $w = FundsService::requestWithdrawal($request->user(), WithdrawMethod::findOrFail($data['method_id']), (float) $data['amount'], $data['account_details']);
        } catch (BankException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('user.withdraw.history')->with('success', __('Withdrawal requested. Reference :t', ['t' => $w->trx]));
    }

    public function withdrawHistory(Request $request)
    {
        $q = Withdrawal::with('method')->where('user_id', $request->user()->id);
        if ($request->filled('search')) {
            $q->where('trx', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $q->where('status', (int) $request->status);
        }

        return view('user.withdraw-history', ['withdrawals' => $q->latest()->paginate(15)->withQueryString()]);
    }
}
