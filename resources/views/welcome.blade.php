<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />

    <!-- Tailwind -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FDFDFC;
        }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="antialiased text-slate-900 overflow-x-hidden">
    
    <!-- Decorative Shapes -->
    <div class="fixed top-0 left-0 w-full h-full -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] right-[-10%] w-[40%] h-[40%] bg-yellow-100 rounded-full blur-[120px] opacity-60"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[40%] h-[40%] bg-amber-100 rounded-full blur-[120px] opacity-60"></div>
    </div>

    <div class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <header class="w-full max-w-7xl mx-auto px-6 py-8 flex justify-between items-center relative z-10">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-yellow-500 rounded-xl flex items-center justify-center shadow-lg shadow-yellow-200">
                    <span class="text-white font-bold text-xl">T</span>
                </div>
                <span class="font-bold text-xl tracking-tight text-slate-800">TR-WEB</span>
            </div>

            @if (Route::has('login'))
                <nav class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-xl hover:bg-slate-800 transition-all shadow-md active:scale-95">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 text-slate-600 text-sm font-semibold hover:text-slate-900 transition-colors">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-yellow-600 text-white text-sm font-semibold rounded-xl hover:bg-yellow-700 transition-all shadow-lg shadow-yellow-100 active:scale-95">
                                Daftar Sekarang
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <!-- Hero Section -->
        <main class="flex-1 flex items-center justify-center px-6 relative z-10">
            <div class="max-w-4xl w-full text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-yellow-50 border border-yellow-100 rounded-full mb-6">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-500"></span>
                    </span>
                    <span class="text-xs font-bold text-yellow-700 uppercase tracking-wider">Tugas Rancang</span>
                </div>

                <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 tracking-tight mb-6 leading-tight">
                    Kelola Project Web <br/>
<span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-yellow-600">Lebih Konsisten.</span>                </h1>
                
                <p class="text-lg text-slate-500 max-w-2xl mx-auto mb-10 leading-relaxed">
                    Sistem manajemen inventory dan transaksi sederhana yang dirancang untuk efisiensi. Pantau stok, kategori, dan laporan dalam satu tampilan modern.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('login') }}" class="px-8 py-4 bg-slate-900 text-white font-bold rounded-2xl hover:bg-slate-800 transition-all shadow-xl active:scale-95">
                        Mulai Sekarang
                    </a>
                    <a href="https://laravel.com/docs" target="_blank" class="px-8 py-4 bg-white text-slate-600 font-bold rounded-2xl border border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition-all active:scale-95">
                        Pelajari Dokumentasi
                    </a>
                </div>

                <!-- Feature Preview -->
                <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                    <div class="glass p-6 rounded-3xl">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4 font-bold text-xl">01</div>
                        <h3 class="font-bold text-slate-800 mb-2">Manajemen Stok</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">Pantau keluar masuk barang secara real-time dengan sistem log otomatis.</p>
                    </div>
                    <div class="glass p-6 rounded-3xl">
                        <div class="w-12 h-12 bg-yellow-50 text-yellow-600 rounded-2xl flex items-center justify-center mb-4 font-bold text-xl">02</div>
                        <h3 class="font-bold text-slate-800 mb-2">Sistem Kategori</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">Organisir produk berdasarkan kategori untuk mempermudah pencarian.</p>
                    </div>
                    <div class="glass p-6 rounded-3xl">
                        <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-4 font-bold text-xl">03</div>
                        <h3 class="font-bold text-slate-800 mb-2">Role Based Access</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">Keamanan akses data berdasarkan role user yang telah ditentukan.</p>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="w-full max-w-7xl mx-auto px-6 py-10 border-t border-slate-100 flex flex-col md:row justify-between items-center gap-4 text-slate-400 text-sm">
            <p>&copy; 2026 TR-PEMROGRAMANWEB. Dibuat dengan Laravel v{{ Illuminate\Foundation\Application::VERSION }}.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-slate-600">Privacy Policy</a>
                <a href="#" class="hover:text-slate-600">Terms of Service</a>
            </div>
        </footer>
    </div>

</body>
<<<<<<< HEAD
</html>
=======
</html>
>>>>>>> 2abb0af (override ntn)
