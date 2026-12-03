@extends('layout.admin')

@section('title', 'Restock')
@section('subtitle', 'Tambah stok per ukuran — atau tambah ukuran baru')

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

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Tabel varian --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-4">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <x-icon name="package" class="w-4 h-4 text-slate-400"/>
                Stok per Ukuran
            </h2>
            <table class="w-full mt-3 text-sm">
                <thead>
                    <tr class="text-left text-[10px] uppercase tracking-wide text-slate-500 border-b border-slate-100">
                        <th class="py-2 font-semibold">Produk</th>
                        <th class="py-2 font-semibold">Ukuran</th>
                        <th class="py-2 font-semibold text-right">Stok</th>
                        <th class="py-2 font-semibold text-right">Supplier</th>
                        <th class="py-2 font-semibold text-right">Restock</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sizes as $size)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 font-semibold text-slate-900">{{ $size->product->product_name }}</td>
                            <td class="py-3">
                                <span class="rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold px-2 py-0.5">{{ $size->size }}</span>
                            </td>
                            <td class="py-3 text-right">
                                <span class="font-bold {{ $size->quantity == 0 ? 'text-red-600' : ($size->quantity <= 5 ? 'text-amber-600' : 'text-emerald-600') }}">
                                    {{ $size->quantity }}
                                </span>
                            </td>
                            <td class="py-3 text-right text-xs text-slate-500">{{ $size->product->supplier_name }}</td>
                            <td class="py-3">
                                <form action="{{ route('admin.restock', $size->id) }}" method="POST"
                                      class="flex items-center justify-end gap-1">
                                    @csrf
                                    <input type="number" name="quantity" value="10" min="1" required
                                           class="w-16 h-7 text-center rounded-md border-slate-200 text-xs font-semibold p-0">
                                    <button type="submit"
                                            class="rounded-md bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-bold px-2.5 py-1.5 whitespace-nowrap">
                                        + Restock
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-slate-400 text-sm">Belum ada varian ukuran</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tambah ukuran baru --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-4 self-start">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <x-icon name="plus" class="w-4 h-4 text-slate-400"/>
                Tambah Ukuran Baru
            </h2>
            <p class="mt-1.5 text-xs text-slate-500">Produk belum punya ukuran XXL? Tambahkan di sini beserta stok awalnya.</p>
            <form action="" method="POST" id="add-size-form" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Produk</label>
                    <select id="product-select" class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                            onchange="document.getElementById('add-size-form').action = '{{ url('add_size') }}/' + this.value">
                        <option value="">— pilih produk —</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <div class="flex-1">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Ukuran</label>
                        <input type="text" name="size" placeholder="mis. XXL" required
                               class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div class="w-28">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Stok awal</label>
                        <input type="number" name="quantity" value="0" min="0" required
                               class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
                <button type="submit"
                        class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5">
                    Tambah Ukuran
                </button>
            </form>
        </div>
    </div>
@endsection
