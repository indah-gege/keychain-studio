<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — KeyCraft Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'DM Sans', sans-serif; background: #F5F0E8; }
        .form-input { width:100%; border:1.5px solid #E8DDD0; border-radius:.75rem; padding:.75rem 1rem; font-size:.9rem; color:#5C4033; background:#fff; outline:none; transition:border-color .2s, box-shadow .2s; }
        .form-input:focus { border-color:#7D6B8A; box-shadow:0 0 0 3px rgba(125,107,138,.12); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                <div class="w-12 h-12 rounded-full bg-[#E8DDD0] flex items-center justify-center shadow">
                    <i class="fa-solid fa-key text-[#7D6151] text-xl"></i>
                </div>
                <div class="text-left">
                    <div style="font-family:'Playfair Display',serif;" class="text-2xl font-bold text-[#5C4033]">
                        Key<span class="text-[#7D6B8A]">Craft</span>
                    </div>
                    <div class="text-[10px] tracking-widest text-[#A08070] uppercase">Studio</div>
                </div>
            </a>
            <p class="mt-4 text-[#7D6151] text-sm">Masuk ke akun kamu</p>
        </div>

        <div class="bg-white rounded-3xl shadow-lg border border-[#E8DDD0] p-8">
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-[#5C4033] mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="form-input" placeholder="kamu@email.com">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-medium text-[#5C4033] mb-1.5">Password</label>
                    <input type="password" name="password" required
                           class="form-input" placeholder="••••••••">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember --}}
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember"
                           class="w-4 h-4 rounded border-[#D4C5B0] text-[#7D6B8A]">
                    <label for="remember" class="text-sm text-[#A08070]">Ingat saya</label>
                </div>

                <button type="submit"
                        class="w-full bg-[#7D6151] text-white py-3 rounded-xl font-medium hover:bg-[#5C4033] transition-colors">
                    Masuk
                </button>
            </form>

            <p class="text-center text-sm text-[#A08070] mt-5">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-[#7D6B8A] font-semibold hover:underline">Daftar sekarang</a>
            </p>

            {{-- Demo credentials --}}
            <div class="mt-5 p-4 bg-[#F5F0E8] rounded-2xl text-xs text-[#A08070] space-y-1">
                <p class="font-semibold text-[#7D6151] mb-1">Demo Akun:</p>
                <p><strong>Admin:</strong> admin@keycraft.com / rahasia123</p>
                <p><strong>User:</strong> user@keycraft.com / password</p>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('home') }}" class="text-sm text-[#A08070] hover:text-[#7D6151] transition-colors">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>