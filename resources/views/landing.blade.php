<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GameRentHub - Sewa Game Premium</title>
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #0a1928 0%, #0d2840 50%, #0a1a2e 100%);
        }
        .hero-glow {
            text-shadow: 0 0 30px rgba(0, 150, 255, 0.5);
        }
        .card-glow {
            transition: all 0.3s ease;
        }
        .card-glow:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 100, 200, 0.3);
        }
        .btn-glow {
            transition: all 0.3s ease;
        }
        .btn-glow:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(0, 150, 255, 0.5);
        }
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .pulse-animation {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 0.6; }
        }
    </style>
</head>
<body class="gradient-bg">
    <!-- Navigation -->
    <nav class="bg-[#0a1928]/90 backdrop-blur-md border-b border-[#1e3a5f] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('landing') }}" class="text-2xl font-bold text-white">
                        🎮 <span class="hero-glow">GameRhub</span>
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    @guest
                        <a href="{{ route('login') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-[#1e3a5f] to-[#2c5a8c] hover:from-[#2c5a8c] hover:to-[#3a6ea5] px-4 py-2 rounded-lg text-white text-sm font-medium transition btn-glow">
                            Daftar Sekarang
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
                                Logout
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 float-animation"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 float-animation" style="animation-delay: 1s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 pulse-animation"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
            <div class="text-center">
                <div class="mb-6 animate-bounce">
                    <span class="text-7xl md:text-8xl">🎮</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 hero-glow">
                    Sewa Game Premium
                </h1>
                <p class="text-3xl md:text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400 mb-6">
                    Mudah & Cepat!
                </p>
                <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                    Dapatkan akses ke ribuan game terbaik dengan harga terjangkau. 
                    Sewa per minggu, main kapan saja!
                </p>
                <div class="flex gap-4 justify-center">
                    @guest
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 px-8 py-3 rounded-lg text-white text-lg font-semibold transition btn-glow">
                            🚀 Mulai Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="border-2 border-[#1e3a5f] hover:bg-[#1e3a5f] px-8 py-3 rounded-lg text-white text-lg font-semibold transition">
                            Login
                        </a>
                    @else
                        <a href="{{ route('games.index') }}" class="bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 px-8 py-3 rounded-lg text-white text-lg font-semibold transition btn-glow">
                            🎯 Lihat Game
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-white mb-4">Kenapa Memilih Kami?</h2>
            <p class="text-gray-400 text-lg">Nikmati pengalaman menyewa game terbaik</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center p-6 bg-[#0d2840]/50 rounded-lg backdrop-blur-sm border border-[#1e3a5f] card-glow">
                <div class="text-6xl mb-4">🎮</div>
                <h3 class="text-xl font-bold text-white mb-2">Game Premium</h3>
                <p class="text-gray-400">Akses game-game terbaru dan terpopuler</p>
            </div>
            
            <div class="text-center p-6 bg-[#0d2840]/50 rounded-lg backdrop-blur-sm border border-[#1e3a5f] card-glow">
                <div class="text-6xl mb-4">💰</div>
                <h3 class="text-xl font-bold text-white mb-2">Harga Terjangkau</h3>
                <p class="text-gray-400">Sewa per minggu mulai dari Rp35.000</p>
            </div>
            
            <div class="text-center p-6 bg-[#0d2840]/50 rounded-lg backdrop-blur-sm border border-[#1e3a5f] card-glow">
                <div class="text-6xl mb-4">⚡</div>
                <h3 class="text-xl font-bold text-white mb-2">Proses Instan</h3>
                <p class="text-gray-400">Download langsung setelah pembayaran</p>
            </div>
            
            <div class="text-center p-6 bg-[#0d2840]/50 rounded-lg backdrop-blur-sm border border-[#1e3a5f] card-glow">
                <div class="text-6xl mb-4">🔒</div>
                <h3 class="text-xl font-bold text-white mb-2">Aman & Terpercaya</h3>
                <p class="text-gray-400">Sistem pembayaran yang aman</p>
            </div>
        </div>
    </div>

    <!-- Featured Games Section -->
    @if(isset($featuredGames) && $featuredGames->count() > 0)
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-white mb-4">Game Populer</h2>
            <p class="text-gray-400 text-lg">Pilihan game terbaik untuk Anda</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredGames as $game)
            <div class="bg-[#0d2840] rounded-lg overflow-hidden card-glow border border-[#1e3a5f]">
                @if($game->cover_image)
                    <img src="{{ Storage::url($game->cover_image) }}" alt="{{ $game->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gradient-to-br from-[#1e3a5f] to-[#0a1928] flex items-center justify-center">
                        <span class="text-6xl">🎮</span>
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="text-xl font-bold text-white mb-2">{{ $game->name }}</h3>
                    <p class="text-gray-400 text-sm mb-3 line-clamp-2">{{ $game->description }}</p>
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-blue-400 font-bold">Rp {{ number_format($game->price_per_week, 0, ',', '.') }}/minggu</span>
                        <span class="text-gray-400 text-sm">📦 Stock: {{ $game->stock }}</span>
                    </div>
                    @auth
                        <a href="{{ route('games.show', $game) }}" class="btn-primary block text-center px-4 py-2 rounded-lg text-white">
                            Lihat Detail
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary block text-center px-4 py-2 rounded-lg text-white">
                            Login untuk Sewa
                        </a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- How It Works -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-white mb-4">Cara Kerja</h2>
            <p class="text-gray-400 text-lg">Mudah, cepat, dan aman</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-600 to-blue-800 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold text-white">
                    1
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Daftar Akun</h3>
                <p class="text-gray-400">Registrasi akun gratis</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-600 to-blue-800 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold text-white">
                    2
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Pilih Game</h3>
                <p class="text-gray-400">Pilih game yang ingin disewa</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-600 to-blue-800 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold text-white">
                    3
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Bayar & Main</h3>
                <p class="text-gray-400">Lakukan pembayaran dan download</p>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-gradient-to-r from-[#0d2840] to-[#1a3a5f] rounded-2xl p-8 md:p-12 text-center border border-[#2c5a8c]">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                Siap untuk bermain?
            </h2>
            <p class="text-xl text-gray-300 mb-8">
                Daftar sekarang dan dapatkan akses ke ribuan game premium
            </p>
            @guest
                <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 px-8 py-3 rounded-lg text-white text-lg font-semibold transition btn-glow inline-block">
                    Daftar Gratis
                </a>
            @else
                <a href="{{ route('games.index') }}" class="bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 px-8 py-3 rounded-lg text-white text-lg font-semibold transition btn-glow inline-block">
                    Jelajahi Game
                </a>
            @endguest
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-[#0a1928] border-t border-[#1e3a5f] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center text-gray-400">
                <p>&copy; 2026 GameRhub. All rights reserved.</p>
                <p class="text-sm mt-2">Sewa game premium mudah dan cepat</p>
            </div>
        </div>
    </footer>
</body>
</html>