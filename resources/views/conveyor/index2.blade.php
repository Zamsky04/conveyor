<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conveyor Systems by Location - Industrial Equipment Management</title>
    <meta name="description" content="Professional conveyor systems management categorized by location. View and manage conveyor equipment across airports, factories, malls, and warehouses.">
    <meta name="keywords" content="conveyor systems, industrial equipment, airport conveyor, factory conveyor, logistics">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --accent-color: #06b6d4;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1e293b;
            --light-color: #f8fafc;
            --border-color: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: var(--dark-color);
            margin: 0;
            padding: 0;
        }

        .main-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin: 2rem auto;
            max-width: 1400px;
            overflow: hidden;
        }

        .header-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            color: white;
            padding: 3rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 1s ease-out;
        }

        .page-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 300;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .location-tabs {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-pills .nav-link {
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            margin: 0 0.25rem;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            color: var(--secondary-color);
            position: relative;
            overflow: hidden;
        }

        .nav-pills .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .nav-pills .nav-link:hover {
            background: rgba(37, 99, 235, 0.08);
            color: var(--primary-color);
            border-color: rgba(37, 99, 235, 0.15);
            transform: translateY(-1px);
        }

        .nav-pills .nav-link:hover::before {
            left: 100%;
        }

        .nav-pills .nav-link.active {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
        }

        .location-icon {
            margin-right: 0.5rem;
            font-size: 1rem;
            transition: transform 0.3s ease;
        }

        .nav-pills .nav-link:hover .location-icon {
            transform: scale(1.05);
        }

        .search-section {
            padding: 2rem;
            background: white;
            border-bottom: 1px solid var(--border-color);
        }

        .search-input {
            border-radius: 25px;
            border: 2px solid var(--border-color);
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .search-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.1), inset 0 2px 4px rgba(0, 0, 0, 0.05);
            outline: none;
        }

        .content-section {
            padding: 2rem;
            background: #f8fafc;
        }

        .location-header {
            text-align: center;
            padding: 2rem 0 3rem;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(6, 182, 212, 0.05) 100%);
            margin-bottom: 2rem;
            border-radius: 15px;
        }

        .location-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
            animation: slideInDown 0.8s ease-out;
        }

        .location-count {
            color: var(--secondary-color);
            font-size: 1.1rem;
            animation: fadeIn 1s ease-out 0.3s both;
        }

        .conveyor-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 2rem;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .conveyor-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease;
            overflow: hidden;
            border: 1px solid var(--border-color);
            position: relative;
            animation: fadeInUp 0.4s ease-out both;
        }

        .conveyor-card:nth-child(odd) {
            animation-delay: 0.1s;
        }

        .conveyor-card:nth-child(even) {
            animation-delay: 0.2s;
        }

        .conveyor-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
            border-color: var(--primary-color);
        }

        .card-header {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }

        .card-header::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }

        .conveyor-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.75rem;
            line-height: 1.3;
        }

        .conveyor-type {
            background: var(--primary-color);
            color: white;
            padding: 0.35rem 0.9rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
            letter-spacing: 0.2px;
        }

        .status-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 10;
        }

        .status-active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(16, 185, 129, 0.25);
        }

        .status-maintenance {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
            border: 1px solid rgba(245, 158, 11, 0.25);
        }

        .status-inactive {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
            border: 1px solid rgba(239, 68, 68, 0.25);
        }

        .card-body {
            padding: 1.5rem;
        }

        .conveyor-description {
            color: var(--secondary-color);
            margin-bottom: 1.5rem;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .info-item {
            background: var(--light-color);
            padding: 1.25rem;
            border-radius: 8px;
            border-left: 3px solid var(--accent-color);
            transition: border-color 0.2s ease;
            position: relative;
        }

        .info-item:hover {
            border-left-color: var(--primary-color);
        }

        .info-label {
            font-size: 0.8rem;
            color: var(--secondary-color);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark-color);
            line-height: 1.2;
        }

        .maintenance-date {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.25rem;
            background: rgba(245, 158, 11, 0.08);
            border-radius: 8px;
            margin-top: 1.5rem;
            border-left: 3px solid var(--warning-color);
            font-size: 0.9rem;
            color: #8b5a00;
            font-weight: 500;
        }

        .maintenance-date i {
            color: var(--warning-color);
            font-size: 0.9rem;
        }

        .specifications-button {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.85rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            width: 100%;
            margin-top: 1.5rem;
            cursor: pointer;
            position: relative;
            letter-spacing: 0.2px;
        }

        .specifications-button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--secondary-color);
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
            animation: float 3s ease-in-out infinite;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Remove excessive animations */
        @keyframes pulse {
            0%, 100% { box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25); }
            50% { box-shadow: 0 2px 8px rgba(37, 99, 235, 0.35); }
        }

        /* Remove pulse-green and pulse-yellow animations */

        /* Remove rotate animation */

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }

            .conveyor-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .nav-pills .nav-link {
                margin: 0.25rem;
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .main-container {
                margin: 1rem;
                border-radius: 15px;
            }
        }

        /* Loading Animation */
        .loading {
            opacity: 0;
            animation: loadingFade 0.5s ease-in-out 0.2s both;
        }

        @keyframes loadingFade {
            to {
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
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
                        <ul class="nav nav-pills flex-wrap justify-content-center" id="locationTabs">
                            <li class="nav-item">
                                <button class="nav-link active" data-category="all">
                                    <i class="fas fa-globe location-icon"></i>
                                    Semua Lokasi
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-category="bandara">
                                    <i class="fas fa-plane location-icon"></i>
                                    Bandara
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-category="pabrik">
                                    <i class="fas fa-industry location-icon"></i>
                                    Pabrik
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-category="pelabuhan">
                                    <i class="fas fa-ship location-icon"></i>
                                    Pelabuhan
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-category="mall">
                                    <i class="fas fa-shopping-bag location-icon"></i>
                                    Mall & Retail
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-category="warehouse">
                                    <i class="fas fa-warehouse location-icon"></i>
                                    Warehouse
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Search Section -->
            <div class="search-section">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control search-input" id="searchInput"
                                       placeholder="Cari conveyor berdasarkan nama, tipe, atau lokasi...">
                                <button class="btn btn-outline-primary" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="content-section">
                <div class="container-fluid">
                    <div class="location-header" id="locationHeader">
                        <h2 class="location-title" id="locationTitle">Semua Conveyor Systems</h2>
                        <p class="location-count" id="locationCount">
                            Total <span id="total-count">6</span> sistem conveyor aktif
                        </p>
                    </div>

                    <div class="conveyor-grid" id="conveyorGrid">
                        <!-- Cards will be populated by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sample data - replace with your actual data
        const conveyorData = {
            all: [
                {
                    id: 1,
                    name: "Belt Conveyor Terminal 1A",
                    type: "Belt Conveyor",
                    category: "bandara",
                    description: "Conveyor belt utama untuk baggage handling Terminal 1A",
                    location: "Bandara Soekarno-Hatta",
                    capacity: 5000,
                    length: 150.5,
                    width: 0.8,
                    speed: 2.5,
                    status: "active",
                    lastMaintenance: "2024-07-15",
                    material: "Rubber Belt"
                },
                {
                    id: 2,
                    name: "Chain Conveyor Produksi A",
                    type: "Chain Conveyor",
                    category: "pabrik",
                    description: "Conveyor rantai untuk transport material semen mentah",
                    location: "Pabrik Semen Gresik",
                    capacity: 8000,
                    length: 200,
                    width: 1.2,
                    speed: 1.8,
                    status: "active",
                    lastMaintenance: "2024-06-10",
                    material: "Steel Chain"
                },
                {
                    id: 3,
                    name: "Table Top Conveyor Sushi Bar",
                    type: "Table Top Chain Conveyor",
                    category: "mall",
                    description: "Conveyor khusus untuk sushi bar restaurant",
                    location: "Mall Taman Anggrek",
                    capacity: 100,
                    length: 25,
                    width: 0.3,
                    speed: 0.25,
                    status: "active",
                    lastMaintenance: "2024-05-20",
                    material: "Food Grade Plastic"
                },
                {
                    id: 4,
                    name: "Heavy Duty Mining Conveyor",
                    type: "Heavy Duty Conveyor",
                    category: "pelabuhan",
                    description: "Conveyor heavy duty untuk transport material tambang",
                    location: "PT. Freeport Indonesia",
                    capacity: 25000,
                    length: 500,
                    width: 2.0,
                    speed: 3.5,
                    status: "maintenance",
                    lastMaintenance: "2024-01-12",
                    material: "Steel Reinforced Belt"
                },
                {
                    id: 5,
                    name: "Curve Conveyor Warehouse",
                    type: "Curve Conveyor",
                    category: "warehouse",
                    description: "Conveyor lengkung untuk distribusi package",
                    location: "Gudang Logistik Jakarta",
                    capacity: 2000,
                    length: 45,
                    width: 0.6,
                    speed: 1.5,
                    status: "active",
                    lastMaintenance: "2024-07-30",
                    material: "Modular Plastic"
                },
                {
                    id: 6,
                    name: "Wiremesh Cooling Conveyor",
                    type: "Wiremesh Conveyor",
                    category: "pabrik",
                    description: "Conveyor wiremesh untuk proses pendinginan produk",
                    location: "Pabrik Tekstil Bandung",
                    capacity: 1500,
                    length: 80,
                    width: 1.5,
                    speed: 0.8,
                    status: "active",
                    lastMaintenance: "2024-04-15",
                    material: "Stainless Steel Mesh"
                }
            ]
        };

        // Category translations
        const categoryTranslations = {
            all: { title: "Semua Conveyor Systems", subtitle: "sistem conveyor aktif", icon: "fas fa-globe" },
            bandara: { title: "Conveyor Systems - Bandara", subtitle: "sistem untuk baggage handling dan logistik bandara", icon: "fas fa-plane" },
            pabrik: { title: "Conveyor Systems - Pabrik", subtitle: "sistem untuk industri manufaktur", icon: "fas fa-industry" },
            pelabuhan: { title: "Conveyor Systems - Pelabuhan", subtitle: "sistem untuk loading/unloading cargo", icon: "fas fa-ship" },
            mall: { title: "Conveyor Systems - Mall & Retail", subtitle: "sistem untuk retail dan food service", icon: "fas fa-shopping-bag" },
            warehouse: { title: "Conveyor Systems - Warehouse", subtitle: "sistem untuk logistik dan distribusi", icon: "fas fa-warehouse" }
        };

        function formatNumber(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        }

        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }

        function getStatusClass(status) {
            const statusMap = {
                'active': 'status-active',
                'maintenance': 'status-maintenance',
                'inactive': 'status-inactive'
            };
            return statusMap[status] || 'status-inactive';
        }

        function getStatusText(status) {
            const statusMap = {
                'active': 'AKTIF',
                'maintenance': 'MAINTENANCE',
                'inactive': 'NON-AKTIF'
            };
            return statusMap[status] || 'UNKNOWN';
        }

        function createConveyorCard(conveyor) {
            const statusClass = getStatusClass(conveyor.status);
            const statusText = getStatusText(conveyor.status);

            return `
                <div class="conveyor-card loading" data-name="${conveyor.name.toLowerCase()}"
                     data-type="${conveyor.type.toLowerCase()}" data-location="${conveyor.location.toLowerCase()}">
                    <div class="card-header">
                        <div class="status-badge ${statusClass}">${statusText}</div>
                        <h3 class="conveyor-name">${conveyor.name}</h3>
                        <span class="conveyor-type">${conveyor.type}</span>
                    </div>

                    <div class="card-body">
                        <p class="conveyor-description">${conveyor.description}</p>

                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Lokasi
                                </div>
                                <div class="info-value">${conveyor.location}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-weight-hanging"></i>
                                    Kapasitas
                                </div>
                                <div class="info-value">${formatNumber(conveyor.capacity)} kg</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-ruler"></i>
                                    Dimensi
                                </div>
                                <div class="info-value">${conveyor.length}m x ${conveyor.width}m</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-tachometer-alt"></i>
                                    Kecepatan
                                </div>
                                <div class="info-value">${conveyor.speed} m/s</div>
                            </div>
                        </div>

                        <div class="maintenance-date">
                            <i class="fas fa-tools"></i>
                            <span>Maintenance terakhir: ${formatDate(conveyor.lastMaintenance)}</span>
                        </div>

                        <button class="specifications-button" onclick="viewSpecifications(${conveyor.id})">
                            <i class="fas fa-info-circle me-2"></i>
                            Lihat Spesifikasi Detail
                        </button>
                    </div>
                </div>
            `;
        }

        function renderConveyors(category = 'all') {
            const grid = document.getElementById('conveyorGrid');
            const header = document.getElementById('locationHeader');
            const titleElement = document.getElementById('locationTitle');
            const countElement = document.getElementById('locationCount');
            const totalCountElement = document.getElementById('total-count');

            // Filter data based on category
            let filteredData = conveyorData.all;
            if (category !== 'all') {
                filteredData = conveyorData.all.filter(conveyor => conveyor.category === category);
            }

            // Update header
            const categoryInfo = categoryTranslations[category];
            titleElement.innerHTML = `<i class="${categoryInfo.icon} me-3 text-primary"></i>${categoryInfo.title}`;

            const activeCount = filteredData.filter(c => c.status === 'active').length;
            countElement.innerHTML = `Total <span id="total-count">${activeCount}</span> ${categoryInfo.subtitle}`;

            // Clear grid with animation
            grid.style.opacity = '0';

            setTimeout(() => {
                if (filteredData.length === 0) {
                    grid.innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-inbox empty-icon"></i>
                            <h4>Belum Ada Conveyor</h4>
                            <p>Belum ada sistem conveyor yang terdaftar untuk lokasi ini.</p>
                        </div>
                    `;
                } else {
                    grid.innerHTML = filteredData.map(conveyor => createConveyorCard(conveyor)).join('');

                    // Trigger loading animations
                    setTimeout(() => {
                        document.querySelectorAll('.loading').forEach((card, index) => {
                            setTimeout(() => {
                                card.classList.remove('loading');
                            }, index * 100);
                        });
                    }, 50);
                }

                grid.style.opacity = '1';
            }, 300);
        }

        function viewSpecifications(conveyorId) {
            const conveyor = conveyorData.all.find(c => c.id === conveyorId);
            if (conveyor) {
                alert(`📋 Spesifikasi Detail ${conveyor.name}\n\n` +
                      `🏭 Tipe: ${conveyor.type}\n` +
                      `📍 Lokasi: ${conveyor.location}\n` +
                      `⚖️ Kapasitas: ${formatNumber(conveyor.capacity)} kg\n` +
                      `📏 Dimensi: ${conveyor.length}m x ${conveyor.width}m\n` +
                      `🚀 Kecepatan: ${conveyor.speed} m/s\n` +
                      `🔧 Material: ${conveyor.material}\n` +
                      `🛠️ Status: ${getStatusText(conveyor.status)}\n` +
                      `📅 Maintenance Terakhir: ${formatDate(conveyor.lastMaintenance)}`);
            }
        }

        function setupSearch() {
            const searchInput = document.getElementById('searchInput');
            let searchTimeout;

            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    const searchTerm = this.value.toLowerCase();
                    const cards = document.querySelectorAll('.conveyor-card');

                    cards.forEach((card, index) => {
                        const name = card.dataset.name;
                        const type = card.dataset.type;
                        const location = card.dataset.location;

                        const matches = name.includes(searchTerm) ||
                                       type.includes(searchTerm) ||
                                       location.includes(searchTerm);

                        if (matches) {
                            card.style.display = 'block';
                            setTimeout(() => {
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0)';
                            }, index * 50);
                        } else {
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(20px)';
                            setTimeout(() => {
                                card.style.display = 'none';
                            }, 300);
                        }
                    });
                }, 300);
            });
        }

        function setupTabs() {
            const tabButtons = document.querySelectorAll('.nav-link');

            tabButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Remove active class from all buttons
                    tabButtons.forEach(btn => btn.classList.remove('active'));

                    // Add active class to clicked button
                    this.classList.add('active');

                    // Get category and render
                    const category = this.dataset.category;
                    renderConveyors(category);

                    // Clear search
                    document.getElementById('searchInput').value = '';
                });
            });
        }

        function initializeAnimations() {
            // Stagger card animations on page load
            const cards = document.querySelectorAll('.conveyor-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${0.5 + (index * 0.1)}s`;
            });

            // Add scroll reveal animation
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe elements that should animate on scroll
            document.querySelectorAll('.conveyor-card, .location-header').forEach(el => {
                observer.observe(el);
            });
        }

        // Initialize everything when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            renderConveyors('all');
            setupSearch();
            setupTabs();
            initializeAnimations();

            // Add some loading polish
            document.body.style.opacity = '0';
            setTimeout(() => {
                document.body.style.transition = 'opacity 0.5s ease';
                document.body.style.opacity = '1';
            }, 100);
        });

        // Add smooth scrolling for better UX
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add keyboard navigation support
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.getElementById('searchInput').value = '';
                document.querySelectorAll('.conveyor-card').forEach(card => {
                    card.style.display = 'block';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                });
            }
        });
    </script>
</body>
</html>
