@extends('layout.admin')

@section('title', 'Order #' . $order->id)
@section('subtitle', 'Detail pesanan ' . $order->customer_name)

@section('content')
    @if (session('status_message'))
        <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold px-4 py-3">
            {{ session('status_message') }}
        </div>
    @endif
    @if (session('status_error'))
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-semibold px-4 py-3">
            {{ session('status_error') }}
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-4">
        {{-- Customer info --}}
        <div class="space-y-4 self-start">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <x-icon name="doc" class="w-4 h-4 text-slate-400"/>
                Customer
            </h2>
            <dl class="mt-3 space-y-2 text-sm">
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
                    <dt class="text-slate-500">Alamat</dt>
                    <dd class="text-slate-900">{{ $order->address ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Tanggal</dt>
                    <dd class="text-slate-900">{{ $order->order_date->translatedFormat('d M Y') }}</dd>
                </div>
                <div class="flex justify-between gap-4 items-center">
                    <dt class="text-slate-500">Status</dt>
                    <dd>
                        <x-status_badge :status="$order->status"/>
                    </dd>
                </div>
            </dl>
            <a href="{{ route('admin.view_orders') }}"
               class="mt-4 inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                ← Kembali ke Orders
            </a>
        </div>

        {{-- Status management --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <x-icon name="truck" class="w-4 h-4 text-slate-400"/>
                Proses Pesanan
            </h2>
            <div class="mt-3 flex items-center justify-between gap-3 text-sm">
                <span class="text-slate-500">Saat ini</span>
                <x-status_badge :status="$order->status"/>
            </div>
            @php
                $nextStep = ['pending' => 'disiapkan', 'disiapkan' => 'dikirim', 'dikirim' => 'selesai'];
                $nextLabel = ['disiapkan' => 'Tandai Disiapkan', 'dikirim' => 'Tandai Dikirim', 'selesai' => 'Tandai Selesai'];
                $next = $nextStep[$order->status] ?? null;
            @endphp
            @if ($next)
                <form action="{{ route('admin.update_status', $order->id) }}" method="POST" class="mt-3">
                    @csrf
                    <input type="hidden" name="status" value="{{ $next }}">
                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3 py-2.5">
                        {{ $nextLabel[$next] }} →
                    </button>
                </form>
            @else
                <p class="mt-3 text-xs text-slate-400 text-center">Alur pesanan selesai.</p>
            @endif
            @if (! in_array($order->status, ['dibatalkan', 'selesai']))
                <form action="{{ route('admin.cancel_order', $order->id) }}" method="POST" class="mt-2"
                      onsubmit="return confirm('Batalkan order ini? Stok semua item akan dikembalikan ke gudang.');">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-lg border border-red-200 bg-red-50 text-red-600 hover:bg-red-100 text-xs font-bold px-3 py-2">
                        Batalkan Order
                    </button>
                </form>
            @endif
            @if ($order->status === 'dibatalkan')
                <p class="mt-3 text-xs text-red-600">Stok item order ini sudah dikembalikan ke gudang.</p>
            @endif
        </div>

        {{-- Pembayaran --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <x-icon name="receipt" class="w-4 h-4 text-slate-400"/>
                Pembayaran
            </h2>
            <div class="mt-3 space-y-2 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Metode</span>
                    <span class="font-semibold text-slate-900">{{ ['transfer' => 'Transfer Bank'][$order->payment_method] ?? '—' }}</span>
                </div>
                <div class="flex justify-between gap-4 items-center">
                    <span class="text-slate-500">Status Bayar</span>
                    @if ($order->payment_status === 'dibayar')
                        <span class="rounded-full bg-emerald-100 text-emerald-700 px-2.5 py-1 text-[10px] font-bold">Sudah Dibayar</span>
                    @else
                        <span class="rounded-full bg-amber-100 text-amber-700 px-2.5 py-1 text-[10px] font-bold">Belum Bayar</span>
                    @endif
                </div>
            </div>
            @if ($order->payment_method && $order->payment_status !== 'dibayar' && $order->status !== 'dibatalkan')
                <form action="{{ route('admin.mark_paid', $order->id) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-2.5">
                        Tandai Sudah Dibayar
                    </button>
                </form>
            @endif
        </div>
        </div>

        {{-- Items --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-4">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <x-icon name="package" class="w-4 h-4 text-slate-400"/>
                Order Items
            </h2>
            @if ($order->status !== 'pending')
                <p class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                    Item terkunci — order sudah diproses. Edit jumlah hanya bisa saat status masih pending.
                </p>
            @endif
            <table class="w-full mt-3 text-sm">
                <thead>
                    <tr class="text-left text-[10px] uppercase tracking-wide text-slate-500 border-b border-slate-100">
                        <th class="py-2 font-semibold">Produk</th>
                        <th class="py-2 font-semibold">Quantity</th>
                        <th class="py-2 font-semibold text-right">Harga</th>
                        <th class="py-2 font-semibold text-right">Subtotal</th>
                        <th class="py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($order->items as $item)
                        <tr>
                            <td class="py-3 font-semibold text-slate-900">
                                {{ $item->product->product_name }}
                                @if ($item->size)
                                    <span class="ml-1 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold px-1.5 py-0.5">{{ $item->size->size }}</span>
                                @endif
                            </td>
                            <td class="py-3">
                                @if ($order->status === 'pending')
                                    <form action="{{ route('admin.update_quantity', $item->id) }}" method="POST"
                                          class="flex items-center gap-1">
                                        @csrf
                                        <button type="button" onclick="this.form.quantity.stepDown()"
                                                class="w-6 h-6 rounded-md bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-200">−</button>
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                               class="w-12 h-6 text-center rounded-md border-slate-200 text-xs font-semibold p-0">
                                        <button type="button" onclick="this.form.quantity.stepUp()"
                                                class="w-6 h-6 rounded-md bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-200">+</button>
                                        <button type="submit"
                                                class="ml-1 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-semibold px-2.5 py-1">Update</button>
                                    </form>
                                @else
                                    <span class="text-slate-900 font-semibold">{{ $item->quantity }}</span>
                                @endif
                            </td>
                            <td class="py-3 text-right text-slate-500">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="py-3 text-right font-bold text-slate-900">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td class="py-3 text-right">
                                @if ($order->status === 'pending')
                                    <a href="{{ route('admin.remove_order', $item->id) }}"
                                       onclick="return confirm('Hapus item ini? Stok akan dikembalikan.')"
                                       class="inline-grid place-items-center w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100" title="Remove">
                                        <x-icon name="trash" class="w-4 h-4"/>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-slate-400 text-sm">Tidak ada item</td></tr>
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
