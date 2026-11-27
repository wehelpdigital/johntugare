<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\Milestone;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Read access to the site's dynamic content.
 *
 * Content is loaded from the database. If the database is unreachable or not yet
 * seeded (for example during the very first deploy), the same records are hydrated
 * from database/content/*.php so the site never renders empty or errors out.
 */
class Content
{
    /**
     * Container key of the per-request memo (a scoped binding, so long-running
     * workers such as Octane start every request fresh).
     */
    public const MEMO = 'content.memo';

    /**
     * Raw seed rows for a content type.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function seedData(string $type): array
    {
        return require database_path("content/{$type}.php");
    }

    /**
     * @return Collection<int, Service>
     */
    public static function services(): Collection
    {
        return static::load('services', Service::class, fn () => Service::query()->published()->get());
    }

    public static function service(string $slug): ?Service
    {
        return static::services()->firstWhere('slug', $slug);
    }

    /**
     * @return Collection<int, Project>
     */
    public static function projects(): Collection
    {
        return static::load('projects', Project::class, fn () => Project::query()->published()->get());
    }

    /**
     * @return Collection<int, Project>
     */
    public static function featuredProjects(int $limit = 3): Collection
    {
        $featured = static::projects()->where('is_featured', true);

        return ($featured->isNotEmpty() ? $featured : static::projects())->take($limit)->values();
    }

    public static function project(string $slug): ?Project
    {
        return static::projects()->firstWhere('slug', $slug);
    }

    /**
     * @return Collection<int, Post>
     */
    public static function posts(): Collection
    {
        return static::load('posts', Post::class, fn () => Post::query()->published()->get());
    }

    public static function post(string $slug): ?Post
    {
        return static::posts()->firstWhere('slug', $slug);
    }

    /**
     * @return Collection<int, Faq>
     */
    public static function faqs(?string $group = null): Collection
    {
        $faqs = static::load('faqs', Faq::class, fn () => Faq::query()->published()->get());

        return $group === null ? $faqs : $faqs->where('group', $group)->values();
    }

    /**
     * @return Collection<int, Faq>
     */
    public static function homeFaqs(): Collection
    {
        return static::faqs()->where('show_on_home', true)->values();
    }

    /**
     * @return Collection<int, Milestone>
     */
    public static function milestones(?string $type = null): Collection
    {
        $milestones = static::load('milestones', Milestone::class, fn () => Milestone::query()->published()->get());

        return $type === null ? $milestones : $milestones->where('type', $type)->values();
    }

    /**
     * Testimonials only come from the database; there is no seed fallback so that
     * no quote is ever shown that was not added deliberately.
     *
     * @return Collection<int, Testimonial>
     */
    public static function testimonials(): Collection
    {
        return static::remember('testimonials', fn () => static::fromDatabase(
            'testimonials',
            fn () => Testimonial::query()->published()->get(),
        ) ?? new Collection);
    }

    /**
     * Forget everything loaded during this request.
     */
    public static function flush(): void
    {
        app(static::MEMO)->exchangeArray([]);
    }

    /**
     * @param  Closure(): Collection<int, Model>  $resolver
     * @return Collection<int, Model>
     */
    protected static function remember(string $type, Closure $resolver): Collection
    {
        $memo = app(static::MEMO);

        if (! $memo->offsetExists($type)) {
            $memo[$type] = $resolver();
        }

        return $memo[$type];
    }

    /**
     * @param  class-string<Model>  $model
     * @param  Closure(): Collection<int, Model>  $query
     * @return Collection<int, Model>
     */
    protected static function load(string $type, string $model, Closure $query): Collection
    {
        return static::remember($type, fn () => static::fromDatabase($type, $query, $model) ?? static::fromSeedData($type, $model));
    }

    /**
     * Returns null (meaning "use seed data") only when the database is unreachable or
     * the table has never been seeded — never when rows exist but are unpublished.
     *
     * @param  Closure(): Collection<int, Model>  $query
     * @param  class-string<Model>|null  $model
     * @return Collection<int, Model>|null
     */
    protected static function fromDatabase(string $type, Closure $query, ?string $model = null): ?Collection
    {
        try {
            $rows = $query();

            if ($rows->isEmpty() && ($model === null || ! $model::query()->exists())) {
                return null;
            }

            return $rows;
        } catch (Throwable $exception) {
            Log::warning("Content [{$type}] fell back to seed data: {$exception->getMessage()}");

            return null;
        }
    }

    /**
     * @param  class-string<Model>  $model
     * @return Collection<int, Model>
     */
    protected static function fromSeedData(string $type, string $model): Collection
    {
        $items = collect(static::seedData($type))
            ->map(fn (array $row, int $index) => (new $model)->forceFill($row + [
                'id' => $index + 1,
                'is_published' => true,
            ]))
            ->filter(fn (Model $item) => (bool) $item->getAttribute('is_published'))
            ->filter(fn (Model $item) => $type !== 'posts' || $item->getAttribute('published_at') === null || $item->getAttribute('published_at')->lte(now()));

        $items = $type === 'posts'
            ? $items->sortByDesc(fn (Model $item) => (string) $item->getAttribute('published_at'))
            : $items->sortBy(fn (Model $item) => (int) $item->getAttribute('sort_order'));

        return new Collection($items->values()->all());
    }
}
