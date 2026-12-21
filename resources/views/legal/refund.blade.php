@extends('components.layouts.app')

@section('content')
<section id="refund" class="refund section">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <header class="mb-5 text-center">
                    <h1>Refund Policy</h1>
                    <p class="lead text-muted">Last updated: {{ now()->format('F d, Y') }}</p>
                </header>

                <article class="prose prose-lg max-w-none">
                    <section>
                        <h2>Free Service</h2>
                        <p>{{ config('app.name', 'Fastprune' )}} is a completely free service. All compression tools are available at no cost, with no registration, no subscriptions, and no paid tiers.</p>
                        <p>Since there are no payments, purchases, or subscriptions, <strong>this refund policy confirms that no refunds are applicable</strong>.</p>
                    </section>

                    <section>
                        <h2>No Charges</h2>
                        <ul>
                            <li>No setup fees</li>
                            <li>No monthly or annual subscriptions</li>
                            <li>No per-file charges</li>
                            <li>No premium/paid features</li>
                            <li>No hidden costs</li>
                        </ul>
                    </section>

                    <section>
                        <h2>Third-Party Services</h2>
                        <p>If you use any third-party services in conjunction with our tools (e.g., cloud storage, CDN, payment processors for your own business), their refund policies apply separately.</p>
                    </section>

                    <section>
                        <h2>Contact Us</h2>
                        <p>If you have any questions about this policy:</p>
                        <address>
                            <strong>{{ config('app.name', 'Fastprune') }}</strong><br>
                            Email: <a href="mailto:{{ config('mail.from.address', 'billing@example.com') }}">{{ config('mail.from.address', 'billing@example.com') }}</a><br>
                            Contact Form: <a href="{{ route('contact') }}">{{ route('contact') }}</a>
                        </address>
                    </section>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection
