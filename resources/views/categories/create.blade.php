@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">Tambah Kategori Baru</h1>
            <p class="mt-1 text-sm text-[#5C5C56]">Buat kelompok kategori baru untuk mengorganisasi produk di toko.</p>
        </div>
        <a href="{{ route('categories.index') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors shrink-0">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Form Card -->
    <form action="{{ route('categories.store') }}"
          method="POST"
          onsubmit="const btn = this.querySelector('[data-submit-btn]'); if (btn) { btn.disabled = true; }"
          class="bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
        @csrf

        <div class="p-6 space-y-5">
            <div>
                <label for="name" class="block text-xs font-semibold text-[#181816] mb-1.5">
                    Nama Kategori <span class="text-[#991B1B]">*</span>
                </label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name') }}"
                       maxlength="100"
                       placeholder="Contoh: Minuman Dingin, Makanan Ringan, Sembako"
                       required
                       autofocus
                       class="block w-full rounded-lg border {{ $errors->has('name') ? 'border-[#991B1B]' : 'border-[#D0D0C9]' }} bg-white px-3.5 py-2.5 text-sm text-[#181816] placeholder:text-[#6B6B64] focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                <p class="mt-1.5 text-xs text-[#5C5C56]">Maksimal 100 karakter dan harus unik (belum terdaftar sebelumnya).</p>
                @error('name')
                    <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="px-6 py-4 border-t border-[#E3E3DE] bg-[#F8F8F6] flex items-center justify-end gap-2.5">
            <a href="{{ route('categories.index') }}"
               class="inline-flex items-center rounded-lg border border-[#D0D0C9] bg-white px-4 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                Batal
            </a>
            <button type="submit"
                    data-submit-btn
                    class="inline-flex items-center gap-2 rounded-lg bg-[#1B4D3E] px-5 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] disabled:opacity-60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                <i class="bi bi-check2"></i>
                <span>Simpan Kategori</span>
            </button>
        </div>
    </form>
</div>
@endsection
