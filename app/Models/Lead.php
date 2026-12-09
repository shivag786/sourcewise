<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    public const STATUSES = [
        'new'       => 'New',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'won'       => 'Won',
        'lost'      => 'Not a fit',
    ];

    protected $guarded = [];

    protected $casts = ['emailed_at' => 'datetime'];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getFirstNameAttribute(): string
    {
        return strtok(trim($this->name), ' ') ?: $this->name;
    }

    /** "Not sure yet" choices read better as "a professional" in sentences. */
    public function getRoleForSentenceAttribute(): string
    {
        return str_starts_with($this->role, 'Not sure') ? 'professional' : $this->role;
    }
}
