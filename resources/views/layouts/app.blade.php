<!DOCTYPE html>
<html lang="id">
<head>
 @auth
            <div style="display: flex; align-items: center; gap: 20px;">
                <span style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                    Halo, {{ auth()->user()->name }}
                </span>
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin logout?');">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
            </div>
        @endauth
    </div>
    <!-- Hubungkan ke CSS kustom kita -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <header class="main-header">
            <h1>TO DO LIST</h1>
        </header>

        <!-- Pesan Sukses -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Konten Utama -->
        <main>
            @yield('content')
        </main>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.querySelector('.alert');

        if (alert) {
            // Tunggu 5 detik (5000 milidetik)
            setTimeout(() => {
                // Tambahkan class untuk memicu animasi fade-out
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';

                // Setelah animasi selesai, hapus elemen dari DOM
                setTimeout(() => {
                    alert.remove();
                }, 500); // Waktu harus sama dengan durasi transisi
            }, 5000);
        }
    });
</script>

</body>
</html>