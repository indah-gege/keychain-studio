@extends('layouts.admin')
@section('title', 'Custom Order')
@section('breadcrumb', 'Admin / Custom Order')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-beige/60 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-beige/40 border-b border-beige">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">No. Order</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider">Pelanggan</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider text-center">Status</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-brown uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-beige">
                @forelse($orders as $order)
                <tr class="hover:bg-beige/5 transition-colors">
                    <td class="px-5 py-4 font-mono text-xs font-semibold text-dusty">
                        {{ $order->order_number }}
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-medium text-brown-dark">{{ $order->user->name }}</p>
                        <p class="text-[10px] text-brown-light italic">{{ $order->created_at->format('d M Y') }}</p>
                    </td>
                    <td class="px-5 py-4 text-center">
                        <span class="badge {{ $order->status_badge['class'] }} text-[10px]">
                            {{ $order->status_badge['label'] }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('admin.custom-orders.show', $order) }}"
                           class="inline-flex items-center text-xs bg-beige text-brown px-4 py-1.5 rounded-lg hover:bg-sand transition-colors font-semibold border border-brown/10">
                            Detail <i class="fa-solid fa-arrow-right ml-2 text-[10px]"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-12 text-center text-brown-light">
                        <i class="fa-solid fa-palette text-sand text-3xl mb-2 block"></i>
                        Belum ada custom order
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="px-5 py-4 border-t border-beige">{{ $orders->links() }}</div>
    @endif
</div>
@endsection