@extends('layout.user')

@section('title', 'Katalog Produk')
@section('subtitle', 'Pilih ukuran untuk menambah ke keranjang')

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
            @if ($products->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 py-16 grid place-items-center">
                    <x-icon name="package" class="w-10 h-10 text-slate-300"/>
                    <p class="mt-2 text-sm text-slate-400">Belum ada produk tersedia</p>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach ($products as $product)
                        <div class="group bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-blue-400 hover:shadow-md transition">
                            <div class="relative h-28 bg-slate-200 grid place-items-center overflow-hidden">
                                @if ($product->product_image)
                                    <img src="{{ asset('db_image/' . $product->product_image) }}" alt="{{ $product->product_name }}"
                                         class="h-full w-full object-cover group-hover:scale-105 transition">
                                @else
                                    <span class="text-3xl text-slate-400">
                                        <x-icon name="package" class="w-8 h-8"/>
                                    </span>
                                @endif
                                <span class="absolute top-2 right-2 rounded-full px-2 py-0.5 text-[10px] font-bold
                                    {{ $product->total_stock >= 6 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    Stok {{ $product->total_stock }}
                                </span>
                            </div>
                            <div class="p-3">
                                <div class="text-sm font-semibold text-slate-900 truncate">{{ $product->product_name }}</div>
                                <div class="text-xs text-slate-500">{{ $product->category_name }}</div>
                                <div class="mt-1 text-sm font-bold text-blue-600">Rp{{ number_format($product->product_price, 0, ',', '.') }}</div>
                                <div class="mt-2.5 flex flex-wrap gap-1.5">
                                    @foreach ($product->sizes->sortBy('id') as $size)
                                        @if ($size->quantity > 0)
                                            <a href="{{ route('user.post_orders', [$product->id, $size->id]) }}"
                                               title="Tambah {{ $size->size }} (stok {{ $size->quantity }}) ke keranjang"
                                               class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1 text-[11px] font-bold text-slate-700 hover:border-blue-500 hover:bg-blue-50 hover:text-blue-700 transition">
                                                {{ $size->size }} <span class="text-slate-400">({{ $size->quantity }})</span>
                                            </a>
                                        @else
                                            <span title="Stok ukuran ini habis"
                                                  class="rounded-lg border border-slate-100 bg-slate-50 px-2 py-1 text-[11px] font-bold text-slate-300 line-through cursor-not-allowed">
                                                {{ $size->size }} (0)
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Cart --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 self-start">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-slate-900 flex items-center gap-2">
                    <x-icon name="receipt" class="w-4 h-4 text-slate-400"/>
                    Keranjang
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
                    @foreach ($cart as $item)
                        @php
                            $total_price = $item['quantity'] * $item['price'];
                            $grand_total += $total_price;
                        @endphp
                        <div class="py-3">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-sm font-medium text-slate-900">{{ $item['product_name'] }}</span>
                                    <span class="ml-1.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold px-1.5 py-0.5">{{ $item['size_name'] }}</span>
                                </div>
                                <a href="{{ route('user.remove_cart', $item['size_id']) }}"
                                   class="text-slate-300 hover:text-red-500 text-sm" title="Hapus">✕</a>
                            </div>
                            <div class="mt-1.5 flex items-center justify-between">
                                <form action="{{ route('user.update_cart_quantity', $item['size_id']) }}" method="POST"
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
                    <span class="font-bold text-slate-900">Total</span>
                    <span class="font-bold text-blue-600 text-lg">Rp{{ number_format($grand_total, 0, ',', '.') }}</span>
                </div>

                <form action="{{ route('user.place_order') }}" method="POST" class="mt-4 space-y-2">
                    @csrf
                    <div>
                        <label for="customer_name" class="block text-[11px] font-semibold text-slate-600 mb-1">Nama</label>
                        <input type="text" id="customer_name" name="customer_name" required
                               value="{{ auth()->user()->name }}"
                               class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="phone" class="block text-[11px] font-semibold text-slate-600 mb-1">No. HP</label>
                        <input type="text" id="phone" name="phone" placeholder="08xx"
                               class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="email" class="block text-[11px] font-semibold text-slate-600 mb-1">Email</label>
                        <input type="email" id="email" name="email" value="{{ auth()->user()->email }}"
                               class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="address" class="block text-[11px] font-semibold text-slate-600 mb-1">Alamat Pengiriman</label>
                        <textarea id="address" name="address" rows="2" required
                                  placeholder="Jalan, nomor rumah, kota, kode pos"
                                  class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="rounded-lg bg-blue-50 border border-blue-100 px-3 py-2.5">
                        <p class="text-[11px] font-semibold text-blue-900">Pembayaran: Transfer Bank</p>
                        <p class="mt-0.5 text-[10px] text-blue-700">Setelah order, rekening tujuan transfer muncul di detail pesanan.</p>
                    </div>
                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm py-2.5">
                        Place Order →
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
