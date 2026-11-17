<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BankException;
use App\Services\Ledger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request, string $filter = 'all')
    {
        $q = User::query();
        match ($filter) {
            'active' => $q->active(),
            'banned' => $q->banned(),
            'email-unverified' => $q->where('ev', false),
            'mobile-unverified' => $q->where('sv', false),
            'kyc-pending' => $q->where('kyc_verified', false)->where('profile_complete', true),
            'with-balance' => $q->where('balance', '>', 0),
            default => null,
        };
        if ($s = trim((string) $request->query('search'))) {
            $q->where(fn ($w) => $w->where('username', 'like', "%$s%")->orWhere('email', 'like', "%$s%")
                ->orWhere('account_number', 'like', "%$s%")->orWhere('firstname', 'like', "%$s%")->orWhere('lastname', 'like', "%$s%")->orWhere('mobile', 'like', "%$s%"));
        }

        return view('admin.users.index', ['users' => $q->latest()->paginate(20)->withQueryString(), 'filter' => $filter]);
    }

    public function show(User $user)
    {
        return view('admin.users.show', [
            'user' => $user,
            'transactions' => $user->transactions()->latest()->take(10)->get(),
            'logins' => $user->logins()->latest()->take(8)->get(),
            'counts' => [
                'deposits' => $user->deposits()->where('status', 1)->sum('amount'),
                'withdrawals' => $user->withdrawals()->where('status', 1)->sum('amount'),
                'fdr' => $user->fdrs()->where('status', 1)->count(),
                'dps' => $user->dps()->where('status', 1)->count(),
                'loans' => $user->loans()->where('status', 1)->count(),
                'referrals' => $user->referrals()->count(),
            ],
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'firstname' => 'required|string|max:60', 'lastname' => 'required|string|max:60',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'mobile' => 'nullable|string|max:30', 'country' => 'nullable|string|max:80', 'state' => 'nullable|string|max:80',
            'city' => 'nullable|string|max:80', 'zip' => 'nullable|string|max:20', 'address' => 'nullable|string|max:300',
            'national_id' => 'nullable|string|max:50',
        ]);
        $user->forceFill($data + [
            'ev' => $request->boolean('ev'), 'sv' => $request->boolean('sv'), 'kyc_verified' => $request->boolean('kyc_verified'),
        ])->save();

        return back()->with('success', 'User updated.');
    }

    public function balance(Request $request, User $user)
    {
        $data = $request->validate(['amount' => 'required|numeric|gt:0', 'act' => 'required|in:add,sub', 'note' => 'nullable|string|max:150']);
        try {
            $note = ($data['note'] ?? null) ?: 'Balance adjusted by administrator';
            $data['act'] === 'add'
                ? Ledger::credit($user, (float) $data['amount'], $note, 'balance_add')
                : Ledger::debit($user, (float) $data['amount'], $note, 'balance_subtract');
        } catch (BankException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', ($data['act'] === 'add' ? 'Added ' : 'Subtracted ') . money($data['amount']) . '. New balance ' . money($user->fresh()->balance));
    }

    public function status(User $user)
    {
        $user->update(['status' => ! $user->status]);
        if (! $user->status) {
            \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        return back()->with('success', $user->status ? 'User unbanned.' : 'User banned and signed out.');
    }

    public function email(Request $request, User $user)
    {
        $data = $request->validate(['subject' => 'required|string|max:150', 'message' => 'required|string|max:5000']);
        notify_user($user, $data['subject'], $data['message']);

        return back()->with('success', 'Email sent to ' . $user->email . '.');
    }

    public function loginAs(User $user)
    {
        Auth::guard('web')->login($user);

        return redirect()->route('user.dashboard');
    }

    public function logins()
    {
        return view('admin.logins', ['logins' => \App\Models\UserLogin::with('user')->latest()->paginate(25)]);
    }
}
