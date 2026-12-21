@extends('components.layouts.app')

@section('content')
<!-- Hero Section -->
<section id="hero" class="hero section dark-background">
    <img src="{{ asset('vendor/theme/assets/img/hero-bg-2.jpg') }}" alt="File compression background"
        class="hero-bg" loading="eager">

    <div class="container">
        <div class="row gy-4 justify-content-between">
            <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-in">
                <h1>Your files. Just lighter. With <span>{{ config('app.name', 'Fastprune') }}</span></h1>
                <p>We help you shrink images and files effortlessly, saving space and boosting speed without
                    losing quality. Compress JPG, PNG, PDF, ZIP, JS, CSS and more formats online for free.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('image') }}" class="btn-get-started"
                        aria-label="Compress images">Compress Images</a>
                    <a href="{{ route('pdf') }}" class="btn-get-started btn-outline-light"
                        aria-label="Compress PDFs">Compress PDFs</a>
                </div>
            </div>

            <div class="col-lg-4 order-lg-last hero-img" data-aos="zoom-out" data-aos-delay="100">
                <img src="{{ asset('vendor/theme/assets/img/hero-img.png') }}"
                    class="img-fluid animated rounded"
                    alt="File compression interface showing before and after file sizes" width="400"
                    height="300" loading="eager">
            </div>
        </div>
    </div>

    <svg class="hero-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
        viewBox="0 24 150 28" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <path id="wave-path" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z">
            </path>
        </defs>
        <g class="wave1">
            <use xlink:href="#wave-path" x="50" y="3"></use>
        </g>
        <g class="wave2">
            <use xlink:href="#wave-path" x="50" y="0"></use>
        </g>
        <g class="wave3">
            <use xlink:href="#wave-path" x="50" y="9"></use>
        </g>
    </svg>
</section><!-- /Hero Section -->

@include('partials.tools-section')
@include('partials.how-it-works')
@include('partials.supported-formats')
@include('partials.privacy-security')
@include('partials.use-cases')
@include('partials.faq')
@include('partials.cta-section')
@endsection
