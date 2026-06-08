@extends('layouts.app')
@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="flex items-center gap-3 mb-8">
        <a href="{{ route('orders.index') }}" class="text-brown-light hover:text-dusty transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="font-display text-3xl font-bold text-brown-dark">Detail Pesanan</h1>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        {{-- Main Info --}}
        <div class="md:col-span-2 space-y-5">

            {{-- Status Card --}}
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-beige/60">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display font-bold text-xl text-brown-dark">{{ $order->order_number }}</h3>
                    <span class="badge {{ $order->status_badge['class'] }} text-sm">{{ $order->status_badge['label'] }}</span>
                </div>

                {{-- Progress --}}
                <div class="flex items-center gap-1 mb-6">
                    @php
                        $steps = ['pending' => 0, 'processing' => 1, 'completed' => 2];
                        $currentStep = $steps[$order->order_status] ?? 0;
                        $labels = ['Pesanan Diterima', 'Sedang Diproses', 'Selesai'];
                        $icons = ['fa-clock', 'fa-gear', 'fa-check'];
                    @endphp
                    @foreach($labels as $i => $label)
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs mb-1
                                {{ $i <= $currentStep ? 'bg-dusty text-white' : 'bg-beige text-brown-light' }}">
                                <i class="fa-solid {{ $icons[$i] }}"></i>
                            </div>
                            <span class="text-xs text-center {{ $i <= $currentStep ? 'text-dusty font-medium' : 'text-brown-light' }}">{{ $label }}</span>
                        </div>
                        @if($i < count($labels) - 1)
                            <div class="flex-1 h-0.5 {{ $i < $currentStep ? 'bg-dusty' : 'bg-beige' }} mb-5"></div>
                        @endif
                    @endforeach
                </div>

                <div class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-brown-light text-xs mb-0.5">Tanggal Pesanan</p>
                        <p class="font-medium text-brown-dark">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-brown-light text-xs mb-0.5">Metode Pembayaran</p>
                        <p class="font-medium text-brown-dark capitalize">{{ $order->payment_method === 'transfer' ? 'Transfer Bank' : 'COD' }}</p>
                    </div>
                    <div>
                        <p class="text-brown-light text-xs mb-0.5">Status Pembayaran</p>
                        @php
                            $payBadge = match($order->payment_status) {
                                'verified' => 'bg-green-100 text-green-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                default    => 'bg-yellow-100 text-yellow-700',
                            };
                            $payLabel = match($order->payment_status) {
                                'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', default => 'Menunggu',
                            };
                        @endphp
                        <span class="badge {{ $payBadge }}">{{ $payLabel }}</span>
                    </div>
                    @if($order->notes)
                    <div>
                        <p class="text-brown-light text-xs mb-0.5">Catatan</p>
                        <p class="font-medium text-brown-dark">{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Order Items --}}
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-beige/60">
                <h3 class="font-display font-bold text-xl text-brown-dark mb-4">Item Pesanan</h3>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex gap-4 items-center py-3 border-b border-beige last:border-0">
                        @if($item->product && $item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" class="w-16 h-16 rounded-xl object-cover bg-beige flex-shrink-0">
                        @else
                            <div class="w-16 h-16 rounded-xl bg-beige flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-key text-sand text-xl"></i>
                            </div>
                        @endif
                        <div class="flex-1">
                            <p class="font-medium text-brown-dark text-sm">{{ $item->product_name }}</p>
                            <p class="text-xs text-brown-light">Rp {{ number_format($item->price, 0, ',', '.') }} × {{ $item->quantity }}</p>
                        </div>
                        <p class="font-semibold text-brown-dark text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                </div>
                <div class="border-t border-beige pt-4 mt-4 flex justify-between font-bold">
                    <span class="font-display text-lg text-brown-dark">Total</span>
                    <span class="text-dusty text-lg">{{ $order->formatted_total }}</span>
                </div>
            </div>

            {{-- Bukti Pembayaran --}}
            @if($order->payment_proof)
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-beige/60">
                <h3 class="font-display font-bold text-xl text-brown-dark mb-4">Bukti Pembayaran</h3>
                <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran"
                     class="rounded-xl max-h-72 object-cover border border-beige">
            </div>
            @endif
        </div>

        {{-- Sidebar: Alamat --}}
        <div class="md:col-span-1">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-beige/60">
                <h3 class="font-display font-bold text-xl text-brown-dark mb-4">Pengiriman</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-brown-light text-xs mb-0.5">Nama</p>
                        <p class="font-medium text-brown-dark">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-brown-light text-xs mb-0.5">Nomor HP</p>
                        <p class="font-medium text-brown-dark">{{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <p class="text-brown-light text-xs mb-0.5">Alamat</p>
                        <p class="font-medium text-brown-dark leading-relaxed">{{ $order->customer_address }}</p>
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-beige">
                    <a href="https://wa.me/6281268083024?text=Halo, saya ingin menanyakan pesanan {{ $order->order_number }}"
                       target="_blank"
                       class="btn-primary w-full text-center py-3 text-sm block">
                        <i class="fa-brands fa-whatsapp mr-2"></i> Hubungi Admin
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection