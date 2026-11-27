@extends('layouts.app')

@section('content')
<<<<<<< HEAD
<div class="py-10">
    <div class="max-w-md mx-auto rounded-lg border border-[#E3E3DE] bg-[#FFFFFF] p-7 text-center">
        <div class="mx-auto mb-4 flex h-11 w-11 items-center justify-center rounded-lg border border-[#FECACA] bg-[#FEF2F2] text-[#991B1B]">
            <i class="bi bi-shield-lock text-lg"></i>
        </div>
        <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[#991B1B]">HTTP 403</p>
        <h1 class="mt-1.5 text-lg font-bold text-[#181816]">Akses Halaman Dibatasi</h1>
        <p class="mt-2 text-xs text-[#5C5C56] leading-relaxed">
            Peran akun Anda tidak memiliki hak akses untuk membuka halaman ini. Silakan kembali ke ruang kerja yang sesuai dengan peran Anda.
        </p>
        <div class="mt-6">
            @auth
                <a href="{{ route('dashboard') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 rounded-md bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Dashboard</span>
                </a>
            @else
                <a href="{{ url('/') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 rounded-md bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            @endauth
=======
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card">
                <div class="card-body p-4 p-md-5 text-center">
                    <div class="display-3 fw-bold mb-2" style="color:#b08d4c; letter-spacing:-.03em;">403</div>
                    <h1 class="h4 fw-bold mb-2">Akses Ditolak</h1>
                    <p class="text-muted mb-4">Maaf, kamu tidak memiliki izin untuk mengakses halaman ini.</p>

                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-amber py-2">Kembali ke Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-amber py-2">Masuk</a>
                    @endauth
                </div>
            </div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        </div>
    </div>
</div>
@endsection
