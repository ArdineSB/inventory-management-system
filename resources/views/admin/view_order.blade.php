@extends('layout.app')

@section('title', 'Order Detail')

@section('content')
    <h1>Order #{{ $order->id }}</h1>

    <div class="card mb-4">
        <div class="card-header">Customer</div>
        <div class="card-body">
            <p><strong>Name:</strong> {{ $order->customer_name }}</p>
            <p><strong>Phone:</strong> {{ $order->phone }}</p>
            <p><strong>Email:</strong> {{ $order->email }}</p>
            <p><strong>Date:</strong> {{ $order->order_date }}</p>
            <p><strong>Status:</strong> {{ $order->status }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Order Items</div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product->product_name }}</td>
                            <td>
                                <form action="{{ route('admin.update_quantity', $item->id) }}" method="POST">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" style="width: 70px;">
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                            <td>{{ $item->price }}</td>
                            <td>{{ $item->subtotal }}</td>
                            <td>
                                <a href="{{ route('admin.remove_order', $item->id) }}" class="btn btn-sm btn-danger">Remove</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-between">
                <strong>Total</strong>
                <strong>{{ $order->total }}</strong>
            </div>
        </div>
    </div>
@endsection
