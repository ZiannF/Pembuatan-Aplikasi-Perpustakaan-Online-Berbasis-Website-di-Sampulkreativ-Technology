<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Perpustakaan Online') }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="https://cdn-icons-png.flaticon.com/512/2232/2232688.png">
    <style>
        /* Modern Transitions */
        * { transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease; }
        .btn-outline {
            background-color: transparent;
            border: 1.5px solid #cbd5e1; /* Made darker and thicker */
            color: var(--text-main);
        }

        .btn-outline:hover {
            background-color: var(--accent-color);
            border-color: #94a3b8;
        }
        .modal-content { border-radius: var(--radius-lg); overflow: hidden; border: none; }
        .form-control:focus { box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
    </style>
</head>

<body>
    <div class="app-container">
        <!-- Sidebar (Menu Samping) -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fa-solid fa-book-open"></i>
                <h1>Perpustakaan <br> Online</h1>
            </div>

            <nav class="nav-menu">
                <a href="{{ route('dashboard') }}"
                    class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-grip-vertical"></i>
                    <span>Dashboard</span>
                </a>

                @auth
                    <a href="{{ route('buku.index') }}"
                        class="nav-item {{ request()->segment(1) == 'buku' ? 'active' : '' }}">
                        <i class="fa-solid fa-book"></i>
                        <span>Kelola Data Buku</span>
                    </a>
                    <a href="{{ route('genre.index') }}"
                        class="nav-item {{ request()->segment(1) == 'genre' ? 'active' : '' }}">
                        <i class="fa-solid fa-tags"></i>
                        <span>Kelola Data Genre</span>
                    </a>
                @endauth
            </nav>

            <div class="sidebar-footer">
                @auth
                    <button type="button" class="nav-item" data-bs-toggle="modal" data-bs-target="#logoutModal"
                        style="width: 100%; border: none; background: transparent; cursor: pointer; text-align: left;">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Logout</span>
                    </button>
                @else
                    <a href="{{ route('login') }}" class="nav-item">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Login Admin</span>
                    </a>
                @endauth
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="page-info">
                    <h2>@yield('header_title', 'Dashboard')</h2>
                    <p>@yield('header_subtitle', 'Selamat datang di sistem perpustakaan')</p>
                </div>

                <div class="user-profile">
                    <span>{{ Auth::check() ? Auth::user()->name : 'Pembaca' }}</span>
                    <div class="avatar shadow-sm">
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>
            </header>

            <section class="content-area">
                @yield('content')
            </section>
        </main>
    </div>

    <!-- Modal Success -->
    @if(session('success'))
    <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-premium border-0">
                <div class="modal-body text-center p-5">
                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; background: #eef2ff; color: var(--primary-color); border-radius: 30%; font-size: 3rem; transform: rotate(10deg);">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h2 class="fw-bold mb-2">Berhasil!</h2>
                    <p class="text-muted mb-4 fs-5">{{ session('success') }}</p>
                    <button type="button" class="btn btn-primary w-100 py-3 rounded-pill" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal Error -->
    @if($errors->any())
    <div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-premium border-0">
                <div class="modal-body text-center p-5">
                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; background: #fff1f2; color: #e11d48; border-radius: 30%; font-size: 3rem;">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <h2 class="fw-bold mb-2">Mohon Maaf</h2>
                    <div class="text-muted mb-4 text-center">
                        @foreach($errors->all() as $error)
                            <p class="mb-1">{{ $error }}</p>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-danger w-100 py-3 rounded-pill text-white" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-premium border-0">
                <div class="modal-body text-center p-5">
                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; background: #fff1f2; color: #e11d48; border-radius: 30%; font-size: 3rem; transform: rotate(-10deg);">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>
                    <h2 class="fw-bold mb-2">Hapus Data?</h2>
                    <p id="deleteModalMessage" class="text-muted mb-4">Tindakan ini permanen dan tidak dapat diurungkan kembali.</p>
                    <div class="d-flex gap-3">
                        <button type="button" class="btn btn-outline w-100 py-3 rounded-pill" data-bs-dismiss="modal">Batalkan</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-danger w-100 py-3 rounded-pill text-white">Ya, Hapus Saja</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Logout -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content shadow-premium border-0">
                <div class="modal-body text-center p-5">
                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: #eef2ff; color: var(--primary-color); border-radius: 30%; font-size: 2.5rem; transform: rotate(15deg);">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </div>
                    <h2 class="fw-bold mb-2" style="font-size: 1.5rem;">Logout?</h2>
                    <p class="text-muted mb-4">Apakah Anda yakin untuk logout dari sistem?</p>
                    <div class="d-flex gap-3">
                        <button type="button" class="btn btn-outline w-100 py-3 rounded-pill" data-bs-dismiss="modal">Tidak</button>
                        <form action="{{ route('logout') }}" method="POST" class="w-100">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill">Yakin</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                new bootstrap.Modal(document.getElementById('successModal')).show();
            @endif

            @if($errors->any())
                new bootstrap.Modal(document.getElementById('errorModal')).show();
            @endif

            let deleteForm = null;
            window.confirmDelete = function(event, form, message) {
                event.preventDefault();
                deleteForm = form;
                const messageElement = document.getElementById('deleteModalMessage');
                if (message) {
                    messageElement.innerText = message;
                } else {
                    messageElement.innerText = 'Tindakan ini permanen dan tidak dapat diurungkan kembali.';
                }
                new bootstrap.Modal(document.getElementById('deleteModal')).show();
            }

            document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
                if (deleteForm) deleteForm.submit();
            });
        });

        // Script tambahan untuk menangani Browser Back Button (BFCache)
        // Memaksa halaman untuk reload saat user menekan tombol back, 
        // sehingga middleware PreventBackHistory dan Auth bisa memeriksa status login terbaru.
        window.onpageshow = function(event) {
            // event.persisted menangkap cache di Firefox/Safari
            // performance.navigation.type === 2 menangkap Back Button di Chrome
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        };
    </script>
</body>

</html>