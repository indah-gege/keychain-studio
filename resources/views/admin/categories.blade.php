@extends('layouts.admin')
@section('title', 'Manajemen Kategori')
@section('breadcrumb', 'Admin / Kategori')

@section('content')
<div class="grid md:grid-cols-5 gap-6">

    {{-- Add Category Form --}}
    <div class="md:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-beige/60 p-6 sticky top-24">
            <h3 class="font-display font-bold text-xl text-brown-dark mb-5">Tambah Kategori</h3>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-brown mb-1.5">Nama Kategori <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Manik-manik"
                           class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/30">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-brown mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="3" placeholder="Deskripsi singkat kategori..."
                              class="w-full border border-beige rounded-xl px-4 py-3 text-sm text-brown-dark focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty bg-cream/30 resize-none">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn-primary w-full py-3">
                    <i class="fa-solid fa-plus mr-2"></i> Tambah Kategori
                </button>
            </form>
        </div>
    </div>

    {{-- Categories List --}}
    <div class="md:col-span-3 space-y-3">
        @forelse($categories as $cat)
        <div class="bg-white rounded-2xl shadow-sm border border-beige/60 p-5" x-data="{ editing: false }">
            <div x-show="!editing" class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-beige flex items-center justify-center">
                        <i class="fa-solid fa-layer-group text-dusty"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-brown-dark">{{ $cat->name }}</p>
                        @if($cat->description)
                        <p class="text-xs text-brown-light">{{ $cat->description }}</p>
                        @endif
                        <p class="text-xs text-brown-light mt-0.5">{{ $cat->products_count }} produk</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="toggleEdit{{ $cat->id }}()" class="text-xs bg-beige text-brown px-3 py-1.5 rounded-lg hover:bg-sand transition-colors font-medium">
                        <i class="fa-solid fa-pencil mr-1"></i>Edit
                    </button>
                    <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus kategori ini? Produk dalam kategori ini juga akan terhapus!')"
                                class="text-xs bg-red-50 text-red-500 px-3 py-1.5 rounded-lg hover:bg-red-100 transition-colors font-medium">
                            <i class="fa-solid fa-trash mr-1"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>

            {{-- Edit form (hidden by default) --}}
            <div id="editForm{{ $cat->id }}" class="hidden">
                <form method="POST" action="{{ route('admin.categories.update', $cat) }}" class="space-y-3">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-brown mb-1">Nama</label>
                        <input type="text" name="name" value="{{ $cat->name }}" required
                               class="w-full border border-beige rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-brown mb-1">Deskripsi</label>
                        <input type="text" name="description" value="{{ $cat->description }}"
                               class="w-full border border-beige rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dusty/30 focus:border-dusty">
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="toggleEdit{{ $cat->id }}()"
                                class="text-sm text-brown-light hover:text-brown transition-colors px-3 py-2">Batal</button>
                        <button type="submit" class="btn-primary text-sm px-4 py-2">
                            <i class="fa-solid fa-check mr-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function toggleEdit{{ $cat->id }}() {
                const form = document.getElementById('editForm{{ $cat->id }}');
                form.classList.toggle('hidden');
            }
        </script>
        @empty
        <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-beige">
            <i class="fa-solid fa-layer-group text-sand text-4xl mb-3 block"></i>
            <p class="text-brown-light">Belum ada kategori. Tambahkan di form kiri.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection