<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Kunjungan - Medical Dashboard</title>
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
        .btn-success-custom {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
            color: white;
        }
        .btn-success-custom:disabled,
        .btn-success-custom.disabled {
            background: #6c757d;
            transform: none;
            box-shadow: none;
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
        .filter-container {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }
        .form-select-sm {
            width: auto;
            min-width: 150px;
            border-radius: 8px;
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
        .btn-danger-custom {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 4px 12px;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }
        .btn-danger-custom:hover {
            background: linear-gradient(135deg, #c82333 0%, #a71e2a 100%);
            color: white;
            transform: translateY(-1px);
        }
        @media (max-width: 768px) {
            .filter-container {
                flex-direction: column;
                align-items: stretch;
            }
            .form-select-sm {
                width: 100%;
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
                        <li class="nav-item"><a class="nav-link active" href="{{ route('kunjungan.user.index') }}">Buat Kunjungan</a></li>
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
            <div class="dashboard-card">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h2>
                                <i class="fas fa-calendar-plus me-2"></i>
                                RIWAYAT KUNJUNGAN SAYA
                            </h2>
                            <small class="text-white-50">Kelola kunjungan dan pemeriksaan Anda</small>
                        </div>
                        <div class="mt-3 mt-md-0">
                            @php
                                $hasActiveVisit = auth()->user()->pasien && 
                                    $kunjungans->whereIn('status', ['pending', 'diproses', 'diterima'])->count() > 0;
                                $activeVisit = $hasActiveVisit ? 
                                    $kunjungans->whereIn('status', ['pending', 'diproses', 'diterima'])->first() : null;
                            @endphp

                            @if($hasActiveVisit)
                                <button class="btn btn-success-custom disabled me-2" disabled title="Anda masih memiliki kunjungan aktif dengan status {{ ucfirst($activeVisit->status) }}">
                                    <i class="fas fa-plus me-1"></i> Kunjungan Baru
                                </button>
                            @else
                                <a class="btn btn-success-custom me-2" href="{{ route('kunjungan.user.create') }}">
                                    <i class="fas fa-plus me-1"></i> Kunjungan Baru
                                </a>
                            @endif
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

                @if ($message = Session::get('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if ($message = Session::get('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> {!! $message !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Active Visit Warning -->
                @if($hasActiveVisit)
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <h6><i class="fas fa-info-circle me-1"></i> Kunjungan Aktif</h6>
                    <p class="mb-0">
                        Anda memiliki kunjungan dengan status <strong>{{ ucfirst($activeVisit->status) }}</strong> 
                        ({{ $activeVisit->created_at->format('d M Y') }}). 
                        Silakan selesaikan kunjungan tersebut sebelum membuat kunjungan baru.
                    </p>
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
                                <i class="fas fa-clock text-warning"></i>
                                <h6>Status Pending</h6>
                                <h4 class="text-warning mb-0">{{ $kunjungans->where('status', 'pending')->count() }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <div class="stat-item">
                                <i class="fas fa-check-double text-info"></i>
                                <h6>Diterima</h6>
                                <h4 class="text-info mb-0">{{ $kunjungans->where('status', 'diterima')->count() }}</h4>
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
                            <i class="fas fa-list me-2"></i> Daftar Kunjungan
                            <small class="text-muted">({{ $kunjungans->total() }} kunjungan)</small>
                        </h5>
                    </div>

                    <!-- Filter Form -->
                    <div class="filter-container">
                        <form method="GET" action="{{ route('kunjungan.user.index') }}" class="d-flex gap-2 flex-wrap">
                            <!-- Status Filter -->
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            
                            <!-- Date Filter -->
                            <select name="date_filter" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Semua Tanggal</option>
                                <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                                <option value="week" {{ request('date_filter') == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                                <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                            </select>
                            
                            <!-- Reset Filter -->
                            @if(request('status') || request('date_filter'))
                                <a href="{{ route('kunjungan.user.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i> Reset
                                </a>
                            @endif
                        </form>
                    </div>

                    @if(!auth()->user()->pasien)
                        <!-- Empty State - No Patient Data -->
                        <div class="empty-state">
                            <i class="fas fa-user-plus text-warning"></i>
                            <h4 class="text-muted">Data Pasien Belum Lengkap</h4>
                            <p class="text-muted">
                                Anda harus melengkapi Data Pasien terlebih dahulu sebelum dapat membuat kunjungan.
                            </p>
                            <a href="{{ route('profile.edit') }}" class="btn btn-warning">
                                <i class="fas fa-user-edit me-1"></i> Lengkapi Data Pasien
                            </a>
                        </div>
                    @elseif($kunjungans->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th width="60px" class="text-center">No</th>
                                        <th>Pasien</th>
                                        <th>Keluhan</th>
                                        <th>Tanggal Kunjungan</th>
                                        <th>Dokter</th>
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
                                            @if($kunjungan->spesialisasi)
                                                <small class="badge bg-info">{{ $kunjungan->spesialisasi }}</small>
                                            @endif
                                            @if($kunjungan->jenis_perawatan)
                                                <small class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $kunjungan->jenis_perawatan)) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <i class="fas fa-calendar text-muted me-1"></i>
                                            {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d M Y') }}
                                            <br><small class="text-muted">Dibuat: {{ $kunjungan->created_at->format('d M Y') }}</small>
                                        </td>
                                        <td>
                                            @if($kunjungan->dokter)
                                                <strong>{{ $kunjungan->dokter->namaDokter }}</strong>
                                                <br><small class="badge bg-info">{{ $kunjungan->dokter->spesialisasi }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                                <br><small class="badge bg-secondary">Belum ditentukan</small>
                                            @endif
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
                                                <a class="btn btn-info btn-sm" href="{{ route('kunjungan.user.show', $kunjungan->id) }}" title="Lihat Detail">
                                                    <i class="fas fa-eye me-1"></i> Detail
                                                </a>
                                                
                                                @if($kunjungan->status === 'pending' || $kunjungan->status === 'diproses')
                                                    <form method="POST" action="{{ route('kunjungan.user.cancel', $kunjungan->id) }}" style="display:inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-danger-custom btn-sm" onclick="return confirm('Batalkan kunjungan ini?')" title="Batalkan">
                                                            <i class="fas fa-times me-1"></i> Batal
                                                        </button>
                                                    </form>
                                                @else
                                                    <button class="btn btn-outline-secondary btn-sm" disabled title="Tidak dapat diedit">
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
                                Mulai dengan membuat kunjungan pertama Anda untuk konsultasi dengan dokter.
                            </p>
                            @if(!$hasActiveVisit)
                                <a href="{{ route('kunjungan.user.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i> Buat Kunjungan Pertama
                                </a>
                            @endif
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
                                <li><strong>Pending:</strong> Kunjungan menunggu konfirmasi operator</li>
                                <li><strong>Diproses:</strong> Dokter sudah ditugaskan, menunggu persetujuan</li>
                                <li><strong>Diterima:</strong> Kunjungan disetujui, siap untuk pemeriksaan</li>
                                <li><strong>Selesai:</strong> Pemeriksaan telah selesai dilakukan</li>
                                <li><strong>Catatan:</strong> Anda hanya bisa membuat kunjungan baru jika tidak ada kunjungan dengan status pending, diproses, atau diterima</li>
                            </ul>
                        </div>
                        <div class="col-md-4 text-end mt-3 mt-md-0">
                            @if(!$hasActiveVisit)
                                <a href="{{ route('kunjungan.user.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i> Kunjungan Baru
                                </a>
                            @else
                                <button class="btn btn-primary" disabled title="Selesaikan kunjungan aktif terlebih dahulu">
                                    <i class="fas fa-plus me-1"></i> Kunjungan Baru
                                </button>
                            @endif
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