<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kunjungan - Operator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        .detail-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            margin-bottom: 30px;
        }
        .visit-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .visit-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(255, 255, 255, 0.05) 10px,
                rgba(255, 255, 255, 0.05) 20px
            );
            animation: float 20s linear infinite;
        }
        @keyframes float {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
        .visit-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 2rem;
            position: relative;
            z-index: 2;
        }
        .visit-id {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 10px;
            font-weight: 500;
            position: relative;
            z-index: 2;
        }
        .status-badge {
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            font-weight: 500;
            display: inline-block;
            margin: 10px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            position: relative;
            z-index: 2;
        }
        .detail-content {
            padding: 30px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .info-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .info-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(102, 126, 234, 0.05), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }
        .info-item:hover::before {
            transform: translateX(100%);
        }
        .info-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        }
        .info-label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .info-value {
            color: #495057;
            font-size: 1.1rem;
            font-weight: 500;
        }
        .btn-secondary {
            background: #6c757d;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .page-header h2 {
            color: white;
            margin: 0;
            font-weight: 600;
        }
        .medical-record {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            border-left: 4px solid #20c997;
        }
        .action-buttons {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        .btn-warning, .btn-success, .btn-danger {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .btn-warning:hover, .btn-success:hover, .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .card-header {
            border-bottom: none;
            font-weight: 600;
        }
        .table-borderless td {
            border: none;
            padding: 8px 0;
        }
        .badge {
            border-radius: 20px;
            padding: 6px 12px;
            font-weight: 500;
        }
        .rejection-card {
            border: 2px solid #dc3545;
            border-radius: 12px;
            background: #fff5f5;
        }
        .rejection-card .card-header {
            background: #dc3545;
            color: white;
        }
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .modal-header {
            border-bottom: none;
            border-radius: 15px 15px 0 0;
        }
        .modal-footer {
            border-top: none;
            border-radius: 0 0 15px 15px;
        }
        .medical-record-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 15px;
            border-left: 4px solid #28a745;
        }
        .medical-record-header {
            background: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            color: #495057;
        }
        .medical-record-body {
            padding: 20px;
        }
        .no-medical-record {
            text-align: center;
            padding: 40px 20px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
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
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <!-- Menu untuk Operator -->
                    <li class="nav-item"><a class="nav-link" href="{{ route('kunjungan.operator.index') }}">Proses Kunjungan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('dktr.index') }}">Data Dokter</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('ruangan.index') }}">Data Ruangan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pasiens.index') }}">Data Pasien</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">Profile</a></li>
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
            <div class="page-header">
                <h2>Detail Kunjungan - Operator</h2>
                <a class="btn btn-secondary" href="{{ route('kunjungan.operator.index') }}">
                    <svg width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Kembali
                </a>
            </div>

            <!-- Success/Error Alerts -->
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="detail-card">
                        <!-- Visit Header -->
                        <div class="visit-header">
                            <h2>Detail Kunjungan Pasien</h2>
                            <div class="visit-id">No. Rekam Medis: {{ $kunjungan->nomorRekamMedis }}</div>
                            <div class="status-badge 
                                @switch($kunjungan->status)
                                    @case('pending') bg-warning @break
                                    @case('diproses') bg-info @break
                                    @case('diterima') bg-success @break
                                    @case('selesai') bg-primary @break
                                    @case('ditolak') bg-danger @break
                                    @case('dibatalkan') bg-secondary @break
                                @endswitch
                            ">
                                <i class="fas 
                                    @switch($kunjungan->status)
                                        @case('pending') fa-clock @break
                                        @case('diproses') fa-cogs @break
                                        @case('diterima') fa-check-circle @break
                                        @case('selesai') fa-check-double @break
                                        @case('ditolak') fa-times-circle @break
                                        @case('dibatalkan') fa-ban @break
                                    @endswitch
                                me-2"></i>
                                Status: {{ strtoupper($kunjungan->status) }}
                            </div>
                            <p class="mt-2 mb-0" style="opacity: 0.9; position: relative; z-index: 2;">
                                Kunjungan dibuat pada {{ \Carbon\Carbon::parse($kunjungan->tanggal_request)->format('d M Y, H:i') }}
                            </p>
                        </div>

                        <!-- Detail Content -->
                        <div class="detail-content">
                            <!-- Patient & User Information Grid -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-user"></i>
                                            Informasi Pasien
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <table class="table table-borderless">
                                                    <tr>
                                                        <td width="40%"><strong>Nama Lengkap:</strong></td>
                                                        <td>{{ $kunjungan->pasien->namaPasien }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Nomor Pasien:</strong></td>
                                                        <td><span class="badge bg-info">{{ $kunjungan->pasien->nomorPasien }}</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Jenis Kelamin:</strong></td>
                                                        <td>
                                                            <i class="fas {{ $kunjungan->pasien->jenisKelamin == 'Laki-laki' ? 'fa-mars text-primary' : 'fa-venus text-danger' }}"></i> 
                                                            {{ $kunjungan->pasien->jenisKelamin }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Umur:</strong></td>
                                                        <td>{{ \Carbon\Carbon::parse($kunjungan->pasien->tanggalLahir)->age }} tahun</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Tanggal Lahir:</strong></td>
                                                        <td>{{ \Carbon\Carbon::parse($kunjungan->pasien->tanggalLahir)->format('d M Y') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Alamat:</strong></td>
                                                        <td>{{ $kunjungan->pasien->alamatPasien }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Kota:</strong></td>
                                                        <td>{{ $kunjungan->pasien->kotaPasien ?? 'Tidak tersedia' }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-item">
                                        <div class="info-label">
                                            <i class="fas fa-user-circle"></i>
                                            Informasi Pengguna
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <table class="table table-borderless">
                                                    <tr>
                                                        <td width="40%"><strong>Nama:</strong></td>
                                                        <td>{{ $kunjungan->user->name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Email:</strong></td>
                                                        <td>{{ $kunjungan->user->email }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Role:</strong></td>
                                                        <td><span class="badge bg-secondary">{{ ucfirst($kunjungan->user->role) }}</span></td>
                                                    </tr>
                                                    @if($kunjungan->operator)
                                                    <tr>
                                                        <td><strong>Diproses oleh:</strong></td>
                                                        <td>
                                                            <i class="fas fa-user-cog text-success"></i>
                                                            {{ $kunjungan->operator->name }}
                                                        </td>
                                                    </tr>
                                                    @endif
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Visit Details -->
                            <div class="info-item mt-4">
                                <div class="info-label">
                                    <i class="fas fa-clipboard-list"></i>
                                    Detail Kunjungan
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <strong>Keluhan:</strong>
                                            <div class="border p-3 bg-light rounded mt-2">
                                                {{ $kunjungan->keluhan }}
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Jenis Perawatan:</strong>
                                            <div class="mt-2">
                                                <span class="badge {{ $kunjungan->jenis_perawatan == 'rawat_jalan' ? 'bg-success' : 'bg-warning' }} fs-6">
                                                    <i class="fas {{ $kunjungan->jenis_perawatan == 'rawat_jalan' ? 'fa-walking' : 'fa-bed' }}"></i> 
                                                    {{ ucfirst(str_replace('_', ' ', $kunjungan->jenis_perawatan)) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <strong>Tanggal Request:</strong>
                                            <div class="mt-1">
                                                <i class="fas fa-calendar-plus text-info"></i>
                                                {{ \Carbon\Carbon::parse($kunjungan->tanggal_request)->format('d M Y, H:i') }}
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <strong>Tanggal Kunjungan:</strong>
                                            <div class="mt-1">
                                                <i class="fas fa-calendar-check text-success"></i>
                                                {{ $kunjungan->tanggal_kunjungan ? \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d M Y') : 'Belum ditentukan' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Doctor Information -->
                            @if($kunjungan->dokter)
                            <div class="info-item mt-4">
                                <div class="info-label">
                                    <i class="fas fa-user-md"></i>
                                    Informasi Dokter
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="40%"><strong>ID Dokter:</strong></td>
                                                <td><span class="badge bg-success">{{ $kunjungan->dokter->kodeKaryawan }}</span></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nama Dokter:</strong></td>
                                                <td>
                                                    <i class="fas fa-user-md text-primary"></i>
                                                    {{ $kunjungan->dokter->user->name }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Spesialisasi:</strong></td>
                                                <td><span class="badge bg-info fs-6">{{ $kunjungan->dokter->spesialisasi }}</span></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="40%"><strong>Tanggal Lahir:</strong></td>
                                                <td>{{ \Carbon\Carbon::parse($kunjungan->dokter->tanggalLahir)->format('d M Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Lokasi Praktik:</strong></td>
                                                <td>{{ $kunjungan->dokter->alamat ?? 'Tidak tersedia' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jam Praktik:</strong></td>
                                                <td>{{ $kunjungan->dokter->jadwal_praktek ?? 'Tidak tersedia' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="info-item mt-4">
                                <div class="info-label">
                                    <i class="fas fa-user-md"></i>
                                    Informasi Dokter
                                </div>
                                <div class="alert alert-warning mt-2">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Dokter belum ditugaskan untuk kunjungan ini.
                                </div>
                            </div>
                            @endif

                            <!-- Medical Records -->
                            @if($kunjungan->riwayats && $kunjungan->riwayats->count() > 0)
                            <div class="medical-record">
                                <h5 class="mb-3"><i class="fas fa-notes-medical"></i> Riwayat Pemeriksaan</h5>
                                @foreach($kunjungan->riwayats as $riwayat)
                                <div class="medical-record-card">
                                    <div class="medical-record-header">
                                        <i class="fas fa-calendar-check me-2"></i>
                                        Pemeriksaan Tanggal: {{ \Carbon\Carbon::parse($riwayat->created_at)->format('d M Y H:i') }}
                                    </div>
                                    <div class="medical-record-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6><strong>Penyakit Pasien:</strong></h6>
                                                <p>{{ $riwayat->penyakitPasien }}</p>
                                                
                                                <h6><strong>Diagnosa Dokter:</strong></h6>
                                                <p>{{ $riwayat->diagnosa_dokter ?? 'Tidak ada diagnosa' }}</p>
                                                
                                                <h6><strong>Perawatan:</strong></h6>
                                                <p>{{ $riwayat->perawatan ?? 'Tidak ada perawatan khusus' }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <h6><strong>Obat yang Diberikan:</strong></h6>
                                                <p>{{ $riwayat->obat }}</p>
                                                
                                                <h6><strong>Dosis:</strong></h6>
                                                <p>{{ $riwayat->dosis }}</p>
                                                
                                                <h6><strong>Status Pasien:</strong></h6>
                                                <p>
                                                    <span class="badge {{ $riwayat->status == 'sembuh' ? 'bg-success' : 'bg-warning' }}">
                                                        <i class="fas {{ $riwayat->status == 'sembuh' ? 'fa-check-circle' : 'fa-exclamation-triangle' }}"></i>
                                                        {{ $riwayat->status == 'sembuh' ? 'Sembuh' : 'Dalam Perawatan' }}
                                                    </span>
                                                </p>
                                                
                                                @if($riwayat->ruangan)
                                                <h6><strong>Ruangan:</strong></h6>
                                                <p><span class="badge bg-secondary">{{ $riwayat->ruangan->namaRuangan }}</span></p>
                                                @endif
                                            </div>
                                        </div>
                                        <hr>
                                        <small class="text-muted">
                                            <i class="fas fa-clock"></i>
                                            Dibuat pada: {{ \Carbon\Carbon::parse($riwayat->created_at)->format('d M Y, H:i') }}
                                        </small>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="no-medical-record">
                                <i class="fas fa-notes-medical fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum Ada Riwayat Pemeriksaan</h5>
                                <p class="text-muted">Pasien ini belum dilakukan pemeriksaan.</p>
                            </div>
                            @endif

                            <!-- Action Buttons -->
                            <div class="action-buttons">
                                <h6 class="mb-3">Aksi yang Tersedia:</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @if($kunjungan->status == 'pending')
                                        <a class="btn btn-warning" href="{{ route('kunjungan.operator.edit', $kunjungan) }}">
                                            <i class="fas fa-edit"></i> Kelola Kunjungan
                                        </a>
                                    @endif
                                    
                                    @if(in_array($kunjungan->status, ['pending', 'diproses']))
                                        <form action="{{ route('kunjungan.operator.approve', $kunjungan) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui kunjungan ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-check"></i> Setujui Kunjungan
                                            </button>
                                        </form>
                                        
                                        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                            <i class="fas fa-times"></i> Tolak Kunjungan
                                        </button>
                                    @endif
                                    
                                    <a class="btn btn-secondary" href="{{ route('kunjungan.operator.index') }}">
                                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="rejectModalLabel">
                        <i class="fas fa-times-circle"></i> Tolak Kunjungan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('kunjungan.operator.reject', $kunjungan) }}">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <strong>Perhatian:</strong> Tindakan ini akan menolak kunjungan dan tidak dapat dibatalkan.
                        </div>
                        
                        <div class="mb-3">
                            <strong>Pasien:</strong> {{ $kunjungan->pasien->namaPasien }}<br>
                            <strong>Tanggal Kunjungan:</strong> {{ $kunjungan->tanggal_kunjungan ? \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d M Y') : 'Belum ditentukan' }}<br>
                            <strong>Keluhan:</strong> {{ Str::limit($kunjungan->keluhan, 100) }}
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><strong>Alasan Penolakan:</strong></label>
                            <textarea class="form-control" name="alasan_penolakan" rows="4" required 
                                      placeholder="Masukkan alasan penolakan kunjungan ini..."></textarea>
                            <div class="form-text">Alasan ini akan dikirimkan kepada pasien.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menolak kunjungan ini?')">
                            <i class="fas fa-times-circle"></i> Tolak Kunjungan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add interactive effects
        document.addEventListener('DOMContentLoaded', function() {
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

            // Animate info items on scroll
            const infoItems = document.querySelectorAll('.info-item');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, index * 100);
                    }
                });
            }, { threshold: 0.1 });

            // Set initial state and observe
            infoItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(30px)';
                item.style.transition = 'all 0.6s ease';
                observer.observe(item);
            });

            // Auto refresh for pending/diproses status
            let lastActivity = Date.now();
            
            document.addEventListener('mousemove', () => lastActivity = Date.now());
            document.addEventListener('keypress', () => lastActivity = Date.now());
            
            setInterval(() => {
                if (Date.now() - lastActivity > 60000) {
                    // Auto refresh after 60 seconds of inactivity for pending/processing status
                    if (['pending', 'diproses'].includes('{{ $kunjungan->status }}')) {
                        console.log('Auto refresh would occur here');
                        // location.reload();
                    }
                }
            }, 60000);

            // Add CSS for animations
            const style = document.createElement('style');
            style.textContent = `
                @keyframes pulse {
                    0% { transform: scale(1); }
                    50% { transform: scale(1.05); }
                    100% { transform: scale(1); }
                }
                
                .info-item {
                    transition: all 0.6s ease;
                }
                
                .visit-header {
                    animation: fadeInDown 1s ease-out;
                }
                
                @keyframes fadeInDown {
                    0% {
                        opacity: 0;
                        transform: translateY(-30px);
                    }
                    100% {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
                
                .btn:hover {
                    transform: translateY(-2px);
                }
                
                .card:hover {
                    transform: translateY(-2px);
                    transition: all 0.3s ease;
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>