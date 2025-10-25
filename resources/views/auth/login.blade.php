<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
<x-guest-layout>
    <div class="auth-form-container">
        <h2>Selamat Datang!</h2>
        <p class="subtitle">Masuk ke akun Anda untuk melanjutkan.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="auth-form-group">
                <label for="email">Email</label>
                <input id="email" type="email" class="auth-form-input" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                @error('email')
                    <p class="auth-error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-form-group">
                <label for="password">Password</label>
                <input id="password" type="password" class="auth-form-input" name="password" required autocomplete="current-password">
                @error('password')
                    <p class="auth-error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-checkbox-group">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="auth-btn">Masuk</button>
        </form>

        <div class="auth-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
    </div>
</x-guest-layout>