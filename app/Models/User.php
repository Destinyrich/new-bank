<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use Notifiable;

    protected $guarded = ['id', 'balance', 'account_number'];

    protected $hidden = ['password', 'pin', 'remember_token', 'two_fa_secret'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'pin' => 'hashed',
            'dob' => 'date',
            'balance' => 'decimal:2',
            'status' => 'boolean',
            'ev' => 'boolean',
            'sv' => 'boolean',
            'profile_complete' => 'boolean',
            'kyc_verified' => 'boolean',
            'two_fa_enabled' => 'boolean',
        ];
    }

    public static function generateAccountNumber(): string
    {
        do {
            $n = 'AC' . random_int(1000000000, 9999999999);
        } while (static::where('account_number', $n)->exists());

        return $n;
    }

    /** Create a customer with a freshly generated account number (the column is not mass-assignable). */
    public static function register(array $attributes): static
    {
        $user = new static();
        $user->fill($attributes);
        $user->account_number = static::generateAccountNumber();
        $user->save();

        return $user->fresh();
    }

    public function getNameAttribute(): string
    {
        return trim($this->firstname . ' ' . $this->lastname);
    }

    public function getInitialsAttribute(): string
    {
        return strtoupper(mb_substr($this->firstname, 0, 1) . mb_substr($this->lastname, 0, 1));
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'ref_by');
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'ref_by');
    }

    public function transactions() { return $this->hasMany(Transaction::class); }
    public function deposits() { return $this->hasMany(Deposit::class); }
    public function withdrawals() { return $this->hasMany(Withdrawal::class); }
    public function fdrs() { return $this->hasMany(Fdr::class); }
    public function dps() { return $this->hasMany(Dps::class); }
    public function loans() { return $this->hasMany(Loan::class); }
    public function transfers() { return $this->hasMany(Transfer::class); }
    public function topups() { return $this->hasMany(Topup::class); }
    public function tickets() { return $this->hasMany(Ticket::class); }
    public function logins() { return $this->hasMany(UserLogin::class); }
    public function beneficiaries() { return $this->hasMany(Beneficiary::class); }

    public function scopeActive($q) { return $q->where('status', true); }
    public function scopeBanned($q) { return $q->where('status', false); }
}
