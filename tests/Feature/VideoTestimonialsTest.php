<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoTestimonialsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_the_carousel_stays_hidden_until_videos_are_configured(): void
    {
        config(['profile.video_testimonials' => []]);

        $this->get('/')->assertOk()->assertDontSee('data-video-carousel', false);
    }

    public function test_the_configured_testimonial_videos_exist(): void
    {
        foreach (config('profile.video_testimonials') as $video) {
            $this->assertFileExists(public_path($video['src']));
            $this->assertFileExists(public_path($video['poster']));
        }
    }

    public function test_the_home_page_shows_a_click_to_play_carousel_with_video_schema(): void
    {
        config(['profile.video_testimonials' => [
            ['src' => 'videos/testimonials/one.mp4', 'poster' => 'videos/testimonials/one.jpg', 'aspect' => '9/16', 'duration' => 'PT40S', 'uploaded' => '2026-11-29'],
            ['src' => 'videos/testimonials/two.mp4', 'poster' => 'videos/testimonials/two.jpg', 'aspect' => '16/9', 'duration' => 'PT1M5S', 'uploaded' => '2026-11-29'],
        ]]);

        $response = $this->get('/')->assertOk();

        $response->assertSee('data-video-carousel', false);
        $response->assertSee('videos/testimonials/one.mp4', false);
        $response->assertSee('data-vt-next', false);
        $response->assertSee('"@type":"VideoObject"', false);
        $response->assertDontSee(' autoplay', false);
    }
}
