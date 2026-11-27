<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Milestone;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Support\Content;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Schema;

/**
 * Syncs the site content defined in database/content/*.php into the database.
 * Safe to run repeatedly: rows are matched on their slug or key and updated in place.
 * Only columns that exist at the time it runs are written, so older migrations that
 * call this seeder keep working after new columns are added.
 */
class ContentSeeder extends Seeder
{
    /**
     * Seed the site content.
     */
    public function run(): void
    {
        $this->sync(Service::class, 'services', 'slug');
        $this->sync(Project::class, 'projects', 'slug');
        $this->sync(Post::class, 'posts', 'slug');
        $this->sync(Faq::class, 'faqs', 'key');
        $this->sync(Milestone::class, 'milestones', 'key');

        Content::flush();
    }

    /**
     * @param  class-string<Model>  $model
     */
    protected function sync(string $model, string $type, string $key): void
    {
        $table = (new $model)->getTable();
        $columns = Schema::getColumnListing($table);

        foreach (Content::seedData($type) as $row) {
            $model::query()->updateOrCreate([$key => $row[$key]], Arr::only($row, $columns));
        }
    }
}
