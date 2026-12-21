@extends('components.layouts.app')

@section('content')
<section id="terms" class="terms section">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <header class="mb-5 text-center">
                    <h1>Terms of Service</h1>
                    <p class="lead text-muted">Last updated: {{ now()->format('F d, Y') }}</p>
                </header>

                <article class="prose prose-lg max-w-none">
                    <section>
                        <h2>1. Acceptance of Terms</h2>
                        <p>By accessing and using {{ config('app.name', 'Fastprune') }} ("the Service"), you agree to be bound by these Terms of Service ("Terms"). If you disagree with any part of these Terms, you may not use the Service.</p>
                    </section>

                    <section>
                        <h2>2. Description of Service</h2>
                        <p>We provide free, online file compression tools including:</p>
                        <ul>
                            <li>Image compression (JPG, PNG, WebP, GIF, BMP, TIFF, SVG)</li>
                            <li>PDF optimization</li>
                            <li>ZIP file compression</li>
                            <li>JavaScript and CSS minification</li>
                        </ul>
                        <p>Maximum file size: 200MB per file. No registration required.</p>
                    </section>

                    <section>
                        <h2>3. License Grant</h2>
                        <p>Subject to these Terms, we grant you a limited, non-exclusive, non-transferable, revocable license to use the Service for personal or commercial purposes.</p>
                    </section>

                    <section>
                        <h2>4. User Responsibilities</h2>
                        <p>You agree to:</p>
                        <ul>
                            <li>Use the Service only for lawful purposes</li>
                            <li>Not upload files containing malware, viruses, or harmful code</li>
                            <li>Not upload illegal, infringing, or harmful content</li>
                            <li>Not attempt to reverse engineer, decompile, or disrupt the Service</li>
                            <li>Not exceed rate limits or abuse the free tier</li>
                            <li>Own or have rights to all files you upload</li>
                        </ul>
                    </section>

                    <section>
                        <h2>5. Intellectual Property</h2>
                        <p>The Service and its original content, features, and functionality are owned by {{ config('app.name', 'Fastprune') }} and are protected by international copyright, trademark, and other intellectual property laws. You retain all rights to files you upload and download.</p>
                    </section>

                    <section>
                        <h2>6. File Processing and Storage</h2>
                        <ul>
                            <li>Files are processed on our servers and automatically deleted after 24 hours</li>
                            <li>We do not claim ownership of your uploaded or processed files</li>
                            <li>We do not view, share, or analyze file contents</li>
                            <li>Downloaded files are provided "as is" without warranties of any kind</li>
                        </ul>
                    </section>

                    <section>
                        <h2>7. Disclaimer of Warranties</h2>
                        <p>THE SERVICE IS PROVIDED "AS IS" AND "AS AVAILABLE" WITHOUT WARRANTIES OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO IMPLIED WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE, NON-INFRINGEMENT, OR COURSE OF PERFORMANCE.</p>
                        <p>We do not warrant that the Service will be uninterrupted, error-free, or free of harmful components.</p>
                    </section>

                    <section>
                        <h2>8. Limitation of Liability</h2>
                        <p>TO THE MAXIMUM EXTENT PERMITTED BY LAW, {{ config('app.name', 'Fastprune') }} SHALL NOT BE LIABLE FOR ANY INDIRECT, INCIDENTAL, SPECIAL, CONSEQUENTIAL, OR PUNITIVE DAMAGES, INCLUDING WITHOUT LIMITATION, LOSS OF PROFITS, DATA, USE, GOODWILL, OR OTHER INTANGIBLE LOSSES, RESULTING FROM YOUR USE OR INABILITY TO USE THE SERVICE.</p>
                    </section>

                    <section>
                        <h2>9. Indemnification</h2>
                        <p>You agree to defend, indemnify, and hold harmless {{ config('app.name', 'Fastprune') }} and its officers, directors, employees, and agents from and against any claims, damages, obligations, losses, liabilities, costs, or expenses arising from your use of the Service or violation of these Terms.</p>
                    </section>

                    <section>
                        <h2>10. Termination</h2>
                        <p>We may terminate or suspend your access to the Service immediately, without prior notice, for any reason, including breach of these Terms. Upon termination, your right to use the Service ceases immediately.</p>
                    </section>

                    <section>
                        <h2>11. Governing Law</h2>
                        <p>These Terms shall be governed by and construed in accordance with the laws of [YOUR JURISDICTION], without regard to its conflict of law provisions.</p>
                    </section>

                    <section>
                        <h2>12. Changes to Terms</h2>
                        <p>We reserve the right to modify these Terms at any time. Changes will be effective immediately upon posting. Your continued use of the Service constitutes acceptance of the revised Terms.</p>
                    </section>

                    <section>
                        <h2>13. Contact Information</h2>
                        <p>For questions about these Terms, contact us:</p>
                        <address>
                            <strong>{{ config('app.name', 'Fastprune') }}</strong><br>
                            Email: <a href="mailto:{{ config('mail.from.address', 'legal@example.com') }}">{{ config('mail.from.address', 'legal@example.com') }}</a><br>
                            Contact Form: <a href="{{ route('contact') }}">{{ route('contact') }}</a>
                        </address>
                    </section>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection
