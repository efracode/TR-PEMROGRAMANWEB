@extends('layouts.app')

@section('content')
<<<<<<< HEAD
<div class="w-full max-w-md mx-auto rounded-lg border border-[#E3E3DE] bg-[#FFFFFF] p-6 sm:p-8">
    <div class="flex h-10 w-10 items-center justify-center rounded-lg border border-[#C5DCD3] bg-[#EAF2EF] text-[#1B4D3E] mb-4">
        <i class="bi bi-envelope-check text-lg"></i>
=======
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card">
                <div class="card-body p-4 p-md-5 text-center">
                    <h1 class="h3 fw-bold mb-2">Verifikasi Email</h1>

                    @if (session('resent'))
                        <div class="alert alert-success mt-3" role="alert">
                            Tautan verifikasi baru sudah dikirim ke emailmu.
                        </div>
                    @endif

                    <p class="text-muted mb-4">Sebelum melanjutkan, cek emailmu untuk tautan verifikasi. Belum menerima emailnya?</p>

                    <form method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary px-4 py-2">Kirim Ulang Tautan</button>
                    </form>
                </div>
            </div>
        </div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
    </div>
    <h1 class="text-xl font-bold tracking-tight text-[#181816]">Verifikasi Alamat Email</h1>

    @if (session('resent'))
        <div class="mt-4 rounded-md border border-[#BBF7D0] bg-[#F0FDF4] px-3.5 py-2.5 text-xs font-medium text-[#166534]" role="alert">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <p class="mt-3 text-sm text-[#5C5C56] leading-relaxed">
        Silakan periksa kotak masuk email Anda untuk membuka tautan verifikasi akun. Jika email belum diterima, Anda dapat meminta pengiriman ulang di bawah ini.
    </p>

    <form class="mt-6" method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <button type="submit" class="min-h-[44px] w-full sm:w-auto inline-flex justify-center items-center gap-2 rounded-md bg-[#1B4D3E] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
            <i class="bi bi-send"></i>
            <span>Kirim Ulang Email Verifikasi</span>
        </button>
    </form>
</div>
@endsection
