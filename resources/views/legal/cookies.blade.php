@extends('components.layouts.app')

@section('content')
<section id="cookies" class="cookies section">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <header class="mb-5 text-center">
                    <h1>Cookie Policy</h1>
                    <p class="lead text-muted">Last updated: {{ now()->format('F d, Y') }}</p>
                </header>

                <article class="prose prose-lg max-w-none">
                    <section>
                        <h2>1. What Are Cookies</h2>
                        <p>Cookies are small text files stored on your device when you visit a website. They help the website function properly and provide information to the site owners.</p>
                    </section>

                    <section>
                        <h2>2. Cookies We Use</h2>
                        <p><strong>{{ config('app.name', 'Fastprune') }} uses only essential cookies:</strong></p>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Cookie Name</th>
                                    <th>Type</th>
                                    <th>Duration</th>
                                    <th>Purpose</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>laravel_session</td>
                                    <td>Essential</td>
                                    <td>Session</td>
                                    <td>Maintains user session across requests (required for file uploads)</td>
                                </tr>
                                <tr>
                                    <td>XSRF-TOKEN</td>
                                    <td>Essential</td>
                                    <td>Session</td>
                                    <td>CSRF protection for form submissions</td>
                                </tr>
                                <tr>
                                    <td>cookie_consent</td>
                                    <td>Essential</td>
                                    <td>1 year</td>
                                    <td>Remembers your cookie preference</td>
                                </tr>
                            </tbody>
                        </table>
                        <p>We do <strong>not</strong> use:</p>
                        <ul>
                            <li>Analytics cookies (Google Analytics, Matomo, etc.)</li>
                            <li>Advertising/tracking cookies</li>
                            <li>Third-party marketing cookies</li>
                            <li>Social media tracking pixels</li>
                        </ul>
                    </section>

                    <section>
                        <h2>3. Legal Basis</h2>
                        <p>Essential cookies are processed on the basis of our legitimate interest in providing a functional, secure website (GDPR Art. 6(1)(f)).</p>
                    </section>

                    <section>
                        <h2>4. Managing Cookies</h2>
                        <p>You can control cookies through your browser settings:</p>
                        <ul>
                            <li>Block all cookies (may break file upload functionality)</li>
                            <li>Delete existing cookies</li>
                            <li>Set preferences per site</li>
                        </ul>
                        <p>Note: Disabling essential cookies will prevent our compression tools from working correctly.</p>
                    </section>

                    <section>
                        <h2>5. Changes</h2>
                        <p>We may update this Cookie Policy to reflect changes in our practices. The "Last updated" date will reflect the most recent revision.</p>
                    </section>

                    <section>
                        <h2>6. Contact Us</h2>
                        <p>Questions about this Cookie Policy?</p>
                        <address>
                            <strong>{{ config('app.name', 'Fastprune') }}</strong><br>
                            Email: <a href="mailto:{{ config('mail.from.address', 'privacy@example.com') }}">{{ config('mail.from.address', 'privacy@example.com') }}</a><br>
                            Contact Form: <a href="{{ route('contact') }}">{{ route('contact') }}</a>
                        </address>
                    </section>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection
