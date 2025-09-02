@extends('layouts.layouts')

@push('meta')
    <title>{{ $conveyor->name }} - {{ $conveyor->type }} | ConveyorPro</title>
    <meta name="description" content="Jual {{ $conveyor->name }} tipe {{ $conveyor->type }} dengan kapasitas {{ $conveyor->capacity }}. Lokasi: {{ $conveyor->location }}. Hubungi untuk penawaran terbaik.">
    <meta name="keywords" content="conveyor, {{ $conveyor->type }}, {{ $conveyor->location }}, conveyor berkualitas, conveyor industrial">
    <link rel="canonical" href="{{ url()->current() }}">
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/conveyor-detail.css') }}">
@endpush

@section('content')
    <section class="mt-5">
        <div class="container my-5">
            <div class="row g-4">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Hero Section -->
                    <div class="custom-card hero-section mb-4">
                        <div class="floating-circle floating-circle-1"></div>
                        <div class="floating-circle floating-circle-2"></div>

                        <div class="gradient-bg p-4 position-relative">
                            <div class="row align-items-center">
                                <div class="col-md-9">
                                    <h1 class="display-5 fw-bold mb-2">{{ $conveyor->name }}</h1>
                                    <p class="fs-5 mb-3 opacity-75">{{ $conveyor->type }}</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="custom-badge">
                                            <i class="fas fa-map-marker-alt me-2"></i>{{ $conveyor->location }}
                                        </span>
                                        <span class="custom-badge">
                                            <i class="fas fa-circle text-success me-2"></i>{{ $conveyor->status ?? 'Available' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3 text-end d-none d-md-block">
                                    <div class="icon-box mx-auto" style="width: 80px; height: 80px; background: rgba(255,255,255,0.2);">
                                        <i class="fas fa-industry fs-1 text-white"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Image Section -->
                        <div class="p-4">
                            <div class="image-container" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="{{ $conveyor->image_url }}">
                                <img src="{{ $conveyor->image_url ?? 'https://via.placeholder.com/800x400' }}" alt="{{ $conveyor->name }}" style="width: 100%; height: auto; object-fit: cover;">
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="custom-card mb-4">
                        <div class="p-4">
                            <h2 class="h3 fw-bold mb-4 d-flex align-items-center">
                                <i class="fas fa-info-circle text-primary me-3"></i>
                                Deskripsi Produk
                            </h2>
                            <p class="text-muted lead lh-lg">
                                {{ $conveyor->description }}
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="sticky-sidebar">
                        <!-- CTA Card -->
                        <div class="custom-card mb-4">
                            <div class="p-4">
                                <h3 class="h4 fw-bold mb-3">Tertarik dengan Conveyor Ini?</h3>
                                <p class="text-muted mb-4">Dapatkan konsultasi gratis dan penawaran terbaik untuk kebutuhan industri Anda.</p>

                                <!-- Price Box -->
                                <div class="price-box mb-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Perkiraan Harga:</span>
                                        <strong class="h5 text-primary mb-0">Hubungi Kami</strong>
                                    </div>
                                    <small class="text-muted">*Harga dapat disesuaikan dengan spesifikasi</small>
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-grid gap-3">
                                    <button class="btn btn-gradient" data-bs-toggle="modal" data-bs-target="#quoteModal">
                                        <i class="fas fa-calculator me-2"></i>
                                        Minta Penawaran
                                    </button>
                                    @php
                                    use Illuminate\Support\Str;
                                    $wa   = preg_replace('/\D/','', env('WHATSAPP_TARGET','6285311065944'));
                                    $url  = Str::of(url()->current())->before('?');
                                    $prefill = "Halo Admin, saya tertarik dengan {{$conveyor->name}}"
                                            . "\nURL: {$url}"
                                            . "\nPerusahaan: (isi nama perusahaan Anda)";
                                    @endphp

                                    <a href="{{ 'https://wa.me/'.$wa.'?text='.rawurlencode($prefill) }}"
                                    target="_blank" rel="noopener" class="btn btn-whatsapp">
                                    <i class="fab fa-whatsapp me-2"></i> Chat WhatsApp
                                    </a>
                                </div>

                                <!-- Contact Info -->
                                <div class="mt-4 pt-4 border-top">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-phone text-primary me-3"></i>
                                        <span class="fw-medium">+62 21 1234 5678</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-envelope text-primary me-3"></i>
                                        <span class="fw-medium">info@conveyorpro.co.id</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Features -->
                        <div class="custom-card mb-4">
                            <div class="p-4">
                                <h5 class="fw-bold mb-4">Keunggulan Kami</h5>
                                <div>
                                    <div class="feature-item d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-3"></i>
                                        <span>Garansi produk hingga 2 tahun</span>
                                    </div>
                                    <div class="feature-item d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-3"></i>
                                        <span>Instalasi gratis oleh teknisi berpengalaman</span>
                                    </div>
                                    <div class="feature-item d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-3"></i>
                                        <span>Maintenance berkala</span>
                                    </div>
                                    <div class="feature-item d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-3"></i>
                                        <span>Customisasi sesuai kebutuhan</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Trust Indicators -->
                        <div class="custom-card">
                            <div class="p-4">
                                <h5 class="fw-bold mb-4">Dipercaya Oleh</h5>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="stat-card">
                                            <div class="h2 fw-bold text-primary mb-2">500+</div>
                                            <small class="text-muted">Proyek Selesai</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-card">
                                            <div class="h2 fw-bold text-primary mb-2">15+</div>
                                            <small class="text-muted">Tahun Pengalaman</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content bg-transparent border-0">
                <img id="modalImage" src="" class="img-fluid" alt="Preview" />
                </div>
            </div>
        </div>

        <!-- Quote Modal -->
        <div class="modal fade" id="quoteModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Minta Penawaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('quote.wa') }}" method="POST" target="_blank" data-direct-wa="1" novalidate>
                            @csrf

                            {{-- anti-spam --}}
                            <input type="text" name="hp_field" class="d-none" tabindex="-1" autocomplete="off">
                            <input type="hidden" name="form_started_at" value="{{ now()->timestamp }}">

                            {{-- identitas produk (tetap) --}}
                            <input type="hidden" name="product"  value="{{ $conveyor->name }}">
                            <input type="hidden" name="page_url" value="{{ url()->current() }}">

                            <div class="mb-3">
                                <label class="form-label fw-medium">Nama Perusahaan</label>
                                <input type="text" class="form-control" name="company"
                                    value="{{ old('company') }}" placeholder="PT Contoh Sejahtera" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Nama PIC</label>
                                <input type="text" class="form-control" name="name"
                                    value="{{ old('name') }}" placeholder="Nama penanggung jawab" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Email</label>
                                <input type="email" class="form-control" name="email"
                                    value="{{ old('email') }}" placeholder="nama@perusahaan.com" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">No. Telepon</label>
                                <input type="tel" class="form-control" name="phone"
                                    value="{{ old('phone') }}" placeholder="+62 812 3456 7890" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-medium">Jumlah yang Dibutuhkan</label>
                                <input type="number" class="form-control" name="qty"
                                    min="1" value="{{ old('qty', 1) }}" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium">Catatan Khusus</label>
                                <textarea class="form-control" name="notes" rows="3"
                                        placeholder="Sebutkan kebutuhan/ spesifikasi…">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-gradient w-100">
                                <i class="fas fa-paper-plane me-2"></i> Kirim Permintaan
                            </button>
                        </form>
                            {{-- Tampilkan error/sukses (di luar modal pun tetap muncul) --}}
                            @if ($errors->any())
                            <div class="alert alert-danger mt-3">
                                <ul class="mb-0">
                                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                                </ul>
                            </div>
                            @endif
                            @if (session('success'))
                            <div class="alert alert-success mt-3">{{ session('success') }}</div>
                            @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/conveyor-detail.js') }}"></script>
@endpush
