@extends('layouts.admin')
@section('title', 'Dashboard')
@section('breadcrumb', 'Admin / Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat-card fade-in" style="animation-delay:.05s">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs text-brown-light font-medium uppercase tracking-wider">Total Penjualan</p>
                    <p class="font-display text-2xl font-bold text-brown-dark mt-1">Rp {{ number_format($totalSales/1000, 0, ',', '.') }}.000</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center">
                    <i class="fa-solid fa-coins text-green-500 text-lg"></i>
                </div>
            </div>
            <p class="text-xs text-green-600 font-medium"><i class="fa-solid fa-circle-check mr-1"></i>Pembayaran terverifikasi</p>
        </div>

        <div class="stat-card fade-in" style="animation-delay:.1s">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs text-brown-light font-medium uppercase tracking-wider">Pesanan Baru</p>
                    <p class="font-display text-2xl font-bold text-brown-dark mt-1">{{ $newOrders }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-yellow-50 flex items-center justify-center">
                    <i class="fa-solid fa-box text-yellow-500 text-lg"></i>
                </div>
            </div>
            <p class="text-xs text-yellow-600 font-medium"><i class="fa-solid fa-clock mr-1"></i>Menunggu diproses</p>
        </div>

        <div class="stat-card fade-in" style="animation-delay:.15s">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs text-brown-light font-medium uppercase tracking-wider">Total Produk</p>
                    <p class="font-display text-2xl font-bold text-brown-dark mt-1">{{ $totalProducts }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="fa-solid fa-tag text-blue-500 text-lg"></i>
                </div>
            </div>
            <p class="text-xs text-blue-600 font-medium"><i class="fa-solid fa-store mr-1"></i>Produk aktif</p>
        </div>

        <div class="stat-card fade-in" style="animation-delay:.2s">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="text-xs text-brown-light font-medium uppercase tracking-wider">Pelanggan</p>
                    <p class="font-display text-2xl font-bold text-brown-dark mt-1">{{ $totalCustomers }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center">
                    <i class="fa-solid fa-users text-purple-500 text-lg"></i>
                </div>
            </div>
            <p class="text-xs text-purple-600 font-medium"><i class="fa-solid fa-user-check mr-1"></i>User terdaftar</p>
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="bg-white rounded-2xl shadow-sm border border-beige/60 overflow-hidden fade-in" style="animation-delay:.25s">
        <div class="px-6 py-4 border-b border-beige flex items-center justify-between">
            <h2 class="font-display font-bold text-xl text-brown-dark">Pesanan Terbaru</h2>
            <a href="{{ route('orders.index') }}" class="text-sm text-dusty hover:text-dusty-dark font-medium transition-colors">
                Lihat Semua <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div> 

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-beige/40">
                        <th class="text-left px-6 py-3 text-xs font-semibold text-brown uppercase tracking-wider">No</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Pelanggan</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Nama Produk</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Harga</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Status</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-beige">
                    @forelse($recentOrders as $i => $order)
                    <tr class="table-row">
                        <td class="px-6 py-4 text-brown-light font-medium">{{ $i + 1 }}</td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium text-brown-dark">{{ $order->user->name }}</p>
                                <p class="text-xs text-brown-light">{{ $order->order_number }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-brown-dark">
                            {{ $order->items->pluck('product_name')->take(1)->join(', ') }}
                            @if($order->items->count() > 1)
                                <span class="text-brown-light text-xs"> +{{ $order->items->count()-1 }} lainnya</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-semibold text-dusty">{{ $order->formatted_total }}</td>
                        <td class="px-6 py-4">
                            <span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="text-xs text-dusty hover:text-dusty-dark font-medium">
                                Detail <i class="fa-solid fa-arrow-right ml-0.5"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-brown-light">
                            <i class="fa-solid fa-inbox text-sand text-3xl mb-2 block"></i>
                            Belum ada pesanan masuk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="grid sm:grid-cols-3 gap-4 fade-in" style="animation-delay:.3s">
        <a href="{{ route('admin.products.create') }}" class="bg-white rounded-2xl p-5 shadow-sm border border-beige/60 flex items-center gap-4 card-hover group">
            <div class="w-12 h-12 rounded-xl bg-dusty/10 flex items-center justify-center group-hover:bg-dusty group-hover:text-white transition-all">
                <i class="fa-solid fa-plus text-dusty group-hover:text-white text-lg transition-colors"></i>
            </div>
            <div>
                <p class="font-semibold text-brown-dark text-sm">Tambah Produk</p>
                <p class="text-xs text-brown-light">Upload produk baru</p>
            </div>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="bg-white rounded-2xl p-5 shadow-sm border border-beige/60 flex items-center gap-4 card-hover group">
            <div class="w-12 h-12 rounded-xl bg-yellow-50 flex items-center justify-center group-hover:bg-yellow-400 transition-all">
                <i class="fa-solid fa-box text-yellow-500 group-hover:text-white text-lg transition-colors"></i>
            </div>
            <div>
                <p class="font-semibold text-brown-dark text-sm">Kelola Pesanan</p>
                <p class="text-xs text-brown-light">Verifikasi pembayaran</p>
            </div>
        </a>
        <a href="{{ route('admin.custom-orders.index') }}" class="bg-white rounded-2xl p-5 shadow-sm border border-beige/60 flex items-center gap-4 card-hover group">
            <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center group-hover:bg-purple-400 transition-all">
                <i class="fa-solid fa-palette text-purple-500 group-hover:text-white text-lg transition-colors"></i>
            </div>
            <div>
                <p class="font-semibold text-brown-dark text-sm">Custom Order</p>
                <p class="text-xs text-brown-light">Review permintaan custom</p>
            </div>
        </a>
    </div>

</div>
@endsection