@extends('layout.app')

@section('title', 'Update Product')

@section('content')
    <h2>Update Product</h2>

    @if (session('update_product_message'))
        <div class="bg-secondary" style="color: white;">
            {{ session('update_product_message') }}
        </div>
    @endif

    <form action="{{ route('admin.post_update_product', ['id' => $product->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Old Image</label>
            <img src="{{ asset('db_image/' . $product->product_image) }}" style="width: 100px;">
        </div>
        <div class="mb-3">
            <label class="form-label">Upload New Image</label>
            <input type="file" name="product_image" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" value="{{ $product->product_name }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Product Description</label>
            <textarea class="form-control" id="product_description" name="product_description">{{ $product->product_description }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Product Quantity</label>
            <input type="number" name="product_quantity" class="form-control" value="{{ $product->product_quantity }}" min="1">
        </div>
        <div class="mb-3">
            <label class="form-label">Product Price</label>
            <input type="number" name="product_price" class="form-control" value="{{ $product->product_price }}" min="0">
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_name" class="form-select">
                <option value="{{ $product->category_name }}">{{ $product->category_name }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Supplier</label>
            <select name="supplier_name" class="form-select">
                <option value="{{ $product->supplier_name }}">{{ $product->supplier_name }}</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->supplier_name }}">{{ $supplier->supplier_name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
@endsection
