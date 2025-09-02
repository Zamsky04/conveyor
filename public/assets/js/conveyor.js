
        const conveyorData = Object.values(groupedData).flat();

        function createConveyorCard(conveyor) {
            const statusClass = `status-${conveyor.status}`;
            const statusText = {
                'active': 'Aktif',
                'maintenance': 'Maintenance',
                'inactive': 'Tidak Aktif'
            }[conveyor.status];

            return `
                <div class="conveyor-card" data-name="${conveyor.name.toLowerCase()}" data-type="${conveyor.type.toLowerCase()}" data-location="${conveyor.location.toLowerCase()}">
                    <div class="card-header">
                        <div class="status-badge ${statusClass}">${statusText}</div>
                        <h3 class="conveyor-name">${conveyor.name}</h3>
                        <span class="conveyor-type">${conveyor.type}</span>
                    </div>

                    <div class="card-body">
                        <p class="text-muted mb-3">${conveyor.description}</p>

                        <div class="info-grid">
                            <div class="info-item">
                                <span class="info-label">Lokasi</span>
                                <span class="info-value">
                                    <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                    ${conveyor.location}
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Kapasitas</span>
                                <span class="info-value">
                                    <i class="fas fa-weight-hanging text-success me-1"></i>
                                    ${conveyor.capacity.toLocaleString()} kg
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Dimensi</span>
                                <span class="info-value">
                                    <i class="fas fa-ruler text-info me-1"></i>
                                    ${conveyor.length}m x ${conveyor.width}m
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Kecepatan</span>
                                <span class="info-value">
                                    <i class="fas fa-tachometer-alt text-warning me-1"></i>
                                    ${conveyor.speed} m/s
                                </span>
                            </div>
                        </div>

                        <div class="maintenance-date">
                            <i class="fas fa-tools"></i>
                            <span>Maintenance terakhir: ${new Date(conveyor.lastMaintenance).toLocaleDateString('id-ID')}</span>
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
            const containers = {
                'all': 'all-conveyors',
                'bandara': 'bandara-conveyors',
                'pabrik': 'pabrik-conveyors',
                'pelabuhan': 'pelabuhan-conveyors',
                'mall': 'mall-conveyors',
                'warehouse': 'warehouse-conveyors'
            };

            // Clear all containers first
            Object.values(containers).forEach(containerId => {
                document.getElementById(containerId).innerHTML = '';
            });

            if (category === 'all') {
                // Render all conveyors
                const allContainer = document.getElementById('all-conveyors');
                conveyorData.forEach(conveyor => {
                    allContainer.innerHTML += createConveyorCard(conveyor);
                });
                document.getElementById('total-count').textContent = conveyorData.length;
            } else {
                // Render specific category
                const filtered = conveyorData.filter(conveyor => conveyor.category === category);
                const container = document.getElementById(containers[category]);

                if (filtered.length === 0) {
                    container.innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-inbox empty-icon"></i>
                            <h4>Belum Ada Conveyor</h4>
                            <p>Belum ada sistem conveyor yang terdaftar untuk lokasi ini.</p>
                        </div>
                    `;
                } else {
                    filtered.forEach(conveyor => {
                        container.innerHTML += createConveyorCard(conveyor);
                    });
                }
            }
        }

        function viewSpecifications(conveyorId) {
            // This would normally navigate to a detail page or open a modal
            alert(`Menampilkan spesifikasi detail untuk conveyor ID: ${conveyorId}`);
        }

        function setupSearch() {
            const searchInput = document.getElementById('searchInput');
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const cards = document.querySelectorAll('.conveyor-card');

                cards.forEach(card => {
                    const name = card.dataset.name;
                    const type = card.dataset.type;
                    const location = card.dataset.location;

                    const matches = name.includes(searchTerm) ||
                                   type.includes(searchTerm) ||
                                   location.includes(searchTerm);

                    card.style.display = matches ? 'block' : 'none';
                });
            });
        }

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            renderConveyors('all');
            setupSearch();

            // Handle tab changes
            const tabs = document.querySelectorAll('[data-bs-toggle="pill"]');
            tabs.forEach(tab => {
                tab.addEventListener('shown.bs.tab', function(e) {
                    const target = e.target.getAttribute('href').substring(1);
                    const category = target === 'all-locations' ? 'all' : target;
                    renderConveyors(category);
                });
            });
        });


