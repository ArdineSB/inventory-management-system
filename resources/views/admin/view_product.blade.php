@extends('layout.admin')

@section('title', 'Products')
@section('subtitle', $products->count() . ' produk terdaftar')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Products</h2>
            <a href="{{ route('admin.add_product') }}"
               class="flex items-center gap-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2">
                <x-icon name="plus" class="w-3.5 h-3.5"/>
                Tambah
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full mt-3 text-sm min-w-[720px]">
                <thead>
                    <tr class="text-left text-[10px] uppercase tracking-wide text-slate-500 border-b border-slate-100">
                        <th class="py-2 font-semibold">Produk</th>
                        <th class="py-2 font-semibold">Kategori · Supplier</th>
                        <th class="py-2 font-semibold">Stok</th>
                        <th class="py-2 font-semibold text-right">Harga</th>
                        <th class="py-2 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $product)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-xl bg-slate-100 overflow-hidden shrink-0 grid place-items-center">
                                        @if ($product->product_image)
                                            <img src="{{ asset('db_image/' . $product->product_image) }}" alt="{{ $product->product_name }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <x-icon name="package" class="w-5 h-5 text-slate-400"/>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-semibold text-slate-900 truncate">
                                            {{ $product->product_name }}
                                            @if ($product->size)
                                                <span class="ml-1 text-[10px] font-bold text-slate-500 bg-slate-100 rounded px-1.5 py-0.5">{{ $product->size }}</span>
                                            @endif
                                        </div>
                                        @if ($product->product_description)
                                            <div class="text-[11px] text-slate-500 truncate max-w-48">{{ $product->product_description }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 text-slate-500">{{ $product->category_name }} · {{ $product->supplier_name }}</td>
                            <td class="py-3">
                                @if (is_null($product->product_quantity) || $product->product_quantity == 0)
                                    <span class="rounded-full bg-red-100 text-red-700 px-2 py-0.5 text-[10px] font-bold">habis</span>
                                @elseif ($product->product_quantity <= 5)
                                    <span class="rounded-full bg-amber-100 text-amber-700 px-2 py-0.5 text-[10px] font-bold">sisa {{ $product->product_quantity }}</span>
                                @else
                                    <span class="rounded-full bg-emerald-100 text-emerald-700 px-2 py-0.5 text-[10px] font-bold">{{ $product->product_quantity }}</span>
                                @endif
                            </td>
                            <td class="py-3 text-right font-bold text-slate-900">Rp{{ number_format($product->product_price, 0, ',', '.') }}</td>
                            <td class="py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.update_product', $product->id) }}"
                                       class="inline-grid place-items-center w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100" title="Update">
                                        <x-icon name="pencil" class="w-4 h-4"/>
                                    </a>
                                    <a href="{{ route('admin.delete_product', $product->id) }}"
                                       onclick="return confirm('Hapus product {{ $product->product_name }}?')"
                                       class="inline-grid place-items-center w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100" title="Delete">
                                        <x-icon name="trash" class="w-4 h-4"/>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-slate-400 text-sm">Belum ada product</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
