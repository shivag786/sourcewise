<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuccessStory extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];
}
