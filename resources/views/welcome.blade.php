@extends('layouts.layouts')

@section('content')
    <!-- Hero Section -->
    <section id="beranda" class="hero d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="mb-4">Solusi Conveyor Bandara Terdepan</h1>
                    <p class="mb-4 fs-5">Platform terpadu untuk semua kebutuhan conveyor bandara Anda. Dari ATRS hingga belt systems, kami menyediakan solusi berkelanjutan dengan teknologi terdepan.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#proyek" class="btn btn-custom-primary">Lihat Proyek</a>
                        <a href="#kontak" class="btn btn-custom-secondary">Ajukan Permintaan</a>
                    </div>
                </div>
                <div class="col-lg-6 d-flex justify-content-center mt-5 mt-lg-0">
                    <div class="conveyor-illustration">
                        <div class="conveyor-animation"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="py-5">
        <div class="container py-5">
            <div class="section-header text-center mb-5">
                <h2 class="mb-3">Tentang ConveyorHub</h2>
                <p class="lead">Platform digital yang menghubungkan kebutuhan conveyor bandara dengan solusi berkelanjutan dan inovatif</p>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-8 fade-in-up">
                    <h3 class="mb-4">Mengoptimalkan Proyek Conveyor Berkelanjutan</h3>
                    <p class="mb-3">ConveyorHub hadir untuk mengatasi tantangan industri dimana proyek conveyor seringkali terbengkalai setelah selesai. Kami menyediakan platform yang memungkinkan produksi berkelanjutan dengan memanfaatkan pengetahuan dan pengalaman dari proyek-proyek sebelumnya.</p>
                    <p class="mb-3">Dengan fokus pada sistem ATRS, conveyor belt, dan baggage handling systems, kami memastikan setiap proyek dapat dikembangkan dan diluaskan sesuai kebutuhan bandara modern.</p>
                    <p class="mb-4">Platform ini didukung oleh expertise dari PT Mechatronic Mitra Solusi, dengan komitmen memberikan solusi conveyor terbaik untuk industri penerbangan Indonesia.</p>
                </div>
                <div class="col-lg-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-item fade-in-up">
                                <span class="stat-number">50+</span>
                                <span class="stat-label">Proyek Conveyor</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item fade-in-up">
                                <span class="stat-number">25+</span>
                                <span class="stat-label">Bandara Partner</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item fade-in-up">
                                <span class="stat-number">10+</span>
                                <span class="stat-label">Tahun Pengalaman</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item fade-in-up">
                                <span class="stat-number">99%</span>
                                <span class="stat-label">Kepuasan Klien</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="proyek" class="py-5 bg-light">
        <div class="container py-5">
            <div class="section-header text-center mb-5">
                <h2 class="mb-3">Portfolio Proyek Conveyor</h2>
                <p class="lead">Kumpulan proyek conveyor bandara yang telah berhasil kami implementasikan dengan teknologi terdepan</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card card-custom fade-in-up">
                        <div class="project-image"></div>
                        <div class="card-body">
                            <h5 class="card-title">ATRS - Automatic Tray Return System</h5>
                            <p class="project-location mb-3"><i class="bi bi-geo-alt"></i> Bandara Soekarno-Hatta Terminal 3</p>
                            <p class="card-text">Sistem conveyor otomatis untuk pengembalian tray security check dengan kapasitas 2000 tray/jam. Dilengkapi sensor pintar dan kontrol PLC.</p>
                            <div class="mb-3">
                                <span class="spec-tag">PLC Siemens S7-1200</span>
                                <span class="spec-tag">Motor 5.5kW</span>
                                <span class="spec-tag">Belt Width 600mm</span>
                                <span class="spec-tag">Length 25m</span>
                            </div>
                            <span class="badge project-status">✅ Selesai & Beroperasi</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card card-custom fade-in-up">
                        <div class="project-image"></div>
                        <div class="card-body">
                            <h5 class="card-title">Carousel Baggage Claim</h5>
                            <p class="project-location mb-3"><i class="bi bi-geo-alt"></i> Bandara Sultan Hasanuddin Makassar</p>
                            <p class="card-text">Sistem carousel conveyor untuk pengambilan bagasi dengan kapasitas besar dan desain tahan lama untuk operasional 24/7.</p>
                            <div class="mb-3">
                                <span class="spec-tag">Heavy Duty</span>
                                <span class="spec-tag">Circular Design</span>
                                <span class="spec-tag">Load Capacity 50kg</span>
                                <span class="spec-tag">Diameter 8m</span>
                            </div>
                            <span class="badge project-status">✅ Selesai & Beroperasi</span>
                            <a href="/conveyor-detail">Lihat Selengkapnya</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card card-custom fade-in-up">
                        <div class="project-image"></div>
                        <div class="card-body">
                            <h5 class="card-title">Multi-level Sorting System</h5>
                            <p class="project-location mb-3"><i class="bi bi-geo-alt"></i> Bandara Ahmad Yani Semarang</p>
                            <p class="card-text">Sistem conveyor multi-level dengan teknologi sortasi canggih untuk distribusi bagasi ke berbagai gate secara otomatis.</p>
                            <div class="mb-3">
                                <span class="spec-tag">Multi-level</span>
                                <span class="spec-tag">Smart Sorting</span>
                                <span class="spec-tag">Automated Diverter</span>
                                <span class="spec-tag">3 Levels</span>
                            </div>
                            <span class="badge project-status">✅ Selesai & Beroperasi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="layanan" class="py-5">
        <div class="container py-5">
            <div class="section-header text-center mb-5">
                <h2 class="mb-3">Layanan Kami</h2>
                <p class="lead">Solusi lengkap untuk semua kebutuhan conveyor bandara Anda</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card service-card fade-in-up">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="bi bi-wrench"></i>
                            </div>
                            <h5 class="card-title">Custom Design & Engineering</h5>
                            <p class="card-text">Desain conveyor khusus sesuai spesifikasi dan kebutuhan unik setiap bandara dengan analisis mendalam.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card service-card fade-in-up">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="bi bi-gear"></i>
                            </div>
                            <h5 class="card-title">Instalasi & Commissioning</h5>
                            <p class="card-text">Instalasi profesional dengan tim berpengalaman dan commissioning lengkap untuk memastikan sistem beroperasi optimal.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card service-card fade-in-up">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>
                            <h5 class="card-title">Upgrade & Modernisasi</h5>
                            <p class="card-text">Upgrade sistem conveyor lama ke teknologi terbaru dengan minimal downtime dan maksimal efisiensi.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card service-card fade-in-up">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="bi bi-tools"></i>
                            </div>
                            <h5 class="card-title">Maintenance & Support</h5>
                            <p class="card-text">Layanan pemeliharaan berkala dan support teknis 24/7 untuk menjaga kontinuitas operasional bandara.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card service-card fade-in-up">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <h5 class="card-title">System Integration</h5>
                            <p class="card-text">Integrasi conveyor dengan sistem bandara lainnya seperti BHS, PLC, SCADA, dan airport management system.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card service-card fade-in-up">
                        <div class="card-body">
                            <div class="service-icon">
                                <i class="bi bi-mortarboard"></i>
                            </div>
                            <h5 class="card-title">Training & Consultation</h5>
                            <p class="card-text">Pelatihan operator dan konsultasi teknis untuk optimalisasi penggunaan sistem conveyor.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="kontak" class="py-5 contact-bg">
        <div class="container py-5" style="position: relative; z-index: 2;">
            <div class="text-center mb-5">
                <h2 class="mb-3 text-white">Mari Diskusikan Proyek Conveyor Anda</h2>
                <p class="lead text-white-50">Tim expert kami siap membantu mewujudkan solusi conveyor terbaik untuk bandara Anda. Konsultasi gratis dan assessment mendalam.</p>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-lg-3 col-md-6">
                    <div class="contact-item">
                        <h5 class="mb-3"><i class="bi bi-building"></i> PT Mechatronic Mitra Solusi</h5>
                        <p class="mb-0">Partner teknologi terpercaya untuk semua kebutuhan conveyor bandara Anda</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="contact-item">
                        <h5 class="mb-3"><i class="bi bi-envelope"></i> Email Konsultasi</h5>
                        <p class="mb-1">info@mechsolutions.co.id</p>
                        <p class="mb-0">conveyor@mechsolutions.co.id</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="contact-item">
                        <h5 class="mb-3"><i class="bi bi-telephone"></i> Hotline Support</h5>
                        <p class="mb-1">+62 21 5555-0123</p>
                        <p class="mb-0">+62 811-9999-5555</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="contact-item">
                        <h5 class="mb-3"><i class="bi bi-clock"></i> Jam Operasional</h5>
                        <p class="mb-1">Senin - Jumat: 08:00 - 17:00</p>
                        <p class="mb-0">Emergency Support: 24/7</p>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <a href="https://wa.me/6281199995555?text=Halo,%20saya%20tertarik%20dengan%20solusi%20conveyor%20untuk%20bandara.%20Mohon%20informasi%20lebih%20lanjut."
                   class="whatsapp-btn" target="_blank">
                    <i class="bi bi-whatsapp"></i> Konsultasi via WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection
