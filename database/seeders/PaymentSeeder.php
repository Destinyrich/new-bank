<?php

namespace Database\Seeders;

use App\Models\DepositMethod;
use App\Models\OtherBank;
use App\Models\TopupCountry;
use App\Models\TopupOperator;
use App\Models\WithdrawMethod;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        if (! DepositMethod::count()) {
            DepositMethod::create(['name' => 'Bank transfer', 'min_amount' => 10, 'max_amount' => 50000, 'fixed_charge' => 1, 'percent_charge' => 1,
                'instruction' => "Pay into our account:\nBank: Example National Bank\nAccount name: Online Bank Ltd\nAccount number: 0012345678\nSWIFT: EXNBGB2L\n\nUse your username as the payment reference, then enter that reference and upload your receipt on the next screen."]);
            DepositMethod::create(['name' => 'Mobile wallet', 'min_amount' => 5, 'max_amount' => 2000, 'fixed_charge' => 0, 'percent_charge' => 1.5,
                'instruction' => "Send the amount to wallet number +99 0012 233 and put your username in the note.\nThen enter the transaction ID on the next screen."]);
        }
        if (! WithdrawMethod::count()) {
            WithdrawMethod::create(['name' => 'Bank account', 'min_amount' => 20, 'max_amount' => 20000, 'fixed_charge' => 2, 'percent_charge' => 1, 'account_label' => 'Bank name, account name and account number or IBAN',
                'instruction' => 'Payouts are usually sent within one business day after approval.']);
            WithdrawMethod::create(['name' => 'Mobile wallet', 'min_amount' => 5, 'max_amount' => 1000, 'fixed_charge' => 0, 'percent_charge' => 2, 'account_label' => 'Wallet number and registered name']);
        }
        if (! OtherBank::count()) {
            OtherBank::create(['name' => 'Example National Bank', 'min_limit' => 10, 'max_limit' => 10000, 'daily_limit' => 25000, 'monthly_limit' => 100000, 'daily_count' => 10, 'monthly_count' => 50, 'fixed_charge' => 2, 'percent_charge' => 1, 'processing_time' => '1-2 business days']);
            OtherBank::create(['name' => 'Harbour Trust Bank', 'min_limit' => 20, 'max_limit' => 5000, 'daily_limit' => 10000, 'monthly_limit' => 40000, 'daily_count' => 5, 'monthly_count' => 25, 'fixed_charge' => 1, 'percent_charge' => 0.5, 'processing_time' => 'Same day']);
        }
        if (! TopupCountry::count()) {
            $data = [
                ['Bangladesh', '880', [['Grameenphone', 'recharge', 1, 50, '2,5,10,20'], ['Robi', 'recharge', 1, 50, '2,5,10,20'], ['Banglalink', 'data', 1, 30, '3,5,10']]],
                ['Canada', '1', [['Rogers', 'recharge', 5, 100, '10,20,50'], ['Bell', 'bundle', 10, 100, '15,25,50']]],
                ['United Arab Emirates', '971', [['Etisalat', 'recharge', 5, 200, '10,25,50,100'], ['du', 'pin', 10, 100, '10,20,50']]],
                ['United States', '1', [['T-Mobile', 'recharge', 5, 100, '10,25,50'], ['Verizon', 'bundle', 10, 100, '20,40,60']]],
                ['Nigeria', '234', [['MTN', 'recharge', 1, 100, '2,5,10,20'], ['Airtel', 'data', 1, 50, '2,5,10']]],
            ];
            foreach ($data as [$country, $code, $ops]) {
                $c = TopupCountry::create(['name' => $country, 'calling_code' => $code]);
                foreach ($ops as [$n, $type, $min, $max, $sug]) {
                    TopupOperator::create(['country_id' => $c->id, 'name' => $n, 'type' => $type, 'min_amount' => $min, 'max_amount' => $max, 'suggested_amounts' => $sug]);
                }
            }
        }
    }
}
