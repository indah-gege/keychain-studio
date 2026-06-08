@extends('layouts.admin')
@section('title', 'Detail Custom Order')
@section('breadcrumb', 'Admin / Custom Order / Detail')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-beige/60 overflow-hidden">
            <div class="px-6 py-4 border-b border-beige/60 flex justify-between items-center bg-beige/10">
                <h3 class="font-bold text-brown-dark text-lg">Informasi Pesanan</h3>
                <span class="badge {{ $customOrder->status_badge['class'] }}">{{ $customOrder->status_badge['label'] }}</span>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs text-brown-light uppercase tracking-wider font-semibold">No. Order</p>
                        <p class="font-mono text-dusty font-bold">{{ $customOrder->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-brown-light uppercase tracking-wider font-semibold">Tanggal Pesan</p>
                        <p class="text-brown-dark font-medium">{{ $customOrder->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-brown-light uppercase tracking-wider font-semibold">Bahan</p>
                        <span class="inline-block mt-1 badge bg-beige text-brown">{{ $customOrder->material }}</span>
                    </div>
                    <div>
                        <p class="text-xs text-brown-light uppercase tracking-wider font-semibold">Warna & Bentuk</p>
                        <p class="text-brown-dark font-medium">{{ $customOrder->color }} — {{ $customOrder->shape }}</p>
                    </div>
                </div>

                <div class="mt-8">
                    <p class="text-xs text-brown-light uppercase tracking-wider font-semibold mb-2">Catatan Tambahan</p>
                    <div class="bg-beige/20 p-4 rounded-xl border border-beige/40 text-brown-dark italic">
                        "{{ $customOrder->note ?? 'Tidak ada catatan tambahan.' }}"
                    </div>
                </div>

                @if($customOrder->reference_image)
                <div class="mt-8">
                    <p class="text-xs text-brown-light uppercase tracking-wider font-semibold mb-3">Referensi Gambar</p>
                    <div class="w-48 h-48 rounded-xl overflow-hidden border border-beige shadow-sm">
                        <img src="{{ asset('storage/' . $customOrder->reference_image) }}" class="w-full h-full object-cover" alt="Reference">
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-beige/60 p-6">
            <h3 class="font-bold text-brown-dark mb-4 text-sm uppercase">Pelanggan</h3>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-sand rounded-full flex items-center justify-center text-brown-dark font-bold">
                    {{ substr($customOrder->user->name, 0, 1) }}
                </div>
                <div>
                    <p class="font-bold text-brown-dark">{{ $customOrder->user->name }}</p>
                    <p class="text-xs text-brown-light">{{ $customOrder->user->email }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-beige/60 p-6">
            <h3 class="font-bold text-brown-dark mb-4 text-sm uppercase">Update Pesanan</h3>
            <form action="{{ route('admin.custom-orders.update', $customOrder->id) }}" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-brown-light mb-1">Estimasi Harga (Rp)</label>
                        <input type="number" name="estimated_price" value="{{ $customOrder->estimated_price }}" 
                               class="w-full rounded-xl border-beige focus:border-sand focus:ring-sand text-sm" 
                               placeholder="Contoh: 50000">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brown-light mb-1">Status Pesanan</label>
                        <select name="status" class="w-full rounded-xl border-beige focus:border-sand focus:ring-sand text-sm">
                            <option value="pending" {{ $customOrder->status == 'pending' ? 'selected' : '' }}>Menunggu Review</option>
                            <option value="approved" {{ $customOrder->status == 'approved' ? 'selected' : '' }}>Disetujui (Menunggu Pembayaran)</option>
                            <option value="rejected" {{ $customOrder->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            <option value="completed" {{ $customOrder->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-brown text-white py-2.5 rounded-xl font-semibold text-sm hover:bg-brown-dark transition-colors shadow-sm shadow-brown/20">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <a href="{{ route('admin.custom-orders.index') }}" class="block text-center text-xs font-medium text-brown-light hover:text-brown transition-colors">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke daftar
        </a>
    </div>
</div>
@endsection