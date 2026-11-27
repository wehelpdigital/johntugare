<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Support\Content;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact', [
            'services' => Content::services(),
            'faqs' => Content::faqs('working-together'),
        ]);
    }

    public function store(ContactRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->safe()->except('website');

        try {
            $message = ContactMessage::query()->create($data + [
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            ]);

            if ($recipient = config('profile.contact_email')) {
                Mail::to($recipient)->send(new ContactMessageReceived($message));
            }
        } catch (Throwable $exception) {
            report($exception);

            $error = 'Sorry — your message could not be sent right now. Please reach out on LinkedIn instead.';

            return $request->expectsJson()
                ? response()->json(['message' => $error], 503)
                : back()->withInput()->with('contact_error', $error);
        }

        $success = 'Thanks, '.Str::before($data['name'], ' ').'! Your message is in. I’ll get back to you soon.';

        return $request->expectsJson()
            ? response()->json(['message' => $success])
            : back()->with('contact_success', $success);
    }
}
