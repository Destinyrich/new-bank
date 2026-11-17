<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\DpsPlan;
use App\Models\FdrPlan;
use App\Models\TopupOperator;
use App\Services\BankException;
use App\Services\OtpService;
use App\Services\SchemeService;
use App\Services\TopupService;
use App\Services\TransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Second step for every action that moves money out of the account:
 * the user confirms with an emailed/SMS code or their 6-digit transaction PIN.
 */
class AuthorizeController extends Controller
{
    /** Called by other controllers after their form validated. */
    public static function begin(Request $request, string $kind, array $data, string $label, float $amount)
    {
        $mode = $request->input('auth_mode', 'pin');
        if (! in_array($mode, ['email', 'sms', 'pin'])) {
            $mode = 'pin';
        }
        $request->session()->put('pending', compact('kind', 'data', 'mode', 'label', 'amount') + ['attempts' => 0, 'at' => time()]);

        if ($mode !== 'pin') {
            if ($mode === 'sms' && ! $request->user()->mobile) {
                $request->session()->forget('pending');

                return back()->withInput()->withErrors(['auth_mode' => __('Add a mobile number to your profile to use SMS codes.')]);
            }
            $demo = OtpService::send($request->user(), 'authorize', $mode);
            if ($demo) {
                session()->flash('demo_code', $demo);
            }
        }

        return redirect()->route('user.authorize');
    }

    public function show(Request $request)
    {
        $p = $request->session()->get('pending');
        if (! $p || time() - $p['at'] > 900) {
            $request->session()->forget('pending');

            return redirect()->route('user.dashboard')->with('error', __('That request has expired. Please start again.'));
        }

        return view('user.authorize', ['p' => $p]);
    }

    public function resend(Request $request)
    {
        $p = $request->session()->get('pending');
        abort_unless($p && $p['mode'] !== 'pin', 404);
        $demo = OtpService::send($request->user(), 'authorize', $p['mode']);

        return back()->with('success', __('A new code has been sent.'))->with('demo_code', $demo);
    }

    public function cancel(Request $request)
    {
        $request->session()->forget('pending');

        return redirect()->route('user.dashboard');
    }

    public function confirm(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);
        $p = $request->session()->get('pending');
        if (! $p) {
            return redirect()->route('user.dashboard');
        }
        $user = $request->user();

        $ok = $p['mode'] === 'pin'
            ? Hash::check($request->code, $user->pin)
            : OtpService::verify($user, 'authorize', $request->code);

        if (! $ok) {
            $p['attempts']++;
            if ($p['attempts'] >= 5) {
                $request->session()->forget('pending');

                return redirect()->route('user.dashboard')->with('error', __('Too many wrong attempts. Please start again.'));
            }
            $request->session()->put('pending', $p);

            return back()->withErrors(['code' => $p['mode'] === 'pin' ? __('That PIN is not correct.') : __('That code is not valid or has expired.')]);
        }

        $request->session()->forget('pending');

        try {
            return $this->run($request, $p['kind'], $p['data']);
        } catch (BankException $e) {
            return redirect()->route('user.dashboard')->with('error', $e->getMessage());
        }
    }

    private function run(Request $request, string $kind, array $d)
    {
        $user = $request->user();

        switch ($kind) {
            case 'transfer.own':
                $b = Beneficiary::where('user_id', $user->id)->where('type', 'own')->findOrFail($d['beneficiary_id']);
                $t = TransferService::own($user, $b, (float) $d['amount']);

                return redirect()->route('user.transfer.history')->with('success', __('Sent :a to :n. Reference :t', ['a' => money($t->amount), 'n' => $t->recipient_name, 't' => $t->trx]));
            case 'transfer.other':
                $b = Beneficiary::where('user_id', $user->id)->where('type', 'other')->findOrFail($d['beneficiary_id']);
                $t = TransferService::other($user, $b, (float) $d['amount']);

                return redirect()->route('user.transfer.history')->with('success', __('Transfer submitted. It will be completed within the bank processing time. Reference :t', ['t' => $t->trx]));
            case 'transfer.wire':
                $t = TransferService::wire($user, $d['fields'], (float) $d['amount']);

                return redirect()->route('user.transfer.history')->with('success', __('Wire transfer requested. Reference :t', ['t' => $t->trx]));
            case 'fdr.open':
                $f = SchemeService::openFdr($user, FdrPlan::findOrFail($d['plan_id']), (float) $d['amount']);

                return redirect()->route('user.fdr.index')->with('success', __('FDR :n opened.', ['n' => $f->fdr_number]));
            case 'dps.open':
                $s = SchemeService::openDps($user, DpsPlan::findOrFail($d['plan_id']));

                return redirect()->route('user.dps.index')->with('success', __('DPS :n opened and the first installment was paid.', ['n' => $s->dps_number]));
            case 'topup':
                $t = TopupService::request($user, TopupOperator::with('country')->findOrFail($d['operator_id']), $d['mobile'], (float) $d['amount']);

                return redirect()->route('user.topup')->with('success', __('Top up requested. Reference :t', ['t' => $t->trx]));
        }

        abort(404);
    }
}
