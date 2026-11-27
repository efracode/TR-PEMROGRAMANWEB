@extends('layouts.app')

@section('content')
<<<<<<< HEAD
<div class="w-full max-w-md mx-auto rounded-lg border border-[#E3E3DE] bg-[#FFFFFF] p-6 sm:p-8">
    <div class="mb-6">
        <h1 class="text-xl font-bold tracking-tight text-[#181816]">Buat Akun Petugas</h1>
        <p class="mt-1.5 text-sm text-[#5C5C56]">Daftarkan akun baru untuk menggunakan sistem penjualan toko. Akun baru didaftarkan dengan peran Kasir.</p>
    </div>
=======
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-2">Buat Akun</h1>
                        <p class="text-muted mb-0">Daftar untuk menggunakan aplikasi toko</p>
                    </div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

<<<<<<< HEAD
        <div>
            <label for="name" class="block text-xs font-semibold text-[#181816] mb-1.5">Nama Lengkap</label>
            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autocomplete="name"
                   autofocus
                   placeholder="Nama lengkap petugas"
                   class="block w-full rounded-md border {{ $errors->has('name') ? 'border-[#991B1B] focus:border-[#991B1B] focus:ring-[#991B1B]/20' : 'border-[#D0D0C9] focus:border-[#1B4D3E] focus:ring-[#1B4D3E]/20' }} bg-[#FFFFFF] px-3.5 py-2.5 text-sm text-[#181816] placeholder:text-[#6B6B64] focus:outline-none focus:ring-2 transition-colors">
            @error('name')
                <p class="mt-1.5 text-xs font-medium text-[#991B1B]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-[#181816] mb-1.5">Alamat Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="email"
                   placeholder="nama@toko.com"
                   class="block w-full rounded-md border {{ $errors->has('email') ? 'border-[#991B1B] focus:border-[#991B1B] focus:ring-[#991B1B]/20' : 'border-[#D0D0C9] focus:border-[#1B4D3E] focus:ring-[#1B4D3E]/20' }} bg-[#FFFFFF] px-3.5 py-2.5 text-sm text-[#181816] placeholder:text-[#6B6B64] focus:outline-none focus:ring-2 transition-colors">
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-[#991B1B]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-[#181816] mb-1.5">Password</label>
            <div class="relative">
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
                       class="block w-full rounded-md border {{ $errors->has('password') ? 'border-[#991B1B] focus:border-[#991B1B] focus:ring-[#991B1B]/20' : 'border-[#D0D0C9] focus:border-[#1B4D3E] focus:ring-[#1B4D3E]/20' }} bg-[#FFFFFF] pl-3.5 pr-11 py-2.5 text-sm text-[#181816] placeholder:text-[#6B6B64] focus:outline-none focus:ring-2 transition-colors">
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

        <div>
            <label for="password-confirm" class="block text-xs font-semibold text-[#181816] mb-1.5">Ulangi Password</label>
            <div class="relative">
                <input id="password-confirm"
                       type="password"
                       name="password_confirmation"
                       required
                       autocomplete="new-password"
                       placeholder="Konfirmasi password"
                       class="block w-full rounded-md border border-[#D0D0C9] bg-[#FFFFFF] pl-3.5 pr-11 py-2.5 text-sm text-[#181816] placeholder:text-[#6B6B64] focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 transition-colors">
                <button type="button"
                        data-toggle-password="password-confirm"
                        aria-pressed="false"
                        aria-label="Tampilkan atau sembunyikan konfirmasi password"
                        class="absolute right-1.5 top-1/2 -translate-y-1/2 min-h-[36px] min-w-[36px] inline-flex items-center justify-center rounded text-[#5C5C56] hover:text-[#181816] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                    <i class="bi bi-eye text-sm"></i>
                </button>
=======
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-semibold">Konfirmasi Password</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">Daftar</button>
                    </form>

                    @if (Route::has('login'))
                        <p class="text-center text-muted mt-4 mb-0">
                            Sudah punya akun?
                            <a class="fw-semibold" href="{{ route('login') }}">Masuk</a>
                        </p>
                    @endif
                </div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="min-h-[44px] w-full inline-flex justify-center items-center gap-2 rounded-md bg-[#1B4D3E] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                <span>Daftarkan Akun</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </form>

    @if (Route::has('login'))
        <p class="mt-6 pt-5 border-t border-[#E3E3DE] text-center text-xs text-[#5C5C56]">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#1B4D3E] hover:text-[#143A2F] rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">Masuk di sini</a>
        </p>
    @endif
</div>
@endsection
