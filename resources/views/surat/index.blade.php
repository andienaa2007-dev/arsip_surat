@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800 fw-bold">Arsip Surat Keluar</h1>
                <p class="text-muted small mb-0">Daftar seluruh dokumen yang dikirim ke pihak eksternal.</p>
            </div>
            <a href="/surat/create" class="btn btn-primary shadow-sm rounded-pill px-4">
                <i class="bi bi-send-plus me-2"></i> Buat Surat Baru
            </a>
        </div>

        @if(session('sukses'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert"
                style="border-radius: 12px;">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('sukses') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-mailbox2 me-2"></i> Riwayat Surat Terkirim
                </h6>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4 border-0">Nomor Surat</th>
                                <th class="border-0">Tujuan Instansi</th>
                                <th class="border-0">Perihal</th>
                                <th class="border-0 text-center">Tanggal Keluar</th>
                                <th class="pe-4 border-0 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($all_surat as $s)
                                <tr>
                                    <td class="ps-4 fw-bold text-dark">{{ $s->nomor_surat }}</td>
                                    <td>
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                            <i class="bi bi-building me-1"></i> {{ $s->instansi->nama_instansi ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="text-muted">{{ Str::limit($s->perihal, 40) }}</td>
                                    <td class="text-center">
                                        <span class="text-dark small">{{ date('d M Y', strtotime($s->tanggal_surat)) }}</span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <div class="btn-group shadow-sm rounded-3">
                                            <a href="/surat/{{ $s->id }}/edit" class="btn btn-sm btn-white border-end"
                                                title="Edit">
                                                <i class="bi bi-pencil-square text-warning"></i>
                                            </a>
                                            <form action="/surat/{{ $s->id }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Hapus arsip ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-white" title="Hapus">
                                                    <i class="bi bi-trash3 text-danger"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="bi bi-folder-x fs-1 opacity-25 d-block mb-3"></i>
                                        <p class="text-muted">Belum ada data surat keluar.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-center">
                    {{ $all_surat->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <style>
        .btn-white {
            background: #fff;
            border: 1px solid #dee2e6;
        }

        .btn-white:hover {
            background: #f8f9fa;
        }

        .table thead th {
            font-weight: 700;
            font-size: 0.75rem;
        }

        .table tbody td {
            font-size: 0.85rem;
        }
    </style>
@endsection