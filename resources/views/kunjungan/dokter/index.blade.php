<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kunjungan Pasien - Medical Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
        }
        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            padding: 30px;
        }
        .dashboard-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .page-header h2 {
            margin: 0;
            font-weight: 600;
        }
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            color: white;
        }
        .stats-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        .stat-item {
            padding: 15px;
            text-align: center;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .stat-item:hover {
            transform: translateY(-5px);
            background-color: rgba(102, 126, 234, 0.1);
        }
        .stat-item i {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .table-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: visible;
        }
        .table {
            margin-bottom: 0;
        }
        .table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            font-weight: 600;
            padding: 15px 10px;
        }
        .table td {
            padding: 12px 10px;
            vertical-align: middle;
            border-bottom: 1px solid #e9ecef;
        }
        .table tbody tr:hover {
            background-color: #f8f9fa;
            transform: scale(1.01);
            transition: all 0.3s ease;
        }
        .btn-sm {
            padding: 4px 12px;
            font-size: 0.875rem;
            border-radius: 6px;
            margin: 0 2px;
            transition: all 0.3s ease;
        }
        .btn-sm:hover {
            transform: translateY(-1px);
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .pagination {
            justify-content: center;
            margin-top: 20px;
        }
        .page-link {
            border-radius: 8px;
            margin: 0 2px;
            border: none;
            color: #667eea;
        }
        .page-link:hover {
            background-color: #667eea;
            color: white;
        }
        .page-item.active .page-link {
            background-color: #667eea;
            border-color: #667eea;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 5rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: 500;
        }
        .help-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 20px;
            margin-top: 30px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            justify-content: center;
        }
        @media (max-width: 768px) {
            .stat-item {
                margin-bottom: 15px;
            }
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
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
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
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
                        <li class="nav-item"><a class="nav-link active" href="{{ route('kunjungan.dokter.index') }}">Proses Kunjungan</a></li>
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
            <div class="dashboard-card">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h2>
                                <i class="fas fa-user-md me-2"></i>
                                DAFTAR KUNJUNGAN PASIEN
                            </h2>
                            <small class="text-white-50">Kelola pemeriksaan dan perawatan pasien</small>
                        </div>
                        <div class="mt-3 mt-md-0">
                            <a class="btn btn-custom" href="{{ route('home') }}">
                                <i class="fas fa-home me-1"></i> Home
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Flash Messages -->
                @if ($message = Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if ($message = Session::get('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Statistics Card -->
                <div class="stats-card">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-item">
                                <i class="fas fa-calendar-check text-success"></i>
                                <h6>Total Kunjungan</h6>
                                <h4 class="text-success mb-0">{{ $kunjungans->total() }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-item">
                                <i class="fas fa-user-clock text-warning"></i>
                                <h6>Menunggu Pemeriksaan</h6>
                                <h4 class="text-warning mb-0">{{ $kunjungans->where('status', 'diterima')->count() }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-item">
                                <i class="fas fa-stethoscope text-info"></i>
                                <h6>Sedang Diproses</h6>
                                <h4 class="text-info mb-0">{{ $kunjungans->where('status', 'diproses')->count() }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-item">
                                <i class="fas fa-check-circle text-primary"></i>
                                <h6>Selesai</h6>
                                <h4 class="text-primary mb-0">{{ $kunjungans->where('status', 'selesai')->count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kunjungan Table -->
                <div class="table-container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i> Daftar Kunjungan Pasien
                            <small class="text-muted">({{ $kunjungans->total() }} kunjungan)</small>
                        </h5>
                    </div>

                    @if($kunjungans->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th width="60px" class="text-center">No</th>
                                        <th>Pasien</th>
                                        <th>Keluhan</th>
                                        <th>Tanggal Kunjungan</th>
                                        <th>Jenis Perawatan</th>
                                        <th>Status</th>
                                        <th width="200px" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kunjungans as $kunjungan)
                                    <tr>
                                        <td class="text-center">{{ ($kunjungans->currentPage() - 1) * $kunjungans->perPage() + $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $kunjungan->pasien->namaPasien }}</strong>
                                            <br><small class="text-muted">{{ $kunjungan->pasien->jenisKelamin }} | {{ \Carbon\Carbon::parse($kunjungan->pasien->tanggalLahir)->age }} tahun</small>
                                        </td>
                                        <td>
                                            <div style="max-width: 200px;">
                                                {{ Str::limit($kunjungan->keluhan, 100) }}
                                            </div>
                                        </td>
                                        <td>
                                            <i class="fas fa-calendar text-muted me-1"></i>
                                            {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d M Y') }}
                                            <br><small class="text-muted">Dibuat: {{ $kunjungan->created_at->format('d M Y') }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary status-badge">{{ ucfirst(str_replace('_', ' ', $kunjungan->jenis_perawatan)) }}</span>
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'diproses' => 'info',
                                                    'diterima' => 'success',
                                                    'ditolak' => 'danger',
                                                    'selesai' => 'primary',
                                                    'dibatalkan' => 'secondary'
                                                ];
                                                $color = $statusColors[$kunjungan->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $color }} status-badge">{{ ucfirst($kunjungan->status) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="action-buttons">
                                                <a class="btn btn-info btn-sm" href="{{ route('kunjungan.dokter.show', $kunjungan->id) }}" title="Lihat Detail">
                                                    <i class="fas fa-eye me-1"></i> Detail
                                                </a>
                                                
                                                @if(in_array($kunjungan->status, ['diterima', 'diproses']))
                                                    <a class="btn btn-primary btn-sm" href="{{ route('kunjungan.dokter.edit', $kunjungan->id) }}" title="Periksa">
                                                        <i class="fas fa-stethoscope me-1"></i> Periksa
                                                    </a>
                                                @else
                                                    <button class="btn btn-outline-secondary btn-sm" disabled title="Tidak dapat diperiksa">
                                                        <i class="fas fa-lock me-1"></i> Lock
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $kunjungans->links() }}
                        </div>
                    @else
                        <!-- Empty State - No Visits -->
                        <div class="empty-state">
                            <i class="fas fa-calendar-plus text-muted"></i>
                            <h4 class="text-muted">Belum ada kunjungan</h4>
                            <p class="text-muted">
                                Saat ini tidak ada kunjungan pasien yang perlu ditangani.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Help Section -->
                <div class="help-card">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-question-circle me-1"></i> Panduan Kunjungan
                            </h6>
                            <ul class="mb-0">
                                <li><strong>Diterima:</strong> Kunjungan siap untuk diperiksa</li>
                                <li><strong>Diproses:</strong> Sedang dalam proses pemeriksaan</li>
                                <li><strong>Selesai:</strong> Pemeriksaan telah selesai dilakukan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add smooth scrolling and interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to navigation items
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

            // Add fade-in animation for table rows
            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateY(20px)';
                row.style.transition = 'all 0.3s ease';
                
                setTimeout(() => {
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Add hover effects to stat items
            const statItems = document.querySelectorAll('.stat-item');
            statItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = 'rgba(102, 126, 234, 0.1)';
                });
                item.addEventListener('mouseleave', function() {
                    this.style.backgroundColor = 'transparent';
                });
            });

            // Auto-dismiss alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>