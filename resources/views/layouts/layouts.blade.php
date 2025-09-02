<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('assets/logo/Aero.ico') }}">

    {{-- Default title & meta --}}
    <title>@yield('title', 'AeroConveyor')</title>
    <meta name="description" content="@yield('meta_description', 'Solusi conveyor bandara terlengkap dengan teknologi ATRS dan belt systems. Portfolio project conveyor berkualitas tinggi untuk semua kebutuhan bandara Anda.')">
    <meta name="keywords" content="@yield('meta_keywords', 'conveyor bandara, ATRS, conveyor belt, baggage handling, airport conveyor, conveyor systems Indonesia, AeroConveyor, aeroconveyor, conveyorhub')">
    <meta name="robots" content="index, follow">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('og_title', 'ConveyorHub - Solusi Conveyor Bandara Terpercaya')">
    <meta property="og:description" content="@yield('og_description', 'Solusi conveyor bandara terlengkap dengan teknologi ATRS dan belt systems.')">
    <meta property="og:type" content="website">

    <link rel="canonical" href="@yield('canonical', 'https://conveyorhub.id')">

    {{-- Tambahan meta dari halaman tertentu --}}
    @stack('meta')

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    {{-- CSS khusus halaman --}}
    @stack('styles')
</head>
<body>
    <!-- Loading removed for immediate display -->

    <!-- Navbar -->
    @include('layouts.navbar')

    @yield('content')


    <!-- Footer -->
    <footer class="footer-bg py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <h5 class="mb-4">ConveyorHub</h5>
                    <p>Platform terpadu solusi conveyor bandara dengan teknologi terdepan. Didukung oleh PT Mechatronic Mitra Solusi dengan pengalaman lebih dari 10 tahun di industri conveyor systems.</p>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="mb-4">Layanan Utama</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#layanan">ATRS Systems</a></li>
                        <li class="mb-2"><a href="#layanan">Baggage Handling</a></li>
                        <li class="mb-2"><a href="#layanan">Security Screening</a></li>
                        <li class="mb-2"><a href="#layanan">Carousel Systems</a></li>
                        <li class="mb-2"><a href="#layanan">Custom Solutions</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="mb-4">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#tentang">Tentang Kami</a></li>
                        <li class="mb-2"><a href="#proyek">Portfolio Proyek</a></li>
                        <li class="mb-2"><a href="#layanan">Layanan</a></li>
                        <li class="mb-2"><a href="#kontak">Kontak</a></li>
                        <li class="mb-2"><a href="mailto:info@mechsolutions.co.id">Support</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="mb-4">Kontak Info</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> info@mechsolutions.co.id</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i> +62 21 5555-0123</li>
                        <li class="mb-2"><i class="bi bi-phone me-2"></i> +62 811-9999-5555</li>
                        <li class="mb-2"><i class="bi bi-building me-2"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>

            <hr class="footer-bottom mt-5 pt-4">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0">&copy; 2025 ConveyorHub. Didukung oleh PT Mechatronic Mitra Solusi. All rights reserved. | Privacy Policy | Terms of Service</p>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

    <script>
        // Loading animation - simplified and removed blocking
        document.addEventListener('DOMContentLoaded', () => {
            // Page is ready to display immediately
            console.log('ConveyorHub loaded successfully');
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const navbarHeight = document.querySelector('.navbar').offsetHeight;
                    const targetPosition = target.offsetTop - navbarHeight;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });

                    // Close mobile navbar if open
                    const navbarCollapse = document.querySelector('.navbar-collapse');
                    if (navbarCollapse.classList.contains('show')) {
                        const bsCollapse = new bootstrap.Collapse(navbarCollapse);
                        bsCollapse.hide();
                    }
                }
            });
        });

        // Navbar scroll effect
        let lastScrollTop = 0;
        const navbar = document.querySelector('.navbar');

        window.addEventListener('scroll', () => {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (scrollTop > lastScrollTop && scrollTop > 100) {
                // Scrolling down
                navbar.style.transform = 'translateY(-100%)';
            } else {
                // Scrolling up
                navbar.style.transform = 'translateY(0)';
            }
            lastScrollTop = scrollTop;

            // Add shadow when scrolled
            if (scrollTop > 0) {
                navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
            } else {
                navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.08)';
            }
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.fade-in-up').forEach(el => {
            observer.observe(el);
        });

        // Update active nav link based on scroll position
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });

            // Update page title for SEO
            const titles = {
                'beranda': 'ConveyorHub - Solusi Conveyor Bandara Terpercaya',
                'tentang': 'Tentang ConveyorHub - Platform Conveyor Bandara',
                'proyek': 'Portfolio Proyek Conveyor ATRS & Belt Systems',
                'layanan': 'Layanan Conveyor Bandara - Custom Design & Installation',
                'kontak': 'Kontak ConveyorHub - Konsultasi Conveyor Gratis'
            };

            if (current && titles[current]) {
                document.title = titles[current];
            }
        });

        // Track external links
        document.querySelectorAll('a[target="_blank"]').forEach(link => {
            link.addEventListener('click', (e) => {
                console.log('External link clicked:', link.href);
            });
        });

        // Performance optimization - Throttle scroll events
        let ticking = false;

        function updateOnScroll() {
            if (!ticking) {
                requestAnimationFrame(() => {
                    ticking = false;
                });
                ticking = true;
            }
        }

        window.addEventListener('scroll', updateOnScroll);

        // Initialize tooltips and popovers if needed
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Bootstrap tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Initialize Bootstrap popovers
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        });

        // Form handling for contact forms (if added later)
        function handleContactForm(event) {
            event.preventDefault();
            // Handle form submission here
            console.log('Contact form submitted');
        }

        // Add smooth reveal animation to stats when they come into view
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statNumber = entry.target.querySelector('.stat-number');
                    const finalNumber = parseInt(statNumber.textContent);
                    let currentNumber = 0;
                    const increment = finalNumber / 50; // Animation duration control

                    const timer = setInterval(() => {
                        currentNumber += increment;
                        if (currentNumber >= finalNumber) {
                            statNumber.textContent = finalNumber + (statNumber.textContent.includes('%') ? '%' : '+');
                            clearInterval(timer);
                        } else {
                            statNumber.textContent = Math.floor(currentNumber) + (statNumber.textContent.includes('%') ? '%' : '+');
                        }
                    }, 30);

                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        // Observe stat items for number animation
        document.querySelectorAll('.stat-item').forEach(item => {
            statsObserver.observe(item);
        });

        // Error handling
        window.addEventListener('error', function(e) {
            console.error('JavaScript error:', e.error);
        });

        // Service Worker registration (for PWA features if needed)
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                // Uncomment if you want to add PWA features
                // navigator.serviceWorker.register('/sw.js');
            });
        }

        document.addEventListener("DOMContentLoaded", function () {
            let navbar = document.querySelector('.navbar');
            if (navbar) {
                document.body.style.paddingTop = navbar.offsetHeight + "px";
            }
        });
    </script>
</body>
</html>
