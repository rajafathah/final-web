<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Global Supply Chain Risk Intelligence Platform. Real-time monitoring and geospatial analytics for global logistics and ports.">
    <title>Global Supply Chain Risk Intelligence Platform</title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Leaflet.js CSS CDN -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Styling Premium -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #09090b;
            color: #d8b4fe; /* Purple text */
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .fw-bold, .navbar-brand {
            color: #f3e8ff !important; /* Light purple/white headings */
        }

        .text-muted {
            color: #a78bfa !important; /* Muted text in purple-400 */
        }

        /* Sidebar Modern Styling */
        .sidebar {
            background-color: #09090b;
            color: #f3e8ff;
            min-height: 100vh;
            border-right: 1px solid #27272a;
            box-shadow: none;
            transition: all 0.3s ease;
        }

        .sidebar .brand-name {
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #d946ef; /* Fuchsia logo */
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid #27272a;
        }

        .sidebar-menu {
            list-style: none;
            padding: 1rem 0;
            margin: 0;
        }

        .sidebar-item a {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: #a78bfa;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            border-left: 4px solid transparent;
            transition: all 0.2s ease-in-out;
        }

        .sidebar-item a:hover {
            color: #f3e8ff;
            background-color: #1e1b4b; /* Indigo-950 */
            border-left-color: #d946ef;
        }

        .sidebar-item a.active {
            color: #f3e8ff;
            background-color: #1e1b4b;
            border-left-color: #d946ef;
            font-weight: 600;
        }

        .sidebar-item i {
            font-size: 1.2rem;
            margin-right: 0.85rem;
        }

        /* Content Wrapper Styling */
        .main-content {
            padding: 2rem;
            transition: all 0.3s ease;
        }

        /* Card Custom Premium Styling */
        .premium-card {
            border: 1px solid #27272a;
            border-radius: 14px;
            background-color: #18181b;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .premium-card:hover {
            box-shadow: 0 10px 15px -3px rgba(168, 85, 247, 0.15), 0 4px 6px -4px rgba(168, 85, 247, 0.15);
        }

        .card-header-gradient {
            background: linear-gradient(135deg, #581c87 0%, #18181b 100%);
            color: #f3e8ff;
            border-bottom: 1px solid #27272a;
            border-radius: 14px 14px 0 0 !important;
            font-weight: 700;
            padding: 1.15rem 1.5rem;
        }

        /* Spinner Overlay */
        .spinner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(9, 9, 11, 0.85);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            transition: opacity 0.3s ease;
        }

        /* Map Styling */
        #map {
            border-radius: 12px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.5);
            border: 1px solid #27272a;
        }

        .flag-img {
            max-width: 48px;
            height: auto;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Form styling */
        .form-select, .form-control {
            background-color: #09090b !important;
            border: 2px solid #581c87 !important;
            color: #f3e8ff !important;
            border-radius: 8px;
        }

        .form-select:focus, .form-control:focus {
            border-color: #d946ef !important;
            box-shadow: 0 0 0 0.25rem rgba(217, 70, 239, 0.25) !important;
        }

        .form-select option {
            background-color: #09090b;
            color: #f3e8ff;
        }

        /* Table styling */
        .table {
            color: #d8b4fe !important;
            background-color: #18181b !important;
            border-color: #27272a !important;
        }

        .table th, .table td {
            background-color: #18181b !important;
            border-color: #27272a !important;
        }

        .table-light {
            background-color: #27272a !important;
            color: #f3e8ff !important;
        }

        .table-light th {
            background-color: #27272a !important;
            color: #f3e8ff !important;
            border-color: #27272a !important;
        }

        .table-hover tbody tr:hover td {
            background-color: #2e1065 !important;
            color: #ffffff !important;
        }

        /* Globals/Utilities overrides */
        .bg-white {
            background-color: #18181b !important;
        }

        .border-bottom {
            border-bottom: 1px solid #27272a !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                width: 100%;
            }
            .main-content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Kiri -->
        <aside class="col-12 col-md-3 col-xl-2 px-0 sidebar d-flex flex-column">
            <div class="brand-name text-center text-md-start">
                <i class="bi bi-shield-fill-check me-2"></i>RiskIntel Platform
            </div>
            
            <!-- Tab Menu Navigasi -->
            <ul class="sidebar-menu flex-grow-1 nav flex-column" id="dashboardTab" role="tablist">
                <li class="sidebar-item active" role="presentation">
                    <a class="active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#tab-home" type="button" role="tab"><i class="bi bi-speedometer2"></i>Global Dashboard</a>
                </li>
                <li class="sidebar-item" role="presentation">
                    <a id="nav-compare-tab" data-bs-toggle="tab" data-bs-target="#tab-compare" type="button" role="tab"><i class="bi bi-arrow-left-right"></i>Comparison Engine</a>
                </li>
                @if(Auth::user()->role === 'admin')
                <li class="sidebar-item">
                    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-lock-fill"></i>Admin Console</a>
                </li>
                @endif
                
                <!-- Watchlist Header -->
                <li class="p-3 pb-1 text-uppercase tracking-wider text-muted small fw-bold" style="font-size: 0.75rem;">
                    <i class="bi bi-star-fill me-1 text-warning"></i>My Watchlist
                </li>
                <div id="sidebar-watchlist" class="px-2">
                    <p class="text-muted small px-3">No watchlist countries.</p>
                </div>
            </ul>
            
            <!-- Logged In User Info & Logout Button -->
            <div class="p-3 border-top border-secondary text-start">
                <div class="d-flex align-items-center mb-2">
                    <i class="bi bi-person-circle fs-4 me-2 text-info"></i>
                    <div class="text-truncate" style="max-width: 130px;">
                        <span class="fw-semibold d-block text-white small text-truncate">{{ Auth::user()->name }}</span>
                        <span class="badge bg-secondary" style="font-size: 0.65rem; padding: 0.2rem 0.4rem;">{{ strtoupper(Auth::user()->role) }}</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" id="logout-form" class="d-none">
                    @csrf
                </form>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-danger text-decoration-none d-inline-flex align-items-center small mt-1">
                    <i class="bi bi-box-arrow-left me-2"></i>Logout
                </a>
            </div>
            
            <div class="p-3 border-top border-secondary text-center small text-muted">
                v1.0 (Laravel 11 & Leaflet.js)
            </div>
        </aside>

        <!-- Main Content Area Kanan -->
        <main class="col-12 col-md-9 col-xl-10 main-content">
            
            <!-- Tab Content Container -->
            <div class="tab-content" id="dashboardTabContent">
                
                <!-- TAB 1: Global Dashboard & Peta -->
                <div class="tab-pane fade show active" id="tab-home" role="tabpanel">
                    <!-- Header Section -->
                    <header class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-4 border-bottom">
                        <div>
                            <h1 class="h2 fw-bold mb-0">Global Supply Chain Risk Intelligence</h1>
                            <p class="text-muted mb-0">Real-time indicators, external API integrations, & lexicon sentiment analysis</p>
                        </div>
                        <div class="mt-3 mt-md-0 d-flex align-items-center" style="min-width: 280px;">
                            <i class="bi bi-globe2 text-secondary me-2 fs-5"></i>
                            <select class="form-select border-2 border-primary fw-semibold" id="country-select" style="border-radius: 8px;">
                                <option value="">Loading Countries...</option>
                            </select>
                        </div>
                    </header>

                    <!-- Dashboard Summary Cards -->
                    <section class="row g-4 mb-4">
                        <!-- Card 1: Profil Negara -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card premium-card p-3 h-100">
                                <div class="spinner-overlay d-none" id="spinner-country">
                                    <div class="spinner-border text-primary" role="status"></div>
                                </div>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="text-uppercase tracking-wider text-muted small fw-bold">Negara Terpilih</span>
                                    <button class="btn btn-sm btn-outline-warning d-none border-0" id="btn-add-watchlist" title="Add to Watchlist">
                                        <i class="bi bi-star"></i>
                                    </button>
                                </div>
                                <div class="d-flex align-items-center mt-2">
                                    <img src="" id="card-country-flag" class="flag-img me-2 d-none" alt="Country Flag">
                                    <div>
                                        <h4 class="fw-bold mb-0 text-truncate" id="card-country-name" style="max-width: 170px;">Silakan Pilih</h4>
                                        <small class="text-muted text-truncate d-block" id="card-country-official" style="max-width: 170px;">Pilih negara di sudut kanan atas</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Indikator Ekonomi -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card premium-card p-3 h-100">
                                <div class="spinner-overlay d-none" id="spinner-economic">
                                    <div class="spinner-border text-primary" role="status"></div>
                                </div>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="text-uppercase tracking-wider text-muted small fw-bold">Ekonomi Makro</span>
                                    <i class="bi bi-graph-up-arrow fs-4 text-success"></i>
                                </div>
                                <h5 class="fw-bold mb-1 mt-2">GDP: <span id="card-gdp" class="text-primary">-</span></h5>
                                <p class="mb-0 text-muted small">Inflasi: <span class="fw-semibold text-danger" id="card-inflation">-</span></p>
                            </div>
                        </div>

                        <!-- Card 3: Cuaca Logistik -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card premium-card p-3 h-100">
                                <div class="spinner-overlay d-none" id="spinner-weather">
                                    <div class="spinner-border text-primary" role="status"></div>
                                </div>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="text-uppercase tracking-wider text-muted small fw-bold">Cuaca Pelabuhan</span>
                                    <i class="bi bi-cloud-sun fs-4 text-info"></i>
                                </div>
                                <div class="row g-0 align-items-center mt-2">
                                    <div class="col-6">
                                        <h3 class="fw-bold mb-0 text-primary" id="card-temp">-</h3>
                                    </div>
                                    <div class="col-6 border-start ps-2 text-muted small" style="font-size: 0.75rem;">
                                        <div><i class="bi bi-droplet-fill me-1"></i>Hujan: <span id="card-precip">-</span></div>
                                        <div><i class="bi bi-wind me-1"></i>Angin: <span id="card-wind">-</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 4: Indeks Risiko Rantai Pasok -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card premium-card p-3 h-100">
                                <div class="spinner-overlay d-none" id="spinner-risk">
                                    <div class="spinner-border text-primary" role="status"></div>
                                </div>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="text-uppercase tracking-wider text-muted small fw-bold">Indeks Risiko</span>
                                    <i class="bi bi-shield-alert fs-4 text-danger"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <div>
                                        <h2 class="fw-extrabold mb-0 text-dark" id="card-risk-score">-</h2>
                                        <small class="text-muted">Skala 0 - 100</small>
                                    </div>
                                    <span class="badge rounded-pill fs-6 py-2 px-3 bg-secondary" id="card-risk-badge">Menunggu</span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Map & Port Locator Card -->
                    <section class="row mb-4">
                        <div class="col-12">
                            <div class="card premium-card h-100">
                                <div class="card-header card-header-gradient d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-map-fill me-2 text-primary"></i>Peta Logistik & Titik Risiko Transportasi</span>
                                    <div>
                                        <span class="badge bg-primary px-3 py-2 me-2" id="port-count-badge">0 Pelabuhan Dimuat</span>
                                        <span class="badge bg-warning text-dark px-3 py-2" id="airport-count-badge">0 Bandara Dimuat</span>
                                    </div>
                                </div>
                                <div class="card-body p-0 position-relative">
                                    <div class="spinner-overlay d-none" id="spinner-map">
                                        <div class="spinner-border text-primary" role="status"></div>
                                    </div>
                                    <!-- Peta Container -->
                                    <div id="map" style="height: 400px; width: 100%;"></div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- CHARTS & VISUALISASI DATA -->
                    <section class="row g-4 mb-4">
                        <!-- Line Chart: GDP & Inflasi Historis -->
                        <div class="col-lg-6">
                            <div class="card premium-card p-3 h-100">
                                <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Tren Makroekonomi Historis (Estimasi)</h6>
                                <div style="height: 250px;">
                                    <canvas id="chart-macro"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Bar Chart: Breakdown Komponen Risiko -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card premium-card p-3 h-100">
                                <h6 class="fw-bold mb-3"><i class="bi bi-shield-check text-success me-2"></i>Komponen Risiko (%)</h6>
                                <div style="height: 250px;">
                                    <canvas id="chart-risk-breakdown"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Pie Chart: Distribusi Sentimen Berita -->
                        <div class="col-md-6 col-lg-3">
                            <div class="card premium-card p-3 h-100">
                                <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart text-info me-2"></i>Sentimen Logistik & Berita</h6>
                                <div style="height: 250px;">
                                    <canvas id="chart-sentiment"></canvas>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- TAB 2: Comparison Engine -->
                <div class="tab-pane fade" id="tab-compare" role="tabpanel">
                    <header class="pb-3 mb-4 border-bottom">
                        <h1 class="h2 fw-bold mb-0"><i class="bi bi-arrow-left-right text-primary me-2"></i>Country Comparison Engine</h1>
                        <p class="text-muted mb-0">Bandingkan metrik risiko dan makroekonomi dua negara berbeda secara real-time</p>
                    </header>

                    <section class="bg-white p-4 rounded-4 shadow-sm mb-4">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-5">
                                <label class="form-label small fw-bold">Negara A</label>
                                <select class="form-select border-2" id="compare-country-a">
                                    <option value="">Pilih Negara A...</option>
                                </select>
                            </div>
                            <div class="col-md-2 text-center mt-4">
                                <span class="badge fs-6 py-2 px-3 fw-bold" style="background-color: #2e1065 !important; color: #d8b4fe !important; border: 1px solid #581c87;">COMPARE</span>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-bold">Negara B</label>
                                <select class="form-select border-2" id="compare-country-b">
                                    <option value="">Pilih Negara B...</option>
                                </select>
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button class="btn btn-primary fw-bold px-4 py-2" id="btn-compare">
                                    <i class="bi bi-arrow-left-right me-1"></i>Bandingkan Sekarang
                                </button>
                            </div>
                        </div>
                    </section>

                    <!-- Comparison Result Table -->
                    <section class="card premium-card d-none" id="compare-result-card">
                        <div class="card-header card-header-gradient">
                            <i class="bi bi-table me-2"></i>Hasil Perbandingan Risiko & Ekonomi
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Metrik Analitis</th>
                                            <th id="compare-header-a" class="text-center w-35">Negara A</th>
                                            <th id="compare-header-b" class="text-center w-35">Negara B</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold">Skor Risiko Total</td>
                                            <td class="text-center" id="compare-risk-a">-</td>
                                            <td class="text-center" id="compare-risk-b">-</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Klasifikasi Risiko</td>
                                            <td class="text-center" id="compare-label-a">-</td>
                                            <td class="text-center" id="compare-label-b">-</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">PDB / GDP (USD)</td>
                                            <td class="text-center" id="compare-gdp-a">-</td>
                                            <td class="text-center" id="compare-gdp-b">-</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Laju Inflasi</td>
                                            <td class="text-center" id="compare-inflation-a">-</td>
                                            <td class="text-center" id="compare-inflation-b">-</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Suhu Cuaca Terkini</td>
                                            <td class="text-center" id="compare-temp-a">-</td>
                                            <td class="text-center" id="compare-temp-b">-</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Curah Hujan & Angin</td>
                                            <td class="text-center" id="compare-weather-details-a">-</td>
                                            <td class="text-center" id="compare-weather-details-b">-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Leaflet.js JS CDN -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- Bootstrap 5 Bundle JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Skrip Logika AJAX, Peta Leaflet, Chart.js & Comparison -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        let selectedCountryId = null;
        let countriesList = [];

        // --- 1. Inisialisasi Peta Leaflet ---
        const map = L.map('map').setView([10.0, 115.0], 4);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(map);

        const portsGroup = L.layerGroup().addTo(map);
        const airportsGroup = L.layerGroup().addTo(map);
        let countryRiskMarker = null;

        // --- 2. Inisialisasi Chart.js ---
        Chart.defaults.color = '#c084fc'; // Purple text
        Chart.defaults.borderColor = '#27272a'; // Dark borders
        // Line Chart: GDP & Inflation
        const ctxMacro = document.getElementById('chart-macro').getContext('2d');
        const chartMacro = new Chart(ctxMacro, {
            type: 'line',
            data: {
                labels: ['2020', '2021', '2022', '2023', '2024', '2025'],
                datasets: [
                    {
                        label: 'GDP ($ Billion)',
                        data: [0, 0, 0, 0, 0, 0],
                        borderColor: '#0ea5e9',
                        backgroundColor: 'rgba(14, 165, 233, 0.1)',
                        fill: true,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Inflation Rate (%)',
                        data: [0, 0, 0, 0, 0, 0],
                        borderColor: '#ef4444',
                        backgroundColor: 'transparent',
                        fill: false,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { type: 'linear', display: true, position: 'left' },
                    y1: { type: 'linear', display: true, position: 'right', grid: { drawOnChartArea: false } }
                }
            }
        });

        // Bar Chart: Risk Breakdown
        const ctxRisk = document.getElementById('chart-risk-breakdown').getContext('2d');
        const chartRisk = new Chart(ctxRisk, {
            type: 'bar',
            data: {
                labels: ['Weather', 'Inflation', 'News', 'Currency'],
                datasets: [{
                    label: 'Skor Komponen',
                    data: [0, 0, 0, 0],
                    backgroundColor: ['#38bdf8', '#fbbf24', '#f87171', '#a78bfa']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { min: 0, max: 100 } }
            }
        });

        // Pie Chart: Sentiment
        const ctxSentiment = document.getElementById('chart-sentiment').getContext('2d');
        const chartSentiment = new Chart(ctxSentiment, {
            type: 'pie',
            data: {
                labels: ['Positive', 'Neutral', 'Negative'],
                datasets: [{
                    data: [0, 0, 0],
                    backgroundColor: ['#10b981', '#64748b', '#ef4444']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // --- 3. Memuat Data Dropdown & Watchlist Awal ---
        loadCountries();
        loadWatchlist();

        // --- 4. Fungsi Mengisi Dropdown ---
        function loadCountries() {
            fetch('/api/countries')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        countriesList = data.data;
                        const mainSelect = document.getElementById('country-select');
                        const selectA = document.getElementById('compare-country-a');
                        const selectB = document.getElementById('compare-country-b');

                        mainSelect.innerHTML = '<option value="">Pilih Negara...</option>';
                        selectA.innerHTML = '<option value="">Pilih Negara A...</option>';
                        selectB.innerHTML = '<option value="">Pilih Negara B...</option>';

                        countriesList.forEach(c => {
                            const opt = `<option value="${c.iso_code}">${c.name} (${c.iso_code})</option>`;
                            mainSelect.insertAdjacentHTML('beforeend', opt);
                            selectA.insertAdjacentHTML('beforeend', opt);
                            selectB.insertAdjacentHTML('beforeend', opt);
                        });
                    }
                });
        }

        // --- 5. Fungsi Pemuatan Watchlist di Sidebar ---
        let watchlistCountryIds = [];

        function loadWatchlist() {
            const container = document.getElementById('sidebar-watchlist');
            fetch('/api/watchlist')
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data.length > 0) {
                        watchlistCountryIds = data.data.map(item => item.country_id);
                        container.innerHTML = '';
                        data.data.forEach(item => {
                            const c = item.country;
                            const el = `
                                <li class="sidebar-item" style="font-size: 0.85rem;">
                                    <a href="#" class="py-1 px-3" onclick="triggerCountrySelect('${c.iso_code}')">
                                        <i class="bi bi-star-fill text-warning me-1"></i>${c.name}
                                    </a>
                                </li>
                            `;
                            container.insertAdjacentHTML('beforeend', el);
                        });
                    } else {
                        watchlistCountryIds = [];
                        container.innerHTML = '<p class="text-muted small px-3">No watchlist countries.</p>';
                    }
                    updateWatchlistButton();
                });
        }

        function updateWatchlistButton() {
            if (!selectedCountryId) {
                btnWatchlist.classList.add('d-none');
                return;
            }
            btnWatchlist.classList.remove('d-none');
            const icon = btnWatchlist.querySelector('i');
            if (watchlistCountryIds.includes(selectedCountryId)) {
                icon.className = 'bi bi-star-fill';
                btnWatchlist.title = 'Remove from Watchlist';
            } else {
                icon.className = 'bi bi-star';
                btnWatchlist.title = 'Add to Watchlist';
            }
        }

        window.triggerCountrySelect = function(isoCode) {
            const select = document.getElementById('country-select');
            select.value = isoCode;
            select.dispatchEvent(new Event('change'));
            
            // Switch tab ke Global Dashboard (Home)
            const triggerEl = document.querySelector('#nav-home-tab');
            bootstrap.Tab.getInstance(triggerEl).show();
        }

        // --- 6. Ambil Semua Daftar Pelabuhan & Bandara ---
        showLoader('spinner-map');
        
        let portsLoaded = false;
        let airportsLoaded = false;

        function checkLoaders() {
            if (portsLoaded && airportsLoaded) {
                hideLoader('spinner-map');
            }
        }

        // Load Ports
        fetch('/api/ports')
            .then(res => res.json())
            .then(data => {
                portsLoaded = true;
                checkLoaders();
                if (data.success) {
                    const ports = data.data.data || data.data;
                    document.getElementById('port-count-badge').textContent = `${ports.length} Pelabuhan`;
                    ports.forEach(port => {
                        const lat = parseFloat(port.latitude);
                        const lng = parseFloat(port.longitude);
                        const marker = L.circleMarker([lat, lng], {
                            radius: 6, fillColor: '#0ea5e9', color: '#ffffff', weight: 1.5, opacity: 1, fillOpacity: 0.8
                        });
                        marker.bindPopup(`
                            <div style="font-family: 'Inter', sans-serif; min-width: 200px;">
                                <span class="badge bg-primary mb-2 text-white"><i class="bi bi-anchor me-1"></i>Pelabuhan Laut</span>
                                <h6 class="fw-bold mb-1" style="color: #0f172a;">${port.name}</h6>
                                <p class="mb-0 text-muted small"><strong>Negara:</strong> ${port.country ? port.country.name : 'Unknown'}</p>
                                <p class="mb-0 text-muted small"><strong>WPI ID:</strong> ${port.world_port_index_id}</p>
                            </div>
                        `);
                        portsGroup.addLayer(marker);
                    });
                }
            })
            .catch(() => {
                portsLoaded = true;
                checkLoaders();
            });

        // Load Airports
        fetch('/api/airports')
            .then(res => res.json())
            .then(data => {
                airportsLoaded = true;
                checkLoaders();
                if (data.success) {
                    const airports = data.data.data || data.data;
                    document.getElementById('airport-count-badge').textContent = `${airports.length} Bandara`;
                    airports.forEach(airport => {
                        const lat = parseFloat(airport.latitude);
                        const lng = parseFloat(airport.longitude);
                        const marker = L.circleMarker([lat, lng], {
                            radius: 6, fillColor: '#eab308', color: '#ffffff', weight: 1.5, opacity: 1, fillOpacity: 0.8
                        });
                        marker.bindPopup(`
                            <div style="font-family: 'Inter', sans-serif; min-width: 200px;">
                                <span class="badge bg-warning mb-2 text-dark"><i class="bi bi-airplane-fill me-1"></i>Bandara Udara</span>
                                <h6 class="fw-bold mb-1" style="color: #0f172a;">${airport.name}</h6>
                                <p class="mb-0 text-muted small"><strong>Negara:</strong> ${airport.country ? airport.country.name : 'Unknown'}</p>
                                <p class="mb-0 text-muted small"><strong>Kode IATA/ICAO:</strong> ${airport.iata_code || '-'}/${airport.icao_code || '-'}</p>
                            </div>
                        `);
                        airportsGroup.addLayer(marker);
                    });
                }
            })
            .catch(() => {
                airportsLoaded = true;
                checkLoaders();
            });

        // --- 7. Event Handler Dropdown Negara Utama ---
        const mainSelect = document.getElementById('country-select');
        const btnWatchlist = document.getElementById('btn-add-watchlist');

        mainSelect.addEventListener('change', function (e) {
            const isoCode = e.target.value;
            if (!isoCode) return;

            showAllLoaders();

            Promise.all([
                fetch(`/api/countries/${isoCode}`).then(res => res.json()),
                fetch(`/api/risk?country_iso=${isoCode}`).then(res => res.json())
            ])
            .then(([countryRes, riskRes]) => {
                hideAllLoaders();

                if (countryRes.success && riskRes.success) {
                    const country = countryRes.data;
                    const assessment = riskRes.data.risk_assessment;

                    selectedCountryId = country.id;
                    updateWatchlistButton();

                    // Update UI Summary Cards
                    document.getElementById('card-country-name').textContent = country.name;
                    document.getElementById('card-country-official').textContent = country.details.official_name || 'N/A';
                    const flagImg = document.getElementById('card-country-flag');
                    flagImg.src = country.details.flag_url || '';
                    flagImg.classList.remove('d-none');

                    const gdp = country.economic.gdp;
                    const inflation = country.economic.inflation_rate;
                    document.getElementById('card-gdp').textContent = formatGDP(gdp);
                    document.getElementById('card-inflation').textContent = (inflation !== null && inflation !== undefined) ? `${parseFloat(inflation).toFixed(2)}%` : 'N/A';

                    const weather = country.weather;
                    document.getElementById('card-temp').textContent = weather.temperature !== null ? `${weather.temperature.toFixed(1)}°C` : 'N/A';
                    document.getElementById('card-precip').textContent = weather.precipitation !== null ? `${weather.precipitation.toFixed(1)} mm` : 'N/A';
                    document.getElementById('card-wind').textContent = weather.windspeed !== null ? `${weather.windspeed.toFixed(1)} km/h` : 'N/A';

                    const score = assessment.total_risk_score;
                    const label = assessment.classification;
                    document.getElementById('card-risk-score').textContent = score.toFixed(1);
                    
                    const badge = document.getElementById('card-risk-badge');
                    badge.textContent = label;
                    badge.className = 'badge rounded-pill fs-6 py-2 px-3';

                    let riskColor = '#198754';
                    if (label === 'Low Risk') badge.classList.add('bg-success');
                    else if (label === 'Medium Risk') {
                        badge.classList.add('bg-warning', 'text-dark');
                        riskColor = '#ffc107';
                    } else {
                        badge.classList.add('bg-danger');
                        riskColor = '#dc3545';
                    }

                    // --- 8. Update Chart.js dengan data baru ---
                    // A. Tren Makroekonomi Historis (Estimasi Kalibrasi)
                    chartMacro.data.datasets[0].data = [gdp * 0.85 / 1e9, gdp * 0.9 / 1e9, gdp * 0.93 / 1e9, gdp * 0.96 / 1e9, gdp * 0.98 / 1e9, gdp / 1e9];
                    chartMacro.data.datasets[1].data = [inflation * 1.2, inflation * 1.1, inflation * 0.95, inflation * 0.8, inflation * 1.05, inflation];
                    chartMacro.update();

                    // B. Breakdown Risiko
                    chartRisk.data.datasets[0].data = [
                        assessment.breakdown.weather_risk,
                        assessment.breakdown.inflation_risk,
                        assessment.breakdown.political_risk,
                        assessment.breakdown.currency_risk
                    ];
                    chartRisk.update();

                    // C. Distribusi Sentimen
                    // Dapatkan data berita riil & sentiment rating dari API GNews NewsController
                    fetch(`/api/news?country_iso=${isoCode}`)
                        .then(res => res.json())
                        .then(newsRes => {
                            if (newsRes.success && newsRes.data.articles.length > 0) {
                                // Hitung akumulasi rata-rata rating sentimen
                                let pos = 0, neu = 0, neg = 0, count = newsRes.data.articles.length;
                                newsRes.data.articles.forEach(art => {
                                    pos += art.sentiment.positive_percentage;
                                    neu += art.sentiment.neutral_percentage;
                                    neg += art.sentiment.negative_percentage;
                                });
                                chartSentiment.data.datasets[0].data = [pos / count, neu / count, neg / count];
                                chartSentiment.update();
                            } else {
                                // Fallback jika tidak ada data berita
                                chartSentiment.data.datasets[0].data = [40, 40, 20];
                                chartSentiment.update();
                            }
                        });

                    // --- 9. Geser Peta & Circle Marker ---
                    fetch(`/api/ports?country_id=${country.id}`)
                        .then(res => res.json())
                        .then(portsRes => {
                            if (portsRes.success) {
                                const countryPorts = portsRes.data.data || portsRes.data;
                                if (countryPorts.length > 0) {
                                    const port = countryPorts[0];
                                    const portLat = parseFloat(port.latitude);
                                    const portLng = parseFloat(port.longitude);

                                    map.flyTo([portLat, portLng], 6, { animate: true, duration: 1.5 });

                                    if (countryRiskMarker) map.removeLayer(countryRiskMarker);

                                    countryRiskMarker = L.circleMarker([portLat, portLng], {
                                        radius: 22, fillColor: riskColor, color: riskColor, weight: 2, opacity: 0.8, fillOpacity: 0.35
                                    }).addTo(map);

                                    countryRiskMarker.bindPopup(`
                                        <div style="font-family: 'Inter', sans-serif; min-width: 170px;">
                                            <h6 class="fw-bold mb-1 text-center" style="border-bottom: 1px solid #e2e8f0; padding-bottom: 4px;">${country.name}</h6>
                                            <div class="text-center my-2">
                                                <span class="badge ${label === 'Low Risk' ? 'bg-success' : (label === 'Medium Risk' ? 'bg-warning text-dark' : 'bg-danger')}">${label} (${score.toFixed(1)})</span>
                                            </div>
                                        </div>
                                    `).openPopup();
                                }
                            }
                        });
                }
            });
        });

        // --- 10. Event Bookmark Watchlist ---
        btnWatchlist.addEventListener('click', function() {
            if (!selectedCountryId) return;
            
            const isFavorite = watchlistCountryIds.includes(selectedCountryId);
            const url = '/api/watchlist';
            const method = isFavorite ? 'DELETE' : 'POST';
            
            fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ country_id: selectedCountryId })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(isFavorite ? 'Country removed from watchlist!' : 'Country added to watchlist!');
                    loadWatchlist();
                } else {
                    alert('Operation failed.');
                }
            });
        });

        // --- 11. Comparison Engine Logic ---
        document.getElementById('btn-compare').addEventListener('click', function() {
            const btn = this;
            const codeA = document.getElementById('compare-country-a').value;
            const codeB = document.getElementById('compare-country-b').value;

            if (!codeA || !codeB) {
                alert('Pilih kedua negara terlebih dahulu!');
                return;
            }

            // Set loading state
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Memproses...';

            Promise.all([
                fetch(`/api/countries/${codeA}`).then(res => res.json()),
                fetch(`/api/countries/${codeB}`).then(res => res.json()),
                fetch(`/api/risk?country_iso=${codeA}`).then(res => res.json()),
                fetch(`/api/risk?country_iso=${codeB}`).then(res => res.json())
            ])
            .then(([cARes, cBRes, rARes, rBRes]) => {
                // Reset loading state
                btn.disabled = false;
                btn.innerHTML = originalHtml;

                if (cARes.success && cBRes.success && rARes.success && rBRes.success) {
                    const countryA = cARes.data;
                    const countryB = cBRes.data;
                    const riskA = rARes.data.risk_assessment;
                    const riskB = rBRes.data.risk_assessment;

                    // Tampilkan Card Hasil Perbandingan
                    document.getElementById('compare-result-card').classList.remove('d-none');

                    document.getElementById('compare-header-a').textContent = countryA.name || 'Negara A';
                    document.getElementById('compare-header-b').textContent = countryB.name || 'Negara B';

                    document.getElementById('compare-risk-a').textContent = (riskA && riskA.total_risk_score) ? riskA.total_risk_score.toFixed(1) : '-';
                    document.getElementById('compare-risk-b').textContent = (riskB && riskB.total_risk_score) ? riskB.total_risk_score.toFixed(1) : '-';

                    document.getElementById('compare-label-a').textContent = (riskA && riskA.classification) ? riskA.classification : '-';
                    document.getElementById('compare-label-b').textContent = (riskB && riskB.classification) ? riskB.classification : '-';

                    const gdpA = formatGDP(countryA.economic ? countryA.economic.gdp : 0);
                    const gdpB = formatGDP(countryB.economic ? countryB.economic.gdp : 0);
                    document.getElementById('compare-gdp-a').textContent = gdpA;
                    document.getElementById('compare-gdp-b').textContent = gdpB;

                    document.getElementById('compare-inflation-a').textContent = (countryA.economic && countryA.economic.inflation_rate !== null) ? parseFloat(countryA.economic.inflation_rate).toFixed(2) + '%' : 'N/A';
                    document.getElementById('compare-inflation-b').textContent = (countryB.economic && countryB.economic.inflation_rate !== null) ? parseFloat(countryB.economic.inflation_rate).toFixed(2) + '%' : 'N/A';

                    document.getElementById('compare-temp-a').textContent = (countryA.weather && countryA.weather.temperature !== null) ? countryA.weather.temperature.toFixed(1) + '°C' : 'N/A';
                    document.getElementById('compare-temp-b').textContent = (countryB.weather && countryB.weather.temperature !== null) ? countryB.weather.temperature.toFixed(1) + '°C' : 'N/A';

                    document.getElementById('compare-weather-details-a').textContent = countryA.weather ? `Hujan: ${countryA.weather.precipitation || 0}mm, Angin: ${countryA.weather.windspeed || 0}km/h` : 'N/A';
                    document.getElementById('compare-weather-details-b').textContent = countryB.weather ? `Hujan: ${countryB.weather.precipitation || 0}mm, Angin: ${countryB.weather.windspeed || 0}km/h` : 'N/A';
                } else {
                    alert('Gagal mengambil data perbandingan dari API.');
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                alert('Terjadi kesalahan: ' + err.message);
                console.error(err);
            });
        });

        // --- 12. Helper Loaders & Formatters ---
        function formatGDP(val) {
            if (!val || val <= 0) return 'N/A';
            if (val >= 1e12) return '$' + (val / 1e12).toFixed(2) + ' Triliun';
            if (val >= 1e9) return '$' + (val / 1e9).toFixed(2) + ' Miliar';
            if (val >= 1e6) return '$' + (val / 1e6).toFixed(2) + ' Juta';
            return '$' + Number(val).toLocaleString();
        }

        function showLoader(id) { document.getElementById(id).classList.remove('d-none'); }
        function hideLoader(id) { document.getElementById(id).classList.add('d-none'); }

        function showAllLoaders() {
            showLoader('spinner-country'); showLoader('spinner-economic');
            showLoader('spinner-weather'); showLoader('spinner-risk'); showLoader('spinner-map');
        }
        
        function hideAllLoaders() {
            hideLoader('spinner-country'); hideLoader('spinner-economic');
            hideLoader('spinner-weather'); hideLoader('spinner-risk'); hideLoader('spinner-map');
        }
    });
</script>
</body>
</html>
