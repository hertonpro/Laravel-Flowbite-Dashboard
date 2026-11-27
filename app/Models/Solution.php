<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Solution extends Model
{
    use HasPublicImage, HasUniqueSlug;

    /** Dossier (relatif à public/) des photos envoyées depuis l'admin. */
    public const UPLOAD_DIR = 'images/solutions/uploads';

    protected $fillable = [
        'name',
        'slug',
        'title',
        'description',
        'image',
        'link',
        'position',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'position' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }

    /** La description, découpée en paragraphes (un par ligne). */
    public function getParagraphsAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->description))));
    }

    /** Le lien pointe-t-il vers un autre site ? */
    public function getIsExternalLinkAttribute(): bool
    {
        return filled($this->link) && Str::startsWith($this->link, ['http://', 'https://'])
            && ! Str::startsWith($this->link, url('/'));
    }
}
