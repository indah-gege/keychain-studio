@extends('layouts.admin')
@section('title', 'Manajemen Produk')
@section('breadcrumb', 'Admin / Produk')

@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between">
        <p class="text-brown-light text-sm">{{ $products->total() }} produk terdaftar</p>
        <a href="{{ route('admin.products.create') }}" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Produk
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-beige/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-beige/40 border-b border-beige">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Produk</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Kategori</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Harga</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Stok</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Status</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-beige">
                    @forelse($products as $product)
                    <tr class="table-row">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                         class="w-12 h-12 rounded-xl object-cover bg-beige flex-shrink-0">
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-beige flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-key text-sand text-lg"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-medium text-brown-dark line-clamp-1">{{ $product->name }}</p>
                                    <p class="text-xs text-brown-light line-clamp-1">{{ Str::limit($product->description, 40) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="badge bg-beige text-brown">{{ $product->category->name }}</span>
                        </td>
                        <td class="px-5 py-4 font-semibold text-dusty">{{ $product->formatted_price }}</td>
                        <td class="px-5 py-4">
                            @if($product->stock > 0)
                                <span class="badge bg-green-100 text-green-700">{{ $product->stock }}</span>
                            @else
                                <span class="badge bg-red-100 text-red-700">Habis</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if($product->is_active)
                                <span class="badge bg-green-100 text-green-700"><i class="fa-solid fa-circle-check mr-1 text-xs"></i>Aktif</span>
                            @else
                                <span class="badge bg-gray-100 text-gray-600">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="text-xs bg-beige text-brown px-3 py-1.5 rounded-lg hover:bg-sand transition-colors font-medium">
                                    <i class="fa-solid fa-pencil mr-1"></i>Edit
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus produk ini?')"
                                            class="text-xs bg-red-50 text-red-500 px-3 py-1.5 rounded-lg hover:bg-red-100 transition-colors font-medium">
                                        <i class="fa-solid fa-trash mr-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-brown-light">
                            <i class="fa-solid fa-box-open text-sand text-3xl mb-2 block"></i>
                            Belum ada produk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
        <div class="px-5 py-4 border-t border-beige">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection