<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\Dps;
use App\Models\Fdr;
use App\Models\Loan;
use App\Models\Topup;
use App\Models\Transaction;
use App\Models\Transfer;
use App\Models\Withdrawal;
use App\Services\BankException;
use App\Services\FundsService;
use App\Services\SchemeService;
use App\Services\TopupService;
use App\Services\TransferService;
use Illuminate\Http\Request;

/** Approval queues and reports. */
class FinanceController extends Controller
{
    private function search($q, Request $request, array $cols)
    {
        if ($s = trim((string) $request->query('search'))) {
            $q->where(function ($w) use ($s, $cols) {
                foreach ($cols as $c) {
                    $w->orWhere($c, 'like', "%$s%");
                }
                $w->orWhereHas('user', fn ($u) => $u->where('username', 'like', "%$s%")->orWhere('email', 'like', "%$s%"));
            });
        }

        return $q;
    }

    private function act(callable $fn, string $ok)
    {
        try {
            $fn();
        } catch (BankException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $ok);
    }

    /* ---------- deposits ---------- */

    public function deposits(Request $request, string $status = 'all')
    {
        $q = Deposit::with(['user', 'method']);
        $map = ['pending' => [2], 'approved' => [1], 'rejected' => [3], 'initiated' => [0], 'all' => [1, 2, 3]];
        $q->whereIn('status', $map[$status] ?? $map['all']);
        $this->search($q, $request, ['trx', 'reference']);

        return view('admin.deposits', ['rows' => $q->latest()->paginate(20)->withQueryString(), 'status' => $status]);
    }

    public function depositApprove(Deposit $deposit)
    {
        return $this->act(fn () => FundsService::approveDeposit($deposit), 'Deposit approved and credited.');
    }

    public function depositReject(Request $request, Deposit $deposit)
    {
        $d = $request->validate(['feedback' => 'required|string|max:1000']);

        return $this->act(fn () => FundsService::rejectDeposit($deposit, $d['feedback']), 'Deposit rejected.');
    }

    /* ---------- withdrawals ---------- */

    public function withdrawals(Request $request, string $status = 'all')
    {
        $q = Withdrawal::with(['user', 'method']);
        $map = ['pending' => [2], 'approved' => [1], 'rejected' => [3], 'all' => [1, 2, 3]];
        $q->whereIn('status', $map[$status] ?? $map['all']);
        $this->search($q, $request, ['trx']);

        return view('admin.withdrawals', ['rows' => $q->latest()->paginate(20)->withQueryString(), 'status' => $status]);
    }

    public function withdrawalApprove(Withdrawal $withdrawal)
    {
        return $this->act(fn () => FundsService::approveWithdrawal($withdrawal), 'Withdrawal approved.');
    }

    public function withdrawalReject(Request $request, Withdrawal $withdrawal)
    {
        $d = $request->validate(['feedback' => 'required|string|max:1000']);

        return $this->act(fn () => FundsService::rejectWithdrawal($withdrawal, $d['feedback']), 'Withdrawal rejected and refunded.');
    }

    /* ---------- transfers ---------- */

    public function transfers(Request $request)
    {
        $q = Transfer::query()->with('user');
        $map = ['pending' => 0, 'completed' => 1, 'rejected' => 2];
        if (isset($map[$request->status])) {
            $q->where('status', $map[$request->status]);
        }
        if (in_array($request->type, ['own', 'other', 'wire'])) {
            $q->where('type', $request->type);
        }
        $this->search($q, $request, ['trx', 'recipient_name', 'account_number']);

        return view('admin.transfers', ['rows' => $q->latest()->paginate(20)->withQueryString()]);
    }

    public function transferApprove(Transfer $transfer)
    {
        return $this->act(fn () => TransferService::approve($transfer), 'Transfer marked as completed.');
    }

    public function transferReject(Request $request, Transfer $transfer)
    {
        $d = $request->validate(['feedback' => 'required|string|max:1000']);

        return $this->act(fn () => TransferService::reject($transfer, $d['feedback']), 'Transfer rejected and refunded.');
    }

    /* ---------- top ups ---------- */

    public function topups(Request $request, string $status = 'all')
    {
        $q = Topup::with(['user', 'operator.country']);
        $map = ['pending' => [2], 'completed' => [1], 'rejected' => [3], 'all' => [1, 2, 3]];
        $q->whereIn('status', $map[$status] ?? $map['all']);
        $this->search($q, $request, ['trx', 'mobile']);

        return view('admin.topups', ['rows' => $q->latest()->paginate(20)->withQueryString(), 'status' => $status]);
    }

    public function topupApprove(Topup $topup)
    {
        return $this->act(fn () => TopupService::approve($topup), 'Top up marked as completed.');
    }

    public function topupReject(Request $request, Topup $topup)
    {
        $d = $request->validate(['feedback' => 'required|string|max:1000']);

        return $this->act(fn () => TopupService::reject($topup, $d['feedback']), 'Top up rejected and refunded.');
    }

    /* ---------- loans / fdr / dps ---------- */

    public function loans(Request $request, string $status = 'all')
    {
        $q = Loan::with(['user', 'plan']);
        $map = ['pending' => 0, 'running' => 1, 'paid' => 2, 'rejected' => 3];
        if (isset($map[$status])) {
            $q->where('status', $map[$status]);
        }
        $this->search($q, $request, ['loan_number']);

        return view('admin.loans', ['rows' => $q->latest()->paginate(20)->withQueryString(), 'status' => $status]);
    }

    public function loanShow(Loan $loan)
    {
        return view('admin.loan-show', ['loan' => $loan->load(['user', 'plan']), 'installments' => $loan->installments()->orderBy('number')->get()]);
    }

    public function loanApprove(Loan $loan)
    {
        return $this->act(fn () => SchemeService::approveLoan($loan), 'Loan approved and disbursed.');
    }

    public function loanReject(Request $request, Loan $loan)
    {
        $d = $request->validate(['feedback' => 'required|string|max:1000']);

        return $this->act(fn () => SchemeService::rejectLoan($loan, $d['feedback']), 'Loan rejected.');
    }

    public function fdrs(Request $request, string $status = 'all')
    {
        $q = Fdr::with(['user', 'plan']);
        $map = ['running' => 1, 'closed' => 2];
        if (isset($map[$status])) {
            $q->where('status', $map[$status]);
        }
        $this->search($q, $request, ['fdr_number']);

        return view('admin.fdrs', ['rows' => $q->latest()->paginate(20)->withQueryString(), 'status' => $status]);
    }

    public function dps(Request $request, string $status = 'all')
    {
        $q = Dps::with(['user', 'plan']);
        $map = ['running' => 1, 'matured' => 2, 'closed' => 3];
        if (isset($map[$status])) {
            $q->where('status', $map[$status]);
        }
        $this->search($q, $request, ['dps_number']);

        return view('admin.dps', ['rows' => $q->latest()->paginate(20)->withQueryString(), 'status' => $status]);
    }

    /* ---------- reports ---------- */

    public function transactions(Request $request)
    {
        $q = Transaction::with('user');
        if (in_array($request->trx_type, ['+', '-'])) {
            $q->where('trx_type', $request->trx_type);
        }
        if ($request->filled('remark')) {
            $q->where('remark', $request->remark);
        }
        $this->search($q, $request, ['trx', 'details']);
        $this->dateRange($q, $request);

        return view('admin.transactions', ['rows' => $q->latest()->paginate(25)->withQueryString()]);
    }
}
