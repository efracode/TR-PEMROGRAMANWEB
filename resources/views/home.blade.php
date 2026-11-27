@extends('layouts.app')

@section('content')
<<<<<<< HEAD
<div class="rounded-lg border border-[#E3E3DE] bg-[#FFFFFF] p-6">
    @if (session('status'))
        <div class="mb-4 rounded-md border border-[#BBF7D0] bg-[#F0FDF4] px-3.5 py-2.5 text-xs font-medium text-[#166534]" role="alert">
            {{ session('status') }}
=======
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card">
                <div class="card-body p-4 p-md-5 text-center">
                    @if (session('status'))
                        <div class="alert alert-success text-start" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h1 class="h3 fw-bold mb-2">Selamat datang, {{ Auth::user()->name }}</h1>
                    <p class="text-muted mb-4">Kamu sudah masuk. Lanjutkan ke dashboard untuk melihat ringkasan toko.</p>

                    <a href="{{ route('dashboard') }}" class="btn btn-primary px-4 py-2">Buka Dashboard</a>
                </div>
            </div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-base font-bold text-[#181816]">Sesi Operasional Aktif</h1>
            <p class="mt-0.5 text-xs text-[#5C5C56]">Anda sudah masuk ke dalam sistem operasional toko.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="min-h-[40px] inline-flex items-center gap-2 rounded-md bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
            <span>Buka Dashboard</span>
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</div>
@endsection
