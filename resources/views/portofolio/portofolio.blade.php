@extends('layouts.layouts')
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/portofolio.css') }}">
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="display-4">portofolio Showcase</h1>
            <p class="lead">Discover our collection of innovative projects and creative solutions that define excellence</p>

            <div class="hero-stats d-flex justify-content-center gap-5 mt-5">
                <div class="stat-item">
                    <span class="stat-number" data-count="50">0</span>
                    <span class="stat-label">Projects</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="25">0</span>
                    <span class="stat-label">Happy Clients</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="3">0</span>
                    <span class="stat-label">Years Experience</span>
                </div>
            </div>
        </div>
    </section>

    <!-- portofolio Section -->
    <section class="portofolio-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Featured Projects</h2>
                <p class="section-subtitle">A curated selection of our most impactful work</p>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach($portofolios as $item)
                    <div class="col">
                        <article class="portofolio-item">
                            <div class="portofolio-image">
                                @php
                                    $coverImage = $item->cover_image && file_exists(storage_path('app/public/' . $item->cover_image))
                                        ? asset('storage/' . $item->cover_image)
                                        : 'https://via.placeholder.com/600x400?text=No+Image';
                                @endphp

                                <a href="{{ route('portofolio.show', $item->id) }}">
                                    <img src="{{ $coverImage }}" class="img-fluid" alt="{{ $item->title }}">
                                </a>

                                <div class="portofolio-overlay">
                                    <a href="{{ route('portofolio.show', $item->id) }}" class="view-project">Detail</a>
                                </div>
                            </div>

                            <div class="portofolio-content">
                                <h3 class="portofolio-title">
                                    <a href="{{ route('portofolio.show', $item->id) }}">{{ $item->title }}</a>
                                </h3>
                                <p class="portofolio-description">{{ Str::limit($item->description, 100) }}</p>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">Ingin Conveyor yang Sesuai Kebutuhan Anda?</h2>
                <p class="cta-text">Kami menyediakan layanan <strong>custom conveyor</strong> yang bisa disesuaikan dengan spesifikasi, ukuran, dan desain sesuai permintaan Anda.</p>
                <a href="https://wa.me/6285311065944?text={{ urlencode('Halo Admin, saya ingin memesan custom conveyor sesuai kebutuhan saya. Mohon informasi lebih lanjut.') }}"
                class="cta-button" target="_blank">Pesan Custom Conveyor</a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/portofolio.js') }}"></script>
@endpush

