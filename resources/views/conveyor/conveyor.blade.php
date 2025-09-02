@extends('layouts.layouts')

@push('meta')
    <title>Conveyor Systems by Location - Industrial Equipment Management</title>
    <meta name="description" content="Professional conveyor systems management categorized by location. View and manage conveyor equipment across airports, factories, malls, and warehouses.">
    <meta name="keywords" content="conveyor systems, industrial equipment, airport conveyor, factory conveyor, logistics">

@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/conveyor.css') }}">
@endpush

@section('content')
    <section>
        <div class="container-fluid">
            <div class="main-container">
                <!-- Header Section -->
                <div class="header-section">
                    <div class="header-content">
                        <h1 class="page-title">
                            <i class="fas fa-cogs me-3"></i>
                            Conveyor Management System
                        </h1>
                        <p class="page-subtitle">
                            Professional industrial equipment management across multiple locations
                        </p>
                    </div>
                </div>

                <!-- Location Tabs -->
                <div class="location-tabs">
                    <div class="container">
                        <div class="d-flex justify-content-center">
                            <ul class="nav nav-pills flex-wrap justify-content-center mb-4" id="locationTabs">
                                <li class="nav-item">
                                    <a class="nav-link {{ !$filter ? 'active' : '' }}" href="{{ route('conveyor.index') }}">
                                        <i class="fas fa-globe location-icon"></i>
                                        Semua Lokasi
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ $filter === 'bandara' ? 'active' : '' }}" href="{{ route('conveyor.index', ['filter' => 'bandara']) }}">
                                        <i class="fas fa-plane location-icon"></i>
                                        Bandara
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ $filter === 'pabrik' ? 'active' : '' }}" href="{{ route('conveyor.index', ['filter' => 'pabrik']) }}">
                                        <i class="fas fa-industry location-icon"></i>
                                        Pabrik
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ $filter === 'pelabuhan' ? 'active' : '' }}" href="{{ route('conveyor.index', ['filter' => 'pelabuhan']) }}">
                                        <i class="fas fa-ship location-icon"></i>
                                        Pelabuhan
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ $filter === 'mall' ? 'active' : '' }}" href="{{ route('conveyor.index', ['filter' => 'mall']) }}">
                                        <i class="fas fa-shopping-bag location-icon"></i>
                                        Mall & Retail
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ $filter === 'warehouse' ? 'active' : '' }}" href="{{ route('conveyor.index', ['filter' => 'warehouse']) }}">
                                        <i class="fas fa-warehouse location-icon"></i>
                                        Warehouse
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Search Section -->
                <div class="search-section">
                    <div class="container">
                        <form method="GET" action="{{ route('conveyor.index') }}">
                            <div class="row justify-content-center">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <input type="text" name="search" class="form-control search-input"
                                            value="{{ request('search') }}"
                                            placeholder="Cari conveyor berdasarkan nama, tipe, atau lokasi...">
                                        @if(request('filter'))
                                            <input type="hidden" name="filter" value="{{ request('filter') }}">
                                        @endif
                                        <button class="btn btn-outline-primary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Content Section -->
                <div class="content-section">
                    <div class="container-fluid">
                        <div class="location-header" id="locationHeader">
                            <h2 class="location-title" id="locationTitle">Semua Conveyor Systems</h2>
                            <p class="location-count" id="locationCount">
                                Total <span id="total-count">{{ collect($grouped)->flatten()->where('status', 'active')->count() }}</span> sistem conveyor aktif
                            </p>
                        </div>
                            <div class="conveyor-grid">
                                @forelse ($conveyors as $conveyor)
                                    <div class="conveyor-card"
                                        data-name="{{ strtolower($conveyor->name) }}"
                                        data-type="{{ strtolower($conveyor->type) }}"
                                        data-location="{{ strtolower($conveyor->location) }}">

                                        {{-- Image Section --}}
                                        <div class="card-image-wrapper">
                                            <img class="card-image" src="{{ asset('storage/' . $conveyor->image) }}" alt="{{ $conveyor->name }}">
                                            <div class="image-overlay"></div>
                                        </div>

                                        {{-- Card Content --}}
                                        <div class="card-content">
                                            {{-- Title --}}
                                            <h3 class="conveyor-title">{{ $conveyor->name }}</h3>

                                            {{-- Type --}}
                                            <div class="conveyor-type-badge">
                                                <span class="type-label">{{ \App\Models\Conveyor::getConveyorTypes()[$conveyor->type] ?? $conveyor->type }}</span>
                                            </div>

                                            {{-- Location --}}
                                            <div class="location-info">
                                                <i class="fas fa-map-marker-alt"></i>
                                                <span>{{ $conveyor->location }}</span>
                                            </div>

                                            {{-- Specifications Button --}}
                                            <a href="{{ route('conveyor.detail', ['slug' => $conveyor->slug]) }}" class="btn specifications-button">
                                                <i class="fas fa-info-circle"></i>
                                                <span>Lihat Spesifikasi Detail</span>
                                            </a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="empty-state">
                                        <div class="empty-icon">😞</div>
                                        <p>Tidak ada conveyor untuk kategori ini.</p>
                                    </div>
                                @endforelse
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/conveyor.js') }}"></script>
@endpush
