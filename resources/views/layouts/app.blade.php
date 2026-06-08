<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KeyCraft Studio')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream:  '#F5F0E8',
                        beige:  '#E8DDD0',
                        sand:   '#D4C5B0',
                        'brown-dark':  '#5C4033',
                        'brown':       '#7D6151',
                        'brown-light': '#A08070',
                        'dusty-dark':  '#5E4F6B',
                        'dusty':       '#7D6B8A',
                        'dusty-light': '#9E8DAB',
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'serif'],
                        body:    ['"DM Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --logo-width: 170px;
            --logo-height: 64px;
            --footer-logo-width: 280px;
            --footer-logo-height: 96px;
        }
        body { font-family: 'DM Sans', sans-serif; background-color: #F5F0E8; }
        .brand-logo { width: var(--logo-width); height: var(--logo-height); object-fit: contain; }
        .footer-logo { width: var(--footer-logo-width); height: var(--footer-logo-height); object-fit: contain; }
        .card-hover { transition: transform .25s, box-shadow .25s; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(92,64,51,.13); }
        @keyframes fadeUp { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:translateY(0); } }
        .fade-up { animation: fadeUp .5s ease both; }
        .nav-link { position:relative; color:#5C4033; font-weight:500; transition:color .2s; }
        .nav-link::after { content:''; position:absolute; bottom:-2px; left:0; right:0; width:0; height:2px; background:#7D6B8A; border-radius:2px; transition:width .3s; }
        .nav-link:hover { color:#7D6B8A; }
        .nav-link:hover::after, .nav-link.active::after { width:100%; }
        .nav-link.active { color:#7D6B8A; }
        .btn-brown { display:inline-flex; align-items:center; gap:.4rem; background:#7D6151; color:#fff; padding:.5rem 1.2rem; border-radius:9999px; font-size:.85rem; font-weight:500; transition:background .2s; }
        .btn-brown:hover { background:#5C4033; }
        .btn-outline-brown { display:inline-flex; align-items:center; gap:.4rem; border:1.5px solid #7D6151; color:#7D6151; padding:.45rem 1.2rem; border-radius:9999px; font-size:.85rem; font-weight:500; transition:all .2s; }
        .btn-outline-brown:hover { background:#7D6151; color:#fff; }
        .badge { display:inline-flex; align-items:center; padding:.2rem .65rem; border-radius:9999px; font-size:.72rem; font-weight:600; }
        .form-input { width:100%; border:1.5px solid #E8DDD0; border-radius:.75rem; padding:.7rem 1rem; font-size:.875rem; color:#5C4033; background:#FDFAF6; transition:border-color .2s, box-shadow .2s; outline:none; }
        .form-input:focus { border-color:#7D6B8A; box-shadow:0 0 0 3px rgba(125,107,138,.12); }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen">

{{-- ═══════════════════════════ NAVBAR ═══════════════════════════ --}}
<nav class="sticky top-0 z-50 bg-cream/95 backdrop-blur-md border-b border-sand/60 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="brand-logo">
            </a>

            {{-- Desktop nav --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a>
            </div>

            {{-- Right side --}}
            <div class="flex items-center gap-3">
                @auth
                    {{-- Cart badge --}}
                    @php $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity') @endphp
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-brown hover:text-dusty transition-colors">
                        <i class="fa-solid fa-cart-shopping text-xl"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-0.5 -right-0.5 w-5 h-5 bg-dusty text-white text-[10px] font-bold rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>

                    {{-- User dropdown --}}
                    <div class="relative group">
                        <button class="flex items-center gap-2 text-brown hover:text-dusty transition-colors">
                            <div class="w-8 h-8 rounded-full bg-beige border-2 border-sand flex items-center justify-center">
                                <i class="fa-solid fa-user text-brown text-xs"></i>
                            </div>
                            <span class="hidden sm:block text-sm font-medium max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-xs hidden sm:block"></i>
                        </button>

                        <div class="absolute right-0 top-full mt-2 w-56 bg-white rounded-2xl shadow-xl border border-beige py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="px-4 py-2 border-b border-beige mb-1">
                                <p class="text-xs font-semibold text-brown-dark truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-brown-light truncate">{{ auth()->user()->email }}</p>
                            </div>

                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-brown hover:bg-cream hover:text-dusty transition-colors">
                                    <i class="fa-solid fa-gauge w-4 text-dusty"></i> Admin Panel
                                </a>
                                <div class="border-t border-beige my-1"></div>
                            @endif

                            <a href="{{ route('orders.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-brown hover:bg-cream hover:text-dusty transition-colors">
                                <i class="fa-solid fa-box w-4 text-brown-light"></i> Pesanan Saya
                            </a>
                            <a href="{{ route('custom-orders.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-brown hover:bg-cream hover:text-dusty transition-colors">
                                <i class="fa-solid fa-palette w-4 text-brown-light"></i> Custom Order
                            </a>

                            <div class="border-t border-beige my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center gap-2.5 w-full px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors">
                                    <i class="fa-solid fa-right-from-bracket w-4"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('cart.index') }}" onclick="event.preventDefault(); window.location='{{ route('login') }}'"
                       class="p-2 text-brown hover:text-dusty transition-colors relative">
                        <i class="fa-solid fa-cart-shopping text-xl"></i>
                    </a>
                    <a href="{{ route('login') }}" class="btn-outline-brown text-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-brown text-sm hidden sm:inline-flex">Daftar</a>
                @endauth

                <button id="mobileMenuBtn" class="md:hidden p-2 text-brown">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div id="mobileMenu" class="hidden md:hidden pb-4 pt-2 border-t border-beige space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-xl text-brown hover:bg-beige font-medium text-sm">Beranda</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-xl text-brown hover:bg-beige font-medium text-sm">Contact Us</a>
        </div>
    </div>
</nav>

{{-- Flash Messages --}}
@if(session('success'))
<div id="flash-s" class="fixed top-20 right-4 z-50 max-w-sm bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-2xl shadow-lg flex items-center gap-2 fade-up text-sm">
    <i class="fa-solid fa-circle-check text-green-500 flex-shrink-0"></i>
    <span>{{ session('success') }}</span>
    <button onclick="this.parentElement.remove()" class="ml-2 text-green-400 hover:text-green-600"><i class="fa-solid fa-xmark"></i></button>
</div>
@endif
@if(session('error'))
<div id="flash-e" class="fixed top-20 right-4 z-50 max-w-sm bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl shadow-lg flex items-center gap-2 fade-up text-sm">
    <i class="fa-solid fa-circle-exclamation text-red-500 flex-shrink-0"></i>
    <span>{{ session('error') }}</span>
    <button onclick="this.parentElement.remove()" class="ml-2 text-red-400 hover:text-red-600"><i class="fa-solid fa-xmark"></i></button>
</div>
@endif

<main>
    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="bg-brown-dark text-cream mt-16">
    <div class="max-w-7xl mx-auto px-4 py-12 grid md:grid-cols-3 gap-8">
        <div>
            <div class="mb-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="footer-logo">
            </div>
            <p class="text-sand text-sm leading-relaxed">Custom keychain handmade berkualitas sesuai selera kamu. Dibuat dengan cinta dan kreativitas.</p>
        </div>
        <div>
            <h4 class="font-display font-semibold text-lg mb-3">Hubungi Kami</h4>
            <div class="space-y-2 text-sand text-sm">
                <div class="flex items-center gap-2"><i class="fa-brands fa-whatsapp text-green-400 w-4"></i> +62 81268083024</div>
                <div class="flex items-center gap-2"><i class="fa-solid fa-clock text-dusty-light w-4"></i> 08.00 – 21.00 WIB</div>
            </div>
        </div>
        <div>
            <h4 class="font-display font-semibold text-lg mb-3">Temukan Kami</h4>
            <div class="flex gap-2 text-sand text-sm">
                <i class="fa-solid fa-location-dot text-dusty-light w-4 mt-0.5 flex-shrink-0"></i>
                <span>Jl. Dr. Mansyur, Simpang USU<br>Medan, Sumatera Utara</span>
            </div>
        </div>
    </div>
    <div class="border-t border-brown text-center py-4 text-xs text-sand">
        © {{ date('Y') }} KeyCraft Studio — All rights reserved
    </div>
</footer>

<script>
    document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    });
    setTimeout(() => {
        document.getElementById('flash-s')?.remove();
        document.getElementById('flash-e')?.remove();
    }, 4500);
</script>
@stack('scripts')
</body>
</html>