@extends('layouts.layouts')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/portofolio-detail.css') }}">
@endpush

@section('content')
    <header class="gallery-header">
        <div class="container">
            <h2 class="mb-4">{{ $portofolio->title }}</h2>
            <p class="mb-5">{{ $portofolio->description }}</p>
        </div>
    </header>

    <section class="gallery-container">
        <div class="container">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @forelse($portofolio->images as $image)
                    <div class="col">
                        <div class="gallery-item">
                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                class="img-fluid rounded shadow-sm"
                                alt="{{ $portofolio->title }}">
                        </div>
                    </div>
                @empty
                    <div class="col">
                        <div class="alert alert-warning w-100">
                            Belum ada gambar untuk portofolio ini.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
