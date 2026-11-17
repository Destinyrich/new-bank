<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\BankException;
use App\Services\Ledger;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    private function filtered(Request $request)
    {
        $q = Transaction::where('user_id', $request->user()->id);
        if ($request->filled('search')) {
            $q->where('trx', 'like', '%' . $request->search . '%');
        }
        if (in_array($request->trx_type, ['+', '-'])) {
            $q->where('trx_type', $request->trx_type);
        }
        if ($request->filled('remark')) {
            $q->where('remark', $request->remark);
        }
        if ($request->filled('min')) {
            $q->where('amount', '>=', (float) $request->min);
        }
        if ($request->filled('max')) {
            $q->where('amount', '<=', (float) $request->max);
        }
        if ($request->boolean('today')) {
            $q->whereDate('created_at', today());
        }

        return $this->dateRange($q, $request);
    }

    public function index(Request $request)
    {
        return view('user.transactions', ['transactions' => $this->filtered($request)->latest()->paginate(20)->withQueryString()]);
    }

    public function statement(Request $request)
    {
        $q = $this->filtered($request);

        return view('user.statement', [
            'transactions' => (clone $q)->latest()->paginate(25)->withQueryString(),
            'totalIn' => (float) (clone $q)->where('trx_type', '+')->sum('amount'),
            'totalOut' => (float) (clone $q)->where('trx_type', '-')->sum('amount'),
            'fee' => (float) setting('statement_charge', 0),
        ]);
    }

    public function download(Request $request)
    {
        $user = $request->user();
        $fee = (float) setting('statement_charge', 0);
        try {
            if ($fee > 0) {
                Ledger::debit($user, $fee, 'Statement download', 'statement_download_charge', null, $fee);
            }
        } catch (BankException $e) {
            return back()->with('error', $e->getMessage());
        }
        $rows = $this->filtered($request)->latest()->limit(5000)->get();

        return response()->streamDownload(function () use ($rows, $user) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Account', $user->account_number, $user->name]);
            fputcsv($out, ['Date', 'TRX', 'Details', 'Type', 'Amount', 'Post balance']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->created_at->format('Y-m-d H:i'), $r->trx, $r->details, $r->trx_type, $r->amount, $r->post_balance]);
            }
            fclose($out);
        }, 'statement-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }
}
