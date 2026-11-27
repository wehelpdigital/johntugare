<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Milestone;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Support\Content;
use Illuminate\Database\Seeder;

/**
 * Syncs the site content defined in database/content/*.php into the database.
 * Safe to run repeatedly: rows are matched on their slug or key and updated in place.
 */
class ContentSeeder extends Seeder
{
    /**
     * Seed the site content.
     */
    public function run(): void
    {
        foreach (Content::seedData('services') as $row) {
            Service::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }

        foreach (Content::seedData('projects') as $row) {
            Project::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }

        foreach (Content::seedData('posts') as $row) {
            Post::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }

        foreach (Content::seedData('faqs') as $row) {
            Faq::query()->updateOrCreate(['key' => $row['key']], $row);
        }

        foreach (Content::seedData('milestones') as $row) {
            Milestone::query()->updateOrCreate(['key' => $row['key']], $row);
        }

        Content::flush();
    }
}
