@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E3E3DE] pb-5">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#181816]">Kategori Produk</h1>
            <p class="mt-1 text-sm text-[#5C5C56]">Kelola pengelompokan produk untuk memudahkan pencarian katalog dan transaksi kasir.</p>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('categories.create') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-[#1B4D3E] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#143A2F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] focus-visible:ring-offset-2 transition-colors">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Kategori</span>
            </a>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white border border-[#E3E3DE] rounded-lg overflow-hidden">
        <!-- Toolbar: Search & Total Count -->
        <div class="p-4 border-b border-[#E3E3DE] bg-[#F8F8F6] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form action="{{ route('categories.index') }}" method="GET" class="flex-1 max-w-md flex items-center gap-2">
                <div class="relative flex-1">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-[#5C5C56] text-xs"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama kategori..."
                           aria-label="Cari nama kategori"
                           class="block w-full rounded-lg border border-[#D0D0C9] bg-white pl-9 pr-3 py-2 text-xs text-[#181816] placeholder:text-[#6B6B64] focus:border-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20">
                </div>
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#181816] px-3.5 py-2 text-xs font-semibold text-white hover:bg-[#2F2F2C] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                    <span>Cari</span>
                </button>
                @if (request('search'))
                    <a href="{{ route('categories.index') }}"
                       class="inline-flex items-center rounded-lg border border-[#D0D0C9] bg-white px-3 py-2 text-xs font-semibold text-[#5C5C56] hover:bg-[#F1F1ED] hover:text-[#181816] transition-colors">
                        Reset
                    </a>
                @endif
            </form>

            <div class="text-xs text-[#5C5C56] tabular-nums">
                Total: <strong class="font-semibold text-[#181816]">{{ number_format($categories->total(), 0, ',', '.') }}</strong> kategori
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E3E3DE] bg-[#F1F1ED] text-[11px] font-semibold uppercase tracking-wider text-[#5C5C56]">
                        <th class="py-3 pl-5 pr-2 w-14">No</th>
                        <th class="py-3 px-3">Nama Kategori</th>
                        <th class="py-3 px-3 text-right">Jumlah Produk</th>
                        <th class="py-3 pl-3 pr-5 text-right w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3E3DE] text-xs">
                    @forelse ($categories as $index => $category)
                        <tr class="hover:bg-[#F8F8F6] transition-colors">
                            <td class="py-3.5 pl-5 pr-2 font-mono text-[#5C5C56] tabular-nums">
                                {{ $categories->firstItem() + $index }}
                            </td>
                            <td class="py-3.5 px-3 font-semibold text-[#181816]">
                                {{ $category->name }}
                            </td>
                            <td class="py-3.5 px-3 text-right tabular-nums">
                                <span class="inline-flex items-center rounded-md bg-[#F1F1ED] border border-[#E3E3DE] px-2.5 py-0.5 text-xs font-medium text-[#181816]">
                                    {{ number_format($category->products_count ?? 0, 0, ',', '.') }} produk
                                </span>
                            </td>
                            <td class="py-3.5 pl-3 pr-5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                       class="inline-flex items-center gap-1 rounded-md border border-[#D0D0C9] bg-white px-2.5 py-1.5 text-xs font-medium text-[#181816] hover:bg-[#F1F1ED] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                                        <i class="bi bi-pencil"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('categories.destroy', $category->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori {{ addslashes($category->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 rounded-md border border-[#D0D0C9] bg-white px-2.5 py-1.5 text-xs font-medium text-[#5C5C56] hover:border-[#FECACA] hover:bg-[#FEF2F2] hover:text-[#991B1B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1B4D3E] transition-colors">
                                            <i class="bi bi-trash"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-14 px-4 text-center">
                                <p class="text-sm font-semibold text-[#181816]">
                                    @if (request('search'))
                                        Kategori "{{ request('search') }}" tidak ditemukan
                                    @else
                                        Belum ada kategori produk
                                    @endif
                                </p>
                                <p class="mt-1 text-xs text-[#5C5C56]">
                                    @if (request('search'))
                                        Coba kata kunci lain atau tampilkan seluruh kategori yang terdaftar.
                                    @else
                                        Tambahkan kategori terlebih dahulu sebelum mendaftarkan produk baru.
                                    @endif
                                </p>
                                <div class="mt-4 flex items-center justify-center gap-2">
                                    @if (request('search'))
                                        <a href="{{ route('categories.index') }}"
                                           class="inline-flex items-center rounded-lg border border-[#D0D0C9] bg-white px-3.5 py-2 text-xs font-semibold text-[#181816] hover:bg-[#F1F1ED] transition-colors">
                                            Tampilkan Semua
                                        </a>
                                    @endif
                                    <a href="{{ route('categories.create') }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-[#1B4D3E] px-4 py-2 text-xs font-semibold text-white hover:bg-[#143A2F] transition-colors">
                                        <i class="bi bi-plus-lg"></i>
                                        <span>Tambah Kategori Baru</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="px-5 py-3.5 border-t border-[#E3E3DE] bg-[#F8F8F6]">
                {{ $categories->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
