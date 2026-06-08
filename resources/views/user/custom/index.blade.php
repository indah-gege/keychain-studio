@extends('layouts.app')
@section('title', 'Custom Order Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-display text-3xl font-bold text-brown-dark">Custom Order Saya</h1>
            <p class="text-brown-light text-sm mt-1">Riwayat pengajuan custom keychain</p>
        </div>
        <a href="{{ route('custom-orders.create') }}" class="btn-primary">
            <i class="fa-solid fa-plus mr-1"></i> Buat Custom Baru
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl p-16 text-center shadow-sm border border-beige">
            <i class="fa-solid fa-palette text-sand text-6xl mb-4"></i>
            <h3 class="font-display text-2xl font-bold text-brown-dark mb-2">Belum Ada Custom Order</h3>
            <p class="text-brown-light mb-6">Wujudkan keychain impianmu sekarang!</p>
            <a href="{{ route('custom-orders.create') }}" class="btn-primary px-8 py-3">Buat Custom Order</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
            <div class="bg-white rounded-2xl shadow-sm border border-beige/60 p-6 card-hover">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="font-semibold text-brown-dark text-sm">{{ $order->order_number }}</span>
                            <span class="badge {{ $order->status_badge['class'] }}">{{ $order->status_badge['label'] }}</span>
                        </div>
                        <div class="grid sm:grid-cols-3 gap-3 text-sm">
                            <div>
                                <p class="text-xs text-brown-light mb-0.5">Bahan</p>
                                <p class="font-medium text-brown-dark">{{ $order->material }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-brown-light mb-0.5">Warna</p>
                                <p class="font-medium text-brown-dark">{{ $order->color }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-brown-light mb-0.5">Bentuk</p>
                                <p class="font-medium text-brown-dark">{{ $order->shape }}</p>
                            </div>
                        </div>
                        @if($order->description)
                        <p class="text-sm text-brown-light mt-3 line-clamp-2">{{ $order->description }}</p>
                        @endif
                        @if($order->admin_notes)
                        <div class="mt-3 bg-beige/50 rounded-xl px-4 py-3 text-sm border border-beige">
                            <p class="text-xs text-brown-light mb-1 font-medium"><i class="fa-solid fa-comment text-dusty mr-1"></i> Catatan Admin</p>
                            <p class="text-brown-dark">{{ $order->admin_notes }}</p>
                        </div>
                        @endif
                    </div>
                    <div class="text-right flex-shrink-0">
                        @if($order->estimated_price)
                            <p class="text-xs text-brown-light mb-1">Estimasi Harga</p>
                            <p class="font-bold text-dusty text-xl">Rp {{ number_format($order->estimated_price, 0, ',', '.') }}</p>
                        @else
                            <p class="text-xs text-brown-light italic">Harga belum ditentukan</p>
                        @endif
                        <p class="text-xs text-brown-light mt-2">{{ $order->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection