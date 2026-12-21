@extends('components.layouts.app')

@section('content')
<section id="about" class="about section">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <header class="mb-5 text-center">
                    <h1>About {{ config('app.name', 'Fastprune') }}</h1>
                    <p class="lead">Your files. Just lighter.</p>
                </header>

                <article class="prose prose-lg max-w-none">
                    <section>
                        <h2>Our Mission</h2>
                        <p>We believe storage and speed shouldn\'t come at the cost of quality. Our smart compression technology helps you shrink images and files effortlessly, saving space, improving performance, and keeping every detail intact.</p>
                        <p>Whether you\'re a business, developer, or everyday user, {{ config('app.name', 'Fastprune') }} makes your digital life lighter, faster, and easier.</p>
                    </section>

                    <section>
                        <h2>What We Offer</h2>
                        <ul>
                            <li><strong>Free forever:</strong> No hidden costs, no premium tiers, no subscriptions</li>
                            <li><strong>No registration:</strong> Start compressing immediately, no account needed</li>
                            <li><strong>Privacy-first:</strong> Files auto-deleted after 24 hours, no tracking</li>
                            <li><strong>Multiple formats:</strong> Images, PDFs, ZIP, JavaScript, CSS</li>
                            <li><strong>Large file support:</strong> Up to 200MB per file</li>
                            <li><strong>Secure:</strong> HTTPS/TLS 1.3 encryption for all transfers</li>
                        </ul>
                    </section>

                    <section>
                        <h2>Our Values</h2>
                        <div class="row gy-4 mt-4">
                            <div class="col-md-6">
                                <h4><i class="bi bi-shield-check text-primary"></i> Privacy</h4>
                                <p>Your files are yours. We don\'t view, share, or analyze them.</p>
                            </div>
                            <div class="col-md-6">
                                <h4><i class="bi bi-lightning text-primary"></i> Performance</h4>
                                <p>Fast compression without quality compromise.</p>
                            </div>
                            <div class="col-md-6">
                                <h4><i class="bi bi-heart text-primary"></i> Simplicity</h4>
                                <p>No complex settings. Upload, compress, download.</p>
                            </div>
                            <div class="col-md-6">
                                <h4><i class="bi bi-infinity text-primary"></i> Accessibility</h4>
                                <p>Free for everyone, everywhere, no barriers.</p>
                            </div>
                        </div>
                    </section>

                    <section>
                        <h2>Technology</h2>
                        <p>Built with modern, reliable technologies:</p>
                        <ul>
                            <li>Laravel 12 (PHP 8.2+)</li>
                            <li>Livewire 3 for reactive interfaces</li>
                            <li>Intervention Image for image processing</li>
                            <li>MostafaZNV PDF Optimizer for PDF compression</li>
                            <li>MatthiasMullie Minify for JS/CSS minification</li>
                            <li>Bootstrap 5 for responsive UI</li>
                        </ul>
                    </section>

                    <section>
                        <h2>Contact</h2>
                        <p>We\'d love to hear from you. Reach out via our <a href="{{ route('contact') }}">contact form</a> or email us at <a href="mailto:{{ config('mail.from.address', 'hello@example.com') }}">{{ config('mail.from.address', 'hello@example.com') }}</a>.</p>
                    </section>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection
