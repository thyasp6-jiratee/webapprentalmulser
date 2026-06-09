@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Search Section -->
    <div class="mb-8">
        <form method="GET" action="{{ route('games.index') }}" class="flex gap-4">
            <input type="text" name="search" placeholder="Cari game..." 
                   class="flex-1 bg-[#0d2840] border border-[#1e3a5f] rounded-lg px-4 py-2 text-white placeholder-gray-400 focus:outline-none focus:border-[#2c5a8c]"
                   value="{{ request('search') }}">
            <button type="submit" class="btn-primary px-6 py-2 rounded-lg text-white">
                🔍 Search
            </button>
        </form>
    </div>

    <!-- Games Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($games as $game)
        <div class="bg-[#0d2840] rounded-lg overflow-hidden card-glow border border-[#1e3a5f]">
            @if($game->cover_image)
                <img src="{{ Storage::url($game->cover_image) }}" alt="{{ $game->name }}" class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-gradient-to-br from-[#1e3a5f] to-[#0a1928] flex items-center justify-center">
                    <span class="text-4xl">🎮</span>
                </div>
            @endif
            
            <div class="p-4">
                <h3 class="text-xl font-bold text-white mb-2">{{ $game->name }}</h3>
                <p class="text-gray-400 text-sm mb-3 line-clamp-2">{{ $game->description }}</p>
                <div class="flex justify-between items-center mb-3">
                    <span class="text-[#4a9eff] font-bold">Rp {{ number_format($game->price_per_week, 0, ',', '.') }}/minggu</span>
                    <span class="text-gray-400 text-sm">📦 Stock: {{ $game->stock }}</span>
                </div>
                <a href="{{ route('games.show', $game) }}" class="btn-primary block text-center px-4 py-2 rounded-lg text-white">
                    Lihat Detail
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center text-gray-400 py-12">
            Tidak ada game yang ditemukan.
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $games->links() }}
    </div>
</div>
@endsection