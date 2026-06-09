@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Admin Dashboard</h1>
        <p class="text-gray-400 mt-2">Selamat datang, {{ Auth::user()->name }}!</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-[#0d2840] rounded-lg p-6 border border-[#1e3a5f] card-glow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Total Games</p>
                    <p class="text-3xl font-bold text-white">{{ $totalGames }}</p>
                </div>
                <div class="text-4xl">🎮</div>
            </div>
        </div>

        <div class="bg-[#0d2840] rounded-lg p-6 border border-[#1e3a5f] card-glow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Active Rentals</p>
                    <p class="text-3xl font-bold text-white">{{ $activeRentals }}</p>
                </div>
                <div class="text-4xl">📀</div>
            </div>
        </div>

        <div class="bg-[#0d2840] rounded-lg p-6 border border-[#1e3a5f] card-glow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Pending Rentals</p>
                    <p class="text-3xl font-bold text-white">{{ $pendingRentals }}</p>
                </div>
                <div class="text-4xl">⏳</div>
            </div>
        </div>

        <div class="bg-[#0d2840] rounded-lg p-6 border border-[#1e3a5f] card-glow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Revenue</p>
                    <p class="text-3xl font-bold text-white">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="text-4xl">💰</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-[#0d2840] rounded-lg p-6 border border-[#1e3a5f]">
            <h2 class="text-xl font-bold text-white mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('admin.games.create') }}" class="btn-primary block text-center px-4 py-2 rounded-lg text-white">
                    + Tambah Game Baru
                </a>
                <a href="{{ route('admin.rentals.pending') }}" class="bg-[#1e3a5f] hover:bg-[#2c5a8c] block text-center px-4 py-2 rounded-lg text-white transition">
                    📋 Lihat Pending Rentals
                </a>
                <a href="{{ route('admin.games.index') }}" class="bg-[#1e3a5f] hover:bg-[#2c5a8c] block text-center px-4 py-2 rounded-lg text-white transition">
                    🎮 Kelola Game
                </a>
            </div>
        </div>

        <div class="bg-[#0d2840] rounded-lg p-6 border border-[#1e3a5f]">
            <h2 class="text-xl font-bold text-white mb-4">Recent Activities</h2>
            <div class="text-gray-400 text-center py-8">
                Belum ada aktivitas terbaru
            </div>
        </div>
    </div>
</div>
@endsection