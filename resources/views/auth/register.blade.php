<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
<x-guest-layout>
    <div class="auth-form-container">
        <h2>Buat Akun Baru</h2>
        <p class="subtitle">Bergabunglah dan mulai kelola time management kalian!.</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="auth-form-group">
                <label for="name">Nama Lengkap</label>
                <input id="name" type="text" class="auth-form-input" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                @error('name')
                    <p class="auth-error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-form-group">
                <label for="email">Email</label>
                <input id="email" type="email" class="auth-form-input" name="email" value="{{ old('email') }}" required autocomplete="email">
                @error('email')
                    <p class="auth-error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-form-group">
                <label for="password">Password</label>
                <input id="password" type="password" class="auth-form-input" name="password" required autocomplete="new-password">
                @error('password')
                    <p class="auth-error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" class="auth-form-input" name="password_confirmation" required autocomplete="new-password">
            </div>

            <button type="submit" class="auth-btn">Daftar</button>
        </form>

        <div class="auth-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</x-guest-layout>