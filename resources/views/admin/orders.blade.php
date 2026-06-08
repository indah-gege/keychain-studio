@extends('layouts.admin')
@section('title', 'Manajemen Pesanan')
@section('breadcrumb', 'Admin / Pesanan')

@section('content')
<div class="space-y-5">
    {{-- Filter --}}
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.orders.index') }}"
           class="px-4 py-2 text-xs font-medium rounded-xl transition-all {{ !request('status') ? 'bg-sidebar text-white' : 'bg-white text-brown border border-beige hover:bg-beige' }}">
            Semua
        </a>
        @foreach(['pending' => 'Pending', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $label)
        <a href="{{ route('admin.orders.index', ['status' => $val]) }}"
           class="px-4 py-2 text-xs font-medium rounded-xl transition-all {{ request('status') === $val ? 'bg-sidebar text-white' : 'bg-white text-brown border border-beige hover:bg-beige' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-beige/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-beige/40 border-b border-beige">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">No. Order</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Pelanggan</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Total</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Pembayaran</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Status</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Tanggal</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-beige">
                    @forelse($orders as $order)
                    <tr class="table-row">
                        <td class="px-5 py-4 font-mono text-xs font-semibold text-dusty">{{ $order->order_number }}</td>
                        <td class="px-5 py-4">
                            <p class="font-medium text-brown-dark text-sm">{{ $order->user->name }}</p>
                            <p class="text-xs text-brown-light">{{ $order->customer_phone }}</p>
                        </td>
                        <td class="px-5 py-4 font-semibold text-brown-dark">{{ $order->formatted_total }}</td>
                        <td class="px-5 py-4">
                            @php
                                $pc = match($order->payment_status) {
                                    'verified' => 'bg-green-100 text-green-700',
                                    'rejected' => 'bg-red-100 text-red-700',
                                    default    => 'bg-yellow-100 text-yellow-700',
                                };
                                $pl = match($order->payment_status) {
                                    'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', default => 'Menunggu',
                                };
                            @endphp
                            <span class="badge {{ $pc }}">{{ $pl }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span>
                        </td>
                        <td class="px-5 py-4 text-xs text-brown-light">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-4">
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="text-xs bg-beige text-brown px-3 py-1.5 rounded-lg hover:bg-sand transition-colors font-medium">
                                Detail <i class="fa-solid fa-arrow-right ml-1"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-brown-light">
                            <i class="fa-solid fa-box-open text-sand text-3xl mb-2 block"></i>
                            Tidak ada pesanan ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
        <div class="px-5 py-4 border-t border-beige">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection