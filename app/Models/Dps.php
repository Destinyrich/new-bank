<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dps extends Model
{
    protected $table = 'dps';

    protected $guarded = [];

    protected $casts = ['next_installment_date' => 'date', 'closed_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function plan() { return $this->belongsTo(DpsPlan::class, 'plan_id'); }
    public function installments() { return $this->morphMany(Installment::class, 'installmentable'); }

    public function getTotalAmountAttribute(): float
    {
        return round($this->per_installment * $this->total_installment, 2);
    }

    public function getGivenAmountAttribute(): float
    {
        return round($this->per_installment * $this->given_installment, 2);
    }

    public function getMaturityAmountAttribute(): float
    {
        return round($this->total_amount * (1 + $this->interest_rate / 100), 2);
    }

    public function getIsMaturedAttribute(): bool
    {
        return $this->given_installment >= $this->total_installment;
    }
}
