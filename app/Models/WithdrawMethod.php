<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WithdrawMethod extends Model
{
    protected $guarded = [];

    protected $attributes = ['status' => true];

    protected $casts = ['status'=>'boolean'];
}
