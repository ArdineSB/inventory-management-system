@extends('layout.app')

@section('title', 'Add Product')

@section('content')
    <h2>Add Product</h2>
    <form method="POST" enctype="multipart/form-data">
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
                <option>category 1</option>
                <option>category 2</option>
                <option>category 3</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Supplier</label>
            <select name="supplier_name" class="form-select">
                <option>SPL1</option>
                <option>SPL2</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>
@endsection
