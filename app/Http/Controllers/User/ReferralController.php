<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function index(Request $request)
    {
        $u = $request->user();

        return view('user.referral', [
            'referrals' => $u->referrals()->latest()->paginate(15),
            'earned' => (float) $u->transactions()->where('remark', 'referral_commission')->sum('amount'),
        ]);
    }
}
