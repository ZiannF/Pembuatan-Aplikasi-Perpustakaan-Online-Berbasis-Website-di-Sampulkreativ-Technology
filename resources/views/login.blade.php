<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Online</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="login-page">
    <div class="login-card">
        <div class="login-header">
            <div
                style="width: 60px; height: 60px; background: #0f172a; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                <i class="fa-solid fa-book-open" style="font-size: 1.5rem; color: white; margin-bottom: 0;"></i>
            </div>
            <h1>Perpustakaan Online</h1>
            <p>Selamat datang di sistem perpustakaan Online</p>
        </div>

        <div
            style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 2rem; text-align: left;">
            <h2 style="font-size: 1.1rem; margin-bottom: 1.5rem;">Login Admin</h2>

            <!-- Form Login Admin -->
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required
                        value="{{ old('username') }}">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="background: #000; margin-top: 1rem;">
                    Login sebagai Admin
                </button>
            </form>
        </div>

        <!-- Opsi Masuk sebagai Pembaca -->
        <div class="mt-4">
            <div class="d-flex align-items-center mb-3">
                <div class="flex-grow-1" style="height: 1px; background: #e2e8f0;"></div>
                <span class="px-3 text-muted" style="font-size: 0.85rem;">Atau</span>
                <div class="flex-grow-1" style="height: 1px; background: #e2e8f0;"></div>
            </div>
            
            <a href="{{ route('dashboard') }}" class="btn btn-outline w-100 py-3 rounded-3 d-flex align-items-center justify-content-center gap-2" 
               style="border: 1px solid #e2e8f0; color: #475569; text-decoration: none; font-weight: 500; transition: all 0.2s;">
                <i class="fa-solid fa-eye"></i>
                Masuk sebagai Pembaca
            </a>
        </div>
    </div>

    <!-- Bootstrap Modal untuk Alert Login Gagal -->
    @if($errors->any())
        <div class="modal fade" id="loginErrorModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                <div class="modal-content shadow-premium border-0">
                    <div class="modal-body text-center p-5 d-flex flex-column align-items-center justify-content-center" style="min-height: 400px;">
                        <div class="mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; background: #fff1f2; color: #e11d48; border-radius: 30%; font-size: 3rem;">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <h2 class="fw-bold mb-2">Login Gagal</h2>
                        <p class="text-muted mb-4" style="font-size: 0.95rem;">{{ $errors->first() }}<br>Pastikan username dan password Anda benar.</p>
                        <button type="button" class="btn btn-danger w-100 py-3 rounded-pill text-white" data-bs-dismiss="modal">Coba Lagi</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if($errors->any())
                var myModal = new bootstrap.Modal(document.getElementById('loginErrorModal'));
                myModal.show();
            @endif
        });

        /** 
         * SCRIPT PENCEGAH BACK BUTTON
         * Memastikan user tidak bisa kembali ke halaman sebelumnya setelah logout/ke halaman login.
         */
        function preventBack() {
            window.history.forward();
        }
        
        // Jalankan segera dan atur interval kecil untuk memastikan state selalu maju
        setTimeout(preventBack, 0);
        
        // Manipulasi history state
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function () {
            window.history.pushState(null, "", window.location.href);
            preventBack();
        };

        // Memastikan halaman di-refresh jika diakses via back button (BFCache)
        window.onpageshow = function(event) {
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        };
        
        // Mencegah unload cache yang mungkin menyimpan session view
        window.onunload = function () { null };
    </script>
</body>

</html>