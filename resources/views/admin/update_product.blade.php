@extends('layout.admin')

@section('title', 'Update Product')
@section('subtitle', 'Edit produk #' . $product->id)

@section('content')
    @if (session('update_product_message'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 flex items-center gap-2">
            <x-icon name="check" class="w-4 h-4"/>
            {{ session('update_product_message') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-5 max-w-2xl">
        <form action="{{ route('admin.post_update_product', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2 flex items-center gap-4">
                    <div class="w-20 h-20 rounded-xl bg-slate-100 overflow-hidden grid place-items-center shrink-0">
                        @if ($product->product_image)
                            <img src="{{ asset('db_image/' . $product->product_image) }}" alt="{{ $product->product_name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <x-icon name="package" class="w-8 h-8 text-slate-400"/>
                        @endif
                    </div>
                    <div class="flex-1">
                        <label for="product_image" class="block text-xs font-semibold text-slate-700 mb-1.5">Upload New Image (opsional)</label>
                        <input type="file" id="product_image" name="product_image" accept="image/*"
                               class="w-full text-sm text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:text-xs file:font-semibold file:px-3 file:py-2 file:cursor-pointer hover:file:bg-blue-100">
                    </div>
                </div>
                <div class="sm:col-span-2">
                    <label for="product_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Product Name</label>
                    <input type="text" id="product_name" name="product_name" required
                           value="{{ $product->product_name }}"
                           class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div class="sm:col-span-2">
                    <label for="product_description" class="block text-xs font-semibold text-slate-700 mb-1.5">Product Description</label>
                    <textarea id="product_description" name="product_description" rows="3"
                              class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">{{ $product->product_description }}</textarea>
                </div>
                <div>
                    <label for="product_quantity" class="block text-xs font-semibold text-slate-700 mb-1.5">Product Quantity</label>
                    <input type="number" id="product_quantity" name="product_quantity" min="0"
                           value="{{ $product->product_quantity }}"
                           class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="product_price" class="block text-xs font-semibold text-slate-700 mb-1.5">Product Price (Rp)</label>
                    <input type="number" id="product_price" name="product_price" min="0"
                           value="{{ $product->product_price }}"
                           class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="size" class="block text-xs font-semibold text-slate-700 mb-1.5">Ukuran (Size)</label>
                    <input type="text" id="size" name="size"
                           value="{{ $product->size }}"
                           class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="category_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Category</label>
                    <select id="category_name" name="category_name"
                            class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="{{ $product->category_name }}" selected>{{ $product->category_name }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="supplier_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Supplier</label>
                    <select id="supplier_name" name="supplier_name"
                            class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="{{ $product->supplier_name }}" selected>{{ $product->supplier_name }}</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->supplier_name }}">{{ $supplier->supplier_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex items-center gap-3 mt-5">
                <button type="submit"
                        class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5">
                    Update Product
                </button>
                <a href="{{ route('admin.view_product') }}" class="text-sm text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    </div>
@endsection
