@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Akses Ditolak</div>

                <div class="card-body text-center">
                    <h1 class="display-4">403</h1>
                    <p>Maaf, kamu tidak memiliki izin untuk mengakses halaman ini.</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
