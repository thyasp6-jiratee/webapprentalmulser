@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">My Dashboard</h1>
        <p class="text-gray-400 mt-2">Selamat datang kembali, {{ Auth::user()->name }}!</p>
    </div>

    <!-- My Active Rentals -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-white mb-4">Rental Aktif Saya</h2>
        @if($myRentals->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($myRentals as $rental)
                <div class="bg-[#0d2840] rounded-lg p-4 border border-[#1e3a5f]">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-bold text-white">{{ $rental->game->name }}</h3>
                        <span class="px-2 py-1 text-xs rounded-full 
                            @if($rental->status == 'active') bg-green-500 text-white
                            @elseif($rental->status == 'pending') bg-yellow-500 text-white
                            @else bg-gray-500 text-white @endif">
                            {{ ucfirst($rental->status) }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-400">
                        Sewa: {{ $rental->rental_date->format('d/m/Y') }}<br>
                        Expired: {{ $rental->expiry_date->format('d/m/Y') }}
                    </p>
                    @if($rental->status == 'approved' || $rental->status == 'active')
                    <a href="{{ $rental->game->download_link }}" target="_blank" class="mt-3 btn-primary block text-center px-4 py-2 rounded-lg text-white text-sm">
                        Download Game
                    </a>
                    @endif
                </div>
                @endforeach
            </div>
        @else
            <div class="bg-[#0d2840] rounded-lg p-8 text-center border border-[#1e3a5f]">
                <p class="text-gray-400">Belum ada rental aktif</p>
                <a href="{{ route('games.index') }}" class="mt-4 btn-primary inline-block px-6 py-2 rounded-lg text-white">
                    Browse Games
                </a>
            </div>
        @endif
    </div>

    <!-- Recommended Games -->
    <div>
        <h2 class="text-xl font-bold text-white mb-4">Game yang Tersedia</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($availableGames as $game)
            <div class="bg-[#0d2840] rounded-lg overflow-hidden card-glow border border-[#1e3a5f]">
                @if($game->cover_image)
                    <img src="{{ Storage::url($game->cover_image) }}" alt="{{ $game->name }}" class="w-full h-40 object-cover">
                @else
                    <div class="w-full h-40 bg-gradient-to-br from-[#1e3a5f] to-[#0a1928] flex items-center justify-center">
                        <span class="text-4xl">🎮</span>
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="font-bold text-white mb-2">{{ $game->name }}</h3>
                    <p class="text-[#4a9eff] font-bold mb-3">Rp {{ number_format($game->price_per_week, 0, ',', '.') }}/minggu</p>
                    <a href="{{ route('games.show', $game) }}" class="btn-primary block text-center px-4 py-2 rounded-lg text-white text-sm">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection