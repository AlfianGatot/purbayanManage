<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Kelurahan Purbayan</title>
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
                <h1 class="auth-title">Daftar Akun</h1>
                
                {{-- Error Messages --}}
                @if ($errors->any())
                    <div class="alert alert-error">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('register.store') }}" method="POST" class="login-form">
                    @csrf
                    
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" class="standard-input auth-input @error('name') error @enderror" 
                           placeholder="Isi nama lengkap disini" value="{{ old('name') }}" required>
                    @error('name')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                    
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="standard-input auth-input @error('username') error @enderror" 
                           placeholder="Isi username disini" value="{{ old('username') }}" required>
                    @error('username')
                        <span class="error-text">{{ $message }}</span>
                    @enderror

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="standard-input auth-input @error('password') error @enderror" 
                           placeholder="Isi password disini" required>
                    @error('password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                    
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" 
                           class="standard-input auth-input" placeholder="Ulangi password disini" required>

                    <button type="submit" class="btn-submit auth-submit-btn">Daftar</button>
                    <p class="auth-link-section">Sudah punya akun? <a class="auth-link" href="{{ route('login') }}">Masuk</a></p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>