<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.4rem;
        }
        .navbar-brand span {
            color: #0d6efd;
        }
        .btn-logout {
            background: linear-gradient(90deg, #dc3545, #c82333);
            color: white;
            border-radius: 6px;
            padding: 6px 16px;
            border: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-logout:hover {
            background: linear-gradient(90deg, #c82333, #a71e2a);
            transform: translateY(-2px);
            color: white;
        }
        .dropdown-menu {
            background-color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: none;
            border-radius: 8px;
        }
        .main-content {
            padding-top: 100px;
            min-height: 100vh;
            padding-bottom: 50px;
        }
        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        .profile-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 20px;
            color: white;
            border-radius: 15px 15px 0 0;
        }
        .profile-section.role-user {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .profile-section.role-operator {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .profile-section.role-dokter {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        .role-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            margin-left: 10px;
        }
        .profile-photo {
            border: 3px solid rgba(255,255,255,0.3);
            transition: transform 0.3s ease;
        }
        .profile-photo:hover {
            transform: scale(1.1);
        }
        .welcome-section {
            padding: 30px;
        }
        .welcome-section h4 {
            color: #2c3e50;
            font-weight: 600;
        }
        .welcome-section p {
            color: #7f8c8d;
        }
        .btn-manage {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        .btn-manage:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
        }
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(79, 172, 254, 0.4);
            color: white;
        }
        .btn-success-custom {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 233, 123, 0.3);
        }
        .btn-success-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 233, 123, 0.4);
            color: white;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-label {
            color: #7f8c8d;
            margin-top: 10px;
            font-weight: 500;
        }
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-top: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .chart-title {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
        }
        .chart-canvas {
            max-height: 400px;
        }
        .stats-overview {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-top: 25px;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        .stats-overview h5 {
            margin-bottom: 20px;
            font-weight: 600;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            margin: 5px;
        }
        .status-sembuh {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid #28a745;
        }
        .status-sakit {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid #dc3545;
        }
        .access-denied {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid #dc3545;
            color: #dc3545;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin: 20px 0;
        }
        .user-menu {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-top: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .menu-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .menu-item {
            display: block;
            color: #495057;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }
        .menu-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateX(5px);
        }
        .menu-item i {
            margin-right: 10px;
            width: 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2">
                    <path d="M12 2L13.09 8.26L20 9L13.09 9.74L12 16L10.91 9.74L4 9L10.91 8.26L12 2Z" fill="#0d6efd"/>
                </svg>
                <span>Medical.</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    
                    @if(Auth::user()->role == 'user')
                        <!-- Menu untuk User -->
                        <li class="nav-item"><a class="nav-link" href="{{ route('kunjungan.user.index') }}">Buat Kunjungan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">Profile</a></li>
                    @elseif(Auth::user()->role == 'operator')
                        <!-- Menu untuk Operator -->
                        <li class="nav-item"><a class="nav-link" href="{{ route('kunjungan.operator.index') }}">Proses Kunjungan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('dktr.index') }}">Data Dokter</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('ruangan.index') }}">Data Ruangan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('pasiens.index') }}">Data Pasien</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">Profile</a></li>
                    @elseif(Auth::user()->role == 'dokter')
                        <!-- Menu untuk Dokter -->
                        <li class="nav-item"><a class="nav-link" href="{{ route('kunjungan.dokter.index') }}">Proses Kunjungan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">Profile</a></li>
                    @endif
                </ul>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-logout">
                        <svg width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right me-1" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                            <path fill-rule="evenodd" d="m15.854 8.354-3-3a.5.5 0 0 0-.708-.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708z"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Profile & Welcome Section -->
                    <div class="dashboard-card">
                        <div class="profile-section role-{{ Auth::user()->role }}">
                            @if(Auth::user()->profile_photo)
                                <img src="{{ asset('uploads/profile/'.Auth::user()->profile_photo) }}" 
                                     width="50" height="50" 
                                     class="rounded-circle profile-photo" 
                                     alt="Profile Photo">
                            @else
                                <img src="{{ asset('default-profile.png') }}" 
                                     width="50" height="50" 
                                     class="rounded-circle profile-photo" 
                                     alt="Profile Photo">
                            @endif
                            <div>
                                <span class="text-white fw-bold">{{ Auth::user()->name }}</span>
                                <span class="role-badge">{{ ucfirst(Auth::user()->role) }}</span>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-light">Edit Profile</a>
                        </div>
                        <div class="welcome-section">
                            <h4 class="mb-1">Hai, {{ auth()->user()->name }} 👋</h4>
                            <p class="mb-0">
                                @if(Auth::user()->role == 'user')
                                    Selamat datang di Sistem Informasi Rumah Sakit. Anda dapat membuat kunjungan baru dan melihat riwayat kunjungan Anda.
                                @elseif(Auth::user()->role == 'operator')
                                    Selamat datang di Sistem Informasi Rumah Sakit. Anda dapat mengelola data pasien, dokter, ruangan, dan memproses kunjungan.
                                @elseif(Auth::user()->role == 'dokter')
                                    Selamat datang di Sistem Informasi Rumah Sakit. Anda dapat memproses kunjungan pasien dan memberikan diagnosis.
                                @endif
                            </p>
                        </div>
                    </div>

                    @if(Auth::user()->role == 'user')
                        <!-- Menu untuk User -->
                        <div class="user-menu">
                            <h5 class="menu-title">Menu Pasien</h5>
                            <a href="#" class="menu-item">
                                <i>📝</i> Buat Kunjungan Baru
                            </a>
                            <a href="#" class="menu-item">
                                <i>📋</i> Riwayat Kunjungan
                            </a>
                            <a href="{{ route('profile.edit') }}" class="menu-item">
                                <i>👤</i> Edit Profile
                            </a>
                        </div>

                    @elseif(Auth::user()->role == 'operator')
                        <!-- Statistics Cards untuk Operator -->
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-number" id="dokter-count">{{ $totalDokter ?? 0 }}</div>
                                <div class="stat-label">Total Dokter</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number" id="pasien-count">{{ $totalPasien ?? 0 }}</div>
                                <div class="stat-label">Total Pasien</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number" id="ruangan-count">{{ $totalRuangan ?? 0 }}</div>
                                <div class="stat-label">Total Ruangan</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number" id="sembuh-count">{{ $pasienSembuh ?? 0 }}</div>
                                <div class="stat-label">Pasien Sembuh</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number" id="sakit-count">{{ $pasienSakit ?? 0 }}</div>
                                <div class="stat-label">Pasien Sakit</div>
                            </div>
                        </div>

                        <!-- Status Overview -->
                        <div class="stats-overview">
                            <h5>Status Pasien Overview</h5>
                            <div>
                                <span class="status-badge status-sembuh">
                                    <strong>Sembuh:</strong> 
                                    <span id="sembuh-percentage">
                                        {{ ($totalPasien ?? 0) > 0 ? number_format((($pasienSembuh ?? 0) / ($totalPasien ?? 1)) * 100, 1) : 0 }}%
                                    </span>
                                </span>
                                <span class="status-badge status-sakit">
                                    <strong>Masih Sakit:</strong> 
                                    <span id="sakit-percentage">
                                        {{ ($totalPasien ?? 0) > 0 ? number_format((($pasienSakit ?? 0) / ($totalPasien ?? 1)) * 100, 1) : 0 }}%
                                    </span>
                                </span>
                            </div>
                        </div>

                        <!-- Charts Row -->
                        <div class="row">
                            <!-- Pie Chart - Pasien per Ruangan -->
                            <div class="col-lg-6">
                                <div class="chart-container">
                                    <h5 class="chart-title">Distribusi Pasien per Ruangan</h5>
                                    <canvas id="roomChart" class="chart-canvas"></canvas>
                                </div>
                            </div>

                            <!-- Bar Chart - Penyakit -->
                            <div class="col-lg-6">
                                <div class="chart-container">
                                    <h5 class="chart-title">Top 10 Penyakit Pasien</h5>
                                    <canvas id="diseaseChart" class="chart-canvas"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Line Chart - Jenis Kelamin Trends -->
                        <div class="row">
                            <div class="col-12">
                                <div class="chart-container">
                                    <h5 class="chart-title">Trend Pasien Berdasarkan Jenis Kelamin per Bulan</h5>
                                    <canvas id="genderChart" class="chart-canvas"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons untuk Operator -->
                        <div class="mt-4 text-center">
                            <a href="#" class="btn btn-manage me-3">Proses Kunjungan</a>
                            <a href="{{ route('dktr.index') }}" class="btn btn-manage me-3">Kelola Data Dokter</a>
                            <a href="{{ route('ruangan.index') }}" class="btn btn-manage me-3">Kelola Data Ruangan</a>
                            <a href="{{ route('pasiens.index') }}" class="btn btn-manage">Kelola Data Pasien</a>
                        </div>

                    @elseif(Auth::user()->role == 'dokter')
                        <!-- Menu untuk Dokter -->
                        <div class="user-menu">
                            <h5 class="menu-title">Menu Dokter</h5>
                            <a href="#" class="menu-item">
                                <i>🩺</i> Proses Kunjungan Pasien
                            </a>
                            <a href="#" class="menu-item">
                                <i>📊</i> Riwayat Diagnosa
                            </a>
                            <a href="{{ route('profile.edit') }}" class="menu-item">
                                <i>👤</i> Edit Profile
                            </a>
                        </div>

                        <!-- Simple stats untuk dokter -->
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-number">0</div>
                                <div class="stat-label">Kunjungan Hari Ini</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number">0</div>
                                <div class="stat-label">Total Pasien Ditangani</div>
                            </div>
                        </div>

                        <!-- Action Button untuk Dokter -->
                        <div class="mt-4 text-center">
                            <a href="#" class="btn btn-success-custom">Proses Kunjungan Pasien</a>
                        </div>

                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        @if(Auth::user()->role == 'operator')
        // Data dari Laravel untuk operator
        const roomData = {
            labels: @json($pasienPerRuangan->pluck('namaRuangan') ?? []),
            data: @json($pasienPerRuangan->pluck('jumlah') ?? [])
        };

        const diseaseData = {
            labels: @json($pasienPerPenyakit->pluck('penyakitPasien') ?? []),
            data: @json($pasienPerPenyakit->pluck('jumlah') ?? [])
        };

        const genderData = {
            labels: @json($pasienPerJenisKelamin->pluck('jenisKelamin') ?? []),
            data: @json($pasienPerJenisKelamin->pluck('jumlah') ?? [])
        };

        const genderTrendData = @json($pasienPerBulanJenisKelamin ?? []);

        // Prepare gender trend data
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const maleData = new Array(12).fill(0);
        const femaleData = new Array(12).fill(0);

        genderTrendData.forEach(item => {
            const monthIndex = item.bulan - 1;
            if (item.jenisKelamin.toLowerCase() === 'laki-laki' || item.jenisKelamin.toLowerCase() === 'l') {
                maleData[monthIndex] += item.jumlah;
            } else if (item.jenisKelamin.toLowerCase() === 'perempuan' || item.jenisKelamin.toLowerCase() === 'p') {
                femaleData[monthIndex] += item.jumlah;
            }
        });
        @endif

        // Initialize Charts and animations
        document.addEventListener('DOMContentLoaded', function() {
            @if(Auth::user()->role == 'operator')
            // Animate counters untuk operator
            animateCounter('dokter-count', {{ $totalDokter ?? 0 }});
            animateCounter('pasien-count', {{ $totalPasien ?? 0 }});
            animateCounter('ruangan-count', {{ $totalRuangan ?? 0 }});
            animateCounter('sembuh-count', {{ $pasienSembuh ?? 0 }});
            animateCounter('sakit-count', {{ $pasienSakit ?? 0 }});

            // Create charts untuk operator
            createRoomChart();
            createDiseaseChart();
            createGenderChart();
            @endif
        });

        @if(Auth::user()->role == 'operator')
        function animateCounter(elementId, targetValue) {
            const element = document.getElementById(elementId);
            if (!element) return;
            
            const duration = 2000;
            const startTime = performance.now();

            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const currentValue = Math.floor(progress * targetValue);
                
                element.textContent = currentValue.toLocaleString();

                if (progress < 1) {
                    requestAnimationFrame(update);
                }
            }
            
            requestAnimationFrame(update);
        }

        function createRoomChart() {
            const ctx = document.getElementById('roomChart');
            if (!ctx) return;
            
            const context = ctx.getContext('2d');
            
            if (roomData.labels.length === 0) {
                context.font = '16px Arial';
                context.fillStyle = '#7f8c8d';
                context.textAlign = 'center';
                context.fillText('Tidak ada data', ctx.width / 2, ctx.height / 2);
                return;
            }

            new Chart(context, {
                type: 'pie',
                data: {
                    labels: roomData.labels,
                    datasets: [{
                        data: roomData.data,
                        backgroundColor: [
                            '#FF6384',
                            '#36A2EB',
                            '#FFCE56',
                            '#4BC0C0',
                            '#9966FF',
                            '#FF9F40',
                            '#FF6B6B',
                            '#4ECDC4',
                            '#45B7D1',
                            '#96CEB4'
                        ],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });
        }

        function createDiseaseChart() {
            const ctx = document.getElementById('diseaseChart');
            if (!ctx) return;
            
            const context = ctx.getContext('2d');
            
            if (diseaseData.labels.length === 0) {
                context.font = '16px Arial';
                context.fillStyle = '#7f8c8d';
                context.textAlign = 'center';
                context.fillText('Tidak ada data', ctx.width / 2, ctx.height / 2);
                return;
            }

            new Chart(context, {
                type: 'bar',
                data: {
                    labels: diseaseData.labels,
                    datasets: [{
                        label: 'Jumlah Pasien',
                        data: diseaseData.data,
                        backgroundColor: 'rgba(102, 126, 234, 0.8)',
                        borderColor: 'rgba(102, 126, 234, 1)',
                        borderWidth: 2,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        function createGenderChart() {
            const ctx = document.getElementById('genderChart');
            if (!ctx) return;
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Laki-laki',
                        data: maleData,
                        borderColor: '#36A2EB',
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#36A2EB',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6
                    }, {
                        label: 'Perempuan',
                        data: femaleData,
                        borderColor: '#FF6384',
                        backgroundColor: 'rgba(255, 99, 132, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#FF6384',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                padding: 20,
                                usePointStyle: true
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            });
        }
        @endif

        // Add smooth scrolling and interactive effects
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.transition = 'all 0.3s ease';
            });
            link.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Add typing effect to welcome message
        const welcomeText = document.querySelector('.welcome-section h4');
        if (welcomeText) {
            const originalText = welcomeText.textContent;
            welcomeText.textContent = '';
            let i = 0;
            const typeWriter = () => {
                if (i < originalText.length) {
                    welcomeText.textContent += originalText.charAt(i);
                    i++;
                    setTimeout(typeWriter, 100);
                }
            };
            setTimeout(typeWriter, 500);
        }

        // Add interactive effects to menu items
        const menuItems = document.querySelectorAll('.menu-item');
        menuItems.forEach(item => {
            item.addEventListener('click', function(e) {
                // Add click animation
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = 'translateX(5px)';
                }, 100);
            });
        });

        // Add role-based welcome messages with different animations
        const profileSection = document.querySelector('.profile-section');
        if (profileSection) {
            const role = '{{ Auth::user()->role }}';
            
            // Add role-specific animations
            switch(role) {
                case 'user':
                    profileSection.style.animation = 'slideInFromLeft 0.8s ease-out';
                    break;
                case 'operator':
                    profileSection.style.animation = 'slideInFromRight 0.8s ease-out';
                    break;
                case 'dokter':
                    profileSection.style.animation = 'slideInFromTop 0.8s ease-out';
                    break;
            }
        }

        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInFromLeft {
                0% { transform: translateX(-100%); opacity: 0; }
                100% { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideInFromRight {
                0% { transform: translateX(100%); opacity: 0; }
                100% { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideInFromTop {
                0% { transform: translateY(-100%); opacity: 0; }
                100% { transform: translateY(0); opacity: 1; }
            }
            .fade-in {
                animation: fadeIn 0.6s ease-in;
            }
            @keyframes fadeIn {
                0% { opacity: 0; transform: translateY(20px); }
                100% { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(style);

        // Add fade-in effect to cards
        const cards = document.querySelectorAll('.dashboard-card, .user-menu, .stat-card, .chart-container');
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('fade-in');
            }, index * 150);
        });
    </script>
</body>
</html>