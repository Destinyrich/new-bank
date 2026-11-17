<?php

namespace App\Services;

use App\Models\User;

class ReferralService
{
    /** Pay multi-level commission (levels 1-3, percentages from settings) on a referred user's deposit. */
    public static function commission(User $depositor, float $amount): void
    {
        $current = $depositor;
        for ($level = 1; $level <= 3; $level++) {
            $percent = (float) setting("referral_{$level}", 0);
            $ref = $current->ref_by ? User::find($current->ref_by) : null;
            if (! $ref) {
                return;
            }
            $bonus = round($amount * $percent / 100, 2);
            if ($bonus > 0) {
                Ledger::credit($ref, $bonus, "Level {$level} referral commission from {$depositor->username}", 'referral_commission');
            }
            $current = $ref;
        }
    }
}
