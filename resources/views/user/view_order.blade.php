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
                <div class="flex flex-col gap-1">
                    <dt class="text-slate-500">Alamat Kirim</dt>
                    <dd class="text-slate-900">{{ $order->address ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4 items-center">
                    <dt class="text-slate-500">Status</dt>
                    <dd>
                        <x-status_badge :status="$order->status"/>
                    </dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Pembayaran</dt>
                    <dd class="font-semibold text-slate-900">{{ ['transfer' => 'Transfer Bank', 'cod' => 'COD'][$order->payment_method] ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4 items-center">
                    <dt class="text-slate-500">Status Bayar</dt>
                    <dd>
                        @if ($order->payment_status === 'dibayar')
                            <span class="rounded-full bg-emerald-100 text-emerald-700 px-2.5 py-1 text-[10px] font-bold">Sudah Dibayar</span>
                        @else
                            <span class="rounded-full bg-amber-100 text-amber-700 px-2.5 py-1 text-[10px] font-bold">Belum Bayar</span>
                        @endif
                    </dd>
                </div>
            </dl>
            <a href="{{ route('user.orders') }}"
               class="mt-4 inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                ← Kembali ke Pesanan Saya
            </a>
        </div>

        <div class="lg:col-span-2 space-y-4">
            {{-- Status timeline --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-4">
                <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <x-icon name="truck" class="w-4 h-4 text-slate-400"/>
                    Status Pesanan
                </h2>
                @if ($order->status === 'dibatalkan')
                    <div class="mt-3 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 font-semibold">
                        Pesanan ini dibatalkan. Stok sudah dikembalikan ke gudang.
                    </div>
                @else
                    @php
                        $flow = ['pending' => 'Pending', 'disiapkan' => 'Disiapkan', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai'];
                        $currentIdx = array_search($order->status, array_keys($flow));
                    @endphp
                    <div class="mt-4 flex items-start">
                        @foreach ($flow as $key => $label)
                            @php $idx = array_search($key, array_keys($flow)); $done = $idx <= $currentIdx; @endphp
                            <div class="flex items-start @if (! $loop->last) flex-1 @endif">
                                <div class="flex flex-col items-center">
                                    <span class="w-8 h-8 rounded-full grid place-items-center {{ $done ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-400' }}">
                                        @if ($done)
                                            <x-icon name="check" class="w-4 h-4"/>
                                        @else
                                            <span class="text-[11px] font-bold">{{ $idx + 1 }}</span>
                                        @endif
                                    </span>
                                    <span class="mt-1.5 text-[10px] font-semibold {{ $done ? 'text-slate-900' : 'text-slate-400' }}">{{ $label }}</span>
                                </div>
                                @if (! $loop->last)
                                    <div class="flex-1 h-0.5 mx-2 mb-5 {{ $idx < $currentIdx ? 'bg-blue-600' : 'bg-slate-200' }}"></div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-4">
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
