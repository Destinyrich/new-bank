<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();

        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth());
        $in = $out = [];
        foreach ($months as $m) {
            $q = Transaction::where('user_id', $u->id)->whereYear('created_at', $m->year)->whereMonth('created_at', $m->month);
            $in[] = (float) (clone $q)->where('trx_type', '+')->sum('amount');
            $out[] = (float) (clone $q)->where('trx_type', '-')->sum('amount');
        }

        return view('user.dashboard', [
            'pendingDeposits' => $u->deposits()->where('status', 2)->sum('amount'),
            'pendingWithdrawals' => $u->withdrawals()->where('status', 2)->sum('amount'),
            'todayTrx' => $u->transactions()->whereDate('created_at', today())->count(),
            'runningFdr' => $u->fdrs()->where('status', 1)->count(),
            'runningDps' => $u->dps()->where('status', 1)->count(),
            'runningLoans' => $u->loans()->where('status', 1)->count(),
            'credits' => $u->transactions()->where('trx_type', '+')->latest()->take(5)->get(),
            'debits' => $u->transactions()->where('trx_type', '-')->latest()->take(5)->get(),
            'chart' => ['labels' => $months->map->format('M')->all(), 'in' => $in, 'out' => $out],
        ]);
    }
}
