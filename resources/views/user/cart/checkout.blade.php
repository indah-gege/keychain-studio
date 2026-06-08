@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="font-display text-3xl font-bold text-[#5C4033] mb-8">Checkout</h1>

    <form method="POST" action="{{ route('checkout') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid lg:grid-cols-3 gap-6">

            {{-- Left --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Data Penerima --}}
                <div class="bg-white rounded-2xl p-6 border border-[#E8DDD0] shadow-sm">
                    <h3 class="font-display text-xl font-bold text-[#5C4033] mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-user text-[#7D6B8A]"></i> Data Penerima
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-[#5C4033] mb-1.5">Nama Lengkap <span class="text-red-400">*</span></label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required class="form-input">
                            @error('customer_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#5C4033] mb-1.5">Nomor HP <span class="text-red-400">*</span></label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone) }}"
                                   placeholder="08xxxxxxxxxx" required class="form-input">
                            @error('customer_phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#5C4033] mb-1.5">Alamat Lengkap <span class="text-red-400">*</span></label>
                            <textarea name="customer_address" rows="3" required class="form-input resize-none"
                                      placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten...">{{ old('customer_address', auth()->user()->address) }}</textarea>
                            @error('customer_address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#5C4033] mb-1.5">Catatan (opsional)</label>
                            <textarea name="notes" rows="2" class="form-input resize-none"
                                      placeholder="Pesan khusus untuk penjual...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Pembayaran --}}
                <div class="bg-white rounded-2xl p-6 border border-[#E8DDD0] shadow-sm">
                    <h3 class="font-display text-xl font-bold text-[#5C4033] mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-credit-card text-[#7D6B8A]"></i> Metode Pembayaran
                    </h3>
                    <div class="grid sm:grid-cols-2 gap-3 mb-5">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="transfer" id="pay_transfer"
                                   class="sr-only peer" {{ old('payment_method','transfer') === 'transfer' ? 'checked' : '' }}>
                            <div class="border-2 border-[#E8DDD0] rounded-2xl p-4 peer-checked:border-[#7D6B8A] peer-checked:bg-[#7D6B8A]/5 transition-all">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-building-columns text-[#7D6B8A] text-2xl"></i>
                                    <div>
                                        <p class="font-semibold text-[#5C4033] text-sm">Transfer Bank</p>
                                        <p class="text-xs text-[#A08070]">BCA / BNI / Mandiri</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="cod" id="pay_cod"
                                   class="sr-only peer" {{ old('payment_method') === 'cod' ? 'checked' : '' }}>
                            <div class="border-2 border-[#E8DDD0] rounded-2xl p-4 peer-checked:border-[#7D6B8A] peer-checked:bg-[#7D6B8A]/5 transition-all">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-money-bill-wave text-green-500 text-2xl"></i>
                                    <div>
                                        <p class="font-semibold text-[#5C4033] text-sm">COD</p>
                                        <p class="text-xs text-[#A08070]">Bayar di tempat</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div id="transferInfo" class="bg-[#F5F0E8] rounded-xl p-4 mb-4 text-sm">
                        <p class="font-semibold text-[#5C4033] mb-2">Info Rekening:</p>
                        <div class="space-y-1 text-[#A08070] text-xs">
                            <p>BCA: <span class="font-bold text-[#5C4033]">1234 5678 90</span> a.n. KeyCraft Studio</p>
                            <p>BNI: <span class="font-bold text-[#5C4033]">0987 6543 21</span> a.n. KeyCraft Studio</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#5C4033] mb-1.5">Upload Bukti Pembayaran</label>
                        <input type="file" name="payment_proof" accept="image/*"
                               class="w-full text-sm text-[#A08070] file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-[#E8DDD0] file:text-[#5C4033] file:font-medium hover:file:bg-[#D4C5B0] file:transition-colors cursor-pointer">
                        <p class="text-xs text-[#A08070] mt-1">Format JPG/PNG, maks 2MB. Wajib untuk transfer bank.</p>
                        @error('payment_proof')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- Right: Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl p-6 border border-[#E8DDD0] shadow-sm sticky top-24">
                    <h3 class="font-display text-xl font-bold text-[#5C4033] mb-5">Ringkasan</h3>
                    <div class="space-y-3 text-sm mb-5 max-h-60 overflow-y-auto pr-1">
                        @foreach($carts as $cart)
                        <div class="flex gap-3 items-center">
                            @if($cart->product->image)
                                <img src="{{ asset('storage/' . $cart->product->image) }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-[#E8DDD0] flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-key text-[#D4C5B0] text-sm"></i>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-[#5C4033] text-xs font-medium truncate">{{ $cart->product->name }}</p>
                                <p class="text-[#A08070] text-xs">×{{ $cart->quantity }}</p>
                            </div>
                            <p class="text-[#7D6151] font-semibold text-xs flex-shrink-0">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>
                    <div class="border-t border-[#E8DDD0] pt-4 mb-5">
                        <div class="flex justify-between">
                            <span class="font-display text-lg font-bold text-[#5C4033]">Total</span>
                            <span class="font-bold text-[#7D6B8A] text-lg">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-[#7D6151] text-white py-3.5 rounded-xl font-medium hover:bg-[#5C4033] transition-colors">
                        <i class="fa-solid fa-check mr-2"></i> Konfirmasi Pesanan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const radios = document.querySelectorAll('input[name="payment_method"]');
    const info   = document.getElementById('transferInfo');
    radios.forEach(r => r.addEventListener('change', () => {
        info.style.display = r.value === 'transfer' && r.checked ? 'block' : (document.getElementById('pay_transfer').checked ? 'block' : 'none');
    }));
    if (document.getElementById('pay_cod')?.checked) info.style.display = 'none';
</script>
@endpush
@endsection