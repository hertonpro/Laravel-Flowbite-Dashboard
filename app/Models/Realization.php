<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Realization extends Model
{
    use HasPublicImage, HasUniqueSlug;

    public const UPLOAD_DIR = 'images/realizations/uploads';

    protected $fillable = [
        'title',
        'slug',
        'client',
        'summary',
        'content',
        'image',
        'categories',
        'services',
        'technologies',
        'duration',
        'team_size',
        'completed_at',
        'position',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'position' => 'integer',
        'completed_at' => 'date',
    ];

    public function slugSource(): string
    {
        return 'title';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderByDesc('id');
    }

    /** Catégories (séparées par des virgules) : « Réseaux, Sécurité ». */
    public function getCategoryListAttribute(): array
    {
        return self::splitList($this->categories, '/[,;]/');
    }

    /** Technologies (séparées par des virgules). */
    public function getTechnologyListAttribute(): array
    {
        return self::splitList($this->technologies, '/[,;\r\n]+/');
    }

    /** Services fournis (un par ligne). */
    public function getServiceListAttribute(): array
    {
        return self::splitList($this->services, '/\R/');
    }

    /** Contenu détaillé découpé en paragraphes (lignes vides ou retours à la ligne). */
    public function getParagraphsAttribute(): array
    {
        return self::splitList($this->content, '/\R+/');
    }

    private static function splitList(?string $value, string $separator): array
    {
        return array_values(array_filter(array_map('trim', preg_split($separator, (string) $value))));
    }
}
