<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Arsip Surat</title>
    <link rel="icon"
        href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2280%22>📁</text></svg>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary-color: #0d6efd;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fc;
            background-image: radial-gradient(#d1d9e6 0.5px, transparent 0.5px);
            background-size: 20px 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 480px;
        }

        .card-register {
            background: #ffffff;
            border: none;
            border-radius: 24px;
            padding: 40px 35px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        .brand-logo {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #0d6efd 0%, #004db1 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            box-shadow: 0 10px 20px rgba(13, 110, 253, 0.15);
        }

        .brand-logo i {
            color: white;
            font-size: 1.5rem;
        }

        .form-label-custom {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #6c757d;
            margin-bottom: 7px;
            display: block;
        }

        .form-control-modern {
            background-color: #f8f9fa !important;
            border: 1px solid #e9ecef !important;
            padding: 10px 16px;
            border-radius: 12px !important;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .form-control-modern:focus {
            background-color: #fff !important;
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1) !important;
            outline: none;
        }

        .btn-register {
            background: var(--primary-color);
            border: none;
            border-radius: 12px;
            padding: 12px;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-register:hover {
            background: #0056b3;
            transform: translateY(-1px);
            box-shadow: 0 8px 15px rgba(13, 110, 253, 0.2);
            color: white;
        }

        .login-link {
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 700;
        }

        .login-link:hover {
            color: #004db1;
            text-decoration: underline;
        }

        .invalid-feedback {
            font-size: 0.75rem;
            font-weight: 600;
        }

        .copyright {
            color: #adb5bd;
            font-size: 0.75rem;
            margin-top: 25px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="card-register">
            <div class="text-center mb-4">
                <div class="brand-logo">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h3 class="fw-800 text-dark mb-1">Daftar Akun</h3>
                <p class="text-muted small">Buat akses untuk mengelola arsip</p>
            </div>

            <form action="/register" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label-custom">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control-modern w-100 @error('name') is-invalid @enderror"
                        placeholder="Masukkan nama sesuai identitas" value="{{ old('name') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Alamat Email</label>
                    <input type="email" name="email"
                        class="form-control-modern w-100 @error('email') is-invalid @enderror"
                        placeholder="contoh@gmail.com" value="{{ old('email') }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom">Password</label>
                        <input type="password" name="password"
                            class="form-control-modern w-100 @error('password') is-invalid @enderror"
                            placeholder="••••••••" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label-custom">Konfirmasi</label>
                        <input type="password" name="password_confirmation" class="form-control-modern w-100"
                            placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-register w-100 shadow-sm">
                    DAFTAR SEKARANG <i class="bi bi-arrow-right ms-1"></i>
                </button>

                <div class="text-center mt-4">
                    <p class="mb-0 text-muted small">Sudah memiliki akun?</p>
                    <a href="/login" class="login-link small">Kembali ke Login</a>
                </div>
            </form>
        </div>

        <div class="copyright">
            &copy; 2026 <strong>E-Arsip Digital</strong> • Andiena Ramadhani, 2026
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>