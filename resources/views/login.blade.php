<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Arsip Surat</title>
    <link rel="icon"
        href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2280%22>📁</text></svg>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fc;
            /* Background halus dengan pola geometris sederhana */
            background-image: radial-gradient(#d1d9e6 0.5px, transparent 0.5px);
            background-size: 20px 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
        }

        .card-login {
            background: #ffffff;
            border: none;
            border-radius: 24px;
            padding: 45px 35px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        .brand-logo {
            width: 64px;
            height: 64px;
            background: var(--primary-color);
            background: linear-gradient(135deg, #0d6efd 0%, #004db1 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 20px rgba(13, 110, 253, 0.2);
        }

        .brand-logo i {
            color: white;
            font-size: 1.8rem;
        }

        .form-label-custom {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #6c757d;
            margin-bottom: 8px;
            display: block;
        }

        .form-control-modern {
            background-color: #f8f9fa !important;
            border: 1px solid #e9ecef !important;
            padding: 12px 16px;
            border-radius: 12px !important;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-control-modern:focus {
            background-color: #fff !important;
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1) !important;
            outline: none;
        }

        .btn-login {
            background: var(--primary-color);
            border: none;
            border-radius: 12px;
            padding: 14px;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #0056b3;
            transform: translateY(-1px);
            box-shadow: 0 8px 15px rgba(13, 110, 253, 0.2);
            color: white;
        }

        .register-link {
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 700;
            transition: 0.2s;
        }

        .register-link:hover {
            color: #004db1;
            text-decoration: underline;
        }

        .alert {
            border-radius: 12px;
            font-size: 0.85rem;
            border: none;
            padding: 15px;
        }

        .copyright {
            color: #adb5bd;
            font-size: 0.75rem;
            margin-top: 30px;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="card-login">
            <div class="text-center mb-5">
                <div class="brand-logo">
                    <i class="bi bi-safe2-fill"></i>
                </div>
                <h3 class="fw-800 text-dark mb-1" style="letter-spacing: -0.5px;">Arsip Surat</h3>
                <p class="text-muted small">Sistem Informasi Pengarsipan Digital</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('loginError'))
                <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    <div>{{ session('loginError') }}</div>
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label-custom">Alamat Email</label>
                    <input type="email" name="email" class="form-control-modern w-100" placeholder="nama@gmail.com"
                        required autofocus>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="form-label-custom">Password</label>
                    </div>
                    <input type="password" name="password" class="form-control-modern w-100" placeholder="••••••••"
                        required>
                </div>

                <button type="submit" class="btn btn-login w-100 shadow-sm">
                    MASUK SEKARANG <i class="bi bi-arrow-right ms-2"></i>
                </button>

                <div class="text-center mt-5">
                    <p class="mb-0 text-muted small">Belum memiliki akun?</p>
                    <a href="/register" class="register-link small">Buat akun disini</a>
                </div>
            </form>
        </div>

        <div class="text-center copyright">
            &copy; 2026 <strong>E-Arsip Digital</strong> • Andiena Ramadhani, 2026
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>