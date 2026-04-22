@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4 py-4 min-vh-100" style="background-color: #f8f9fc;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Edit Arsip Surat</h1>
                <p class="text-muted small mb-0 font-monospace text-uppercase" style="letter-spacing: 1px;">Update Document
                    Information</p>
            </div>
            <a href="/surat" class="btn btn-white border rounded-pill px-4 shadow-sm fw-bold text-muted">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
                    <div class="card-body p-4 p-md-5 bg-white">

                        <form action="/surat/{{ $surat->id }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-5">
                                <div class="col-md-7">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2 me-3">
                                            <i class="bi bi-pencil-square fs-5"></i>
                                        </div>
                                        <h5 class="fw-bold mb-0 text-dark">Detail Informasi Surat</h5>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label-custom">Nomor Surat</label>
                                        <input type="text" name="nomor_surat" class="form-control form-control-modern"
                                            value="{{ old('nomor_surat', $surat->nomor_surat) }}" required>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label-custom">Tujuan / Instansi</label>
                                        <select name="instansi_id" class="form-select form-control-modern" required>
                                            <option value="" disabled>-- Pilih Instansi --</option>
                                            @foreach($instansis as $i)
                                                <option value="{{ $i->id }}" {{ $surat->instansi_id == $i->id ? 'selected' : '' }}>
                                                    {{ $i->nama_instansi }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-0">
                                        <label class="form-label-custom">Perihal Surat</label>
                                        <textarea name="perihal" class="form-control form-control-modern" rows="5"
                                            required>{{ old('perihal', $surat->perihal) }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="bg-info bg-opacity-10 text-info rounded-3 p-2 me-3">
                                            <i class="bi bi-paperclip fs-5"></i>
                                        </div>
                                        <h5 class="fw-bold mb-0 text-dark">Lampiran & Waktu</h5>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label-custom">Tanggal Surat</label>
                                        <input type="date" name="tanggal_surat" class="form-control form-control-modern"
                                            value="{{ old('tanggal_surat', $surat->tanggal_surat) }}" required>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label-custom">Ganti File Dokumen (PDF)</label>
                                        <div class="upload-container border rounded-3 p-4 bg-light text-center"
                                            style="border: 2px dashed #dee2e6 !important;">
                                            <i class="bi bi-cloud-arrow-up fs-2 text-primary mb-2"></i>
                                            <input type="file" name="file_surat" class="form-control form-control-sm mb-2"
                                                accept=".pdf">
                                            <p class="text-muted mb-0" style="font-size: 0.7rem;">Biarkan kosong jika tidak
                                                ingin mengganti file.</p>
                                        </div>
                                    </div>

                                    @if($surat->file_surat)
                                        <div
                                            class="file-preview d-flex align-items-center p-3 rounded-3 border bg-white shadow-sm">
                                            <div class="icon-box bg-danger bg-opacity-10 rounded p-2 me-3">
                                                <i class="bi bi-file-earmark-pdf-fill text-danger fs-4"></i>
                                            </div>
                                            <div class="overflow-hidden">
                                                <small class="text-muted d-block">File Saat Ini:</small>
                                                <p class="mb-0 text-dark fw-bold text-truncate small">{{ $surat->file_surat }}
                                                </p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <hr class="my-5 opacity-25">

                            <div class="d-flex align-items-center justify-content-between">
                                <a href="/surat" class="btn btn-light rounded-pill px-4 fw-bold">Batalkan Edit</a>
                                <button type="submit" class="btn btn-warning rounded-pill px-5 fw-bold shadow-sm text-dark">
                                    <i class="bi bi-check-circle-fill me-2"></i>Simpan Perubahan
                                </button>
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
            padding: 0.75rem 1rem;
            border-radius: 12px !important;
        }

        .form-control-modern:focus {
            background-color: #fff !important;
            border-color: #ffc107 !important;
            box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.15) !important;
        }

        .btn-white {
            background: #fff;
        }
    </style>
@endsection 