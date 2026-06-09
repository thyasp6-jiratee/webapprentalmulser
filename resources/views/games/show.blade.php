@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @php
        $existingRental = null;
        if(auth()->check()) {
            $existingRental = App\Models\Rental::where('user_id', auth()->id())
                ->where('game_id', $game->id)
                ->whereIn('status', ['pending', 'approved', 'active'])
                ->first();
        }
    @endphp

    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="flex text-sm text-gray-400">
            <a href="{{ route('landing') }}" class="hover:text-white">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('games.index') }}" class="hover:text-white">Games</a>
            <span class="mx-2">/</span>
            <span class="text-white">{{ $game->name }}</span>
        </nav>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- KOLOM KIRI: Gambar, Deskripsi, Link (2/3 lebar) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Game Cover -->
            <div class="bg-[#0d2840] rounded-xl overflow-hidden border border-[#1e3a5f] shadow-lg">
                @if($game->cover_image)
                    <img src="{{ Storage::url($game->cover_image) }}" alt="{{ $game->name }}" class="w-full h-80 lg:h-96 object-cover">
                @else
                    <div class="w-full h-80 lg:h-96 bg-gradient-to-br from-[#1e3a5f] to-[#0a1928] flex items-center justify-center">
                        <span class="text-8xl">🎮</span>
                    </div>
                @endif
            </div>

            <!-- Deskripsi Game -->
            <div class="bg-[#0d2840] rounded-xl p-6 border border-[#1e3a5f] shadow-lg">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-2xl">📖</span>
                    <h2 class="text-2xl font-bold text-white">Deskripsi Game</h2>
                </div>
                <p class="text-gray-300 leading-relaxed">{{ $game->description }}</p>
            </div>

            <!-- Link Akses -->
            <div class="bg-[#0d2840] rounded-xl p-6 border border-[#1e3a5f] shadow-lg">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-2xl">🔗</span>
                    <h2 class="text-2xl font-bold text-white">Link Akses</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ $game->itchio_link }}" target="_blank" 
                       class="flex items-center gap-4 bg-[#0a1928] hover:bg-[#1e3a5f] p-4 rounded-xl transition-all group border border-[#1e3a5f]">
                        <div class="text-3xl group-hover:scale-110 transition">🎮</div>
                        <div class="flex-1">
                            <p class="font-bold text-white group-hover:text-[#4a9eff]">Itch.io</p>
                            <p class="text-gray-400 text-sm">Download game dari Itch.io</p>
                        </div>
                        <div class="text-gray-400 group-hover:text-white group-hover:translate-x-1 transition">→</div>
                    </a>
                    <a href="{{ $game->github_link }}" target="_blank" 
                       class="flex items-center gap-4 bg-[#0a1928] hover:bg-[#1e3a5f] p-4 rounded-xl transition-all group border border-[#1e3a5f]">
                        <div class="text-3xl group-hover:scale-110 transition">🐙</div>
                        <div class="flex-1">
                            <p class="font-bold text-white group-hover:text-[#4a9eff]">GitHub</p>
                            <p class="text-gray-400 text-sm">Source code dan dokumentasi</p>
                        </div>
                        <div class="text-gray-400 group-hover:text-white group-hover:translate-x-1 transition">→</div>
                    </a>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: Harga & Aksi (1/3 lebar) -->
        <div class="lg:col-span-1">
            <div class="bg-[#0d2840] rounded-xl p-6 border border-[#1e3a5f] shadow-lg sticky top-24">
                <!-- Nama Game -->
                <h1 class="text-2xl font-bold text-white mb-2 text-center">{{ $game->name }}</h1>
                
                <!-- Harga -->
                <div class="text-center mb-6 pb-4 border-b border-[#1e3a5f]">
                    <p class="text-gray-400 text-sm mb-1">Harga Sewa per Minggu</p>
                    <p class="text-4xl font-bold text-[#4a9eff]">Rp {{ number_format($game->price_per_week, 0, ',', '.') }}</p>
                </div>

                <!-- Status Stok -->
                <div class="mb-6 p-3 rounded-xl text-center
                    @if($game->stock > 0) bg-green-500/20 border border-green-500
                    @else bg-red-500/20 border border-red-500 @endif">
                    @if($game->stock > 0)
                        <p class="text-green-400">✅ Tersedia ({{ $game->stock }} unit)</p>
                    @else
                        <p class="text-red-400">❌ Stok Habis</p>
                    @endif
                </div>

                <!-- Status Rental User -->
                @auth
                    @if($existingRental)
                        <div class="mb-6 p-3 rounded-xl text-center bg-yellow-500/20 border border-yellow-500">
                            <p class="text-yellow-400">
                                @if($existingRental->status == 'pending')
                                    ⏳ Menunggu Konfirmasi Pembayaran
                                @elseif($existingRental->status == 'approved')
                                    👍 Peminjaman Disetujui!<br>
                                    <small class="text-xs">Klik Download di halaman Rentals</small>
                                @elseif($existingRental->status == 'active')
                                    ✅ Sedang Disewa<br>
                                    <small class="text-xs">Berlaku sampai {{ $existingRental->expiry_date->format('d/m/Y') }}</small>
                                @endif
                            </p>
                        </div>
                    @endif
                @endauth

                <!-- Tombol Aksi - TAMBAH KE KERANJANG & LIHAT KERANJANG -->
                @guest
                    <div class="space-y-3">
                        <a href="{{ route('login') }}" class="btn-primary block text-center px-4 py-3 rounded-xl text-white font-semibold">
                            🔐 Login untuk Sewa
                        </a>
                        <a href="{{ route('register') }}" class="bg-[#1e3a5f] hover:bg-[#2c5a8c] block text-center px-4 py-3 rounded-xl text-white transition font-semibold">
                            📝 Daftar Akun Baru
                        </a>
                    </div>
                @else
                    @if(!$existingRental)
                        @if($game->stock > 0)
                            <!-- Form Tambah ke Keranjang -->
                            <div class="space-y-3">
                                <form action="{{ route('cart.add', $game) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <select name="weeks" class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white">
                                            <option value="1">1 Minggu - Rp {{ number_format($game->price_per_week, 0, ',', '.') }}</option>
                                            <option value="2">2 Minggu - Rp {{ number_format($game->price_per_week * 2, 0, ',', '.') }}</option>
                                            <option value="3">3 Minggu - Rp {{ number_format($game->price_per_week * 3, 0, ',', '.') }}</option>
                                            <option value="4">4 Minggu - Rp {{ number_format($game->price_per_week * 4, 0, ',', '.') }}</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn-primary w-full px-4 py-3 rounded-xl text-white font-semibold">
                                        🛒 Tambah ke Keranjang
                                    </button>
                                </form>
                                
                                <a href="{{ route('cart.index') }}" class="bg-[#1e3a5f] hover:bg-[#2c5a8c] block text-center px-4 py-3 rounded-xl text-white transition font-semibold">
                                    🛍️ Lihat Keranjang
                                </a>
                            </div>
                        @else
                            <button disabled class="bg-gray-600 cursor-not-allowed w-full px-4 py-3 rounded-xl text-white font-semibold text-lg mb-3">
                                ❌ Stok Habis
                            </button>
                            <button disabled class="w-full bg-[#1e3a5f] opacity-50 cursor-not-allowed px-4 py-3 rounded-xl text-white font-semibold">
                                🔔 Notifikasi Tersedia
                            </button>
                        @endif
                    @else
                        <a href="{{ route('rentals.my-rentals') }}" class="bg-[#1e3a5f] hover:bg-[#2c5a8c] block text-center px-4 py-3 rounded-xl text-white transition font-semibold">
                            📋 Lihat Status Peminjaman
                        </a>
                    @endif
                @endauth

                <!-- Info Tambahan Grid -->
                <div class="mt-6 pt-6 border-t border-[#1e3a5f]">
                    <h3 class="text-sm font-semibold text-gray-400 mb-3">Informasi Game</h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="bg-[#0a1928] p-2 rounded-lg">
                            <p class="text-gray-500 text-xs">Genre</p>
                            <p class="text-white font-medium">Action, Adventure</p>
                        </div>
                        <div class="bg-[#0a1928] p-2 rounded-lg">
                            <p class="text-gray-500 text-xs">Platform</p>
                            <p class="text-white font-medium">PC, Windows</p>
                        </div>
                        <div class="bg-[#0a1928] p-2 rounded-lg">
                            <p class="text-gray-500 text-xs">Rating</p>
                            <p class="text-yellow-400 font-medium">★★★★★ (4.8)</p>
                        </div>
                        <div class="bg-[#0a1928] p-2 rounded-lg">
                            <p class="text-gray-500 text-xs">Pengembang</p>
                            <p class="text-white font-medium">GameRhub</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ulasan Pengguna Section -->
    <div class="mt-8 bg-[#0d2840] rounded-xl p-6 border border-[#1e3a5f] shadow-lg">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2">
                <span class="text-2xl">💬</span>
                <h2 class="text-2xl font-bold text-white">Ulasan Pengguna</h2>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-yellow-400 text-xl">★★★★★</span>
                <span class="text-white font-bold">4.8</span>
                <span class="text-gray-400">(128 ulasan)</span>
            </div>
        </div>
        
        @auth
        <div class="mb-8">
            <textarea placeholder="Bagikan pengalaman Anda menyewa game ini..." 
                      class="w-full bg-[#0a1928] border border-[#1e3a5f] rounded-xl px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#2c5a8c] focus:ring-1 focus:ring-[#2c5a8c]" 
                      rows="3"></textarea>
            <div class="flex justify-end mt-3">
                <button class="btn-primary px-6 py-2 rounded-xl text-white font-semibold">
                    Kirim Ulasan
                </button>
            </div>
        </div>
        @else
        <div class="bg-[#0a1928] rounded-xl p-6 text-center mb-6">
            <p class="text-gray-400">
                <a href="{{ route('login') }}" class="text-[#4a9eff] hover:underline font-semibold">Login</a> untuk memberikan ulasan
            </p>
        </div>
        @endauth

        <div class="space-y-4">
            <div class="bg-[#0a1928] rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-white">GamerPro</span>
                        <span class="text-yellow-400 text-sm">★★★★★</span>
                    </div>
                    <span class="text-gray-500 text-xs">2 hari yang lalu</span>
                </div>
                <p class="text-gray-300 text-sm">Game keren banget! Grafis mantap, gameplay seru. Recommended banget buat yang suka genre ini!</p>
            </div>
            <div class="bg-[#0a1928] rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-white">NewbieGamer</span>
                        <span class="text-yellow-400 text-sm">★★★★☆</span>
                    </div>
                    <span class="text-gray-500 text-xs">5 hari yang lalu</span>
                </div>
                <p class="text-gray-300 text-sm">Proses sewa mudah banget, download cepat. Pelayanannya ramah. Puas dengan layanannya!</p>
            </div>
            <div class="bg-[#0a1928] rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-white">GameMaster</span>
                        <span class="text-yellow-400 text-sm">★★★★★</span>
                    </div>
                    <span class="text-gray-500 text-xs">1 minggu yang lalu</span>
                </div>
                <p class="text-gray-300 text-sm">Worth it banget! Harga terjangkau, game lengkap. Bakal sewa lagi next time.</p>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-primary {
        background: linear-gradient(135deg, #1e3a5f 0%, #2c5a8c 100%);
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #2c5a8c 0%, #3a6ea5 100%);
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(0, 150, 255, 0.3);
    }
    .sticky {
        position: sticky;
        top: 100px;
    }
</style>
@endsection