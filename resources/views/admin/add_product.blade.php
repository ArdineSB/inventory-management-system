@extends('layout.app')

@section('title', 'Add Product')

@section('content')
    <h2>Add Product</h2>

    @if (session('add_product_message'))
        <div class="bg-secondary" style="color: white;">
            {{ session('add_product_message') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.post_add_product') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file" name="product_image" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" placeholder="Enter product name">
        </div>
        <div class="mb-3">
            <label class="form-label">Product Description</label>
            <textarea class="form-control" id="product_description" name="product_description" placeholder="enter product description"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Product Quantity</label>
            <input type="number" name="product_quantity" class="form-control" placeholder="quantity" min="1">
        </div>
        <div class="mb-3">
            <label class="form-label">Product Price</label>
            <input type="number" name="product_price" class="form-control" placeholder="Enter price" min="0">
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_name" class="form-select">
                <option value="">-- Select Category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Supplier</label>
            <select name="supplier_name" class="form-select">
                <option value="">-- Select Supplier --</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->supplier_name }}">{{ $supplier->supplier_name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>
@endsection
