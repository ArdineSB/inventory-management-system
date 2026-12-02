@extends('layout.user')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang kembali, ' . auth()->user()->name)

@section('content')
    <div class="grid sm:grid-cols-2 gap-4 max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 grid place-items-center">
                <x-icon name="package" class="w-5 h-5"/>
            </div>
            <div class="mt-3 text-xs text-slate-500">Produk Tersedia</div>
            <div class="text-2xl font-bold text-slate-900 mt-0.5">{{ $availableProducts }}</div>
            <a href="{{ route('user.catalog') }}"
               class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700">
                Lihat katalog <x-icon name="arrow-right" class="w-3.5 h-3.5"/>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 grid place-items-center">
                <x-icon name="receipt" class="w-5 h-5"/>
            </div>
            <div class="mt-3 text-xs text-slate-500">Pesanan Saya</div>
            <div class="text-2xl font-bold text-slate-900 mt-0.5">{{ $myOrdersCount }}</div>
            <a href="{{ route('user.orders') }}"
               class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700">
                Lihat pesanan <x-icon name="arrow-right" class="w-3.5 h-3.5"/>
            </a>
        </div>
    </div>

    @if ($myOrders->isNotEmpty())
        <div class="mt-4 bg-white rounded-2xl border border-slate-200 p-4 max-w-3xl">
            <h3 class="text-sm font-bold text-slate-900">Pesanan Terakhir</h3>
            <div class="mt-3 divide-y divide-slate-100">
                @foreach ($myOrders as $order)
                    <a href="{{ route('user.view_order', $order->id) }}" class="flex items-center gap-3 py-3 hover:bg-slate-50 rounded-lg px-2 -mx-2">
                        <x-icon name="doc" class="w-4 h-4 text-slate-400"/>
                        <div class="flex-1 min-w-0">
                            <span class="text-xs font-bold text-slate-900">Order #{{ $order->id }}</span>
                            <span class="text-[11px] text-slate-500 ml-2">{{ $order->order_date->translatedFormat('d M Y') }} · {{ $order->items->sum('quantity') }} item</span>
                        </div>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $order->status === 'pending' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}">
                            {{ $order->status }}
                        </span>
                        <span class="text-xs font-bold text-slate-900">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
@endsection
