@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Tambah Arsip Surat</h1>
                <p class="text-muted small mb-0">Pastikan data surat dan dokumen pendukung sudah benar.</p>
            </div>
            <a href="/surat" class="btn btn-light border rounded-pill px-3 shadow-sm">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card shadow-sm border-0" style="border-radius: 20px;">
                    <div class="card-body p-4 p-md-5">

                        <form action="/surat" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-4">
                                <div class="col-md-7">
                                    <h6 class="fw-bold mb-3 text-primary">Informasi Utama</h6>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Nomor
                                            Surat</label>
                                        <input type="text" name="nomor_surat"
                                            class="form-control bg-light border-0 py-2 px-3"
                                            placeholder="Contoh: 001/SK/2026" required style="border-radius: 10px;">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Jenis
                                            Surat</label>
                                        <select name="jenis" class="form-select bg-light border-0 py-2 px-3" required
                                            style="border-radius: 10px;">
                                            <option value="" selected disabled>-- Pilih Jenis --</option>
                                            <option value="masuk">Surat Masuk</option>
                                            <option value="keluar">Surat Keluar</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Instansi</label>
                                        <select name="instansi_id" class="form-select bg-light border-0 py-2 px-3" required
                                            style="border-radius: 10px;">
                                            <option value="" selected disabled>-- Pilih Instansi --</option>
                                            @foreach ($instansis as $i)
                                                <option value="{{ $i->id }}">{{ $i->nama_instansi }}</option>
                                            @endforeach
                                        </select>
                                        <div class="mt-2 small">
                                            <span class="text-muted">Instansi belum terdaftar?</span>
                                            <a href="/instansi" class="text-decoration-none fw-bold">Tambah Sekarang</a>
                                        </div>
                                    </div>

                                    <div class="mb-0">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Perihal /
                                            Ringkasan</label>
                                        <textarea name="perihal" class="form-control bg-light border-0 py-2 px-3" rows="3"
                                            placeholder="Jelaskan secara singkat isi surat..." required
                                            style="border-radius: 10px;"></textarea>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <h6 class="fw-bold mb-3 text-primary">Metadata & Dokumen</h6>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Tanggal
                                            Surat</label>
                                        <input type="date" name="tanggal_surat"
                                            class="form-control bg-light border-0 py-2 px-3" required
                                            style="border-radius: 10px;">
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label small fw-bold text-muted text-uppercase">Unggah Dokumen
                                            (PDF)</label>
                                        <div class="upload-container border-dashed p-3 text-center"
                                            style="border: 2px dashed #dee2e6; border-radius: 15px;">
                                            <i class="bi bi-cloud-arrow-up fs-1 text-muted opacity-50"></i>
                                            <input type="file" name="file_surat" class="form-control form-control-sm mt-2"
                                                accept=".pdf">
                                            <p class="text-muted small mt-2 mb-0">Format: PDF (Maks. 2MB)</p>
                                        </div>
                                        @error('file_surat')
                                            <div class="text-danger small mt-2"><i class="bi bi-exclamation-circle me-1"></i>
                                                {{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="my-5 opacity-50">

                            <div class="d-flex align-items-center justify-content-between">
                                <button type="reset" class="btn btn-light rounded-pill px-4">Reset Form</button>
                                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow">
                                    <i class="bi bi-save-fill me-2"></i>Simpan Arsip Surat
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .alert-soft-primary {
            background-color: rgba(13, 110, 253, 0.08);
            color: #0d6efd;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
            border: 1px solid #0d6efd !important;
        }

        .border-dashed {
            transition: all 0.2s;
        }

        .border-dashed:hover {
            border-color: #0d6efd !important;
            background-color: rgba(13, 110, 253, 0.02);
        }
    </style>
@endsection