@extends('layouts.master')

@section('content')
    <div class="container-fluid px-4 py-4 min-vh-100" style="background-color: #f8f9fc;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Pengaturan Akun</h1>
                <p class="text-muted small mb-0 font-monospace text-uppercase" style="letter-spacing: 1px;">Update Your
                    Personal Profile</p>
            </div>
        </div>

        @if(session('sukses'))
            <div class="alert alert-success border-0 shadow-sm mb-4 rounded-3">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('sukses') }}
            </div>
        @endif

        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm border-0 text-center py-5" style="border-radius: 20px;">
                    <div class="card-body">
                        <div class="position-relative d-inline-block mb-4">
                            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=0D6EFD&color=fff&size=200"
                                class="rounded-circle shadow-sm border border-4 border-white" width="150">
                            <div class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2 shadow">
                                <i class="bi bi-camera-fill"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">{{ Auth::user()->name }}</h5>
                        <p class="text-muted small mb-3">{{ Auth::user()->email }}</p>
                        <div class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill fw-bold">
                            Administrator
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm border-0" style="border-radius: 20px;">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3">
                                <i class="bi bi-person-gear fs-4"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Informasi Pribadi</h5>
                        </div>

                        <form action="{{ url('/profil') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label-custom">Nama Lengkap</label>
                                    <input type="text" name="name"
                                        class="form-control form-control-modern @error('name') is-invalid @enderror"
                                        value="{{ old('name', Auth::user()->name) }}" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label-custom">Alamat Email</label>
                                    <input type="email" name="email"
                                        class="form-control form-control-modern @error('email') is-invalid @enderror"
                                        value="{{ old('email', Auth::user()->email) }}" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label-custom">Password Baru</label>
                                <input type="password" name="password"
                                    class="form-control form-control-modern @error('password') is-invalid @enderror"
                                    placeholder="Kosongkan jika tidak ingin mengganti">
                                <small class="text-muted mt-2 d-block">Minimal 8 karakter jika ingin mengganti.</small>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <hr class="my-5 opacity-25">

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">
                                    <i class="bi bi-save2-fill me-2"></i>Update Profil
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
            padding: 0.8rem 1.2rem;
            border-radius: 12px !important;
            transition: all 0.2s;
        }

        .form-control-modern:focus {
            background-color: #fff !important;
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1) !important;
        }
    </style>
@endsection