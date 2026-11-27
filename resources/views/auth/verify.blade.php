@extends('layouts.app')

@section('content')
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
    </div>
</div>
@endsection
