<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GameRhub - Sewa Game Premium</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            margin: 0;
            padding: 0;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #0a1928 0%, #0d2840 50%, #0a1a2e 100%);
            min-height: 100vh;
        }
        
        .card-glow {
            transition: all 0.3s ease;
        }
        .card-glow:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 100, 200, 0.3);
        }
        
        .nav-glow {
            box-shadow: 0 2px 20px rgba(0, 150, 255, 0.15);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e3a5f 0%, #2c5a8c 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #2c5a8c 0%, #3a6ea5 100%);
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0, 150, 255, 0.3);
        }
        
        .text-glow {
            text-shadow: 0 0 10px rgba(0, 150, 255, 0.5);
        }
        
        .navbar {
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background-color: #0a1928;
            border-bottom: 1px solid #1e3a5f;
            box-shadow: 0 2px 20px rgba(0, 150, 255, 0.1);
        }
        
        .min-h-screen {
            min-height: 100vh;
        }

        .dropdown-menu {
            transition: all 0.2s ease;
        }
    </style>
</head>
<body class="gradient-bg">
    <div class="min-h-screen">
        <nav class="navbar">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center">
                        <a href="{{ route('landing') }}" class="text-2xl font-bold text-white">
                            🎮 <span class="text-glow">GameRhub</span>
                        </a>
                    </div>

                    @auth
                    <div class="flex items-center space-x-4">
                        <!-- Untuk CUSTOMER: tampilkan Games, Rentals, dan Cart -->
                        @if(!auth()->user()->isAdmin())
                            <a href="{{ route('games.index') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition">Games</a>
                            <a href="{{ route('rentals.my-rentals') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition">Rentals</a>
                            <a href="{{ route('cart.index') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition">
                                🛒 Cart
                            </a>
                        @endif
                        
                        <!-- Admin Panel Dropdown (hanya untuk admin) -->
                        @if(auth()->user()->isAdmin())
                        <div class="relative group">
                            <button class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition flex items-center gap-1">
                                👑 Admin Panel
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div class="absolute hidden group-hover:block bg-[#0d2840] rounded-lg shadow-lg border border-[#1e3a5f] min-w-[180px] z-50 dropdown-menu">
                                <a href="{{ route('admin.games.index') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-[#1e3a5f] rounded-t-lg transition">
                                    🎮 Kelola Game
                                </a>
                                <a href="{{ route('admin.rentals.pending') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-[#1e3a5f] transition">
                                    ⏳ Pending Rentals
                                </a>
                                <a href="{{ route('admin.rentals.history') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-[#1e3a5f] rounded-b-lg transition">
                                    📜 History Transaksi
                                </a>
                            </div>
                        </div>
                        @endif
                        
                        <!-- Tombol Logout untuk semua user -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-red-400 hover:text-red-300 px-3 py-2 rounded-md text-sm font-medium transition">
                                Logout
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm transition">Login</a>
                        <a href="{{ route('register') }}" class="btn-primary px-4 py-2 rounded-md text-white text-sm transition">Daftar Sekarang</a>
                    </div>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="py-8">
            @if(session('success'))
                <div class="max-w-7xl mx-auto px-4 mb-4">
                    <div class="bg-green-500 bg-opacity-20 border border-green-500 text-green-300 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="max-w-7xl mx-auto px-4 mb-4">
                    <div class="bg-red-500 bg-opacity-20 border border-red-500 text-red-300 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Tidak perlu toggleDropdown karena sudah tidak ada dropdown profile
    </script>
</body>
</html>