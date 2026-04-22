@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800 fw-bold">Arsip Surat Keluar</h1>
                <p class="text-muted small mb-0">Manajemen dokumen yang dikirim ke instansi luar.</p>
            </div>
            <a href="/surat/create" class="btn btn-primary shadow-sm rounded-pill px-4">
                <i class="bi bi-send-plus me-2"></i> Buat Surat Keluar
            </a>
        </div>

        @if(session('sukses'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert"
                style="border-radius: 12px;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div>{{ session('sukses') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0 overflow-hidden" style="border-radius: 15px;">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-send-check-fill me-2"></i> Riwayat Surat Terkirim
                    </h6>
                    <div class="badge bg-light text-primary border rounded-pill px-3">
                        Total: {{ $all_surat->total() }}
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4 py-3 border-0">Nomor Surat</th>
                                <th class="border-0">Tujuan Instansi</th>
                                <th class="border-0">Perihal</th>
                                <th class="border-0 text-center">Tanggal Keluar</th>
                                <th class="pe-4 border-0 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($all_surat as $s)
                                <tr>
                                    <td class="ps-4 py-3 fw-bold text-dark">{{ $s->nomor_surat }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-2"
                                                style="width: 28px; height: 28px;">
                                                <i class="bi bi-building small"></i>
                                            </div>
                                            <span
                                                class="text-secondary fw-semibold">{{ $s->instansi->nama_instansi ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">{{ Str::limit($s->perihal, 40) }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-muted border fw-normal px-2">
                                            {{ date('d M Y', strtotime($s->tanggal_surat)) }}
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white border">
                                            <a href="/surat/{{ $s->id }}/edit" class="btn btn-sm btn-white px-3 py-2 border-end"
                                                title="Edit">
                                                <i class="bi bi-pencil-square text-warning"></i>
                                            </a>
                                            <form action="/surat/{{ $s->id }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus arsip ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-white px-3 py-2" title="Hapus">
                                                    <i class="bi bi-trash3 text-danger"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-envelope-open fs-1 opacity-25 d-block mb-3"></i>
                                            <h6 class="fw-bold mb-1">Belum Ada Data</h6>
                                            <p class="small mb-0">Arsip surat keluar yang Anda buat akan muncul di sini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white border-0 py-4">
                <div class="d-flex justify-content-center">
                    {{ $all_surat->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <style>
        .btn-white {
            background-color: #fff;
            border: none;
        }

        .btn-white:hover {
            background-color: #f8f9fa;
        }

        .table thead th {
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            transition: all 0.2s;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.02);
        }

        .pagination {
            margin-bottom: 0;
        }
    </style>
@endsection