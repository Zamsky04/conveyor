@extends('layouts.dashboard.master')

@section('content')
<div class="container">
    <h1>Edit Conveyor</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('conveyors.update', $conveyor->id) }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nama Conveyor</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $conveyor->name ?? '') }}">
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Jenis Conveyor</label>
            <select name="type" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($conveyorTypes as $type)
                    <option value="{{ $type }}" {{ old('type', $conveyor->type ?? '') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Lokasi</label>
            <select name="location" class="form-select">
                <option value="">-- Pilih --</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc }}" {{ old('location', $conveyor->location ?? '') == $loc ? 'selected' : '' }}>{{ ucfirst($loc) }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control">{{ old('description', $conveyor->description ?? '') }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Panjang</label>
                <input type="text" name="length" class="form-control" value="{{ old('length', $conveyor->length ?? '') }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Lebar</label>
                <input type="text" name="width" class="form-control" value="{{ old('width', $conveyor->width ?? '') }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Kecepatan</label>
                <input type="text" name="speed" class="form-control" value="{{ old('speed', $conveyor->speed ?? '') }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Kapasitas</label>
                <input type="text" name="capacity" class="form-control" value="{{ old('capacity', $conveyor->capacity ?? '') }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Material</label>
                <input type="text" name="material" class="form-control" value="{{ old('material', $conveyor->material ?? '') }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="active" {{ old('status', $conveyor->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $conveyor->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="maintenance" {{ old('status', $conveyor->status ?? '') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="image" class="form-control">
            @if(!empty($conveyor->image))
                <img src="{{ asset('storage/'.$conveyor->image) }}" alt="" width="150" class="mt-2">
            @endif
        </div>

        <button type="submit" class="btn btn-primary mt-3">Update</button>
        <a href="{{ route('conveyors.index') }}" class="btn btn-secondary mt-3">Batal</a>
    </form>
</div>
@endsection
