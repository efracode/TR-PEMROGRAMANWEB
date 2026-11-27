@extends('layouts.app')

@section('content')
<<<<<<< HEAD
<div class="w-full max-w-md mx-auto rounded-lg border border-[#E3E3DE] bg-[#FFFFFF] p-6 sm:p-8">
    <div class="mb-6">
        <h1 class="text-xl font-bold tracking-tight text-[#181816]">Pulihkan Password</h1>
        <p class="mt-1.5 text-sm text-[#5C5C56]">Masukkan email yang terdaftar untuk menerima tautan pengaturan ulang password.</p>
=======
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-2">Lupa Password</h1>
                        <p class="text-muted mb-0">Masukkan email akunmu, kami kirim tautan untuk mengatur ulang password.</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">Kirim Tautan Reset</button>

                        @if (Route::has('login'))
                            <a class="d-block text-center mt-3 small" href="{{ route('login') }}">Kembali ke halaman masuk</a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
>>>>>>> 46e46def84ee90506ee799009ce88e674d350681
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-md border border-[#BBF7D0] bg-[#F0FDF4] px-3.5 py-2.5 text-xs font-medium text-[#166534]" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-[#181816] mb-1.5">Alamat Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="email"
                   autofocus
                   placeholder="nama@toko.com"
                   class="block w-full rounded-md border {{ $errors->has('email') ? 'border-[#991B1B] focus:border-[#991B1B] focus:ring-[#991B1B]/20' : 'border-[#D0D0C9] focus:border-[#1B4D3E] focus:ring-[#1B4D3E]/20' }} bg-[#FFFFFF] px-3.5 py-2.5 text-sm text-[#181816] placeholder:text-[#6B6B64] focus:outline-none focus:ring-2 transition-colors">
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-[#991B1B]" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="min-h-[44px] w-full inline-flex justify-center items-center rounded-md bg-[#1B4D3E] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#143A2F] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">
            Kirim Tautan Pemulihan
        </button>
    </form>

    @if (Route::has('login'))
        <p class="mt-6 pt-5 border-t border-[#E3E3DE] text-center text-xs text-[#5C5C56]">
            <a href="{{ route('login') }}" class="font-semibold text-[#1B4D3E] hover:text-[#143A2F] rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E]">Kembali ke halaman masuk</a>
        </p>
    @endif
</div>
@endsection
