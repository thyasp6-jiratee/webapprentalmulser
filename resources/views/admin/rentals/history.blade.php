@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">History Transaksi</h1>
        <p class="text-gray-400 mt-2">Riwayat semua peminjaman game</p>
    </div>

    @if(isset($rentals) && $rentals->count() > 0)
        <div class="bg-[#0d2840] rounded-xl border border-[#1e3a5f] overflow-hidden shadow-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#1e3a5f]">
                    <thead class="bg-[#0a1928]">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Game</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Tgl Sewa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Expired</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Harga</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e3a5f]">
                        @foreach($rentals as $rental)
                        <tr class="hover:bg-[#0a1928]/50 transition">
                            <td class="px-6 py-4 text-sm text-white">#{{ $rental->id }}</td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-white font-medium">{{ $rental->user->name }}</div>
                                <div class="text-xs text-gray-400">{{ $rental->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-white">{{ $rental->game->name }}</td>
                            <td class="px-6 py-4 text-sm text-white">{{ $rental->rental_date->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm text-white">{{ $rental->expiry_date->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm text-[#4a9eff] font-medium">
                                Rp {{ number_format($rental->game->price_per_week, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full
                                    @if($rental->status == 'active') bg-green-500/20 text-green-400
                                    @elseif($rental->status == 'pending') bg-yellow-500/20 text-yellow-400
                                    @elseif($rental->status == 'expired') bg-gray-500/20 text-gray-400
                                    @elseif($rental->status == 'rejected') bg-red-500/20 text-red-400
                                    @elseif($rental->status == 'approved') bg-blue-500/20 text-blue-400
                                    @else bg-gray-500/20 text-gray-400 @endif">
                                    @if($rental->status == 'active') ✅ Aktif
                                    @elseif($rental->status == 'pending') ⏳ Pending
                                    @elseif($rental->status == 'expired') ⏰ Kadaluarsa
                                    @elseif($rental->status == 'rejected') ❌ Ditolak
                                    @elseif($rental->status == 'approved') 👍 Disetujui
                                    @else {{ ucfirst($rental->status) }} @endif
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $rentals->links() }}
        </div>
    @else
        <div class="bg-[#0d2840] rounded-xl p-12 text-center border border-[#1e3a5f]">
            <div class="text-6xl mb-4">📭</div>
            <h3 class="text-xl font-bold text-white mb-2">Belum Ada Transaksi</h3>
            <p class="text-gray-400">Belum ada peminjaman game yang terjadi</p>
        </div>
    @endif
</div>
@endsection