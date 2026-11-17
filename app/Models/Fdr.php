<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fdr extends Model
{
    protected $guarded = [];

    protected $casts = ['next_installment_date' => 'date', 'locked_until' => 'date', 'closed_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function plan() { return $this->belongsTo(FdrPlan::class, 'plan_id'); }
    public function installments() { return $this->morphMany(Installment::class, 'installmentable'); }

    public function getProfitPerIntervalAttribute(): float
    {
        return round($this->amount * $this->interest_rate / 100, 2);
    }

    public function getIsLockedAttribute(): bool
    {
        return $this->locked_until->isFuture() && ! $this->locked_until->isToday();
    }
}
