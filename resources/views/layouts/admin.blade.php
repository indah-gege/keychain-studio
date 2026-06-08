<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — KeyCraft Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#F5F0E8', beige: '#E8DDD0', sand: '#D4C5B0',
                        'brown-dark': '#5C4033', 'brown': '#7D6151', 'brown-light': '#A08070',
                        'dusty-dark': '#5E4F6B', 'dusty': '#7D6B8A', 'dusty-light': '#9E8DAB',
                        'sidebar': '#3D3044',
                    },
                    fontFamily: { display: ['"Playfair Display"', 'serif'], body: ['"DM Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'DM Sans', sans-serif; background: #EDE8E0; }
        .sidebar-link {
            display: flex; align-items: center; gap: .65rem;
            padding: .6rem .9rem; border-radius: .7rem;
            font-size: .875rem; font-weight: 500; color: #C4B5D0;
            transition: all .2s; margin-bottom: .15rem;
        }
        .sidebar-link:hover { background: rgba(255,255,255,.1); color: #fff; }
        .sidebar-link.active { background: rgba(255,255,255,.15); color: #fff; }
        .sidebar-link .icon { width: 1.1rem; text-align: center; font-size: .9rem; }
        .stat-card { background: #fff; border-radius: 1.1rem; padding: 1.4rem; box-shadow: 0 2px 12px rgba(60,40,30,.07); transition: transform .2s, box-shadow .2s; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(60,40,30,.11); }
        .badge { display:inline-flex; align-items:center; padding:.18rem .65rem; border-radius:9999px; font-size:.72rem; font-weight:600; }
        .form-input { width:100%; border:1.5px solid #E8DDD0; border-radius:.75rem; padding:.65rem 1rem; font-size:.875rem; color:#5C4033; background:#FDFAF6; transition:border-color .2s, box-shadow .2s; outline:none; }
        .form-input:focus { border-color:#7D6B8A; box-shadow:0 0 0 3px rgba(125,107,138,.12); }
        .btn-admin { display:inline-flex; align-items:center; gap:.4rem; background:#3D3044; color:#fff; padding:.5rem 1.1rem; border-radius:.75rem; font-size:.85rem; font-weight:500; transition:background .2s; }
        .btn-admin:hover { background:#5E4F6B; }
        .btn-save { display:inline-flex; align-items:center; gap:.4rem; background:#7D6151; color:#fff; padding:.55rem 1.3rem; border-radius:.75rem; font-size:.875rem; font-weight:500; transition:background .2s; }
        .btn-save:hover { background:#5C4033; }
        .btn-danger { display:inline-flex; align-items:center; gap:.4rem; background:#fee2e2; color:#dc2626; padding:.45rem .9rem; border-radius:.65rem; font-size:.8rem; font-weight:500; transition:background .2s; border:none; cursor:pointer; }
        .btn-danger:hover { background:#fecaca; }
        .btn-edit { display:inline-flex; align-items:center; gap:.4rem; background:#E8DDD0; color:#5C4033; padding:.45rem .9rem; border-radius:.65rem; font-size:.8rem; font-weight:500; transition:background .2s; }
        .btn-edit:hover { background:#D4C5B0; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }
        .fade-up { animation: fadeUp .4s ease both; }
        tbody tr { transition: background .15s; }
        tbody tr:hover { background: #faf7f3; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex">

{{-- ═══════════════════ SIDEBAR ═══════════════════ --}}
<aside class="w-56 min-h-screen flex-shrink-0 flex flex-col" style="background:#3D3044;">

{{-- Logo --}}
<div class="p-6 border-b border-white/10 flex flex-col items-center justify-center">
    <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-3">
        
        {{-- Area Logo Gambar --}}
        {{-- Atur ukuran box di sini (misal: w-20 h-20) atau biarkan mengikuti ukuran gambar --}}
        <div class="overflow-hidden rounded-2xl flex items-center justify-center shadow-lg bg-white/50 p-2">
            <img src="{{ asset('images/logo.png') }}" 
                 alt="KeyCraft Logo" 
                 {{-- 
                    CUSTOM UKURAN: 
                    Ganti nilai 80px di bawah ini sesuai keinginanmu.
                    Kamu bisa atur width saja agar height-nya otomatis (auto) supaya tidak gepeng.
                 --}}
                 style="width: 200px; height: auto;" 
                 class="object-contain">
        </div>
    </a>
</div>

    {{-- Nav --}}
    <nav class="flex-1 p-3 overflow-y-auto">
        <div class="text-[10px] text-white/30 uppercase tracking-widest px-2 mb-2 mt-1">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge icon"></i> Dashboard
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
            <i class="fa-solid fa-tag icon"></i> Produk
        </a> 

        <a href="{{ route('admin.categories.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
            <i class="fa-solid fa-layer-group icon"></i> Kategori
        </a>

        <a href="{{ route('admin.orders.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
            <i class="fa-solid fa-box icon"></i> Pesanan
            @php $pendingCount = \App\Models\Order::where('order_status','pending')->count() @endphp
            @if($pendingCount > 0)
                <span class="ml-auto bg-red-400 text-white text-[10px] font-bold rounded-full px-1.5 py-0.5 leading-none">{{ $pendingCount }}</span>
            @endif
        </a>

        <a href="{{ route('admin.custom-orders.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.custom-orders*') ? 'active' : '' }}">
            <i class="fa-solid fa-palette icon"></i> Custom Order
            @php $pendingCustom = \App\Models\CustomOrder::where('status','pending')->count() @endphp
            @if($pendingCustom > 0)
                <span class="ml-auto bg-yellow-400 text-white text-[10px] font-bold rounded-full px-1.5 py-0.5 leading-none">{{ $pendingCustom }}</span>
            @endif
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="fa-solid fa-users icon"></i> Pelanggan
        </a>

        <div class="border-t border-white/10 mt-3 pt-3">
            <a href="{{ route('home') }}" target="_blank"
               class="sidebar-link">
                <i class="fa-solid fa-globe icon"></i> Lihat Website
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left text-red-300 hover:text-red-200">
                    <i class="fa-solid fa-right-from-bracket icon"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    {{-- User info --}}
    <div class="p-4 border-t border-white/10">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-user text-white text-xs"></i>
            </div>
            <div class="min-w-0">
                <div class="text-white text-xs font-medium truncate">{{ auth()->user()->name }}</div>
                <div class="text-white/40 text-[10px]">Administrator</div>
            </div>
        </div>
    </div>
</aside>

{{-- ═══════════════════ MAIN ═══════════════════ --}}
<div class="flex-1 flex flex-col min-h-screen overflow-hidden">

    {{-- Top bar --}}
    <header class="bg-white border-b border-beige px-6 py-3.5 flex items-center justify-between sticky top-0 z-40 shadow-sm flex-shrink-0">
        <div>
            <h1 class="font-display font-bold text-brown-dark text-xl">@yield('title', 'Dashboard')</h1>
            <div class="text-[11px] text-brown-light flex items-center gap-1 mt-0.5">
                <i class="fa-solid fa-house text-[9px]"></i>
                <span>@yield('breadcrumb', 'Admin / Dashboard')</span>
            </div>
        </div>
        <div class="text-xs text-brown-light hidden sm:block">
            <i class="fa-regular fa-calendar mr-1"></i>
            {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
        </div>
    </header>

    {{-- Flash messages --}}
    @if(session('success'))
        <div id="flash" class="mx-6 mt-5 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-2 text-sm fade-up">
            <i class="fa-solid fa-circle-check text-green-500 flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="ml-auto text-green-400 hover:text-green-600"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif
    @if(session('error'))
        <div id="flash" class="mx-6 mt-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center gap-2 text-sm fade-up">
            <i class="fa-solid fa-circle-exclamation text-red-500 flex-shrink-0"></i>
            <span>{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="ml-auto text-red-400 hover:text-red-600"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    {{-- Content --}}
    <main class="flex-1 p-6 overflow-y-auto">
        @yield('content')
    </main>
</div>

<script>
    setTimeout(() => document.getElementById('flash')?.remove(), 4500);
</script>
@stack('scripts')
</body>
</html>