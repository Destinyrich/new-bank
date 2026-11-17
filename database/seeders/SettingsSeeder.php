<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_name' => 'Online Bank',
            'site_tagline' => 'Everyday banking, savings and loans with every figure in plain sight.',
            'currency_code' => 'USD', 'currency_symbol' => '$',
            'contact_email' => 'support@example.com', 'contact_phone' => '+99 0012 233',
            'contact_address' => 'PO Box 223158, Oliver Street East, Victoria 2006, UK',
            'hero_title' => 'Banking that shows its working.',
            'hero_text' => 'Open an account in minutes, move money in seconds, and watch every deposit, charge and installment land in a ledger you can actually read.',
            'about_text' => "Online Bank is a complete e-banking service. Customers can fund an account, send money to other accounts and banks, save through fixed deposits and pension schemes, borrow through loan plans and top up mobile phones, all from one dashboard.\n\nEvery plan states its rates, limits and charges before you commit, and every movement of money is written to your ledger the moment it happens. Our staff review withdrawals, wire transfers and loan applications by hand.",
            'registration_enabled' => 1, 'email_verification' => 0, 'sms_verification' => 0,
            'own_min' => 1, 'own_max' => 5000, 'own_daily' => 10000, 'own_monthly' => 50000, 'own_daily_count' => 20, 'own_monthly_count' => 100, 'own_fixed' => 1, 'own_percent' => 1,
            'wire_min' => 100, 'wire_max' => 10000, 'wire_daily' => 100000, 'wire_monthly' => 100000, 'wire_daily_count' => 10, 'wire_monthly_count' => 50, 'wire_fixed' => 0, 'wire_percent' => 2,
            'wire_instruction' => "Wire transfers are sent through the international banking network and reviewed by our team.\nCheck the SWIFT code or IBAN carefully: payments sent to a wrong account cannot always be recovered.",
            'statement_charge' => 0, 'late_fee_percent' => 2, 'grace_days' => 3,
            'referral_1' => 5, 'referral_2' => 2, 'referral_3' => 1,
        ];
        foreach ($defaults as $k => $v) {
            // Never overwrite values an administrator has already changed.
            if (! Setting::where('key', $k)->exists()) {
                Setting::create(['key' => $k, 'value' => $v]);
            }
        }
        Setting::put('_seeded', '1');
    }
}
