<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepositMethod extends Model
{
    protected $guarded = [];

    protected $attributes = ['status' => true];

    protected $casts = ['status'=>'boolean'];

    public function deposits()
    {
        return $this->hasMany(Deposit::class, 'method_id');
    }
}
