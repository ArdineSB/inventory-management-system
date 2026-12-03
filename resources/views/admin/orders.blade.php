@extends('layout.admin')

@section('title', 'Orders')
@section('subtitle', 'Buat pesanan baru — klik produk untuk menambah')

@section('content')
    @if (session('order_message'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 flex items-center gap-2">
            <x-icon name="check" class="w-4 h-4"/>
            {{ session('order_message') }}
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Products grid --}}
        <div class="lg:col-span-2">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach ($products as $product)
                    <a href="{{ route('admin.post_orders', $product->id) }}"
                       class="group bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-blue-400 hover:shadow-md transition">
                        <div class="relative h-28 bg-slate-200 grid place-items-center overflow-hidden">
                            @if ($product->product_image)
                                <img src="{{ asset('db_image/' . $product->product_image) }}" alt="{{ $product->product_name }}"
                                     class="h-full w-full object-cover group-hover:scale-105 transition">
                            @else
                                <span class="text-3xl text-slate-400">🖼️</span>
                            @endif
                            <span class="absolute top-2 right-2 rounded-full px-2 py-0.5 text-[10px] font-bold
                                {{ $product->product_quantity >= 6 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                Stok {{ $product->product_quantity }}
                            </span>
                        </div>
                        <div class="p-3">
                            <div class="text-sm font-semibold text-slate-900 truncate">{{ $product->product_name }}</div>
                            <div class="text-xs text-slate-500">
                                {{ $product->category_name }}
                                @if ($product->size)
                                    <span class="mx-1">·</span> {{ $product->size }}
                                @endif
                            </div>
                            <div class="mt-1 text-sm font-bold text-blue-600">Rp{{ number_format($product->product_price, 0, ',', '.') }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Order summary --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 self-start">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-slate-900 flex items-center gap-2">
                    <x-icon name="receipt" class="w-4 h-4 text-slate-400"/>
                    Order Summary
                </h2>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-bold text-blue-600">
                    {{ count($cart) }} item
                </span>
            </div>

            @if (empty($cart))
                <p class="mt-6 mb-4 text-center text-sm text-slate-400">
                    Keranjang kosong.<br>Klik produk di sebelah kiri untuk menambah.
                </p>
            @else
                @php $grand_total = 0; @endphp
                <div class="mt-3 divide-y divide-slate-100">
                    @foreach ($cart as $product_id => $item)
                        @php
                            $total_price = $item['quantity'] * $item['price'];
                            $grand_total += $total_price;
                        @endphp
                        <div class="py-3">
                            <div class="flex items-start justify-between gap-2">
                                <span class="text-sm font-medium text-slate-900">{{ $item['product_name'] }}</span>
                                <a href="{{ route('admin.remove_cart', $product_id) }}"
                                   class="text-slate-300 hover:text-red-500 text-sm" title="Remove">✕</a>
                            </div>
                            <div class="mt-1.5 flex items-center justify-between">
                                <form action="{{ route('admin.update_cart_quantity', $product_id) }}" method="POST"
                                      class="flex items-center gap-1">
                                    @csrf
                                    <button type="button" onclick="this.form.quantity.stepDown()"
                                            class="w-6 h-6 rounded-md bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-200">−</button>
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                           class="w-12 h-6 text-center rounded-md border-slate-200 text-xs font-semibold p-0">
                                    <button type="button" onclick="this.form.quantity.stepUp()"
                                            class="w-6 h-6 rounded-md bg-slate-100 border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-200">+</button>
                                    <button type="submit"
                                            class="ml-1 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-semibold px-2.5 py-1">Update</button>
                                </form>
                                <span class="text-sm font-bold text-slate-900">Rp{{ number_format($total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center justify-between border-t border-slate-200 pt-3 mt-1">
                    <span class="font-bold text-slate-900">Total Balance</span>
                    <span class="font-bold text-blue-600 text-lg">Rp{{ number_format($grand_total, 0, ',', '.') }}</span>
                </div>

                <form action="{{ route('admin.place_order') }}" method="POST" class="mt-4 space-y-2">
                    @csrf
                    <input type="text" name="customer_name" placeholder="Nama customer" required
                           class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
                    <div class="flex gap-2">
                        <input type="text" name="phone" placeholder="No. HP"
                               class="w-1/2 rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
                        <input type="email" name="email" placeholder="Email"
                               class="w-1/2 rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Metode Pembayaran</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 cursor-pointer has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                                <input type="radio" name="payment_method" value="transfer" required class="accent-blue-600">
                                <span class="text-xs font-semibold text-slate-700">Transfer Bank</span>
                            </label>
                            <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 cursor-pointer has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                                <input type="radio" name="payment_method" value="cod" checked class="accent-blue-600">
                                <span class="text-xs font-semibold text-slate-700">COD</span>
                            </label>
                        </div>
                    </div>
                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm py-2.5">
                        Place Order →
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Order list --}}
    <div class="mt-8">
        <h3 class="font-bold text-slate-900 mb-3">Order List</h3>
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-[11px] uppercase tracking-wide text-slate-400 border-b border-slate-200 bg-slate-50">
                        <th class="px-4 py-3">Order ID</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($orders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-bold text-blue-600">#{{ $order->id }}</td>
                            <td class="px-4 py-3 text-slate-900">{{ $order->customer_name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $order->phone }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $order->email }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $order->order_date }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold
                                    {{ $order->status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-slate-900">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.view_order', $order->id) }}"
                                   class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-3 py-1.5">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
