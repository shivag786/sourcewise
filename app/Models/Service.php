<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = ['tags' => 'array', 'is_active' => 'boolean'];
}
