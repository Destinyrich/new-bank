<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Deposit;
use App\Models\Loan;
use App\Models\Ticket;
use App\Models\Topup;
use App\Models\Transaction;
use App\Models\Transfer;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $months = collect(range(11, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth());
        $series = fn ($model, $col, $statusCol = null, $status = null) => $months->map(function ($m) use ($model, $col, $statusCol, $status) {
            $q = $model::whereYear('created_at', $m->year)->whereMonth('created_at', $m->month);
            if ($statusCol) {
                $q->where($statusCol, $status);
            }

            return $col ? (float) $q->sum($col) : $q->count();
        })->all();

        $lastCron = setting('last_cron');

        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(), 'active' => User::active()->count(), 'banned' => User::banned()->count(),
                'unverified' => User::where(fn ($q) => $q->where('ev', false)->orWhere('sv', false))->count(),
                'balance' => (float) User::sum('balance'),
                'deposited' => (float) Deposit::where('status', 1)->sum('amount'),
                'withdrawn' => (float) Withdrawal::where('status', 1)->sum('amount'),
                'loans_out' => (float) Loan::where('status', 1)->sum('amount'),
            ],
            'queues' => [
                ['Deposits', Deposit::where('status', 2)->count(), route('admin.deposits', 'pending'), 'bi-box-arrow-in-down'],
                ['Withdrawals', Withdrawal::where('status', 2)->count(), route('admin.withdrawals', 'pending'), 'bi-box-arrow-up'],
                ['Bank transfers', Transfer::where('status', 0)->count(), route('admin.transfers', ['status' => 'pending']), 'bi-arrow-left-right'],
                ['Loan applications', Loan::where('status', 0)->count(), route('admin.loans', 'pending'), 'bi-cash-coin'],
                ['Top ups', Topup::where('status', 2)->count(), route('admin.topups', 'pending'), 'bi-phone'],
                ['Open tickets', Ticket::whereIn('status', [0, 2])->count(), route('admin.tickets', 'open'), 'bi-life-preserver'],
                ['Unread messages', ContactMessage::where('is_read', false)->count(), route('admin.messages'), 'bi-envelope'],
            ],
            'chart' => [
                'labels' => $months->map->format('M y')->all(),
                'deposits' => $series(Deposit::class, 'amount', 'status', 1),
                'withdrawals' => $series(Withdrawal::class, 'amount', 'status', 1),
                'signups' => $series(User::class, null),
            ],
            'latestTx' => Transaction::with('user')->latest()->take(8)->get(),
            'latestUsers' => User::latest()->take(6)->get(),
            'cronStale' => ! $lastCron || \Illuminate\Support\Carbon::parse($lastCron)->lt(now()->subHours(3)),
            'lastCron' => $lastCron,
        ]);
    }
}
