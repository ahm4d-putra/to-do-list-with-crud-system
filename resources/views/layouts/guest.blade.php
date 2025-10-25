<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login')</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-container">
        <!-- Sisi Kiri: Branding -->
        <div class="auth-left-side">
            <div class="branding">
                <h1>To-Do List App</h1>
                <p>Kelola tugas Anda dengan lebih mudah, cepat, dan menyenangkan.</p>
            </div>
        </div>

        <!-- Sisi Kanan: Form -->
        <div class="auth-right-side">
            {{ $slot }}
        </div>
    </div>
</body>
</html>