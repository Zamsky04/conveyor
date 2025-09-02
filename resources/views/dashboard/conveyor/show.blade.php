@extends('layouts.dashboard.master')

@section('content')
<div class="container">
    <h1>Detail Conveyor</h1>

    <div class="card mt-4">
        <div class="card-body">
            @if($conveyor->image)
                <img src="{{ asset('storage/'.$conveyor->image) }}" class="img-fluid mb-3" style="max-height:300px;">
            @endif

            <p><strong>Nama:</strong> {{ $conveyor->name }}</p>
            <p><strong>Jenis:</strong> {{ $conveyor->type }}</p>
            <p><strong>Lokasi:</strong> {{ $conveyor->location }}</p>
            <p><strong>Deskripsi:</strong> {{ $conveyor->description }}</p>
            <p><strong>Panjang:</strong> {{ $conveyor->length }}</p>
            <p><strong>Lebar:</strong> {{ $conveyor->width }}</p>
            <p><strong>Kecepatan:</strong> {{ $conveyor->speed }}</p>
            <p><strong>Kapasitas:</strong> {{ $conveyor->capacity }}</p>
            <p><strong>Material:</strong> {{ $conveyor->material }}</p>
            <p><strong>Tanggal Instalasi:</strong> {{ $conveyor->installation_date }}</p>
            <p><strong>Maintenance Terakhir:</strong> {{ $conveyor->last_maintenance }}</p>
            <p><strong>Spesifikasi:</strong> {{ $conveyor->specifications }}</p>
            <p><strong>Status:</strong> {{ ucfirst($conveyor->status) }}</p>
        </div>
    </div>

    <a href="{{ route('conveyors.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
