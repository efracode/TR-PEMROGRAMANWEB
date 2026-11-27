@extends('layouts.app')

@section('content')
<<<<<<< HEAD
<div class="w-full max-w-md mx-auto rounded-lg border border-[#E3E3DE] bg-[#FFFFFF] p-6 sm:p-8">
    <div class="mb-6">
        <h1 class="text-xl font-bold tracking-tight text-[#181816]">Konfirmasi Password</h1>
        <p class="mt-1.5 text-sm text-[#5C5C56]">Masukkan password akun Anda sebelum melanjutkan tindakan ini.</p>
=======
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-2">Konfirmasi Password</h1>
                        <p class="text-muted mb-0">Masukkan password kamu sebelum melanjutkan.</p>
                    </div>

                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" autofocus>

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">Konfirmasi</button>

                        @if (Route::has('password.request'))
                            <a class="d-block text-center mt-3 small" href="{{ route('password.request') }}">Lupa password?</a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <label for="password" class="block text-xs font-semibold text-[#181816] mb-1.5">Password</label>
            <div class="relative">
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       class="block w-full rounded-md border {{ $errors->has('password') ? 'border-[#991B1B] focus:border-[#991B1B] focus:ring-[#991B1B]/20' : 'border-[#D0D0C9] focus:border-[#1B4D3E] focus:ring-[#1B4D3E]/20' }} bg-[#FFFFFF] pl-3.5 pr-11 py-2.5 text-sm text-[#181816] focus:outline-none focus:ring-2 transition-colors">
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

        <div class="flex items-center justify-between gap-3 pt-1">
            <button type="submit" class="min-h-[44px] inline-flex justify-center items-center rounded-md bg-[#1B4D3E] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                Konfirmasi
            </button>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#1B4D3E] hover:text-[#143A2F] rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                    Lupa password?
                </a>
            @endif
        </div>
    </form>
</div>
@endsection
