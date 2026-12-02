@extends('layout.user')

@section('title', 'Order #' . $order->id)
@section('subtitle', 'Detail pesanan ' . $order->customer_name)

@section('content')
    <div class="grid lg:grid-cols-3 gap-4 max-w-4xl">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 self-start">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <x-icon name="doc" class="w-4 h-4 text-slate-400"/>
                Info Pesanan
            </h2>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Tanggal</dt>
                    <dd class="text-slate-900">{{ $order->order_date->translatedFormat('d M Y') }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Nama</dt>
                    <dd class="font-semibold text-slate-900">{{ $order->customer_name }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Phone</dt>
                    <dd class="text-slate-900">{{ $order->phone ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Email</dt>
                    <dd class="text-slate-900">{{ $order->email ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Status</dt>
                    <dd>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $order->status === 'pending' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}">
                            {{ $order->status }}
                        </span>
                    </dd>
                </div>
            </dl>
            <a href="{{ route('user.orders') }}"
               class="mt-4 inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                ← Kembali ke Pesanan Saya
            </a>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-4">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <x-icon name="package" class="w-4 h-4 text-slate-400"/>
                Item Pesanan
            </h2>
            <table class="w-full mt-3 text-sm">
                <thead>
                    <tr class="text-left text-[10px] uppercase tracking-wide text-slate-500 border-b border-slate-100">
                        <th class="py-2 font-semibold">Produk</th>
                        <th class="py-2 font-semibold">Quantity</th>
                        <th class="py-2 font-semibold text-right">Harga</th>
                        <th class="py-2 font-semibold text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($order->items as $item)
                        <tr>
                            <td class="py-3 font-semibold text-slate-900">{{ $item->product->product_name }}</td>
                            <td class="py-3 text-slate-500">{{ $item->quantity }}</td>
                            <td class="py-3 text-right text-slate-500">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="py-3 text-right font-bold text-slate-900">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-slate-400 text-sm">Tidak ada item</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex items-center justify-between border-t border-slate-200 mt-2 pt-3">
                <span class="font-bold text-slate-900">Total</span>
                <span class="font-bold text-blue-600 text-lg">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
@endsection
