@extends('layouts.dashboard.master')

@section('content')
<div class="container">
    <h1>{{ $portofolio->title }}</h1>
    <img src="{{ asset('storage/' . $portofolio->cover_image) }}" width="200" class="mb-3">
    <p>{{ $portofolio->description }}</p>

    <h4>Gambar Tambahan:</h4>
    <div class="d-flex flex-wrap">
        @foreach($portofolio->images as $img)
            <img src="{{ asset('storage/' . $img->image_path) }}" width="150" class="me-2 mb-2">
        @endforeach
    </div>

    <a href="{{ route('portofolios.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
