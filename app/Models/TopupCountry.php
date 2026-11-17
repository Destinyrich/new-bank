<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopupCountry extends Model
{
    protected $guarded = [];

    protected $attributes = ['status' => true];

    protected $casts = ['status'=>'boolean'];

    public function operators()
    {
        return $this->hasMany(TopupOperator::class, 'country_id');
    }
}
