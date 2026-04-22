@extends('layouts.master')

@section('content')
    <div class="container-fluid py-4 min-vh-100" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">

        <div class="glass-nav mb-4 d-flex justify-content-between align-items-center p-4 shadow-sm">
            <div>
                <h4 class="fw-800 text-dark mb-1">Manajemen Arsip Surat</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0"
                        style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                        <li class="breadcrumb-item"><a href="/dashboard"
                                class="text-primary text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page text-muted">Daftar Surat</li>
                    </ol>
                </nav>
            </div>
            <a href="/surat/create" class="btn btn-primary rounded-pill px-4 py-2 shadow-primary-sm fw-bold">
                <i class="bi bi-plus-lg me-2"></i>Tambah Arsip
            </a>
        </div>

        <div class="glass-panel p-0 overflow-hidden shadow-lg border-0">
            <div class="p-4 bg-white-glass border-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-journal-text me-2"></i>Database Dokumen Terpusat
                        </h6>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <form action="/surat" method="GET">
                            <div class="search-box-glass shadow-sm w-100 d-flex align-items-center">
                                <i class="bi bi-search me-2 text-muted"></i>
                                <input type="text" name="cari" placeholder="Cari nomor surat, perihal, atau instansi..."
                                    value="{{ request('cari') }}" class="flex-grow-1">
                                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 ms-2">Cari</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light-soft text-muted">
                        <tr>
                            <th class="ps-4 py-3 border-0 text-xxs fw-bolder">NO</th>
                            <th class="py-3 border-0 text-xxs fw-bolder">INFORMASI SURAT</th>
                            <th class="py-3 border-0 text-xxs fw-bolder">INSTANSI / PENGIRIM</th>
                            <th class="py-3 border-0 text-xxs fw-bolder text-center">TANGGAL</th>
                            <th class="py-3 border-0 text-xxs fw-bolder text-center">FILE</th>
                            <th class="pe-4 py-3 border-0 text-xxs fw-bolder text-end">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($all_surat as $s)
                            <tr>
                                <td class="ps-4 py-3">
                                    <span
                                        class="text-xs fw-bold text-muted">{{ $loop->iteration + ($all_surat->currentPage() - 1) * $all_surat->perPage() }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="file-thumb bg-white shadow-sm border rounded-3 me-3 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-file-earmark-text-fill text-primary fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark text-sm mb-0">{{ $s->nomor_surat }}</div>
                                            <div class="text-muted text-xxs text-truncate" style="max-width: 200px;">
                                                {{ $s->perihal }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-soft-secondary text-secondary border-radius-sm me-2">
                                            <i class="bi bi-building"></i>
                                        </span>
                                        <span
                                            class="fw-semibold text-secondary text-sm">{{ $s->instansi->nama_instansi ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span
                                        class="text-xs fw-bold text-muted">{{ \Carbon\Carbon::parse($s->tanggal_surat)->format('d/m/Y') }}</span>
                                </td>
                                <td class="text-center">
                                    @if($s->file_surat)
                                        <a href="{{ asset('uploads/' . $s->file_surat) }}"
                                            class="btn btn-icon-glass text-danger shadow-sm" target="_blank">
                                            <i class="bi bi-file-earmark-pdf-fill fs-5"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="/surat/{{ $s->id }}/edit" class="btn btn-icon-glass text-warning shadow-sm"
                                            title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="/surat/{{ $s->id }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-icon-glass text-danger shadow-sm"
                                                onclick="return confirm('Hapus data ini?')" title="Hapus">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="opacity-50">
                                        <i class="bi bi-folder2-open fs-1 text-muted d-block mb-3"></i>
                                        <h6 class="fw-bold">Tidak ada data ditemukan</h6>
                                        <p class="text-xs">Coba gunakan kata kunci pencarian lain</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 bg-white-glass border-top d-flex justify-content-center">
                {{ $all_surat->appends(request()->input())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #4a5568;
        }

        .fw-800 {
            font-weight: 800;
        }

        .text-xxs {
            font-size: 0.65rem;
            letter-spacing: 0.05em;
        }

        .text-xs {
            font-size: 0.75rem;
        }

        .text-sm {
            font-size: 0.85rem;
        }

     
        .glass-nav,
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 24px;
        }

        .bg-white-glass {
            background: rgba(255, 255, 255, 0.4);
        }

        .bg-light-soft {
            background-color: rgba(248, 249, 252, 0.5);
        }

        .bg-soft-secondary {
            background: #f0f2f5;
            color: #6c757d;
            padding: 6px;
        }

        .file-thumb {
            width: 40px;
            height: 40px;
        }

        .search-box-glass {
            background: rgba(255, 255, 255, 0.8);
            padding: 8px 15px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .search-box-glass input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 0.85rem;
        }

        
        .btn-icon-glass {
            background: white;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
        }

        .btn-icon-glass:hover {
            transform: translateY(-2px);
            background: #f8f9fa;
        }

        .shadow-primary-sm {
            box-shadow: 0 4px 14px 0 rgba(78, 115, 223, 0.3);
        }

        .border-radius-sm {
            border-radius: 8px;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.03);
        }

       
        .pagination {
            margin-bottom: 0;
            gap: 5px;
        }

        .page-link {
            border-radius: 8px !important;
            border: none;
            color: #4e73df;
            font-weight: 700;
            font-size: 0.8rem;
            padding: 8px 16px;
        }

        .page-item.active .page-link {
            background: #4e73df;
            box-shadow: 0 4px 10px rgba(78, 115, 223, 0.3);
        }
    </style>
@endsection