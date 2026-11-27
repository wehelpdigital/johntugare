<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable([
    'slug', 'title', 'short_title', 'icon', 'tagline', 'summary', 'seo_title', 'seo_description',
    'body', 'deliverables', 'outcomes', 'use_cases', 'faqs', 'keywords', 'sort_order', 'is_published',
])]
class Service extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deliverables' => 'array',
            'outcomes' => 'array',
            'use_cases' => 'array',
            'faqs' => 'array',
            'keywords' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Only include services that are visible on the site.
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order');
    }

    public function url(): string
    {
        return route('services.show', $this->slug);
    }

    public function bodyHtml(): string
    {
        return Str::markdown((string) $this->body);
    }
}
