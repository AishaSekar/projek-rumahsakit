<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kunjungan - Operator</title>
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
        .filter-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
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
        .table-warning {
            background-color: rgba(255, 193, 7, 0.2) !important;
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
        @keyframes pulse {
            0% { background-color: rgba(255, 193, 7, 0.1); }
            50% { background-color: rgba(255, 193, 7, 0.3); }
            100% { background-color: rgba(255, 193, 7, 0.1); }
        }
        @media (max-width: 1200px) {
            .table-responsive {
                overflow-x: auto;
            }
            .btn-sm {
                font-size: 0.8rem;
                padding: 0.3rem 0.5rem;
            }
            .btn-sm i {
                margin-right: 0.2rem !important;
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
                        <li class="nav-item"><a class="nav-link active" href="{{ route('kunjungan.operator.index') }}">Proses Kunjungan</a></li>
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
                                <i class="fas fa-clipboard-list me-2"></i>
                                KELOLA KUNJUNGAN - OPERATOR
                            </h2>
                            <small class="text-white-50">Kelola dan proses kunjungan pasien</small>
                        </div>
                        <div class="mt-3 mt-md-0">
                            <a class="btn btn-custom" href="{{ route('home') }}">
                                <i class="fas fa-home me-1"></i> Dashboard
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle me-2"></i> {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Filter Section -->
                <div class="filter-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i class="fas fa-filter me-2"></i> Filter Kunjungan
                        </h5>
                        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#filterSection">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="collapse" id="filterSection">
                        <form method="GET" action="{{ route('kunjungan.operator.index') }}">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="tanggal_dari" class="form-label">Tanggal Dari</label>
                                    <input type="date" name="tanggal_dari" id="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="tanggal_sampai" class="form-label">Tanggal Sampai</label>
                                    <input type="date" name="tanggal_sampai" id="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-custom">
                                            <i class="fas fa-search me-1"></i> Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Statistics Card -->
                <div class="stats-card">
                    <div class="row text-center">
                        <div class="col-md-2 col-6 mb-3">
                            <div class="stat-item">
                                <i class="fas fa-clock text-warning"></i>
                                <h6>Pending</h6>
                                <h4 class="text-warning mb-0">{{ $kunjungans->where('status', 'pending')->count() }}</h4>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="stat-item">
                                <i class="fas fa-sync text-info"></i>
                                <h6>Diproses</h6>
                                <h4 class="text-info mb-0">{{ $kunjungans->where('status', 'diproses')->count() }}</h4>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="stat-item">
                                <i class="fas fa-check-double text-primary"></i>
                                <h6>Diterima</h6>
                                <h4 class="text-primary mb-0">{{ $kunjungans->where('status', 'diterima')->count() }}</h4>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="stat-item">
                                <i class="fas fa-check-circle text-success"></i>
                                <h6>Selesai</h6>
                                <h4 class="text-success mb-0">{{ $kunjungans->where('status', 'selesai')->count() }}</h4>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="stat-item">
                                <i class="fas fa-times-circle text-danger"></i>
                                <h6>Ditolak</h6>
                                <h4 class="text-danger mb-0">{{ $kunjungans->where('status', 'ditolak')->count() }}</h4>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="stat-item">
                                <i class="fas fa-ban text-secondary"></i>
                                <h6>Dibatalkan</h6>
                                <h4 class="text-secondary mb-0">{{ $kunjungans->where('status', 'dibatalkan')->count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kunjungan Table -->
                <div class="table-container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i> Daftar Kunjungan
                            <small class="text-muted">({{ method_exists($kunjungans, 'total') ? $kunjungans->total() : $kunjungans->count() }} kunjungan)</small>
                        </h5>
                        <div class="btn-group">
                            <button class="btn btn-outline-primary dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-tools"></i> Tools
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" onclick="location.reload()"><i class="fas fa-sync"></i> Refresh Data</a></li>
                                <li><a class="dropdown-item" href="{{ route('kunjungan.operator.index') }}?status=pending"><i class="fas fa-clock"></i> Lihat Pending</a></li>
                                <li><a class="dropdown-item" href="{{ route('kunjungan.operator.index') }}?status=diproses"><i class="fas fa-sync"></i> Lihat Diproses</a></li>
                            </ul>
                        </div>
                    </div>

                    @if($kunjungans->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th width="60px" class="text-center">No</th>
                                        <th>No. RM</th>
                                        <th>Pasien</th>
                                        <th>User</th>
                                        <th>Keluhan</th>
                                        <th>Tanggal Kunjungan</th>
                                        <th>Dokter</th>
                                        <th>Status</th>
                                        <th width="280px" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kunjungans as $kunjungan)
                                    <tr class="{{ $kunjungan->status === 'pending' ? 'table-warning' : '' }}">
                                        <td class="text-center">
                                            {{ method_exists($kunjungans, 'firstItem') ? (($kunjungans->currentPage() - 1) * $kunjungans->perPage() + $loop->iteration) : $loop->iteration }}
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $kunjungan->nomorRekamMedis }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $kunjungan->pasien->namaPasien ?? 'N/A' }}</strong>
                                            <br><small class="text-muted">
                                                {{ $kunjungan->pasien->jenisKelamin ?? 'N/A' }}, {{ $kunjungan->pasien->usiaPasien ?? 'N/A' }} tahun
                                            </small>
                                        </td>
                                        <td>
                                            <strong>{{ $kunjungan->user->name ?? 'N/A' }}</strong>
                                            <br><small class="text-muted">{{ $kunjungan->user->email ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <div style="max-width: 250px;">
                                                {{ Str::limit($kunjungan->keluhan, 80) }}
                                                @if(strlen($kunjungan->keluhan) > 80)
                                                    <button class="btn btn-link btn-sm p-0" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#keluhanModal{{ $kunjungan->id }}">
                                                        <small>...selengkapnya</small>
                                                    </button>
                                                @endif
                                            </div>
                                            @if($kunjungan->jenis_perawatan)
                                                <small class="badge bg-{{ $kunjungan->jenis_perawatan == 'rawat_jalan' ? 'success' : 'warning' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $kunjungan->jenis_perawatan)) }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            <i class="fas fa-calendar text-muted me-1"></i>
                                            {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d M Y') }}
                                            <br><small class="text-muted">Request: {{ \Carbon\Carbon::parse($kunjungan->tanggal_request)->format('d M Y') }}</small>
                                        </td>
                                        <td>
                                            @if($kunjungan->dokter)
                                                <strong>{{ $kunjungan->dokter->namaDokter ?? 'N/A' }}</strong>
                                                <br><small class="badge bg-info">{{ $kunjungan->dokter->spesialisasi ?? 'N/A' }}</small>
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
                                                    'diterima' => 'primary',
                                                    'ditolak' => 'danger',
                                                    'selesai' => 'success',
                                                    'dibatalkan' => 'secondary'
                                                ];
                                                $color = $statusColors[$kunjungan->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $color }}">{{ ucfirst($kunjungan->status) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="action-buttons">
                                                <!-- Detail Button -->
                                                <a class="btn btn-info btn-sm" 
                                                   href="{{ route('kunjungan.operator.show', $kunjungan->id) }}" 
                                                   title="Lihat Detail">
                                                    <i class="fas fa-eye me-1"></i> Detail
                                                </a>
                                                
                                                <!-- Edit Button (for pending/diproses) -->
                                                @if(in_array($kunjungan->status, ['pending', 'diproses']))
                                                    <a class="btn btn-warning btn-sm" 
                                                       href="{{ route('kunjungan.operator.edit', $kunjungan->id) }}" 
                                                       title="Kelola">
                                                        <i class="fas fa-edit me-1"></i> Kelola
                                                    </a>
                                                @endif

                                                <!-- Approve Button (for diproses with doctor assigned) -->
                                                @if($kunjungan->status === 'diproses' && $kunjungan->dokter_id)
                                                    <form method="POST" action="{{ route('kunjungan.operator.approve', $kunjungan->id) }}" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-success btn-sm" 
                                                                onclick="return confirm('Setujui kunjungan ini?')" title="Setujui">
                                                            <i class="fas fa-check me-1"></i> Setujui
                                                        </button>
                                                    </form>
                                                @endif

                                                <!-- Reject Button (for pending/diproses) -->
                                                @if(in_array($kunjungan->status, ['pending', 'diproses']))
                                                    <form method="POST" action="{{ route('kunjungan.operator.reject', $kunjungan->id) }}" class="d-inline reject-form">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" 
                                                                class="btn btn-danger btn-sm" 
                                                                data-pasien="{{ $kunjungan->pasien->namaPasien ?? 'N/A' }}"
                                                                data-keluhan="{{ Str::limit($kunjungan->keluhan, 100) }}"
                                                                data-tanggal="{{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d M Y') }}"
                                                                title="Tolak">
                                                            <i class="fas fa-times me-1"></i> Tolak
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Keluhan Modal -->
                                    @if(strlen($kunjungan->keluhan) > 80)
                                    <div class="modal fade" id="keluhanModal{{ $kunjungan->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Keluhan Pasien</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <strong>Pasien:</strong> {{ $kunjungan->pasien->namaPasien }}
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong>Jenis Perawatan:</strong> 
                                                        <span class="badge bg-{{ $kunjungan->jenis_perawatan == 'rawat_jalan' ? 'success' : 'warning' }}">
                                                            {{ ucfirst(str_replace('_', ' ', $kunjungan->jenis_perawatan)) }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <strong>Keluhan:</strong>
                                                        <p class="mt-2">{{ $kunjungan->keluhan }}</p>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    @if(in_array($kunjungan->status, ['pending', 'diproses']))
                                                        <a href="{{ route('kunjungan.operator.edit', $kunjungan->id) }}" class="btn btn-primary">
                                                            <i class="fas fa-edit"></i> Kelola Kunjungan
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        @if(method_exists($kunjungans, 'links'))
                            <div class="d-flex justify-content-center mt-4">
                                {{ $kunjungans->links() }}
                            </div>
                        @endif
                    @else
                        <!-- Empty State -->
                        <div class="empty-state">
                            <i class="fas fa-clipboard-list text-muted"></i>
                            <h4 class="text-muted">Belum ada kunjungan</h4>
                            <p class="text-muted">
                                Belum ada kunjungan yang perlu dikelola saat ini.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Help Section -->
                <div class="help-card">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-question-circle me-1"></i> Panduan Operator
                            </h6>
                            <ul class="mb-0">
                                <li><strong>Pending:</strong> Kunjungan baru yang perlu ditugaskan dokter berdasarkan keluhan</li>
                                <li><strong>Diproses:</strong> Dokter sudah ditugaskan, menunggu persetujuan final</li>
                                <li><strong>Diterima:</strong> Kunjungan disetujui, siap untuk pemeriksaan</li>
                                <li><strong>Selesai:</strong> Pemeriksaan telah selesai dilakukan</li>
                            </ul>
                        </div>
                        <div class="col-md-4 text-end mt-3 mt-md-0">
                            <a href="{{ route('kunjungan.operator.index') }}?status=pending" class="btn btn-custom me-2">
                                <i class="fas fa-clock me-1"></i> Pending
                            </a>
                            <a href="{{ route('kunjungan.operator.index') }}?status=diproses" class="btn btn-custom">
                                <i class="fas fa-sync me-1"></i> Diproses
                            </a>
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
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })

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

            // Handle reject form submission with confirm dialog
            const rejectForms = document.querySelectorAll('.reject-form');
            
            rejectForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const button = form.querySelector('button[type="submit"]');
                    const pasienNama = button.getAttribute('data-pasien');
                    const keluhan = button.getAttribute('data-keluhan');
                    const tanggal = button.getAttribute('data-tanggal');
                    
                    // Create confirmation dialog with patient details
                    const confirmMessage = `Apakah Anda yakin ingin menolak kunjungan ini?\n\n` +
                                        `Pasien: ${pasienNama}\n` +
                                        `Tanggal: ${tanggal}\n` +
                                        `Keluhan: ${keluhan}\n\n` +
                                        `Tindakan ini tidak dapat dibatalkan.`;
                    
                    if (confirm(confirmMessage)) {
                        // If confirmed, prompt for rejection reason
                        const alasanPenolakan = prompt('Masukkan alasan penolakan:', '');
                        
                        if (alasanPenolakan && alasanPenolakan.trim() !== '') {
                            // Add hidden input for rejection reason
                            const hiddenInput = document.createElement('input');
                            hiddenInput.type = 'hidden';
                            hiddenInput.name = 'alasan_penolakan';
                            hiddenInput.value = alasanPenolakan.trim();
                            form.appendChild(hiddenInput);
                            
                            // Submit the form
                            form.submit();
                        } else {
                            alert('Alasan penolakan harus diisi!');
                        }
                    }
                });
            });

            // Auto refresh for pending status
            @if(isset($kunjungans) && $kunjungans->where('status', 'pending')->count() > 0)
                setTimeout(function() {
                    // Only refresh if user hasn't interacted for 30 seconds
                    let lastActivity = Date.now();
                    document.addEventListener('mousemove', () => lastActivity = Date.now());
                    document.addEventListener('keypress', () => lastActivity = Date.now());
                    
                    setInterval(() => {
                        if (Date.now() - lastActivity > 30000) {
                            location.reload();
                        }
                    }, 30000);
                }, 1000);
            @endif

            // Highlight urgent items with pulse animation
            const pendingRows = document.querySelectorAll('tr.table-warning');
            if (pendingRows.length > 0) {
                pendingRows.forEach(row => {
                    row.style.animation = 'pulse 2s infinite';
                });
            }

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