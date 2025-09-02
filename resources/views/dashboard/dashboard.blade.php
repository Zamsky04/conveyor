@extends('layouts.dashboard.master', ['title' => 'Dashboard'])

@section('content')
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Welcome Card -->
            <div class="row">
                <div class="col-lg-8 mb-4 order-0">
                    <div class="card">
                        <div class="d-flex align-items-end row">
                            <div class="col-sm-7">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">Selamat Datang, {{ Auth::user()->name }} 🎉</h5>
                                    <p class="mb-4">
                                        Anda memiliki <strong>{{ $stats['total_programs'] ?? 0 }}</strong> program pelatihan
                                        yang aktif.
                                        Pantau dan kelola program Anda dengan mudah melalui dashboard ini.
                                    </p>
                                    <a href="#" class="btn btn-sm btn-outline-primary">
                                        Kelola Program
                                    </a>
                                </div>
                            </div>
                            <div class="col-sm-5 text-center text-sm-left">
                                <div class="card-body pb-0 px-0 px-md-4">
                                    <img src="{{ asset('admin/assets/img/illustrations/man-with-laptop-light.png') }}"
                                        height="140" alt="View Badge User"
                                        data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                        data-app-light-img="illustrations/man-with-laptop-light.png" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="col-lg-4 col-md-4 order-1">
                    <div class="row">
                        <div class="col-lg-6 col-md-12 col-6 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="card-title d-flex align-items-start justify-content-between">
                                        <div class="avatar flex-shrink-0">
                                            <i class="bx bx-book-bookmark text-primary fs-2"></i>
                                        </div>
                                    </div>
                                    <span class="fw-semibold d-block mb-1">Total Program</span>
                                    <h3 class="card-title mb-2">{{ $stats['total_programs'] ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-6 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="card-title d-flex align-items-start justify-content-between">
                                        <div class="avatar flex-shrink-0">
                                            <i class="bx bx-check-circle text-success fs-2"></i>
                                        </div>
                                    </div>
                                    <span class="fw-semibold d-block mb-1">Program Aktif</span>
                                    <h3 class="card-title mb-2">{{ $stats['active_programs'] ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Program Statistics -->
            <div class="row">
                <div class="col-md-6 col-lg-3 col-xl-3 order-0 mb-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="avatar mx-auto mb-3">
                                <span class="avatar-initial rounded-circle bg-label-primary">
                                    <i class="bx bx-cog fs-3"></i>
                                </span>
                            </div>
                            <span class="fw-semibold d-block mb-1">Program Teknik</span>
                            <h3 class="card-title mb-2">{{ $stats['teknik_programs'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Kompetensi Teknik (78421)</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 col-xl-3 order-0 mb-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="avatar mx-auto mb-3">
                                <span class="avatar-initial rounded-circle bg-label-success">
                                    <i class="bx bx-briefcase fs-3"></i>
                                </span>
                            </div>
                            <span class="fw-semibold d-block mb-1">Program Kerja</span>
                            <h3 class="card-title mb-2">{{ $stats['kerja_programs'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Kompetensi Kerja (78429)</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 col-xl-3 order-0 mb-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="avatar mx-auto mb-3">
                                <span class="avatar-initial rounded-circle bg-label-info">
                                    <i class="bx bx-globe fs-3"></i>
                                </span>
                            </div>
                            <span class="fw-semibold d-block mb-1">Website Views</span>
                            <h3 class="card-title mb-2">2.4K</h3>
                            <p class="text-muted mb-0">Bulan ini</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 col-xl-3 order-0 mb-4">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="avatar mx-auto mb-3">
                                <span class="avatar-initial rounded-circle bg-label-warning">
                                    <i class="bx bx-phone fs-3"></i>
                                </span>
                            </div>
                            <span class="fw-semibold d-block mb-1">Inquiries</span>
                            <h3 class="card-title mb-2">156</h3>
                            <p class="text-muted mb-0">WhatsApp & Call</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Programs -->
            @if(isset($stats['recent_programs']) && $stats['recent_programs']->count() > 0)
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Program Terbaru</h5>
                                <a href="#" class="btn btn-sm btn-outline-primary">
                                    Lihat Semua
                                </a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-borderless">
                                        <thead>
                                            <tr>
                                                <th>Program</th>
                                                <th>Kategori</th>
                                                <th>Durasi</th>
                                                <th>Level</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($stats['recent_programs'] as $program)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar avatar-sm me-3">
                                                                <img src="{{ $program->gambar_url }}"
                                                                    alt="{{ $program->nama_program }}" class="rounded">
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $program->nama_program }}</h6>
                                                                <small
                                                                    class="text-muted">{{ Str::limit($program->deskripsi, 50) }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-{{ $program->kategori == 'teknik' ? 'primary' : 'success' }}">
                                                            {{ $program->kategori == 'teknik' ? 'Teknik' : 'Kerja' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $program->durasi }}</td>
                                                    <td>{{ $program->level }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $program->is_active ? 'success' : 'secondary' }}">
                                                            {{ $program->is_active ? 'Aktif' : 'Nonaktif' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                                data-bs-toggle="dropdown">
                                                                <i class="bx bx-dots-horizontal-rounded"></i>
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <a class="dropdown-item"
                                                                    href="#">
                                                                    <i class="bx bx-show me-2"></i>Detail
                                                                </a>
                                                                <a class="dropdown-item"
                                                                    href="3">
                                                                    <i class="bx bx-edit me-2"></i>Edit
                                                                </a>
                                                                <a class="dropdown-item"
                                                                    href="3"
                                                                    target="_blank">
                                                                    <i class="bx bx-link-external me-2"></i>Lihat Public
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Quick Actions -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Aksi Cepat</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <a href="#" class="btn btn-primary w-100">
                                        <i class="bx bx-plus me-2"></i>Tambah Program
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="#" class="btn btn-outline-primary w-100">
                                        <i class="bx bx-list-ul me-2"></i>Kelola Program
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="#" target="_blank" class="btn btn-outline-info w-100">
                                        <i class="bx bx-globe me-2"></i>Lihat Website
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="#"
                                        class="btn btn-outline-secondary w-100">
                                        <i class="bx bx-archive me-2"></i>Program Nonaktif
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Animate numbers on load
            const numbers = document.querySelectorAll('.card-title.mb-2');
            numbers.forEach(number => {
                if (!isNaN(number.textContent)) {
                    animateNumber(number, parseInt(number.textContent));
                }
            });

            function animateNumber(element, target) {
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    element.textContent = Math.floor(current);
                }, 20);
            }

            // Add hover effects to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function () {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = '0 4px 8px rgba(0,0,0,0.1)';
                });

                card.addEventListener('mouseleave', function () {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = '';
                });
            });
        });
    </script>
@endsection
