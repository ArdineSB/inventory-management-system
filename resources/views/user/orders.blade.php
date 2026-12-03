@extends('layout.user')

@section('title', 'Pesanan Saya')
@section('subtitle', $orders->count() . ' pesanan')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-4 max-w-4xl">
        <h2 class="text-sm font-bold text-slate-900">Pesanan Saya</h2>
        <table class="w-full mt-3 text-sm">
            <thead>
                <tr class="text-left text-[10px] uppercase tracking-wide text-slate-500 border-b border-slate-100">
                    <th class="py-2 font-semibold">Order</th>
                    <th class="py-2 font-semibold">Tanggal</th>
                    <th class="py-2 font-semibold">Item</th>
                    <th class="py-2 font-semibold">Status</th>
                    <th class="py-2 font-semibold text-right">Total</th>
                    <th class="py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($orders as $order)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 font-bold text-blue-600">#{{ $order->id }}</td>
                        <td class="py-3 text-slate-500">{{ $order->order_date->translatedFormat('d M Y') }}</td>
                        <td class="py-3 text-slate-500">{{ $order->items->sum('quantity') }} item</td>
                        <td class="py-3">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <x-status_badge :status="$order->status"/>
                                @if ($order->payment_status !== 'dibayar' && $order->status !== 'dibatalkan')
                                    <span class="rounded-full bg-amber-100 text-amber-700 px-2 py-0.5 text-[10px] font-bold">Belum Bayar</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3 text-right font-bold text-slate-900">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="py-3 text-right">
                            <a href="{{ route('user.view_order', $order->id) }}"
                               class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold px-2.5 py-1.5">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center">
                            <x-icon name="receipt" class="w-8 h-8 text-slate-300 mx-auto"/>
                            <p class="mt-2 text-slate-400 text-sm">Belum ada pesanan</p>
                            <a href="{{ route('user.catalog') }}" class="mt-2 inline-block text-xs font-semibold text-blue-600 hover:text-blue-700">Mulai pesan dari katalog →</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
