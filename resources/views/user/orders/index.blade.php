@extends('layouts.app')
@section('title', 'Riwayat Pesanan')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-display text-3xl font-bold text-brown-dark">Riwayat Pesanan</h1>
            <p class="text-brown-light text-sm mt-1">Semua pesanan kamu di KeyCraft Studio</p>
        </div>
        <a href="{{ route('home') }}" class="btn-outline text-sm">
            <i class="fa-solid fa-plus mr-1"></i> Belanja Lagi
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl p-16 text-center shadow-sm border border-beige">
            <i class="fa-solid fa-box-open text-sand text-6xl mb-4"></i>
            <h3 class="font-display text-2xl font-bold text-brown-dark mb-2">Belum Ada Pesanan</h3>
            <p class="text-brown-light mb-6">Yuk mulai belanja keychain cantik!</p>
            <a href="{{ route('home') }}" class="btn-primary px-8 py-3">Mulai Belanja</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
            <div class="bg-white rounded-2xl shadow-sm border border-beige/60 overflow-hidden card-hover">
                <div class="px-6 py-4 border-b border-beige flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-box text-dusty"></i>
                        <div>
                            <p class="font-semibold text-brown-dark text-sm">{{ $order->order_number }}</p>
                            <p class="text-xs text-brown-light">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span>
                        @php
                            $payBadge = match($order->payment_status) {
                                'verified' => 'bg-green-100 text-green-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                default    => 'bg-yellow-100 text-yellow-700',
                            };
                            $payLabel = match($order->payment_status) {
                                'verified' => 'Pembayaran Terverifikasi',
                                'rejected' => 'Pembayaran Ditolak',
                                default    => 'Menunggu Verifikasi',
                            };
                        @endphp
                        <span class="badge {{ $payBadge }}">{{ $payLabel }}</span>
                    </div>
                </div>
                <div class="px-6 py-4 flex flex-wrap items-center justify-between gap-4">
                    <div class="space-y-1">
                        @foreach($order->items->take(2) as $item)
                            <p class="text-sm text-brown-dark">{{ $item->product_name }} <span class="text-brown-light">×{{ $item->quantity }}</span></p>
                        @endforeach
                        @if($order->items->count() > 2)
                            <p class="text-xs text-brown-light">+{{ $order->items->count() - 2 }} item lainnya</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xs text-brown-light">Total Pembayaran</p>
                            <p class="font-bold text-dusty text-lg">{{ $order->formatted_total }}</p>
                        </div>
                        <a href="{{ route('orders.show', $order) }}" class="btn-outline text-xs px-4 py-2">
                            Detail <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection