@extends('layouts.app')
@section('title', 'Custom Keychain')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="text-center mb-10">
        <p class="text-dusty text-sm font-medium tracking-widest uppercase mb-2">✦ Eksklusif ✦</p>
        <h1 class="font-display text-4xl font-bold text-brown-dark mb-3">Desain Keychain Kamu</h1>
        <p class="text-brown-light leading-relaxed">Ceritakan ide desainmu dan kami akan mewujudkannya menjadi keychain handmade yang unik!</p>
    </div>

    <div class="bg-white rounded-3xl p-8 shadow-sm border border-beige/60">
        <form method="POST" action="{{ route('custom-orders.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid sm:grid-cols-2 gap-5">
                {{-- Bahan --}}
                <div>
                    <label class="block text-sm font-medium text-brown mb-2">Bahan <span class="text-red-400">*</span></label>
                    <select name="material" required
                            class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/50 appearance-none">
                        <option value="">-- Pilih Bahan --</option>
                        <option value="Manik-manik" {{ old('material')==='Manik-manik' ? 'selected' : '' }}>Manik-manik</option>
                        <option value="Tali Kur" {{ old('material')==='Tali Kur' ? 'selected' : '' }}>Tali Kur</option>
                        <option value="Kawat Bulu" {{ old('material')==='Kawat Bulu' ? 'selected' : '' }}>Kawat Bulu</option>
                        <option value="Flannel" {{ old('material')==='Flannel' ? 'selected' : '' }}>Flannel</option>
                        <option value="Kombinasi" {{ old('material')==='Kombinasi' ? 'selected' : '' }}>Kombinasi</option>
                    </select>
                    @error('material')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Warna --}}
                <div>
                    <label class="block text-sm font-medium text-brown mb-2">Warna <span class="text-red-400">*</span></label>
                    <input type="text" name="color" value="{{ old('color') }}" required
                           placeholder="Contoh: Pastel pink, Biru navy, Pelangi..."
                           class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/50">
                    @error('color')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Bentuk --}}
                <div>
                    <label class="block text-sm font-medium text-brown mb-2">Bentuk <span class="text-red-400">*</span></label>
                    <input type="text" name="shape" value="{{ old('shape') }}" required
                           placeholder="Contoh: Bintang, Hati, Huruf nama, Karakter..."
                           class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/50">
                    @error('shape')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Aksesori --}}
                <div>
                    <label class="block text-sm font-medium text-brown mb-2">Aksesori (opsional)</label>
                    <input type="text" name="accessory" value="{{ old('accessory') }}"
                           placeholder="Contoh: Tassel, Pita, Pompom, Charms..."
                           class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/50">
                    @error('accessory')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-medium text-brown mb-2">Deskripsi Detail <span class="text-red-400">*</span></label>
                <textarea name="description" rows="5" required
                          placeholder="Ceritakan lebih detail tentang keychain yang kamu inginkan. Contoh: tema, ukuran, referensi, untuk hadiah atau personal, dll..."
                          class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/50 resize-none">{{ old('description') }}</textarea>
                @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Gambar Referensi --}}
            <div>
                <label class="block text-sm font-medium text-brown mb-2">Gambar Referensi (opsional)</label>
                <div class="border-2 border-dashed border-beige rounded-2xl p-6 text-center hover:border-dusty transition-colors cursor-pointer relative">
                    <input type="file" name="reference_image" id="refImage" accept="image/*"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <div id="refPreview" class="hidden mb-3">
                        <img id="refPreviewImg" src="" alt="Preview" class="mx-auto max-h-40 rounded-xl">
                    </div>
                    <div id="refPlaceholder">
                        <i class="fa-solid fa-cloud-arrow-up text-sand text-4xl mb-2"></i>
                        <p class="text-brown-light text-sm">Klik atau drag & drop gambar referensi</p>
                        <p class="text-xs text-sand mt-1">JPG, PNG — Maks 2MB</p>
                    </div>
                </div>
                @error('reference_image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Info Box --}}
            <div class="bg-beige/50 rounded-xl p-4 text-sm text-brown-light border border-beige">
                <p class="font-medium text-brown-dark mb-1"><i class="fa-solid fa-circle-info text-dusty mr-2"></i>Informasi Custom Order</p>
                <ul class="space-y-1 text-xs">
                    <li>• Admin akan menghubungi kamu dalam 1×24 jam setelah order diterima</li>
                    <li>• Estimasi harga akan diberikan setelah admin mengkonfirmasi</li>
                    <li>• Proses pembuatan 3–7 hari kerja tergantung kompleksitas</li>
                </ul>
            </div>

<div class="flex gap-4 pt-4">
    {{-- Tombol Batal --}}
    <a href="{{ route('home') }}" 
       class="flex-1 text-center py-3.5 rounded-2xl font-semibold border-2 border-red-100 text-red-400 hover:bg-red-500 hover:text-white hover:border-red-500 transition-all duration-300">
        <i class="fa-solid fa-xmark mr-2"></i> Batal
    </a>

    {{-- Tombol Kirim Custom Order --}}
    <button type="submit" 
            class="flex-[2] py-3.5 rounded-2xl font-bold bg-[#7D6151] text-white hover:bg-[#5C4033] shadow-md shadow-[#7D6151]/20 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
        <i class="fa-solid fa-paper-plane mr-2 text-sm"></i> Kirim Custom Order
    </button>
</div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('refImage').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            document.getElementById('refPreviewImg').src = ev.target.result;
            document.getElementById('refPreview').classList.remove('hidden');
            document.getElementById('refPlaceholder').classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
@endsection