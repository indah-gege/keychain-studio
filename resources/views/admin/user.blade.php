@extends('layouts.admin')
@section('title', 'Daftar Pelanggan')
@section('breadcrumb', 'Admin / Pelanggan')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-beige/60 overflow-hidden">
    <div class="px-6 py-4 border-b border-beige flex flex-col md:flex-row md:items-center justify-between gap-4">
        <h3 class="font-bold text-brown-dark">Data Pelanggan</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-beige/40 border-b border-beige">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Nama & Email</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider text-center">Total Pesanan</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Bergabung Pada</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-beige">
                @forelse($users as $user)
                <tr class="hover:bg-beige/5 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-sand/30 flex items-center justify-center text-brown font-bold text-xs uppercase">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-brown-dark leading-tight">{{ $user->name }}</p>
                                <p class="text-[11px] text-brown-light">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-center">
                        <span class="bg-beige px-2.5 py-1 rounded-full text-brown font-bold text-xs">
                            {{ $user->orders_count ?? 0 }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-xs text-brown-light">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-12 text-center text-brown-light">
                        <i class="fa-solid fa-users text-sand text-3xl mb-2 block"></i>
                        Belum ada pelanggan terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="px-5 py-4 border-t border-beige">{{ $users->links() }}</div>
    @endif
</div>
@endsection