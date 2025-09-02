@extends('layouts.dashboard.master')

@section('content')
<div class="container">
    <h1>Tambah Conveyor</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Pesan flash dan error di atas form --}}
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ isset($conveyor) ? route('conveyors.update', $conveyor->id) : route('conveyors.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="mt-3">
    @csrf
    @if(isset($conveyor)) @method('PUT') @endif

    <!-- Nama Conveyor -->
    <div class="mb-3">
        <label for="name" class="form-label">Nama Conveyor</label>
        <input id="name" type="text" name="name" class="form-control"
            value="{{ old('name', $conveyor->name ?? '') }}" required>
        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <!-- Jenis Conveyor (pakai key => label) -->
    <div class="mb-3">
        <label for="type" class="form-label">Jenis Conveyor</label>
        <select id="type" name="type" class="form-select" required>
        <option value="">-- Pilih --</option>
        @foreach($conveyorTypes as $key => $label)
            <option value="{{ $key }}" {{ old('type', $conveyor->type ?? '') == $key ? 'selected' : '' }}>
            {{ $label }}
            </option>
        @endforeach
        </select>
        @error('type') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <!-- Lokasi -->
    <div class="mb-3">
        <label for="location" class="form-label">Lokasi</label>
        <select id="location" name="location" class="form-select" required>
        <option value="">-- Pilih --</option>
        @foreach($locations as $loc)
            <option value="{{ $loc }}" {{ old('location', $conveyor->location ?? '') == $loc ? 'selected' : '' }}>
            {{ ucfirst($loc) }}
            </option>
        @endforeach
        </select>
        @error('location') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <!-- Deskripsi -->
    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea id="description" name="description" class="form-control">{{ old('description', $conveyor->description ?? '') }}</textarea>
        @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <!-- Gambar -->
    <div class="mb-3">
        <label for="image">Gambar</label>
        <input id="image" type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif">
        @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
        @if(!empty($conveyor->image))
        <img src="{{ asset('storage/' . $conveyor->image) }}" alt="Conveyor Image" width="150" class="mt-2">
        @endif
    </div>

    <!-- Tombol -->
    <button type="submit" class="btn btn-primary mt-3">
        {{ isset($conveyor) ? 'Update' : 'Simpan' }}
    </button>
    <a href="{{ route('conveyors.index') }}" class="btn btn-secondary mt-3">Batal</a>
</form>

</div>
@endsection
