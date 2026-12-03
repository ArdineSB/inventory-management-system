@extends('layout.admin')

@section('title', 'Add Product')
@section('subtitle', 'Tambah produk baru')

@section('content')
    @if (session('add_product_message'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 flex items-center gap-2">
            <x-icon name="check" class="w-4 h-4"/>
            {{ session('add_product_message') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-5 max-w-2xl">
        <form action="{{ route('admin.post_add_product') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="product_image" class="block text-xs font-semibold text-slate-700 mb-1.5">Product Image</label>
                    <input type="file" id="product_image" name="product_image" accept="image/*"
                           class="w-full text-sm text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:text-xs file:font-semibold file:px-3 file:py-2 file:cursor-pointer hover:file:bg-blue-100">
                </div>
                <div class="sm:col-span-2">
                    <label for="product_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Product Name</label>
                    <input type="text" id="product_name" name="product_name" required
                           placeholder="cth: Samsung A55"
                           class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="sm:col-span-2">
                    <label for="product_description" class="block text-xs font-semibold text-slate-700 mb-1.5">Product Description</label>
                    <textarea id="product_description" name="product_description" rows="3"
                              placeholder="Deskripsi produk (opsional)"
                              class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500"></textarea>
                </div>
                <div>
                    <label for="product_quantity" class="block text-xs font-semibold text-slate-700 mb-1.5">Stok Awal (untuk ukuran di atas)</label>
                    <input type="number" id="product_quantity" name="product_quantity" min="1" placeholder="0"
                           class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
                    <p class="mt-1 text-[10px] text-slate-400">Ukuran & stok tambahan dikelola di halaman Restock.</p>
                </div>
                <div>
                    <label for="product_price" class="block text-xs font-semibold text-slate-700 mb-1.5">Product Price (Rp)</label>
                    <input type="number" id="product_price" name="product_price" min="0" placeholder="0"
                           class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="size" class="block text-xs font-semibold text-slate-700 mb-1.5">Ukuran (Size)</label>
                    <input type="text" id="size" name="size" placeholder="cth: M / XL / All Size"
                           class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="category_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Category</label>
                    <select id="category_name" name="category_name"
                            class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Pilih Category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="supplier_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Supplier</label>
                    <select id="supplier_name" name="supplier_name"
                            class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->supplier_name }}">{{ $supplier->supplier_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex items-center gap-3 mt-5">
                <button type="submit"
                        class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5">
                    Add Product
                </button>
                <a href="{{ route('admin.view_product') }}" class="text-sm text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    </div>
@endsection
