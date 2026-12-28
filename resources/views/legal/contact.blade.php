@extends('components.layouts.app')

@section('content')
<section id="contact" class="contact section">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <header class="mb-5 text-center">
                    <h1>Contact Us</h1>
                    <p class="lead">We\'d love to hear from you. Send us a message and we\'ll respond as soon as possible.</p>
                </header>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}" class="contact-form" toolname="send_contact_message" tooldescription="Send a message to the Fastprune team. Provide a name, email address, subject, and message, then submit the form.">
                    @csrf

                    <!-- Honeypot field - hidden from users, filled by bots -->
                    <div class="form-group d-none" aria-hidden="true">
                        <label for="honeypot">Don\'t fill this</label>
                        <input type="text" id="honeypot" name="honeypot" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="row gy-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Your Name" value="{{ old('name') }}" required>
                                <label for="name">Your Name</label>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required>
                                <label for="email">Email Address</label>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" placeholder="Subject" value="{{ old('subject') }}" required>
                                <label for="subject">Subject</label>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" placeholder="Your Message" style="height: 150px" required>{{ old('message') }}</textarea>
                                <label for="message">Message</label>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary btn-lg px-5">Send Message</button>
                        </div>
                    </div>
                </form>

                <div class="row mt-5 gy-4">
                    <div class="col-md-4 text-center">
                        <i class="bi bi-envelope display-4 text-primary"></i>
                        <h4 class="mt-3">Email</h4>
                        <p><a href="mailto:{{ config('mail.from.address', 'support@example.com') }}">{{ config('mail.from.address', 'support@example.com') }}</a></p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="bi bi-shield-check display-4 text-primary"></i>
                        <h4 class="mt-3">Security</h4>
                        <p><a href="mailto:{{ config('mail.from.address', 'security@example.com') }}">{{ config('mail.from.address', 'security@example.com') }}</a></p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="bi bi-exclamation-triangle display-4 text-primary"></i>
                        <h4 class="mt-3">Abuse Reports</h4>
                        <p><a href="mailto:{{ config('mail.from.address', 'abuse@example.com') }}">{{ config('mail.from.address', 'abuse@example.com') }}</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
