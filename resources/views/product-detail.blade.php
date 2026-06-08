@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-[#A08070] mb-8">
        <a href="{{ route('home') }}" class="hover:text-[#7D6B8A] transition-colors">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[9px]"></i>
        <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="hover:text-[#7D6B8A] transition-colors">{{ $product->category->name }}</a>
        <i class="fa-solid fa-chevron-right text-[9px]"></i>
        <span class="text-[#7D6151]">{{ $product->name }}</span>
    </div>

    <div class="grid md:grid-cols-2 gap-10 items-start">

        {{-- Image --}}
        <div class="rounded-3xl overflow-hidden bg-[#E8DDD0] aspect-square flex items-center justify-center shadow-md">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            @else
                <i class="fa-solid fa-key text-[#D4C5B0] text-8xl"></i>
            @endif
        </div>

        {{-- Info --}}
        <div>
            <span class="inline-block bg-[#E8DDD0] text-[#7D6151] text-xs font-semibold px-3 py-1 rounded-full mb-3">{{ $product->category->name }}</span>
            <h1 class="font-display text-3xl font-bold text-[#5C4033] mb-2">{{ $product->name }}</h1>
            <p class="text-[#7D6B8A] text-2xl font-bold mb-4">{{ $product->formatted_price }}</p>

            @if($product->description)
                <p class="text-[#A08070] text-sm leading-relaxed mb-5">{{ $product->description }}</p>
            @endif

            <div class="mb-6">
                @if($product->stock > 0)
                    <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-700 text-xs font-semibold px-3 py-1.5 rounded-full">
                        <i class="fa-solid fa-circle-check"></i> Stok tersedia ({{ $product->stock }} pcs)
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-700 text-xs font-semibold px-3 py-1.5 rounded-full">
                        <i class="fa-solid fa-circle-xmark"></i> Stok habis
                    </span>
                @endif
            </div>

            @if($product->stock > 0)
                @auth
                    <form method="POST" action="{{ route('cart.add', $product) }}" id="buyForm" class="space-y-4">
        @csrf
        {{-- Input hidden ini untuk membedakan beli langsung atau cuma tambah ke keranjang --}}
        <input type="hidden" name="buy_now" id="buy_now" value="0">
        
        <div class="flex items-center gap-3">
            <label class="text-sm font-medium text-[#5C4033]">Jumlah:</label>
            <div class="flex items-center border-2 border-[#E8DDD0] rounded-xl overflow-hidden">
                <button type="button" onclick="qtyChange(-1)"
                        class="px-4 py-2 bg-[#E8DDD0] hover:bg-[#D4C5B0] text-[#5C4033] font-bold transition-colors">−</button>
                <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->stock }}"
                       class="w-14 text-center py-2 bg-white border-0 outline-none text-sm font-semibold text-[#5C4033]">
                <button type="button" onclick="qtyChange(1)"
                        class="px-4 py-2 bg-[#E8DDD0] hover:bg-[#D4C5B0] text-[#5C4033] font-bold transition-colors">+</button>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            {{-- Tombol Keranjang: Submit biasa --}}
            <button type="submit" onclick="document.getElementById('buy_now').value='0'"
                    class="border-2 border-[#7D6151] text-[#7D6151] px-6 py-3 rounded-xl font-medium hover:bg-[#7D6151] hover:text-white transition-all flex items-center gap-2">
                <i class="fa-solid fa-cart-plus"></i> Tambah ke Keranjang
            </button>

            {{-- Tombol Beli Sekarang: Kita ubah value buy_now jadi 1 lalu submit --}}
            <button type="submit" onclick="document.getElementById('buy_now').value='1'"
                    class="bg-[#7D6151] text-white px-6 py-3 rounded-xl font-medium hover:bg-[#5C4033] transition-colors flex items-center gap-2">
                <i class="fa-solid fa-bolt"></i> Beli Sekarang
            </button>
        </div>
    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 bg-[#7D6151] text-white px-6 py-3 rounded-xl font-medium hover:bg-[#5C4033] transition-colors">
                        <i class="fa-solid fa-right-to-bracket"></i> Login untuk Membeli
                    </a>
                @endauth
            @endif

            <div class="mt-8 pt-6 border-t border-[#E8DDD0] space-y-2 text-xs text-[#A08070]">
                <div><i class="fa-solid fa-truck mr-2 text-[#7D6B8A]"></i> Pengiriman ke seluruh Indonesia</div>
                <div><i class="fa-solid fa-shield-halved mr-2 text-[#7D6B8A]"></i> Garansi kualitas handmade</div>
                <div><i class="fa-brands fa-whatsapp mr-2 text-green-500"></i> WhatsApp: +62 81268083024</div>
            </div>
        </div>
    </div>

    {{-- Related products --}}
    @if($relatedProducts->count())
    <div class="mt-16">
        <h2 class="font-display text-2xl font-bold text-[#5C4033] mb-6">Produk Serupa</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach($relatedProducts as $r)
            <div class="bg-white rounded-2xl overflow-hidden border border-[#E8DDD0] card-hover">
                <a href="{{ route('products.show', $r->slug) }}">
                    @if($r->image)
                        <img src="{{ asset('storage/' . $r->image) }}" alt="{{ $r->name }}" class="w-full aspect-square object-cover">
                    @else
                        <div class="w-full aspect-square flex items-center justify-center bg-[#E8DDD0]">
                            <i class="fa-solid fa-key text-[#D4C5B0] text-4xl"></i>
                        </div>
                    @endif
                    <div class="p-3">
                        <p class="text-xs font-medium text-[#5C4033] line-clamp-2 mb-1 hover:text-[#7D6B8A]">{{ $r->name }}</p>
                        <p class="text-[#7D6B8A] font-bold text-sm">{{ $r->formatted_price }}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

@push('scripts')
<script>
function qtyChange(d) {
    const el = document.getElementById('qty');
    el.value = Math.max(1, Math.min(parseInt(el.max), parseInt(el.value) + d));
}
</script>
@endpush
@endsection