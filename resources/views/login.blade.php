<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kelurahan Purbayan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <div class="auth-wrapper">
        <div class="login-card">
            <div class="login-branding">
                <img src="{{ asset('images/logo-purbayan.png') }}" alt="Kelurahan Purbayan Logo" class="auth-logo">
                <p class="auth-tagline">Kecamatan Kotagede, Kota Yogyakarta</p>
                <p class="auth-tagline-small">GUMELAR ASRI</p>
                <span class="small-icon-placeholder">&#x1F50A;</span>
            </div>

            <div class="login-form-area">
                <h1 class="auth-title">Masuk</h1>
                
                {{-- Success Messages --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                {{-- Error Messages --}}
                @if ($errors->any())
                    <div class="alert alert-error">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- Specific Login Error --}}
                @error('login')
                    <div class="alert alert-error">
                        <p>{{ $message }}</p>
                    </div>
                @enderror

                <form action="{{ route('login.store') }}" method="POST" class="login-form">
                    @csrf
                    
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" 
                           class="standard-input auth-input @error('username') error @enderror" 
                           placeholder="Isi username disini" 
                           value="{{ old('username') }}" required>
                    @error('username')
                        <span class="error-text">{{ $message }}</span>
                    @enderror

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" 
                           class="standard-input auth-input @error('password') error @enderror" 
                           placeholder="Isi password disini" required>
                    @error('password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror

                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember" value="1">
                        <label for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn-submit auth-submit-btn">Masuk</button>
                    <p class="auth-link-section">Belum punya akun? <a class="auth-link" href="{{ route('register') }}">Daftar</a></p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>