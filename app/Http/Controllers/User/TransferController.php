<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\OtherBank;
use App\Models\Transfer;
use App\Models\User;
use App\Services\BankException;
use App\Services\TransferService;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function history(Request $request)
    {
        $q = Transfer::where('user_id', $request->user()->id);
        if ($request->filled('search')) {
            $q->where('trx', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('type')) {
            $q->where('type', $request->type);
        }
        $this->dateRange($q, $request);

        return view('user.transfer.history', ['transfers' => $q->latest()->paginate(15)->withQueryString()]);
    }

    /* ---------------- within this bank ---------------- */

    public function own(Request $request)
    {
        return view('user.transfer.own', [
            'beneficiaries' => $request->user()->beneficiaries()->where('type', 'own')->get(),
            'lim' => TransferService::ownLimits(),
        ]);
    }

    public function ownStore(Request $request)
    {
        $data = $request->validate([
            'beneficiary_id' => 'required|integer', 'amount' => 'required|numeric|gt:0', 'auth_mode' => 'required|in:email,sms,pin',
        ]);
        $b = Beneficiary::where('user_id', $request->user()->id)->where('type', 'own')->find($data['beneficiary_id']);
        if (! $b) {
            return back()->withInput()->with('error', __('Choose a saved beneficiary.'));
        }
        $lim = TransferService::ownLimits();
        $charge = TransferService::charge((float) $data['amount'], $lim['fixed'], $lim['percent']);
        if ($data['amount'] < $lim['min'] || $data['amount'] > $lim['max']) {
            return back()->withInput()->with('error', __('Amount must be between :min and :max.', ['min' => money($lim['min']), 'max' => money($lim['max'])]));
        }
        if ($request->user()->balance < $data['amount'] + $charge) {
            return back()->withInput()->with('error', __('Insufficient balance. You need :n including the charge.', ['n' => money($data['amount'] + $charge)]));
        }

        return AuthorizeController::begin($request, 'transfer.own', ['beneficiary_id' => $b->id, 'amount' => $data['amount']], __('Send to :n', ['n' => $b->account_name]), $data['amount'] + $charge);
    }

    /* ---------------- other banks ---------------- */

    public function other(Request $request)
    {
        return view('user.transfer.other', [
            'beneficiaries' => $request->user()->beneficiaries()->with('bank')->where('type', 'other')->get(),
            'banks' => OtherBank::where('status', true)->get(),
        ]);
    }

    public function otherStore(Request $request)
    {
        $data = $request->validate([
            'beneficiary_id' => 'required|integer', 'amount' => 'required|numeric|gt:0', 'auth_mode' => 'required|in:email,sms,pin',
        ]);
        $b = Beneficiary::with('bank')->where('user_id', $request->user()->id)->where('type', 'other')->find($data['beneficiary_id']);
        if (! $b || ! $b->bank || ! $b->bank->status) {
            return back()->withInput()->with('error', __('Choose a saved beneficiary whose bank is available.'));
        }
        $lim = TransferService::bankLimits($b->bank);
        $charge = TransferService::charge((float) $data['amount'], $lim['fixed'], $lim['percent']);
        if ($data['amount'] < $lim['min'] || $data['amount'] > $lim['max']) {
            return back()->withInput()->with('error', __('Amount must be between :min and :max.', ['min' => money($lim['min']), 'max' => money($lim['max'])]));
        }
        if ($request->user()->balance < $data['amount'] + $charge) {
            return back()->withInput()->with('error', __('Insufficient balance. You need :n including the charge.', ['n' => money($data['amount'] + $charge)]));
        }

        return AuthorizeController::begin($request, 'transfer.other', ['beneficiary_id' => $b->id, 'amount' => $data['amount']], __('Send to :n at :b', ['n' => $b->account_name, 'b' => $b->bank->name]), $data['amount'] + $charge);
    }

    /* ---------------- wire ---------------- */

    public function wire()
    {
        return view('user.transfer.wire', ['lim' => TransferService::wireLimits()]);
    }

    public function wireStore(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|gt:0',
            'account_name' => 'required|string|max:120', 'account_number' => 'required|string|max:60',
            'full_name' => 'required|string|max:120', 'phone_number' => ['required', 'regex:/^\+?[0-9 ()-]{6,20}$/'],
            'swift_code_or_iban_number' => 'required|string|max:60', 'auth_mode' => 'required|in:email,sms,pin',
        ]);
        $lim = TransferService::wireLimits();
        $charge = TransferService::charge((float) $data['amount'], $lim['fixed'], $lim['percent']);
        if ($data['amount'] < $lim['min'] || $data['amount'] > $lim['max']) {
            return back()->withInput()->with('error', __('Amount must be between :min and :max.', ['min' => money($lim['min']), 'max' => money($lim['max'])]));
        }
        if ($request->user()->balance < $data['amount'] + $charge) {
            return back()->withInput()->with('error', __('Insufficient balance. You need :n including the charge.', ['n' => money($data['amount'] + $charge)]));
        }
        $fields = collect($data)->only(['account_name', 'account_number', 'full_name', 'phone_number', 'swift_code_or_iban_number'])->all();

        return AuthorizeController::begin($request, 'transfer.wire', ['fields' => $fields, 'amount' => $data['amount']], __('Wire to :n', ['n' => $data['full_name']]), $data['amount'] + $charge);
    }

    /* ---------------- beneficiaries ---------------- */

    public function beneficiaries(Request $request, string $type)
    {
        abort_unless(in_array($type, ['own', 'other']), 404);

        return view('user.transfer.beneficiaries', [
            'type' => $type,
            'list' => $request->user()->beneficiaries()->with('bank')->where('type', $type)->latest()->get(),
            'banks' => OtherBank::where('status', true)->get(),
        ]);
    }

    public function beneficiaryStore(Request $request, string $type)
    {
        abort_unless(in_array($type, ['own', 'other']), 404);
        $user = $request->user();

        if ($type === 'own') {
            $data = $request->validate(['short_name' => 'required|string|max:60', 'account_number' => 'required|string|max:30']);
            $owner = User::where('account_number', trim($data['account_number']))->first();
            if (! $owner || $owner->id === $user->id) {
                return back()->withInput()->withErrors(['account_number' => __('No other account was found with that number.')]);
            }
            $data['account_name'] = $owner->name;
            $data['account_number'] = $owner->account_number;
        } else {
            $data = $request->validate([
                'bank_id' => 'required|exists:other_banks,id', 'short_name' => 'required|string|max:60',
                'account_number' => 'required|string|max:60', 'account_name' => 'required|string|max:120',
            ]);
        }
        $exists = $user->beneficiaries()->where('type', $type)->where('account_number', $data['account_number'])
            ->when($type === 'other', fn ($q) => $q->where('bank_id', $data['bank_id']))->exists();
        if ($exists) {
            return back()->withInput()->withErrors(['account_number' => __('This beneficiary is already saved.')]);
        }
        $user->beneficiaries()->create($data + ['type' => $type]);

        return back()->with('success', __('Beneficiary saved.'));
    }

    public function beneficiaryDestroy(Request $request, Beneficiary $beneficiary)
    {
        abort_unless($beneficiary->user_id === $request->user()->id, 404);
        $beneficiary->delete();

        return back()->with('success', __('Beneficiary removed.'));
    }

    /** JSON: resolve an account number to its holder's name (for the add-beneficiary form). */
    public function lookup(Request $request)
    {
        $u = User::where('account_number', trim((string) $request->query('account')))->where('id', '!=', $request->user()->id)->first();

        return response()->json(['name' => $u?->name]);
    }
}
