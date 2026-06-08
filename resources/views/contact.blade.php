@extends('layouts.app') @section('content')
<div class="bg-[#F9F6F0] min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        
        <div class="text-center mb-12">
            <p class="text-[#8C7A6B] font-medium tracking-wider uppercase text-sm">Hubungi Kami</p>
            <h1 class="text-4xl font-bold text-[#4A3E3D] mt-2 mb-4">Mari Terhubung dengan KeyCraft Studio</h1>
            <p class="text-gray-600 max-w-xl mx-auto">Punya pertanyaan seputar custom keychain, kerja sama, atau kendala pesanan? Jangan ragu untuk menyapa kami!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 bg-white rounded-2xl shadow-sm p-8 md:p-12 border border-[#EFEBE4]">
            
            <div class="md:col-span-1 space-y-8 pr-4 border-b md:border-b-0 md:border-r border-gray-100 pb-8 md:pb-0">
                <div>
                    <h3 class="text-lg font-semibold text-[#4A3E3D] mb-4">Informasi Kontak</h3>
                    <div class="space-y-4 text-gray-600">
                        <div class="flex items-start space-x-3">
                            <span class="mt-1 text-[#8C7A6B]">📌</span>
                            <p>Jl. Dr. Mansyur, Simpang USU, Medan, Indonesia</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="text-[#8C7A6B]">💬</span>
                            <p>+62 812-6808-3024</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="text-[#8C7A6B]">✉️</span>
                            <p>keycraftstudio@gmail.com</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-[#4A3E3D] mb-3">Jam Operasional</h3>
                    <p class="text-gray-600 text-sm">Senin - Sabtu: 09.00 - 17.00 WIB</p>
                    <p class="text-gray-400 text-xs mt-1">*Hari Minggu & Tanggal Merah Libur</p>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-[#4A3E3D] mb-3">Ikuti Sosial Media Kami</h3>
                    <div class="flex space-x-4 text-gray-500">
                        <a href="#" class="hover:text-[#8C7A6B] transition-colors">Instagram</a>
                        <a href="#" class="hover:text-[#8C7A6B] transition-colors">TikTok</a>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2 md:pl-4">
                <h3 class="text-lg font-semibold text-[#4A3E3D] mb-6">Kirim Pesan Langsung</h3>
                
                <form action="#" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" required class="w-full px-4 py-2 border border-[#EFEBE4] rounded-lg focus:ring-1 focus:ring-[#8C7A6B] focus:border-[#8C7A6B] outline-none transition bg-[#FAF9F6]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                            <input type="email" name="email" required class="w-full px-4 py-2 border border-[#EFEBE4] rounded-lg focus:ring-1 focus:ring-[#8C7A6B] focus:border-[#8C7A6B] outline-none transition bg-[#FAF9F6]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pesan Anda</label>
                        <textarea name="message" rows="4" required class="w-full px-4 py-2 border border-[#EFEBE4] rounded-lg focus:ring-1 focus:ring-[#8C7A6B] focus:border-[#8C7A6B] outline-none transition bg-[#FAF9F6] resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-[#8C7A6B] hover:bg-[#736356] text-white font-medium rounded-lg shadow-sm transition-all duration-200 transform hover:-translate-y-0.5">
                        Kirim Pesan
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection