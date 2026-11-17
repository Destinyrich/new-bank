<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $guarded = [];

    protected $casts = ['next_installment_date' => 'date', 'approved_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function plan() { return $this->belongsTo(LoanPlan::class, 'plan_id'); }
    public function installments() { return $this->morphMany(Installment::class, 'installmentable'); }

    public function getTotalPayableAttribute(): float
    {
        return round($this->per_installment * $this->total_installment, 2);
    }

    public function getGivenAmountAttribute(): float
    {
        return round($this->per_installment * $this->given_installment, 2);
    }
}
