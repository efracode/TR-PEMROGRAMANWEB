@extends('layouts.app')

@section('content')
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
        </div>
    </div>
</div>
@endsection
