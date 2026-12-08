<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public $incrementing = false;

    public function roles()
    {
        return $this->hasMany(Role::class);
    }
}
