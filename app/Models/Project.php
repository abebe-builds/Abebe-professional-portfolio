<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'title',
    'summary',
    'context',
    'year',
    'layer_focus',
    'problem',
    'architecture',
    'challenge',
    'outcome',
    'stack',
    'repo_url',
    'live_url',
    'image_path',
    'featured',
    'is_published',
    'sort_order',
])]
class Project extends Model
{
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'stack' => 'array',
            'featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('year')->orderByDesc('id');
    }

    /**
     * @return array<string, mixed>
     */
    public function toSummary(): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'summary' => $this->summary,
            'context' => $this->context,
            'year' => $this->year,
            'layer_focus' => $this->layer_focus,
            'stack' => $this->stack ?? [],
            'repo_url' => $this->sanitizeExternalUrl($this->repo_url),
            'live_url' => $this->sanitizeExternalUrl($this->live_url),
            'image_path' => $this->image_path,
            'featured' => $this->featured,
        ];
    }

    protected function sanitizeExternalUrl(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $scheme = strtolower((string) parse_url(trim($url), PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) ? trim($url) : null;
    }

    /**
     * @return array<string, mixed>
     */
    public function toCaseStudy(): array
    {
        return [
            ...$this->toSummary(),
            'problem' => $this->problem,
            'architecture' => $this->architecture,
            'challenge' => $this->challenge,
            'outcome' => $this->outcome,
        ];
    }
}
