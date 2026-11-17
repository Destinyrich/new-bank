<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SchemeService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    private const GROUPS = [
        'general' => [
            'site_name' => 'required|string|max:60', 'site_tagline' => 'nullable|string|max:150',
            'currency_code' => 'required|string|max:5', 'currency_symbol' => 'required|string|max:5',
            'contact_email' => 'required|email', 'contact_phone' => 'nullable|string|max:40', 'contact_address' => 'nullable|string|max:250',
            'hero_title' => 'required|string|max:120', 'hero_text' => 'required|string|max:300',
            'about_text' => 'nullable|string|max:3000',
        ],
        'access' => [],
        'transfers' => [
            'own_min' => 'required|numeric|min:0', 'own_max' => 'required|numeric|min:0', 'own_daily' => 'required|numeric|min:0', 'own_monthly' => 'required|numeric|min:0',
            'own_daily_count' => 'required|integer|min:0', 'own_monthly_count' => 'required|integer|min:0', 'own_fixed' => 'required|numeric|min:0', 'own_percent' => 'required|numeric|min:0|max:100',
            'wire_min' => 'required|numeric|min:0', 'wire_max' => 'required|numeric|min:0', 'wire_daily' => 'required|numeric|min:0', 'wire_monthly' => 'required|numeric|min:0',
            'wire_daily_count' => 'required|integer|min:0', 'wire_monthly_count' => 'required|integer|min:0', 'wire_fixed' => 'required|numeric|min:0', 'wire_percent' => 'required|numeric|min:0|max:100',
            'wire_instruction' => 'nullable|string|max:3000',
        ],
        'finance' => [
            'statement_charge' => 'required|numeric|min:0', 'late_fee_percent' => 'required|numeric|min:0|max:100', 'grace_days' => 'required|integer|min:0|max:60',
            'referral_1' => 'required|numeric|min:0|max:100', 'referral_2' => 'required|numeric|min:0|max:100', 'referral_3' => 'required|numeric|min:0|max:100',
        ],
    ];

    public function edit(string $group = 'general')
    {
        abort_unless(isset(self::GROUPS[$group]), 404);

        return view('admin.settings', ['group' => $group]);
    }

    public function update(Request $request, string $group)
    {
        abort_unless(isset(self::GROUPS[$group]), 404);
        $data = self::GROUPS[$group] ? $request->validate(self::GROUPS[$group]) : [];

        if ($group === 'access') {
            foreach (['registration_enabled', 'email_verification', 'sms_verification'] as $flag) {
                $data[$flag] = $request->boolean($flag) ? 1 : 0;
            }
        }
        Setting::putMany($data);

        return back()->with('success', 'Settings saved.');
    }

    public function runCron()
    {
        $r = SchemeService::runAll();

        return back()->with('success', "Scheduler ran: {$r['fdr_profits']} FDR profits paid, {$r['dps_installments']} DPS and {$r['loan_installments']} loan installments collected.");
    }
}
