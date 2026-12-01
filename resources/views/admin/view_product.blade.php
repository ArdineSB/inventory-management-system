@extends('layout.app')

@section('title', 'View Product')

@section('content')
    <h1>Products</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Product Image</th>
                <th>Product Name</th>
                <th>Product Description</th>
                <th>Product Quantity</th>
                <th>Product Price</th>
                <th>Category Name</th>
                <th>Supplier Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>
                        <img src="{{ asset('db_image/' . $product->product_image) }}" alt="{{ $product->product_image }}" style="width: 100px;">
                    </td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->product_description }}</td>
                    <td>{{ $product->product_quantity }}</td>
                    <td>{{ $product->product_price }}</td>
                    <td>{{ $product->category_name }}</td>
                    <td>{{ $product->supplier_name }}</td>
                    <td>
                        <a href="{{ route('admin.update_product', $product->id) }}" class="btn btn-warning">Update</a>
                        <a href="{{ route('admin.delete_product', $product->id) }}" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
