@extends('layouts.master')

@section('content')
    <div class="container-fluid py-4 min-vh-100" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">

        <div class="glass-nav mb-4 d-flex justify-content-between align-items-center p-3">
            <div class="d-flex align-items-center">
                <div class="icon-circle-head bg-primary me-3 shadow-primary-sm">
                    <i class="bi bi-folder-symlink text-white"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-dark">Arsip Digital</h5>
                    <p class="text-xs text-muted mb-0">Manajemen dokumen persuratan</p>
                </div>
            </div>
            <div class="search-box-glass d-none d-md-flex shadow-sm">
                <i class="bi bi-search me-2 text-muted"></i>
                <input type="text" placeholder="Cari nomor surat atau instansi...">
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="glass-stat-card border-start-primary">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="text-muted text-xs fw-bold text-uppercase">Total Seluruh Arsip</span>
                                    <h3 class="fw-bold mt-1 mb-0">{{ $totalSurat }}</h3>
                                    <small class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Terdata di
                                        Sistem</small>
                                </div>
                                <div class="chart-mini">
                                    <i class="bi bi-files text-primary opacity-25 fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="glass-stat-card border-start-warning">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="text-muted text-xs fw-bold text-uppercase">Total Instansi Terdaftar</span>
                                    <h3 class="fw-bold mt-1 mb-0">{{ $totalInstansi }}</h3>
                                    <small class="text-muted fw-bold">Unit Masuk</small>
                                </div>
                                <div class="chart-mini">
                                    <i class="bi bi-building text-warning opacity-25 fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass-panel p-0 overflow-hidden shadow-lg">
                    <div class="p-4 d-flex justify-content-between align-items-center bg-white-glass">
                        <div>
                            <h6 class="fw-bold text-dark mb-0">File Explorer: Arsip Terbaru</h6>
                            <p class="text-xs text-muted mb-0">Menampilkan daftar surat yang baru saja diarsipkan</p>
                        </div>
                        <div class="btn-group-sm">
                            <a href="/surat/create" class="btn btn-primary rounded-pill px-4 shadow-primary-sm fw-bold">
                                <i class="bi bi-plus-lg me-1"></i> Upload Baru
                            </a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light-soft text-muted">
                                <tr>
                                    <th class="ps-4 py-3 border-0 text-xxs fw-bolder">FILE NAME</th>
                                    <th class="py-3 border-0 text-xxs fw-bolder">SENDER / INSTANSI</th>
                                    <th class="py-3 border-0 text-xxs fw-bolder">DATE ADDED</th>
                                    <th class="py-3 border-0 text-xxs fw-bolder text-center">STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($suratTerbaru as $s)
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div
                                                    class="file-thumb bg-white shadow-sm border rounded-3 me-3 d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-file-earmark-pdf-fill text-danger fs-4"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark mb-0 text-sm">{{ $s->nomor_surat }}</div>
                                                    <span class="text-xxs text-muted">Document ID: #{{ $s->id }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="fw-semibold text-secondary text-sm">{{ $s->instansi->nama_instansi ?? '-' }}</span>
                                        </td>
                                        <td>
                                            <span
                                                class="text-xs text-muted">{{ \Carbon\Carbon::parse($s->tanggal_surat)->format('d M Y') }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-soft-success text-success px-3 border-radius-sm">
                                                <i class="bi bi-shield-check me-1"></i> Verified
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #4a5568;
        }

        .glass-nav,
        .glass-panel,
        .glass-stat-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 24px;
        }

        .glass-stat-card {
            padding: 30px;
            border-left: 6px solid transparent;
            transition: transform 0.3s ease;
        }

        .glass-stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.9);
        }

        .border-start-primary {
            border-left-color: #4e73df;
        }

        .border-start-warning {
            border-left-color: #f6c23e;
        }

        /* File & Table Elements */
        .file-thumb {
            width: 45px;
            height: 45px;
        }

        .bg-light-soft {
            background-color: rgba(248, 249, 252, 0.5);
        }

        .bg-soft-success {
            background: #e3f9eb;
            color: #1cc88a;
        }

        .bg-white-glass {
            background: rgba(255, 255, 255, 0.4);
        }

        .search-box-glass {
            background: rgba(255, 255, 255, 0.6);
            padding: 10px 20px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.6);
            width: 320px;
        }

        .search-box-glass input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-size: 0.85rem;
        }

        .icon-circle-head {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .btn-icon-glass {
            background: white;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            color: #4e73df;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
        }

        .btn-icon-glass:hover {
            background: #f8f9fa;
            transform: scale(1.1);
        }

        .shadow-primary-sm {
            box-shadow: 0 4px 14px 0 rgba(78, 115, 223, 0.39);
        }

        .text-xs {
            font-size: 0.75rem;
        }

        .text-xxs {
            font-size: 0.65rem;
            letter-spacing: 0.05em;
        }

        .border-radius-sm {
            border-radius: 8px;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.03);
        }
    </style>
@endsection