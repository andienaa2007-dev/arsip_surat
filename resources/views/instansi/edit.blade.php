@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4 py-4 min-vh-100" style="background-color: #f8f9fc;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Edit Instansi</h1>
                <p class="text-muted small mb-0 font-monospace text-uppercase" style="letter-spacing: 1px;">Update
                    Organization Details</p>
            </div>
            <a href="/instansi" class="btn btn-white border rounded-pill px-4 shadow-sm fw-bold text-muted">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-body p-4 p-md-5 bg-white">

                        <div class="text-center mb-5">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-building-fill-gear fs-1"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Form Perubahan Data</h5>
                            <p class="text-muted small">ID Instansi: #{{ $instansi->id }}</p>
                        </div>

                        <form action="/instansi/{{ $instansi->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label class="form-label-custom">Nama Instansi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 px-3"
                                        style="border-radius: 12px 0 0 12px;">
                                        <i class="bi bi-building text-primary"></i>
                                    </span>
                                    <input type="text" name="nama_instansi" class="form-control form-control-modern"
                                        value="{{ old('nama_instansi', $instansi->nama_instansi) }}" required
                                        style="border-radius: 0 12px 12px 0 !important;">
                                </div>
                                @error('nama_instansi')
                                    <small class="text-danger mt-1">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-5">
                                <label class="form-label-custom">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control form-control-modern" rows="5"
                                    placeholder="Masukkan alamat lengkap instansi..."
                                    required>{{ old('alamat', $instansi->alamat) }}</textarea>
                            </div>

                            <div class="d-grid gap-3">
                                <button type="submit" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm">
                                    <i class="bi bi-check-circle-fill me-2"></i>Simpan Perubahan
                                </button>
                                <a href="/instansi" class="btn btn-light rounded-pill py-2 fw-bold text-muted border-0">
                                    Batalkan Edit
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        
        .form-label-custom {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            margin-bottom: 0.6rem;
            display: block;
        }

        .form-control-modern {
            background-color: #f8f9fa !important;
            border: 1px solid #e9ecef !important;
            padding: 0.8rem 1.2rem;
            border-radius: 12px !important;
            transition: all 0.2s;
        }

        .form-control-modern:focus {
            background-color: #fff !important;
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1) !important;
        }

        .btn-white {
            background: #fff;
        }

        /* Input Group Styling */
        .input-group>.form-control-modern:focus {
            z-index: 3;
        }
    </style>
@endsection