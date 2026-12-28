<?php

namespace App\Http\Controllers;

use App\Services\LegalContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __construct(
        private readonly LegalContentService $legalContent
    ) {}

    public function index(Request $request): Response
    {
        return Inertia::render('Home', [
            'meta' => $this->sharedMeta($request),
            'faq' => config('site.faq', []),
        ]);
    }

    public function about(Request $request): Response
    {
        return Inertia::render('About', [
            'meta' => $this->sharedMeta($request),
        ]);
    }

    public function legal(Request $request, string $page): Response
    {
        $content = $this->legalContent->getPage($page);

        return Inertia::render('Legal', [
            ...$content,
            'meta' => $this->sharedMeta($request),
        ]);
    }

    public function contact(Request $request): Response
    {
        return Inertia::render('Contact', [
            'meta' => $this->sharedMeta($request),
        ]);
    }

    public function sendContact(Request $request): RedirectResponse
    {
        // Rate limiting: 5 requests per minute per IP
        $key = 'contact-form:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Too many requests. Please try again later.',
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
            'honeypot' => ['nullable', 'string'], // Bot trap - checked manually
        ]);

        // Check honeypot - if filled, it's likely a bot
        if (! empty($validated['honeypot'])) {
            // Silently succeed but don't send email
            RateLimiter::hit($key, 60);

            return back()->with('success', 'Thank you for your message. We\'ll get back to you soon!');
        }

        RateLimiter::hit($key, 60); // 1 minute decay

        // Send email (configure MAIL_MAILER in .env)
        Mail::raw(
            "Name: {$validated['name']}\nEmail: {$validated['email']}\nSubject: {$validated['subject']}\n\nMessage:\n{$validated['message']}",
            function ($message) use ($validated) {
                $message->to(config('site.contact_email'))
                    ->subject('Contact Form: '.$validated['subject'])
                    ->replyTo($validated['email'], $validated['name']);
            }
        );

        return back()->with('success', 'Thank you for your message. We\'ll get back to you soon!');
    }

    /**
     * @return array<string, mixed>
     */
    private function sharedMeta(Request $request): array
    {
        return view()->shared('pageMetadata', [
            'title' => config('app.name', 'Fastprune').' - Fast & Free File Compression Online',
            'metaDescription' => 'Compress images, PDFs & files online for free. Reduce size by up to 80% without quality loss.',
            'canonical' => $request->path() === '/' ? '/' : '/'.$request->path(),
        ]);
    }
}
