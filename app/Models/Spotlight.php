<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Spotlight extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = ['checks' => 'array', 'is_active' => 'boolean'];
}
