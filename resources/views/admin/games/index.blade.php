@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-white">Manajemen Game</h1>
        <a href="{{ route('admin.games.create') }}" class="btn-primary px-4 py-2 rounded-lg text-white">
            + Tambah Game
        </a>
    </div>

    <div class="bg-[#0d2840] rounded-lg overflow-hidden border border-[#1e3a5f]">
        <table class="min-w-full divide-y divide-[#1e3a5f]">
            <thead class="bg-[#0a1928]">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Game</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Harga/Minggu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Stock</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#1e3a5f]">
                @foreach($games as $game)
                <tr class="hover:bg-[#0a1928]/50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            @if($game->cover_image)
                                <img src="{{ Storage::url($game->cover_image) }}" alt="{{ $game->name }}" class="w-10 h-10 object-cover rounded">
                            @else
                                <div class="w-10 h-10 bg-[#1e3a5f] rounded flex items-center justify-center">🎮</div>
                            @endif
                            <div class="text-sm font-medium text-white">{{ $game->name }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                        Rp {{ number_format($game->price_per_week, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                        {{ $game->stock }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $game->is_active ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                            {{ $game->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.games.edit', $game) }}" class="text-[#4a9eff] hover:text-blue-300 mr-3">✏️ Edit</a>
                        <form action="{{ route('admin.games.destroy', $game) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('Yakin ingin menghapus game {{ $game->name }}?')">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $games->links() }}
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
</style>
@endsection