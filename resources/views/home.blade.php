@extends('layouts.app')
@section('title', 'Beranda — KeyCraft Studio')

@push('styles')
<style>
    .hero {
        min-height: 440px;
        background:
linear-gradient(135deg, rgba(92,64,51,.6) 0%, rgba(78,63,88,.55) 100%),
url('{{ asset('images/hero.png') }}') center/cover no-repeat;
        display: flex; align-items: center; justify-content: center; text-align: center;
    }
    .cat-btn { padding:.45rem 1.1rem; border-radius:9999px; font-size:.85rem; font-weight:500; border:1.5px solid #D4C5B0; color:#7D6151; background:#fff; cursor:pointer; transition:all .2s; text-decoration:none; display:inline-block; }
    .cat-btn:hover, .cat-btn.active { background:#7D6B8A; color:#fff; border-color:#7D6B8A; }
    .product-img { width:100%; aspect-ratio:1; object-fit:cover; background:#E8DDD0; }
    .product-img-placeholder { width:100%; aspect-ratio:1; display:flex; align-items:center; justify-content:center; background:#E8DDD0; }
</style>
@endpush

@section('content')

{{-- HERO --}}
<div class="hero px-4">
    <div class="fade-up">
        <p class="text-white/70 text-xs tracking-[.25em] uppercase mb-3 font-medium">✦ Handmade with Love ✦</p>
        <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-4">
            Selamat datang di<br>
            <span class="text-rose-200">KeyCraft Studio</span>
        </h1>
        <p class="text-white/80 text-lg md:text-xl mb-8">Custom keychain sesuai selera kamu</p>
        <div class="flex flex-wrap gap-3 justify-center">
            <a href="#products" class="bg-[#7D6151] text-white px-7 py-3 rounded-full font-medium hover:bg-[#5C4033] transition-colors">
                <i class="fa-solid fa-magnifying-glass mr-2"></i>Lihat Produk
            </a>
            @auth
                <a href="{{ route('custom-orders.create') }}"
                   class="bg-white/20 backdrop-blur text-white border border-white/40 px-7 py-3 rounded-full font-medium hover:bg-white/30 transition-all">
                    <i class="fa-solid fa-palette mr-2"></i>Desain Sendiri
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="bg-white/20 backdrop-blur text-white border border-white/40 px-7 py-3 rounded-full font-medium hover:bg-white/30 transition-all">
                    <i class="fa-solid fa-palette mr-2"></i>Desain Sendiri
                </a>
            @endauth
        </div>
    </div>
</div>

{{-- PRODUCTS --}}
<section id="products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

    <div class="text-center mb-10">
        <p class="text-[#7D6B8A] text-xs font-medium tracking-widest uppercase mb-2">Koleksi Kami</p>
        <h2 class="font-display text-3xl md:text-4xl font-bold text-[#5C4033]">Produk Pilihan</h2>
    </div>

{{-- Category filter --}}
<div class="flex flex-wrap gap-2 mb-8 justify-center md:justify-start">
    {{-- Tambahkan #products di sini --}}
    <a href="{{ route('home') }}#products" 
       class="cat-btn {{ !request('category') ? 'active' : '' }}">
       Semua
    </a>

    @foreach($categories as $cat)
        {{-- Tambahkan #products di sini juga --}}
        <a href="{{ route('home', ['category' => $cat->slug]) }}#products"
           class="cat-btn {{ request('category') === $cat->slug ? 'active' : '' }}">
            {{ $cat->name }}
        </a>
    @endforeach
</div>

    {{-- Products grid --}}
    @if($products->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($products as $i => $product)
            <div class="bg-white rounded-2xl overflow-hidden border border-[#E8DDD0]/70 card-hover fade-up"
                 style="animation-delay:{{ $i * 0.04 }}s">
                <a href="{{ route('products.show', $product->slug) }}">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img rounded-t-2xl">
                    @else
                        <div class="product-img-placeholder rounded-t-2xl">
                            <i class="fa-solid fa-key text-[#D4C5B0] text-4xl"></i>
                        </div>
                    @endif
                </a>
                <div class="p-3">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <h3 class="text-xs font-medium text-[#5C4033] leading-snug mb-1 hover:text-[#7D6B8A] transition-colors line-clamp-2">
                            {{ $product->name }}
                        </h3>
                    </a>
                    <p class="text-[#7D6B8A] font-bold text-sm mb-3">{{ $product->formatted_price }}</p>

                    <div class="flex items-center gap-1.5">
                        @auth
                            <a href="{{ route('products.show', $product->slug) }}"
                               class="flex-1 bg-[#7D6151] text-white text-xs py-1.5 rounded-full text-center font-medium hover:bg-[#5C4033] transition-colors">
                                Buy
                            </a>
                            <form method="POST" action="{{ route('cart.add', $product) }}">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit"
                                        class="border-2 border-[#7D6151] text-[#7D6151] text-xs px-2 py-1.5 rounded-full hover:bg-[#7D6151] hover:text-white transition-all flex items-center gap-1">
                                    <i class="fa-solid fa-plus text-[10px]"></i>
                                    <i class="fa-solid fa-cart-shopping text-[10px]"></i>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                               class="flex-1 bg-[#7D6151] text-white text-xs py-1.5 rounded-full text-center font-medium hover:bg-[#5C4033] transition-colors">
                                Buy
                            </a>
                            <a href="{{ route('login') }}"
                               class="border-2 border-[#7D6151] text-[#7D6151] text-xs px-2 py-1.5 rounded-full hover:bg-[#7D6151] hover:text-white transition-all flex items-center gap-1">
                                <i class="fa-solid fa-plus text-[10px]"></i>
                                <i class="fa-solid fa-cart-shopping text-[10px]"></i>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-20">
            <i class="fa-solid fa-box-open text-[#D4C5B0] text-6xl mb-4 block"></i>
            <p class="text-[#A08070] font-display text-xl">Belum ada produk di kategori ini</p>
        </div>
    @endif
</section>

{{-- CUSTOM ORDER CTA --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14">
    <div class="bg-[#E8DDD0] rounded-3xl p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-6 border border-[#D4C5B0]">
        <div>
            <h3 class="font-display text-2xl md:text-3xl font-bold text-[#5C4033] mb-2">
                Ajukan custom keychain dengan ide desain sendiri
            </h3>
            <p class="text-[#A08070] text-sm md:text-base leading-relaxed">
                Dimulai dari bahan, warna, bentuk, dan aksesori — kami wujudkan impianmu!
            </p>
        </div>
        @auth
            <a href="{{ route('custom-orders.create') }}"
               class="flex-shrink-0 bg-[#5C4033] text-cream px-8 py-4 rounded-2xl font-medium hover:bg-[#7D6151] transition-colors flex items-center gap-2 shadow-md whitespace-nowrap">
                <i class="fa-solid fa-user-pen text-lg"></i> Desain Sendiri
            </a>
        @else
            <a href="{{ route('login') }}"
               class="flex-shrink-0 bg-[#5C4033] text-cream px-8 py-4 rounded-2xl font-medium hover:bg-[#7D6151] transition-colors flex items-center gap-2 shadow-md whitespace-nowrap" style="color:#F5F0E8;">
                <i class="fa-solid fa-user-pen text-lg"></i> Desain Sendiri
            </a>
        @endauth
    </div>
</section>

@endsection