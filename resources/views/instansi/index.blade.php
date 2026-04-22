@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4 py-4" style="background-color: #f8f9fc;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Manajemen Instansi</h1>
                <p class="text-muted small mb-0 font-monospace text-uppercase" style="letter-spacing: 1px;">Database
                    Pengirim & Tujuan Surat</p>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 bg-white border rounded-pill px-3 py-1 shadow-sm small">
                    <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active">Instansi</li>
                </ol>
            </nav>
        </div>

        @if(session('sukses'))
            <div class="alert alert-success border-0 shadow-sm mb-4 rounded-3">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('sukses') }}
            </div>
        @endif

        <div class="row">
            <div class="col-xl-4 col-lg-5 mb-4">
                <div class="card shadow-sm border-0" style="border-radius: 20px;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3">
                                <i class="bi bi-plus-circle-dotted fs-5"></i>
                            </div>
                            <h6 class="m-0 fw-bold text-dark">Tambah Instansi Baru</h6>
                        </div>

                        <form action="/instansi" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label-custom">Nama Instansi</label>
                                <input type="text" name="nama_instansi" class="form-control form-control-modern"
                                    placeholder="Contoh: PT. Maju Bersama" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label-custom">Alamat</label>
                                <textarea name="alamat" class="form-control form-control-modern" rows="4"
                                    placeholder="Tulis alamat lengkap instansi..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm rounded-pill">
                                <i class="bi bi-save2 me-2"></i>Simpan Data
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7">
                <div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold text-dark">Daftar Instansi Terdaftar</h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                            {{ $all_instansi->total() }} Total Instansi
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light-alt text-muted small text-uppercase">
                                    <tr>
                                        <th class="ps-4 py-3 border-0">Nama Instansi</th>
                                        <th class="py-3 border-0">Alamat</th>
                                        <th class="pe-4 py-3 border-0 text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($all_instansi as $i)
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-icon-sm bg-soft-primary text-primary me-3">
                                                        <i class="bi bi-building"></i>
                                                    </div>
                                                    <span class="fw-bold text-dark">{{ $i->nama_instansi }}</span>
                                                </div>
                                            </td>
                                            <td class="text-muted small py-3">
                                                <span class="d-inline-block text-truncate" style="max-width: 250px;">
                                                    {{ $i->alamat ?? 'Alamat belum diisi' }}
                                                </span>
                                            </td>
                                            <td class="pe-4 py-3 text-end">
                                                <div class="btn-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                                    <a href="/instansi/{{ $i->id }}/edit"
                                                        class="btn btn-sm btn-white border-end" title="Edit">
                                                        <i class="bi bi-pencil-square text-warning"></i>
                                                    </a>
                                                    <form action="/instansi/{{ $i->id }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-white"
                                                            onclick="return confirm('Hapus instansi ini?')" title="Hapus">
                                                            <i class="bi bi-trash3 text-danger"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-5 text-muted small">
                                                <i class="bi bi-database-exclamation d-block fs-2 mb-2 opacity-25"></i>
                                                Belum ada data instansi.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-4">
                        <div class="d-flex justify-content-center">
                            {{ $all_instansi->appends(request()->input())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-label-custom {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-control-modern {
            background-color: #f8f9fa !important;
            border: 1px solid #e9ecef !important;
            padding: 0.7rem 1rem;
            border-radius: 12px !important;
            font-size: 0.9rem;
        }

        .form-control-modern:focus {
            background-color: #fff !important;
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1) !important;
        }

        .bg-light-alt {
            background-color: #f9fbff;
        }

        .bg-soft-primary {
            background-color: rgba(13, 110, 253, 0.08);
        }

        .btn-white {
            background: #fff;
            border: none;
        }

        .btn-white:hover {
            background: #f8f9fa;
        }

        .avatar-icon-sm {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            font-size: 1.2rem;
            line-height: 1;
        }
    </style>
@endsection