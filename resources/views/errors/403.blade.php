@extends('layouts.app')

@section('content')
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
        </div>
    </div>
</div>
@endsection
