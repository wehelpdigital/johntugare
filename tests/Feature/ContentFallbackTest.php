<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Milestone;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Support\Content;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ContentFallbackTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Content::flush();
    }

    protected function tearDown(): void
    {
        Content::flush();

        parent::tearDown();
    }

    public function test_the_initial_migration_seeds_all_site_content(): void
    {
        $this->assertSame(count(Content::seedData('services')), Service::query()->count());
        $this->assertSame(count(Content::seedData('projects')), Project::query()->count());
        $this->assertSame(count(Content::seedData('posts')), Post::query()->count());
        $this->assertSame(count(Content::seedData('faqs')), Faq::query()->count());
        $this->assertSame(count(Content::seedData('milestones')), Milestone::query()->count());
    }

    public function test_database_edits_are_reflected_on_the_site(): void
    {
        Service::query()->where('slug', 'custom-ai-development')->update(['title' => 'Bespoke AI Engineering']);

        $this->get('/services')->assertOk()->assertSee('Bespoke AI Engineering');
    }

    public function test_unpublished_content_is_hidden(): void
    {
        Post::query()->where('slug', 'custom-ai-vs-off-the-shelf-ai-tools')->update(['is_published' => false]);

        $this->get('/insights')->assertOk()->assertDontSee('Custom AI vs Off-the-Shelf AI Tools');
        $this->get('/insights/custom-ai-vs-off-the-shelf-ai-tools')->assertNotFound();
    }

    public function test_pages_fall_back_to_seed_content_when_tables_are_empty(): void
    {
        Service::query()->delete();
        Project::query()->delete();

        $this->get('/')->assertOk()->assertSee('Custom AI Development')->assertSee('Anee.io');
        $this->get('/services/agritech-ai')->assertOk()->assertSee('AI for Agriculture (AgTech)');
    }

    public function test_pages_still_render_when_the_database_is_unavailable(): void
    {
        Schema::drop('services');
        Schema::drop('faqs');

        $this->get('/')->assertOk()->assertSee('Custom AI Development')->assertSee('Who is John Tugare?');
    }

    public function test_the_content_seeder_is_idempotent(): void
    {
        $this->seed(ContentSeeder::class);
        $this->seed(ContentSeeder::class);

        $this->assertSame(count(Content::seedData('services')), Service::query()->count());
    }
}
