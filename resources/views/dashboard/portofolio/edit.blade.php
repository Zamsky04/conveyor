@extends('layouts.dashboard.master')

@section('content')
<div class="container">
    <h1>Edit Portofolio</h1>
    <form action="{{ route('portofolios.update', $portofolio) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="title" class="form-control" value="{{ $portofolio->title }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control">{{ $portofolio->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Cover Image</label>
            <input type="file" name="cover_image" class="form-control">
            <img src="{{ asset('storage/' . $portofolio->cover_image) }}" width="100" class="mt-2">
        </div>
        <div class="mb-3">
            <label>Gambar Tambahan</label>
            <input type="file" name="images[]" class="form-control" multiple>
            <div class="mt-2">
                @foreach($portofolio->images as $img)
                    <img src="{{ asset('storage/' . $img->image_path) }}" width="80" class="me-2 mb-2">
                @endforeach
            </div>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
