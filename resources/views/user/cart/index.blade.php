@extends('layouts.app')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="font-display text-3xl font-bold text-[#5C4033] mb-2">Keranjang Belanja</h1>
    <p class="text-[#A08070] text-sm mb-8">{{ $carts->count() }} item</p>

    @if($carts->isEmpty())
        <div class="bg-white rounded-3xl p-16 text-center border border-[#E8DDD0] shadow-sm">
            <i class="fa-solid fa-cart-shopping text-[#D4C5B0] text-6xl mb-4 block"></i>
            <h3 class="font-display text-2xl font-bold text-[#5C4033] mb-2">Keranjang Kosong</h3>
            <p class="text-[#A08070] mb-6">Belum ada produk, yuk mulai belanja!</p>
            <a href="{{ route('home') }}" class="bg-[#7D6151] text-white px-8 py-3 rounded-full font-medium hover:bg-[#5C4033] transition-colors inline-block">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="grid lg:grid-cols-3 gap-6">

            {{-- Items --}}
            <div class="lg:col-span-2 space-y-3">
                @foreach($carts as $cart)
                <div class="bg-white rounded-2xl p-4 flex gap-4 items-center border border-[#E8DDD0]/60 shadow-sm card-hover">
                    <a href="{{ route('products.show', $cart->product->slug) }}" class="flex-shrink-0">
                        @if($cart->product->image)
                            <img src="{{ asset('storage/' . $cart->product->image) }}" alt="{{ $cart->product->name }}"
                                 class="w-20 h-20 rounded-xl object-cover bg-[#E8DDD0]">
                        @else
                            <div class="w-20 h-20 rounded-xl bg-[#E8DDD0] flex items-center justify-center">
                                <i class="fa-solid fa-key text-[#D4C5B0] text-2xl"></i>
                            </div>
                        @endif
                    </a>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-medium text-[#5C4033] text-sm line-clamp-2 hover:text-[#7D6B8A] transition-colors">
                            <a href="{{ route('products.show', $cart->product->slug) }}">{{ $cart->product->name }}</a>
                        </h3>
                        <p class="text-[#7D6B8A] font-bold text-sm mt-1">{{ $cart->product->formatted_price }}</p>
                        <p class="text-xs text-[#A08070] mt-0.5">
                            Subtotal: <span class="font-semibold text-[#5C4033]">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</span>
                        </p>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        {{-- Update qty --}}
                        <form method="POST" action="{{ route('cart.update', $cart) }}">
                            @csrf @method('PATCH')
                            <div class="flex items-center border-2 border-[#E8DDD0] rounded-xl overflow-hidden">
                                <button type="submit" name="quantity" value="{{ max(1, $cart->quantity - 1) }}"
                                        class="px-2.5 py-1.5 bg-[#E8DDD0] hover:bg-[#D4C5B0] text-[#5C4033] text-xs font-bold transition-colors">−</button>
                                <span class="px-3 py-1.5 text-sm font-semibold text-[#5C4033]">{{ $cart->quantity }}</span>
                                <button type="submit" name="quantity" value="{{ $cart->quantity + 1 }}"
                                        class="px-2.5 py-1.5 bg-[#E8DDD0] hover:bg-[#D4C5B0] text-[#5C4033] text-xs font-bold transition-colors">+</button>
                            </div>
                        </form>
                        {{-- Delete --}}
                        <form method="POST" action="{{ route('cart.destroy', $cart) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-400 hover:text-red-600 transition-colors flex items-center gap-1"
                                    onclick="return confirm('Hapus item ini?')">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl p-6 border border-[#E8DDD0]/60 shadow-sm sticky top-24">
                    <h3 class="font-display text-xl font-bold text-[#5C4033] mb-5">Ringkasan</h3>
                    <div class="space-y-2.5 text-sm mb-5 max-h-52 overflow-y-auto pr-1">
                        @foreach($carts as $cart)
                        <div class="flex justify-between text-[#A08070]">
                            <span class="truncate pr-2">{{ $cart->product->name }} ×{{ $cart->quantity }}</span>
                            <span class="flex-shrink-0 text-[#7D6151] font-medium">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="border-t border-[#E8DDD0] pt-4 mb-5">
                        <div class="flex justify-between">
                            <span class="font-display text-lg font-bold text-[#5C4033]">Total</span>
                            <span class="font-bold text-[#7D6B8A] text-lg">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <a href="{{ route('checkout.form') }}"
                       class="block w-full bg-[#7D6151] text-white text-center py-3.5 rounded-xl font-medium hover:bg-[#5C4033] transition-colors">
                        <i class="fa-solid fa-credit-card mr-2"></i> Checkout
                    </a>
                    <a href="{{ route('home') }}" class="block text-center mt-3 text-sm text-[#A08070] hover:text-[#7D6B8A] transition-colors">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Lanjut Belanja
                    </a>
                </div>
            </div>

        </div>
    @endif
</div>
@endsection