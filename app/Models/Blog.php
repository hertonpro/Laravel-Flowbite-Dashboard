<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'status',
        'user_id',
        'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && ($this->published_at === null || $this->published_at <= now());
    }

    /** Articles visibles sur le site : publiés, et dont la date de publication est passée (ou vide). */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    /** Date affichée : date de publication, sinon date de création. */
    public function getDisplayDateAttribute()
    {
        return $this->published_at ?? $this->created_at;
    }

    /** URL de l'image à la une (disque `uploads` = public/uploads ; ancien emplacement `storage/` en secours). */
    public function getFeaturedImageUrlAttribute(): ?string
    {
        if (blank($this->featured_image)) {
            return null;
        }

        return File::exists(public_path('uploads/' . $this->featured_image))
            ? asset('uploads/' . $this->featured_image)
            : asset('storage/' . $this->featured_image);
    }

    /** Résumé : l'extrait saisi, sinon le début du contenu sans HTML. */
    public function getSummaryAttribute(): string
    {
        return $this->excerpt ?: Str::limit(trim(html_entity_decode(strip_tags((string) $this->content))), 180);
    }

    /** Temps de lecture estimé (200 mots / minute). */
    public function getReadingTimeAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->content)) / 200));
    }
}
