@extends('layouts.app')

@section('title', 'Login - SIG Pneumonia pada Balita')

@section('content')
    <div class="login-page">
        <div class="login-container animate-scale-in">
            {{-- Left Side (branding) --}}
            <div class="login-left">
                <div class="login-logo" style="display: flex; justify-content: center; align-items: center; gap: 1.25rem; margin-bottom: 1.5rem;">
                    <div style="width: 80px; height: 80px; min-width: 80px; min-height: 80px; flex-shrink: 0; border-radius: 50%; background: white; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                        <img src="{{ asset('images/logo-dinkes.png') }}" alt="Logo Dinkes" style="width: 50px; height: 50px; object-fit: contain;">
                    </div>
                    <div style="width: 80px; height: 80px; min-width: 80px; min-height: 80px; flex-shrink: 0; border-radius: 50%; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-lungs" style="font-size: 2.5rem; color: rgba(255,255,255,0.9);"></i>
                    </div>
                </div>
                <h2>SIG Pneumonia<br>pada Balita</h2>
                <p>
                    Masuk ke panel admin untuk mengelola data kasus pneumonia balita di Kabupaten Jember.
                </p>
            </div>

            {{-- Right Side (form) --}}
            <div class="login-right">
                <h3>Selamat Datang 👋</h3>
                <p class="login-subtitle">Masukkan kredensial untuk mengakses panel admin</p>

                @if ($errors->any())
                    <div class="alert alert-danger" style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; font-size: 0.875rem;">
                        <ul style="margin: 0; padding-left: 1.5rem;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.action') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope" style="color: var(--primary-400); margin-right: 0.25rem;"></i> Email</label>
                        <input type="email" id="email" name="email" placeholder="admin@jemberkab.go.id" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock" style="color: var(--primary-400); margin-right: 0.25rem;"></i> Password</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                    </div>

                    <div class="form-remember">
                        <label>
                            <input type="checkbox" name="remember"> Ingat saya
                        </label>
                        <a href="#">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn-login-submit">
                        <i class="fas fa-sign-in-alt"></i> Masuk
                    </button>
                </form>

                <p style="text-align: center; margin-top: 1.5rem; font-size: 0.8rem; color: var(--gray-400);">
                    <a href="{{ route('beranda') }}" style="color: var(--primary-500); font-weight: 500;">
                        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
