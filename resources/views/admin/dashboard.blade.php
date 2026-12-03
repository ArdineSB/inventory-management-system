@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang kembali, ' . auth()->user()->name)

@section('header-actions')
    <div class="hidden md:flex items-center gap-3">
        <div class="relative">
            <x-icon name="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"/>
            <input type="text" placeholder="Cari produk atau order..."
                   class="w-56 rounded-lg border-slate-200 pl-9 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 h-9 text-sm text-slate-600">
            <x-icon name="calendar" class="w-4 h-4 text-slate-400"/>
            {{ now()->translatedFormat('d M Y') }}
        </div>
        <a href="{{ route('admin.export_orders') }}"
           class="flex items-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 h-9">
            <x-icon name="download" class="w-4 h-4"/>
            Export
        </a>
    </div>
@endsection

@section('content')
    {{-- Quick actions --}}
    <div class="flex flex-wrap items-center gap-2.5 mb-4">
        <span class="text-[11px] font-bold uppercase tracking-widest text-slate-400">Aksi cepat</span>
        <a href="{{ route('admin.view_orders') }}"
           class="flex items-center gap-1.5 rounded-full bg-white border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-600 transition">
            <x-icon name="receipt" class="w-3.5 h-3.5"/> Buat Pesanan
        </a>
        <a href="{{ route('admin.add_product') }}"
           class="flex items-center gap-1.5 rounded-full bg-white border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-600 transition">
            <x-icon name="plus" class="w-3.5 h-3.5"/> Tambah Produk
        </a>
        <a href="{{ route('admin.view_product') }}"
           class="flex items-center gap-1.5 rounded-full bg-white border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-600 transition">
            <x-icon name="package" class="w-3.5 h-3.5"/> Kelola Stok
        </a>
    </div>

    @php
        $statusColors = [
            'pending' => 'bg-blue-100 text-blue-700',
            'disiapkan' => 'bg-amber-100 text-amber-700',
            'selesai' => 'bg-emerald-100 text-emerald-700',
            'dikirim' => 'bg-emerald-100 text-emerald-700',
            'dibatalkan' => 'bg-red-100 text-red-700',
        ];
        $statusLabel = [
            'pending' => 'Pending',
            'disiapkan' => 'Disiapkan',
            'selesai' => 'Selesai',
            'dikirim' => 'Dikirim',
            'dibatalkan' => 'Dibatalkan',
        ];
    @endphp

    {{-- KPI row --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 grid place-items-center">
                    <x-icon name="package" class="w-5 h-5"/>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-slate-400"/>
            </div>
            <div class="mt-3 text-xs text-slate-500">Total Products</div>
            <div class="flex items-center gap-2 mt-0.5">
                <span class="text-2xl font-bold text-slate-900">{{ $totalProducts }}</span>
                <span class="rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2 py-0.5">{{ $stockSafe }} stok aman</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">Di semua kategori</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 grid place-items-center">
                    <x-icon name="receipt" class="w-5 h-5"/>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-slate-400"/>
            </div>
            <div class="mt-3 text-xs text-slate-500">Orders</div>
            <div class="flex items-center gap-2 mt-0.5">
                <span class="text-2xl font-bold text-slate-900">{{ $ordersCount }}</span>
                <span class="rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2 py-0.5">{{ $ordersToday }} hari ini</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">Total pesanan masuk</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 grid place-items-center">
                    <x-icon name="alert" class="w-5 h-5"/>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-slate-400"/>
            </div>
            <div class="mt-3 text-xs text-slate-500">Stok Menipis</div>
            <div class="flex items-center gap-2 mt-0.5">
                <span class="text-2xl font-bold text-slate-900">{{ $lowStock }}</span>
                <span class="rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5">restock</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">Stok tersisa 1–5 unit</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="flex items-start justify-between">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 grid place-items-center">
                    <x-icon name="ban" class="w-5 h-5"/>
                </div>
                <x-icon name="chevron-right" class="w-4 h-4 text-slate-400"/>
            </div>
            <div class="mt-3 text-xs text-slate-500">Stok Habis</div>
            <div class="flex items-center gap-2 mt-0.5">
                <span class="text-2xl font-bold text-slate-900">{{ $outStock }}</span>
                <span class="rounded-full bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5">kontak supplier</span>
            </div>
            <div class="mt-2 text-[11px] text-slate-500">Tidak bisa diorder</div>
        </div>
    </div>

    {{-- Big panel --}}
    <div class="mt-4 bg-white rounded-2xl border border-slate-200 p-4 grid lg:grid-cols-3 gap-6">
        {{-- Left: recent orders --}}
        <div class="lg:border-r lg:border-slate-100 lg:pr-4">
            <h2 class="text-sm font-bold text-slate-900">Pesanan Terbaru</h2>
            @if ($orders->isEmpty())
                <p class="mt-6 text-sm text-slate-400">Belum ada pesanan.</p>
            @else
                <div class="mt-3 space-y-1">
                    @foreach ($orders as $order)
                        <a href="{{ route('admin.view_order', $order->id) }}"
                           class="flex items-center gap-3 rounded-lg px-2 py-2 {{ $order->id === $latestOrder->id ? 'bg-blue-50' : 'hover:bg-slate-50' }}">
                            <x-icon name="doc" class="w-4 h-4 shrink-0 {{ $order->id === $latestOrder->id ? 'text-blue-600' : 'text-slate-400' }}"/>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-bold text-slate-900">#{{ $order->id }} · {{ $order->customer_name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $order->order_date->translatedFormat('d M Y') }} · Rp{{ number_format($order->total, 0, ',', '.') }}</div>
                            </div>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $statusColors[$order->status] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ $statusLabel[$order->status] ?? $order->status }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Center: hero order --}}
        <div>
            @if ($latestOrder)
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-base font-bold text-slate-900">Order #{{ $latestOrder->id }}</h2>
                    <span class="flex items-center gap-1 rounded-full bg-amber-100 text-amber-700 px-2 py-0.5 text-[10px] font-bold">
                        <x-icon name="clock" class="w-3 h-3"/>
                        {{ $statusLabel[$latestOrder->status] ?? $latestOrder->status }}
                    </span>
                </div>
                @php
                    $contact = $latestOrder->customer_name;
                    if ($latestOrder->phone) { $contact .= ' · ' . $latestOrder->phone; }
                    if ($latestOrder->email) { $contact .= ' · ' . $latestOrder->email; }
                @endphp
                <p class="mt-1 text-xs text-slate-500">{{ $contact }}</p>
                <a href="{{ route('admin.view_order', $latestOrder->id) }}"
                   class="mt-3 inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Detail <x-icon name="arrow-right" class="w-3.5 h-3.5"/>
                </a>
                <div class="mt-3 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                    <div class="flex items-center justify-center gap-3 flex-wrap">
                        @foreach ($latestOrder->items->take(3) as $item)
                            <div class="w-24 h-24 rounded-xl overflow-hidden bg-slate-200 border border-slate-200">
                                @if ($item->product->product_image)
                                    <img src="{{ asset('db_image/' . $item->product->product_image) }}" alt="{{ $item->product->product_name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <x-icon name="package" class="w-8 h-8 text-slate-400 m-8"/>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3 text-center text-sm font-bold text-slate-900">Rp{{ number_format($latestOrder->total, 0, ',', '.') }}</div>
                </div>
                <div class="mt-3 rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold px-2.5 py-1 inline-block">
                    {{ $latestOrder->items->sum('quantity') }} item
                </div>
            @else
                <div class="rounded-2xl bg-slate-50 border border-slate-100 py-16 grid place-items-center">
                    <x-icon name="receipt" class="w-10 h-10 text-slate-300"/>
                    <p class="mt-2 text-sm text-slate-400">Belum ada pesanan masuk</p>
                    <a href="{{ route('admin.view_orders') }}" class="mt-3 text-xs font-semibold text-blue-600 hover:text-blue-700">Buat pesanan pertama →</a>
                </div>
            @endif
        </div>

        {{-- Right: status timeline --}}
        <div class="lg:border-l lg:border-slate-100 lg:pl-4">
            <h2 class="text-sm font-bold text-slate-900">Status Pesanan</h2>
            @if ($latestOrder)
                <div class="mt-4 flex items-center gap-2 text-xs">
                    <span class="text-[10px] uppercase text-slate-400">Asal</span>
                    <span class="font-bold text-slate-900">Checkout</span>
                    <x-icon name="arrow-right" class="w-3.5 h-3.5 text-slate-300"/>
                    <span class="text-[10px] uppercase text-slate-400">Status</span>
                    <span class="font-bold text-slate-900">{{ $statusLabel[$latestOrder->status] ?? $latestOrder->status }}</span>
                </div>
                <div class="mt-5 space-y-6">
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span class="w-px flex-1 bg-slate-200 my-1"></span>
                        </div>
                        <div class="pb-1 flex-1 flex justify-between items-start">
                            <div>
                                <div class="text-xs font-bold text-slate-900">Pesanan dibuat</div>
                                <div class="text-[11px] text-slate-500">{{ $latestOrder->items->sum('quantity') }} item · Rp{{ number_format($latestOrder->total, 0, ',', '.') }}</div>
                            </div>
                            <span class="text-[10px] text-slate-500">{{ $latestOrder->order_date->translatedFormat('d M') }}</span>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-600 ring-4 ring-blue-100"></span>
                            <span class="w-px flex-1 bg-slate-200 my-1"></span>
                        </div>
                        <div class="pb-1 flex-1 flex justify-between items-start">
                            <div>
                                <div class="text-xs font-bold text-slate-900">{{ $statusLabel[$latestOrder->status] ?? $latestOrder->status }}</div>
                                <div class="text-[11px] text-slate-500">Status saat ini</div>
                            </div>
                            <span class="text-[10px] text-slate-500">sekarang</span>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span>
                        </div>
                        <div class="flex-1">
                            <div class="text-xs font-bold text-slate-400">Selesai</div>
                            <div class="text-[11px] text-slate-400">Menunggu</div>
                        </div>
                    </div>
                </div>
            @else
                <p class="mt-6 text-sm text-slate-400">Belum ada status untuk ditampilkan.</p>
            @endif
        </div>
    </div>

    {{-- Sales chart --}}
    <div class="mt-4 bg-white rounded-2xl border border-slate-200 p-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Penjualan 7 Hari Terakhir</h3>
            <span class="text-[11px] text-slate-500">Tertinggi: Rp{{ number_format($maxDaily, 0, ',', '.') }}</span>
        </div>
        <div class="mt-4 flex items-end gap-3 h-40">
            @foreach ($dailySales as $date => $total)
                @php $isToday = $date === now()->toDateString(); @endphp
                <div class="flex-1 flex flex-col items-center justify-end h-full">
                    <span class="text-[10px] font-semibold {{ $total > 0 ? 'text-slate-700' : 'text-slate-300' }}">
                        {{ $total > 0 ? number_format($total / 1000, 0, ',', '.') . 'k' : '—' }}
                    </span>
                    <div class="w-full max-w-12 rounded-t-lg {{ $total == 0 ? 'bg-slate-200' : ($isToday ? 'bg-blue-700' : 'bg-blue-400') }}"
                         style="height: {{ max(2, (int) round($total / $maxDaily * 100)) }}%"
                         title="{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d M') }} — Rp{{ number_format($total, 0, ',', '.') }}"></div>
                    <span class="mt-2 text-[10px] {{ $isToday ? 'text-blue-700 font-bold' : 'text-slate-500' }}">{{ \Carbon\Carbon::parse($date)->translatedFormat('D') }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Bottom row --}}
    <div class="mt-4 grid lg:grid-cols-5 gap-4">
        {{-- Order list --}}
        <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Order List</h3>
                <a href="{{ route('admin.view_orders') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat semua →</a>
            </div>
            <table class="w-full mt-3 text-sm">
                <thead>
                    <tr class="text-left text-[10px] uppercase tracking-wide text-slate-500 border-b border-slate-100">
                        <th class="py-2 font-semibold">Order</th>
                        <th class="py-2 font-semibold">Customer</th>
                        <th class="py-2 font-semibold">Tanggal</th>
                        <th class="py-2 font-semibold">Status</th>
                        <th class="py-2 font-semibold">Total</th>
                        <th class="py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($allOrders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 font-bold text-blue-600">#{{ $order->id }}</td>
                            <td class="py-2.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 text-[10px] font-bold grid place-items-center shrink-0">
                                        {{ strtoupper(mb_substr($order->customer_name, 0, 2)) }}
                                    </span>
                                    <span class="text-slate-900">{{ $order->customer_name }}</span>
                                </div>
                            </td>
                            <td class="py-2.5 text-slate-500">{{ $order->order_date->translatedFormat('d M Y') }}</td>
                            <td class="py-2.5">
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $statusColors[$order->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $statusLabel[$order->status] ?? $order->status }}
                                </span>
                            </td>
                            <td class="py-2.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-20 h-1.5 rounded-full bg-slate-200 overflow-hidden">
                                        <div class="h-full rounded-full bg-blue-600" style="width: {{ max(4, (int) round($order->total / $maxTotal * 100)) }}%"></div>
                                    </div>
                                    <span class="text-[11px] font-bold text-slate-900">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                                </div>
                            </td>
                            <td class="py-2.5 text-right">
                                <a href="{{ route('admin.view_order', $order->id) }}" class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold px-2.5 py-1.5">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-slate-400 text-sm">Belum ada order</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Stock alerts --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Peringatan Stok</h3>
                <a href="{{ route('admin.view_product') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat semua →</a>
            </div>
            <div class="mt-3 divide-y divide-slate-100">
                @forelse ($alertProducts as $product)
                    <div class="py-3 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl overflow-hidden bg-slate-100 shrink-0 grid place-items-center">
                            @if ($product->product?->product_image)
                                <img src="{{ asset('db_image/' . $product->product->product_image) }}" alt="{{ $product->product->product_name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <x-icon name="package" class="w-5 h-5 text-slate-400"/>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-xs font-bold text-slate-900 truncate">
                                {{ $product->product?->product_name }}
                                <span class="ml-1 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold px-1.5 py-0.5">{{ $product->size }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500">
                                {{ $product->quantity == 0 ? 'Stok habis, tidak bisa diorder' : 'Stok menipis, segera restock' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $product->quantity == 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $product->quantity == 0 ? 'habis' : 'sisa ' . $product->quantity }}
                            </span>
                            <a href="{{ route('admin.view_stock') }}" class="block mt-1 text-[10px] font-bold text-blue-600 hover:text-blue-700">Restock →</a>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <x-icon name="check" class="w-8 h-8 text-emerald-500 mx-auto"/>
                        <p class="mt-2 text-slate-500 text-sm">Semua stok aman</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
