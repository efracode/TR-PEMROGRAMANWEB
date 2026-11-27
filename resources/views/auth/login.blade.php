@extends('layouts.app')

@section('content')
<<<<<<< HEAD
<div class="w-full max-w-md mx-auto rounded-lg border border-[#E3E3DE] bg-[#FFFFFF] p-6 sm:p-8">
    <div class="mb-6">
        <h1 class="text-xl font-bold tracking-tight text-[#181816]">Masuk ke Workspace</h1>
        <p class="mt-1.5 text-sm text-[#5C5C56]">Masukkan email dan password akun Anda untuk mengakses operasional toko.</p>
=======
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-2">Masuk ke Aplikasi</h1>
                        <p class="text-muted mb-0">Kelola penjualan dan stok toko</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>

                        @if (Route::has('password.request'))
                            <a class="d-block text-center mt-3 small" href="{{ route('password.request') }}">Lupa password?</a>
                        @endif
                    </form>

                    @if (Route::has('register'))
                        <p class="text-center text-muted mt-4 mb-0">
                            Belum punya akun?
                            <a class="fw-semibold" href="{{ route('register') }}">Daftar</a>
                        </p>
                    @endif
                </div>
            </div>
        </div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-[#181816] mb-1.5">Alamat Email</label>
            <div class="relative">
                <i class="bi bi-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-[#6B6B64] text-sm"></i>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autocomplete="email"
                       autofocus
                       placeholder="nama@toko.com"
                       class="block w-full rounded-md border {{ $errors->has('email') ? 'border-[#991B1B] focus:border-[#991B1B] focus:ring-[#991B1B]/20' : 'border-[#D0D0C9] focus:border-[#1B4D3E] focus:ring-[#1B4D3E]/20' }} bg-[#FFFFFF] pl-10 pr-3.5 py-2.5 text-sm text-[#181816] placeholder:text-[#6B6B64] focus:outline-none focus:ring-2 transition-colors">
            </div>
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-[#991B1B]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-[#181816]">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#1B4D3E] hover:text-[#143A2F] rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                        Lupa password?
                    </a>
                @endif
            </div>
            <div class="relative">
                <i class="bi bi-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-[#6B6B64] text-sm"></i>
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="Masukkan password"
                       class="block w-full rounded-md border {{ $errors->has('password') ? 'border-[#991B1B] focus:border-[#991B1B] focus:ring-[#991B1B]/20' : 'border-[#D0D0C9] focus:border-[#1B4D3E] focus:ring-[#1B4D3E]/20' }} bg-[#FFFFFF] pl-10 pr-11 py-2.5 text-sm text-[#181816] placeholder:text-[#6B6B64] focus:outline-none focus:ring-2 transition-colors">
                <button type="button"
                        data-toggle-password="password"
                        aria-pressed="false"
                        aria-label="Tampilkan atau sembunyikan password"
                        class="absolute right-1.5 top-1/2 -translate-y-1/2 min-h-[36px] min-w-[36px] inline-flex items-center justify-center rounded text-[#5C5C56] hover:text-[#181816] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                    <i class="bi bi-eye text-sm"></i>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-[#991B1B]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center pt-0.5">
            <input id="remember"
                   type="checkbox"
                   name="remember"
                   {{ old('remember') ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-[#D0D0C9] accent-[#1B4D3E] focus:ring-[#1B4D3E]">
            <label for="remember" class="ml-2.5 block text-xs font-medium text-[#5C5C56]">
                Biarkan saya tetap masuk di perangkat ini
            </label>
        </div>

        <div class="pt-1">
            <button type="submit" class="min-h-[44px] w-full inline-flex justify-center items-center gap-2 rounded-md bg-[#1B4D3E] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                <span>Masuk ke Aplikasi</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </form>

    @if (Route::has('register'))
        <p class="mt-6 pt-5 border-t border-[#E3E3DE] text-center text-xs text-[#5C5C56]">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-semibold text-[#1B4D3E] hover:text-[#143A2F] rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">Buat akun baru</a>
        </p>
    @endif
</div>
@endsection
