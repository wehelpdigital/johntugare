<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    protected function validPayload(): array
    {
        return [
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'company' => 'Santos Farms',
            'country' => 'Philippines',
            'service' => 'AI for Agriculture (AgTech)',
            'budget' => 'Pilot / proof of concept',
            'message' => 'We want to digitise our cropping schedules and add AI recommendations.',
        ];
    }

    public function test_a_visitor_can_send_a_message(): void
    {
        $response = $this->from('/contact')->post('/contact', $this->validPayload());

        $response->assertRedirect('/contact');
        $response->assertSessionHas('contact_success');
        $this->assertDatabaseHas('contact_messages', ['email' => 'maria@example.com', 'company' => 'Santos Farms']);
    }

    public function test_ajax_submissions_receive_json(): void
    {
        $this->postJson('/contact', $this->validPayload())
            ->assertOk()
            ->assertJsonStructure(['message']);

        $this->assertSame(1, ContactMessage::query()->count());
    }

    public function test_invalid_submissions_are_rejected(): void
    {
        $this->postJson('/contact', ['name' => '', 'email' => 'not-an-email', 'message' => 'short'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'message']);

        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_honeypot_submissions_are_rejected(): void
    {
        $this->postJson('/contact', $this->validPayload() + ['website' => 'https://spam.example'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['website']);

        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_notification_email_is_sent_when_a_recipient_is_configured(): void
    {
        Mail::fake();
        config(['profile.contact_email' => 'inbox@example.com']);

        $this->postJson('/contact', $this->validPayload())->assertOk();

        Mail::assertSent(ContactMessageReceived::class, fn (ContactMessageReceived $mail) => $mail->hasTo('inbox@example.com'));
    }

    public function test_no_email_is_sent_without_a_recipient(): void
    {
        Mail::fake();
        config(['profile.contact_email' => null]);

        $this->postJson('/contact', $this->validPayload())->assertOk();

        Mail::assertNothingSent();
    }

    public function test_submissions_are_rate_limited(): void
    {
        foreach (range(1, 3) as $attempt) {
            $this->postJson('/contact', $this->validPayload())->assertOk();
        }

        $this->postJson('/contact', $this->validPayload())->assertTooManyRequests();
    }
}
