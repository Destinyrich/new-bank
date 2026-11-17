<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('cur_sym')) {
    function cur_sym(): string
    {
        return setting('currency_symbol', '$');
    }
}

if (! function_exists('money')) {
    function money($amount, bool $symbol = true): string
    {
        $n = number_format((float) $amount, 2);

        return $symbol ? cur_sym() . $n : $n;
    }
}

if (! function_exists('trx_no')) {
    function trx_no(): string
    {
        return strtoupper('TRX' . substr(bin2hex(random_bytes(6)), 0, 10));
    }
}

if (! function_exists('num_no')) {
    function num_no(string $prefix): string
    {
        return $prefix . random_int(10000000, 99999999);
    }
}

if (! function_exists('fmt_dt')) {
    function fmt_dt($d, string $f = 'd M Y, H:i'): string
    {
        return $d ? \Illuminate\Support\Carbon::parse($d)->format($f) : '-';
    }
}

if (! function_exists('fmt_date')) {
    function fmt_date($d): string
    {
        return fmt_dt($d, 'd M Y');
    }
}

if (! function_exists('badge')) {
    /**
     * Render a coloured status badge. $kind selects the status vocabulary.
     */
    function badge(string $kind, $status): HtmlString
    {
        $maps = [
            'deposit' => [0 => ['Initiated', 'muted'], 1 => ['Approved', 'ok'], 2 => ['Pending', 'warn'], 3 => ['Rejected', 'bad']],
            'withdraw' => [1 => ['Approved', 'ok'], 2 => ['Pending', 'warn'], 3 => ['Rejected', 'bad']],
            'topup' => [1 => ['Completed', 'ok'], 2 => ['Pending', 'warn'], 3 => ['Rejected', 'bad']],
            'transfer' => [0 => ['Pending', 'warn'], 1 => ['Completed', 'ok'], 2 => ['Rejected', 'bad']],
            'fdr' => [1 => ['Running', 'info'], 2 => ['Closed', 'muted']],
            'dps' => [1 => ['Running', 'info'], 2 => ['Matured', 'ok'], 3 => ['Closed', 'muted']],
            'loan' => [0 => ['Pending', 'warn'], 1 => ['Running', 'info'], 2 => ['Paid', 'ok'], 3 => ['Rejected', 'bad']],
            'ticket' => [0 => ['Open', 'warn'], 1 => ['Answered', 'ok'], 2 => ['Customer reply', 'info'], 3 => ['Closed', 'muted']],
            'priority' => [1 => ['Low', 'muted'], 2 => ['Medium', 'info'], 3 => ['High', 'bad']],
            'active' => [0 => ['Inactive', 'muted'], 1 => ['Active', 'ok']],
            'user' => [0 => ['Banned', 'bad'], 1 => ['Active', 'ok']],
        ];
        [$label, $tone] = $maps[$kind][(int) $status] ?? ['Unknown', 'muted'];

        return new HtmlString('<span class="badge badge-' . $tone . '">' . __($label) . '</span>');
    }
}

if (! function_exists('remarks')) {
    function remarks(): array
    {
        return [
            'balance_add' => 'Balance added', 'balance_subtract' => 'Balance subtracted', 'deposit' => 'Deposit',
            'withdraw' => 'Withdraw', 'withdraw_refund' => 'Withdraw refund', 'own_bank_transfer' => 'Own bank transfer',
            'other_bank_transfer' => 'Other bank transfer', 'wire_transfer' => 'Wire transfer', 'transfer_refund' => 'Transfer refund',
            'received_money' => 'Received money', 'fdr_open' => 'FDR open', 'fdr_installment' => 'FDR profit',
            'fdr_closed' => 'FDR closed', 'dps_open' => 'DPS open', 'dps_installment' => 'DPS installment',
            'dps_withdraw' => 'DPS withdraw', 'loan_taken' => 'Loan taken', 'loan_installment' => 'Loan installment',
            'top_up' => 'Mobile top up', 'top_up_refund' => 'Top up refund', 'referral_commission' => 'Referral commission',
            'statement_download_charge' => 'Statement download charge',
        ];
    }
}

if (! function_exists('asset_storage')) {
    function asset_storage(?string $path): ?string
    {
        return $path ? Storage::disk('public')->url($path) : null;
    }
}

if (! function_exists('countries')) {
    function countries(): array
    {
        return config('bank.countries');
    }
}

if (! function_exists('notify_user')) {
    /** Best-effort email to a user; never breaks the request. */
    function notify_user($user, string $subject, string $body): void
    {
        try {
            \Illuminate\Support\Facades\Mail::raw($body, function ($m) use ($user, $subject) {
                $m->to($user->email)->subject(setting('site_name', 'Online Bank') . ' - ' . $subject);
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Mail failed: ' . $e->getMessage());
        }
    }
}
