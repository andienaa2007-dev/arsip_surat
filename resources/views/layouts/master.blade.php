<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Arsip Surat</title>

    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link rel="icon"
        href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2280%22>📁</text></svg>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            overflow-x: hidden;
            background-color: #f4f7f6;
        }

        #wrapper {
            display: flex;
            width: 100%;
            transition: all 0.3s ease;
        }

        #sidebar-wrapper {
            min-height: 100vh;
            width: 260px;
            transition: all 0.3s ease;
            flex-shrink: 0;
            z-index: 1000;
        }

        /* Logic Buka Tutup Sidebar */
        #wrapper.toggled #sidebar-wrapper {
            margin-left: -260px;
        }

        #page-content-wrapper {
            width: 100%;
            flex-grow: 1;
        }

        .sidebar-heading {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid #495057;
        }

        .list-group-item {
            border: none;
            padding: 0.8rem 1.5rem;
            transition: 0.3s;
            font-size: 0.95rem;
        }

        .list-group-item:hover {
            background-color: #343a40 !important;
            color: #0d6efd !important;
        }

        .list-group-item.active {
            background-color: #0d6efd !important;
            border: none;
        }

        /* Custom Toggle Button */
        #menu-toggle {
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: 0.2s;
        }

        #menu-toggle:hover {
            background-color: #f8f9fa;
            color: #0d6efd;
        }

        /* Mencegah Layar Gelap Modal */
        .modal-backdrop {
            display: none !important;
        }

        body.modal-open {
            overflow: auto !important;
        }

        @media print {

            #sidebar-wrapper,
            .navbar,
            .btn,
            form,
            .alert {
                display: none !important;
            }

            #page-content-wrapper {
                width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</head>

<body>
    <div id="wrapper">
        <div class="bg-dark text-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center">
                <i class="bi bi-envelope-paper-fill fs-1 text-primary"></i>
                <div class="mt-2 fw-bold text-primary">SISTEM E-ARSIP</div>
            </div>
            <div class="list-group list-group-flush">
                <a href="/dashboard"
                    class="list-group-item list-group-item-action bg-dark text-white {{ Request::is('dashboard*') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a href="/surat-masuk"
                    class="list-group-item list-group-item-action bg-dark text-white {{ Request::is('surat-masuk*') ? 'active' : '' }}">
                    <i class="fas fa-envelope-open-text me-2"></i> Surat Masuk
                </a>
                <a href="/surat-keluar"
                    class="list-group-item list-group-item-action bg-dark text-white {{ Request::is('surat-keluar*') ? 'active' : '' }}">
                    <i class="fas fa-paper-plane me-2"></i> Surat Keluar
                </a>
                <a href="/instansi"
                    class="list-group-item list-group-item-action bg-dark text-white {{ Request::is('instansi*') ? 'active' : '' }}">
                    <i class="bi bi-building me-2"></i> Manajemen Instansi
                </a>
                <hr class="mx-3 border-secondary">
                <a href="/logout" class="list-group-item list-group-item-action bg-dark text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm py-2">
                <div class="container-fluid">
                    <div id="menu-toggle" class="text-dark me-3">
                        <i class="bi bi-three-dots-vertical fs-4"></i>
                    </div>

                    <span class="navbar-text fw-bold text-dark d-none d-md-block">Aplikasi Pengarsipan Surat</span>

                    <div class="ms-auto">
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                                id="dropdownUser" data-bs-toggle="dropdown">
                                <span class="me-2 text-muted small">Hi,
                                    {{ Auth::user()->name ?? 'Administrator' }}</span>
                                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'Admin' }}&background=0D6EFD&color=fff"
                                    class="rounded-circle shadow-sm" width="35">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li><a class="dropdown-item" href="/profil"><i class="bi bi-person me-2"></i> Edit
                                        Profil</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="/logout"><i
                                            class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script Toggle Sidebar
        const menuToggle = document.querySelector("#menu-toggle");
        const wrapper = document.querySelector("#wrapper");

        menuToggle.addEventListener("click", e => {
            e.preventDefault();
            wrapper.classList.toggle("toggled");
        });

        // Anti Layar Gelap saat modal ditutup
        window.onload = function () {
            document.body.classList.remove('modal-open');
            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) backdrop.remove();
        };
    </script>
</body>

</html>