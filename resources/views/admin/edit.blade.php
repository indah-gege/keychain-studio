@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('breadcrumb', 'Admin / Produk / Edit')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-beige/60 p-6">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-brown mb-1.5">Nama Produk <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                           class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/30">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-brown mb-1.5">Kategori <span class="text-red-400">*</span></label>
                    <select name="category_id" required
                            class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/30">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-brown mb-1.5">Harga (Rp) <span class="text-red-400">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0"
                           class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/30">
                </div>

                <div>
                    <label class="block text-sm font-medium text-brown mb-1.5">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0"
                           class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/30">
                </div>

                <div>
                    <label class="block text-sm font-medium text-brown mb-1.5">Status</label>
                    <select name="is_active"
                            class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/30">
                        <option value="1" {{ old('is_active', $product->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active', $product->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-brown mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="4"
                              class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/30 resize-none">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-brown mb-1.5">Foto Produk</label>
                    @if($product->image)
                    <div class="mb-3 flex items-center gap-3 bg-beige/40 rounded-xl p-3">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                             class="w-16 h-16 rounded-xl object-cover">
                        <div>
                            <p class="text-sm font-medium text-brown-dark">Foto saat ini</p>
                            <p class="text-xs text-brown-light">Upload baru untuk mengganti</p>
                        </div>
                    </div>
                    @endif
                    <div class="border-2 border-dashed border-beige rounded-2xl p-5 text-center hover:border-dusty transition-colors relative">
                        <input type="file" name="image" id="productImage" accept="image/*"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <div id="imgPreview" class="hidden mb-3">
                            <img id="imgPreviewSrc" src="" alt="Preview" class="mx-auto max-h-40 rounded-xl">
                        </div>
                        <div id="imgPlaceholder">
                            <i class="fa-solid fa-camera text-sand text-3xl mb-2"></i>
                            <p class="text-brown-light text-sm">Klik untuk upload foto baru</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.products.index') }}" class="btn-outline flex-1 text-center py-3">Batal</a>
                <button type="submit" class="btn-primary flex-1 py-3">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Perbarui Produk
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('productImage').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = ev => {
            document.getElementById('imgPreviewSrc').src = ev.target.result;
            document.getElementById('imgPreview').classList.remove('hidden');
            document.getElementById('imgPlaceholder').classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
@endsection