<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopupOperator extends Model
{
    protected $guarded = [];

    protected $attributes = ['status' => true];

    protected $casts = ['status'=>'boolean'];

    public function country()
    {
        return $this->belongsTo(TopupCountry::class, 'country_id');
    }
}
