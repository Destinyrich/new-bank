<?php

namespace Database\Seeders;

use App\Models\DpsPlan;
use App\Models\FdrPlan;
use App\Models\LoanPlan;
use Illuminate\Database\Seeder;

class PlansSeeder extends Seeder
{
    public function run(): void
    {
        if (! FdrPlan::count()) {
            // name, rate %, profit every N days, lock-in days, min, max
            foreach ([
                ['Starter', 5, 30, 365, 30, 100], ['Standard', 8, 15, 30, 500, 15000], ['Standard Two', 10, 30, 730, 500, 1000],
                ['Basic', 10, 30, 150, 40, 120], ['Advance', 12, 30, 365, 100, 5000], ['Pro', 15, 30, 200, 2000, 8000],
            ] as [$n, $r, $i, $l, $min, $max]) {
                FdrPlan::create(['name' => $n, 'interest_rate' => $r, 'interval_days' => $i, 'locked_days' => $l, 'min_amount' => $min, 'max_amount' => $max]);
            }
        }
        if (! DpsPlan::count()) {
            // name, per installment, every N days, installments, interest %
            foreach ([
                ['Starter', 80, 30, 50, 4], ['Basic', 100, 30, 20, 6], ['Pro', 1500, 30, 20, 40], ['Standard Two', 5000, 15, 150, 15], ['Advance', 10000, 30, 120, 25],
            ] as [$n, $p, $i, $t, $r]) {
                DpsPlan::create(['name' => $n, 'per_installment' => $p, 'interval_days' => $i, 'total_installment' => $t, 'interest_rate' => $r]);
            }
        }
        if (! LoanPlan::count()) {
            // name, min, max, installment % of loan, every N days, installments
            foreach ([
                ['Education Loan', 500, 50000, 5, 30, 22], ['Agriculture Loan', 5000, 500000, 10, 30, 12], ['Land Loan', 1000, 5000, 7, 30, 15],
            ] as [$n, $min, $max, $p, $i, $t]) {
                LoanPlan::create(['name' => $n, 'min_amount' => $min, 'max_amount' => $max, 'per_installment_percent' => $p, 'interval_days' => $i, 'total_installment' => $t]);
            }
        }
    }
}
