<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active'    => 'boolean',
        'published_at' => 'datetime',
    ];

    /** Shown on the website: switched on and with a publish date that has arrived. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /** Body as HTML. Plain text (no tags) is split into paragraphs; HTML written in the admin is used as is. */
    public function getBodyHtmlAttribute(): string
    {
        $body = (string) $this->body;

        if ($body !== strip_tags($body)) {
            return $body;
        }

        return collect(preg_split('/\R{2,}/', trim($body)))
            ->map(fn ($p) => '<p>' . nl2br(e(trim($p))) . '</p>')
            ->implode("\n");
    }

    public function getReadMinutesAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->body)) / 200));
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset(config('admin.image_folder') . '/' . $this->image) : null;
    }

    /** Status label for the admin list. */
    public function getStatusAttribute(): string
    {
        return match (true) {
            ! $this->is_active                       => 'Hidden',
            ! $this->published_at                    => 'Draft',
            $this->published_at->isFuture()          => 'Scheduled ' . $this->published_at->format('j M Y'),
            default                                  => 'Published ' . $this->published_at->format('j M Y'),
        };
    }

    /** A slug that no other post uses. */
    public static function uniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'post';
        $slug = $base;

        for ($i = 2; static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
