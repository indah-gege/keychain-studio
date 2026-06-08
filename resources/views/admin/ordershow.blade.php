@extends('layouts.admin')
@section('title', 'Detail Pesanan')
@section('breadcrumb', 'Admin / Pesanan / Detail')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">

    {{-- Main Detail --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Order Info --}}
        <div class="bg-white rounded-2xl shadow-sm border border-beige/60 p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-display font-bold text-xl text-brown-dark">{{ $order->order_number }}</h3>
                <span class="badge {{ $order->status_badge['class'] }} text-sm">{{ $order->status_badge['label'] }}</span>
            </div>
            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-xs text-brown-light mb-0.5">Pelanggan</p>
                    <p class="font-medium text-brown-dark">{{ $order->user->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-brown-light mb-0.5">Tanggal Pesanan</p>
                    <p class="font-medium text-brown-dark">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-brown-light mb-0.5">Nama Penerima</p>
                    <p class="font-medium text-brown-dark">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-brown-light mb-0.5">Nomor HP</p>
                    <p class="font-medium text-brown-dark">{{ $order->customer_phone }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-xs text-brown-light mb-0.5">Alamat Pengiriman</p>
                    <p class="font-medium text-brown-dark">{{ $order->customer_address }}</p>
                </div>
                @if($order->notes)
                <div class="sm:col-span-2">
                    <p class="text-xs text-brown-light mb-0.5">Catatan</p>
                    <p class="font-medium text-brown-dark">{{ $order->notes }}</p>
                </div>
                @endif
                <div>
                    <p class="text-xs text-brown-light mb-0.5">Metode Pembayaran</p>
                    <p class="font-medium text-brown-dark">{{ $order->payment_method === 'transfer' ? 'Transfer Bank' : 'COD' }}</p>
                </div>
            </div>
        </div>

        {{-- Order Items --}}
        <div class="bg-white rounded-2xl shadow-sm border border-beige/60 p-6">
            <h3 class="font-display font-bold text-xl text-brown-dark mb-4">Item Pesanan</h3>
            <div class="space-y-4">
                @foreach($order->items as $item)
                <div class="flex gap-4 items-center py-3 border-b border-beige last:border-0">
                    @if($item->product && $item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}" class="w-14 h-14 rounded-xl object-cover bg-beige flex-shrink-0">
                    @else
                        <div class="w-14 h-14 rounded-xl bg-beige flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-key text-sand"></i>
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
                <span class="text-dusty text-xl">{{ $order->formatted_total }}</span>
            </div>
        </div>

        {{-- Bukti Pembayaran --}}
        @if($order->payment_proof)
        <div class="bg-white rounded-2xl shadow-sm border border-beige/60 p-6">
            <h3 class="font-display font-bold text-xl text-brown-dark mb-4">Bukti Pembayaran</h3>
            <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran"
                 class="rounded-2xl max-h-80 object-cover border border-beige">
        </div>
        @endif
    </div>

    {{-- Update Status Sidebar --}}
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-beige/60 p-6 sticky top-24">
            <h3 class="font-display font-bold text-xl text-brown-dark mb-5">Update Status</h3>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="space-y-4">
                @csrf @method('PATCH')

                <div>
                    <label class="block text-sm font-medium text-brown mb-1.5">Status Pesanan</label>
                    <select name="order_status" class="w-full border border-beige rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty">
                        @foreach(['pending' => 'Pending', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $val => $label)
                            <option value="{{ $val }}" {{ $order->order_status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-brown mb-1.5">Status Pembayaran</label>
                    <select name="payment_status" class="w-full border border-beige rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty">
                        <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="verified" {{ $order->payment_status === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                        <option value="rejected" {{ $order->payment_status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary w-full py-3">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan
                </button>
            </form>

            <div class="mt-5 pt-5 border-t border-beige">
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $order->customer_phone) }}?text=Halo {{ urlencode($order->customer_name) }}, pesanan kamu {{ $order->order_number }} sedang kami proses."
                   target="_blank"
                   class="flex items-center justify-center gap-2 w-full py-3 bg-green-50 text-green-700 rounded-xl text-sm font-medium hover:bg-green-100 transition-colors">
                    <i class="fa-brands fa-whatsapp text-lg"></i> Hubungi via WhatsApp
                </a>
            </div>

            <a href="{{ route('admin.orders.index') }}" class="block text-center mt-4 text-sm text-brown-light hover:text-brown transition-colors">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke daftar
            </a>
        </div>
    </div>
</div>
@endsection