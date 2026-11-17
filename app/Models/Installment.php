<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Installment extends Model
{
    protected $guarded = [];

    protected $casts = ['due_date' => 'date', 'given_at' => 'datetime'];

    public function installmentable()
    {
        return $this->morphTo();
    }
}
