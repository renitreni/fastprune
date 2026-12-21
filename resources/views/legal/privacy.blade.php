@extends('components.layouts.app')

@section('content')
<section id="privacy" class="privacy section">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <header class="mb-5 text-center">
                    <h1>Privacy Policy</h1>
                    <p class="lead text-muted">Last updated: {{ now()->format('F d, Y') }}</p>
                </header>

                <article class="prose prose-lg max-w-none">
                    <section>
                        <h2>1. Introduction</h2>
                        <p>{{ config('app.name', 'Fastprune') }} ("we," "our," or "us") operates this website and the associated file compression tools. We respect your privacy and are committed to protecting your personal data. This Privacy Policy explains how we collect, use, and safeguard your information when you use our services.</p>
                    </section>

                    <section>
                        <h2>2. Information We Collect</h2>
                        <h3>2.1 Files You Upload</h3>
                        <p>When you use our compression tools, you may upload files (images, PDFs, ZIP archives, JavaScript, CSS). These files are processed on our servers to perform the requested compression or optimization.</p>
                        <h3>2.2 Technical Data</h3>
                        <p>We automatically collect certain technical information when you visit our website, including:</p>
                        <ul>
                            <li>IP address (anonymized where possible)</li>
                            <li>Browser type and version</li>
                            <li>Operating system</li>
                            <li>Referrer URL</li>
                            <li>Time and date of access</li>
                        </ul>
                        <h3>2.3 Contact Form Data</h3>
                        <p>If you use our contact form, we collect your name, email address, subject, and message content to respond to your inquiry.</p>
                    </section>

                    <section>
                        <h2>3. How We Use Your Information</h2>
                        <ul>
                            <li>To provide and maintain our compression services</li>
                            <li>To process and deliver your compressed files</li>
                            <li>To respond to your contact form submissions</li>
                            <li>To improve our website and tools</li>
                            <li>To ensure security and prevent abuse</li>
                            <li>To comply with legal obligations</li>
                        </ul>
                    </section>

                    <section>
                        <h2>4. File Retention and Deletion</h2>
                        <p><strong>This is a critical part of our privacy commitment:</strong></p>
                        <ul>
                            <li>Uploaded files are stored temporarily during processing</li>
                            <li>Processed (compressed) files are available for download for <strong>24 hours</strong></li>
                            <li>After 24 hours, all uploaded and processed files are <strong>automatically and permanently deleted</strong> from our servers</li>
                            <li>We do not keep backups of your files</li>
                            <li>We do not access, view, or analyze the contents of your files</li>
                        </ul>
                    </section>

                    <section>
                        <h2>5. Data Security</h2>
                        <ul>
                            <li>All data transmission uses HTTPS/TLS 1.3 encryption</li>
                            <li>Files are processed on isolated server instances</li>
                            <li>Access to file storage is restricted to the processing system only</li>
                            <li>We implement rate limiting and abuse prevention measures</li>
                        </ul>
                    </section>

                    <section>
                        <h2>6. Third-Party Services</h2>
                        <p>We do not use third-party analytics, tracking, or advertising services on our tool pages. Our website may load fonts from Google Fonts and Bootstrap Icons from our own server.</p>
                    </section>

                    <section>
                        <h2>7. Your Rights</h2>
                        <p>Depending on your jurisdiction, you may have rights including:</p>
                        <ul>
                            <li>Right to access your personal data</li>
                            <li>Right to rectification</li>
                            <li>Right to erasure ("right to be forgotten")</li>
                            <li>Right to restrict processing</li>
                            <li>Right to data portability</li>
                            <li>Right to object to processing</li>
                        </ul>
                        <p>To exercise these rights, contact us at <a href="mailto:{{ config('mail.from.address', 'privacy@example.com') }}">{{ config('mail.from.address', 'privacy@example.com') }}</a>.</p>
                    </section>

                    <section>
                        <h2>8. International Transfers</h2>
                        <p>Our servers are located in [SERVER LOCATION]. By using our services, you consent to the transfer of your data to this location.</p>
                    </section>

                    <section>
                        <h2>9. Children's Privacy</h2>
                        <p>Our services are not intended for children under 13 (or 16 in some jurisdictions). We do not knowingly collect personal information from children.</p>
                    </section>

                    <section>
                        <h2>10. Changes to This Policy</h2>
                        <p>We may update this Privacy Policy from time to time. The "Last updated" date at the top of this page will reflect the most recent changes. Continued use of our services constitutes acceptance of the updated policy.</p>
                    </section>

                    <section>
                        <h2>11. Contact Us</h2>
                        <p>If you have questions about this Privacy Policy or our data practices, please contact us:</p>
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
