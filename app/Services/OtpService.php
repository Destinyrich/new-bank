<?php

namespace App\Services;

use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class OtpService
{
    /** Create and deliver a code. Returns the plain code only when demo display is enabled. */
    public static function send(User $user, string $purpose, string $channel = 'email'): ?string
    {
        Otp::where('user_id', $user->id)->where('purpose', $purpose)->delete();

        $code = (string) random_int(100000, 999999);
        Otp::create([
            'user_id' => $user->id,
            'purpose' => $purpose,
            'code' => hash_hmac('sha256', $code, config('app.key')),
            'expires_at' => now()->addMinutes(10),
        ]);

        $site = setting('site_name', 'Online Bank');
        if ($channel === 'sms') {
            // No SMS gateway is bundled: wire your provider in here. Until then the SMS is written to the log.
            Log::info("[SMS to {$user->mobile}] Your {$site} verification code is {$code}");
        } else {
            notify_user($user, __('Verification code'), "Your {$site} verification code is {$code}. It expires in 10 minutes. If you did not request it, please ignore this message.");
        }

        return config('bank.demo_otp') ? $code : null;
    }

    public static function verify(User $user, string $purpose, string $code): bool
    {
        $otp = Otp::where('user_id', $user->id)->where('purpose', $purpose)->latest()->first();
        if (! $otp || $otp->expires_at->isPast() || $otp->attempts >= 5) {
            return false;
        }
        $otp->increment('attempts');

        if (hash_equals($otp->code, hash_hmac('sha256', trim($code), config('app.key')))) {
            $otp->delete();

            return true;
        }

        return false;
    }
}
