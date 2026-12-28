<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'inertia';

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'app' => [
                'name' => config('site.name'),
                'url' => config('app.url'),
                'contactEmail' => config('site.contact_email'),
                'description' => config('site.short_description'),
                'sameAs' => array_values(config('site.same_as', [])),
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'routes' => [
                'home' => route('home'),
                'image' => route('image'),
                'pdf' => route('pdf'),
                'zip' => route('zip'),
                'minify' => route('minify'),
                'about' => route('about'),
                'contact' => route('contact'),
                'contactSend' => route('contact.send'),
                'privacy' => route('privacy'),
                'terms' => route('terms'),
                'cookies' => route('cookies'),
                'refund' => route('refund'),
            ],
        ];
    }
}
