<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Topup;
use App\Models\TopupCountry;
use App\Models\TopupOperator;
use Illuminate\Http\Request;

class TopupController extends Controller
{
    public function index(Request $request)
    {
        return view('user.topup', [
            'countries' => TopupCountry::where('status', true)->with(['operators' => fn ($q) => $q->where('status', true)])->get(),
            'history' => Topup::with('operator.country')->where('user_id', $request->user()->id)->latest()->take(10)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'operator_id' => 'required|exists:topup_operators,id',
            'mobile_number' => ['required', 'regex:/^[0-9]{5,15}$/'],
            'amount' => 'required|numeric|gt:0',
            'auth_mode' => 'required|in:email,sms,pin',
        ], ['mobile_number.regex' => __('Enter digits only, without the country code.')]);

        $op = TopupOperator::with('country')->findOrFail($data['operator_id']);
        if ($data['amount'] < $op->min_amount || $data['amount'] > $op->max_amount) {
            return back()->withInput()->with('error', __('Amount must be between :min and :max.', ['min' => money($op->min_amount), 'max' => money($op->max_amount)]));
        }
        if ($request->user()->balance < $data['amount']) {
            return back()->withInput()->with('error', __('Insufficient balance.'));
        }
        $mobile = '+' . ltrim($op->country->calling_code, '+') . ltrim($data['mobile_number'], '0');

        return AuthorizeController::begin($request, 'topup', ['operator_id' => $op->id, 'mobile' => $mobile, 'amount' => $data['amount']], __('Top up :m (:o)', ['m' => $mobile, 'o' => $op->name]), (float) $data['amount']);
    }
}
