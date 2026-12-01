@extends('layout.app')

@section('title', 'Orders')

@section('content')
    <h1>Orders</h1>

    @if (session('order_message'))
        <div class="alert alert-success">
            {{ session('order_message') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">Order Summary</div>
                <div class="card-body">
                    @php $grand_total = 0; @endphp
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cart as $product_id => $item)
                                @php
                                    $total_price = $item['quantity'] * $item['price'];
                                    $grand_total += $total_price;
                                @endphp
                                <tr>
                                    <td>{{ $item['product_name'] }}</td>
                                    <td>
                                        <form action="{{ route('admin.update_cart_quantity', $product_id) }}" method="POST">
                                            @csrf
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width: 70px;">
                                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                        </form>
                                    </td>
                                    <td>{{ $item['price'] }}</td>
                                    <td>{{ $total_price }}</td>
                                    <td>
                                        <a href="{{ route('admin.remove_cart', $product_id) }}" class="btn btn-sm btn-danger">Remove</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between">
                        <strong>Total Balance</strong>
                        <strong>{{ $grand_total }}</strong>
                    </div>

                    <form action="{{ route('admin.place_order') }}" method="POST" class="mt-3">
                        @csrf
                        <div class="mb-2">
                            <input type="text" name="customer_name" class="form-control" placeholder="customer name" required>
                        </div>
                        <div class="mb-2">
                            <input type="text" name="phone" class="form-control" placeholder="phone">
                        </div>
                        <div class="mb-2">
                            <input type="email" name="email" class="form-control" placeholder="email">
                        </div>
                        <button type="submit" class="btn btn-primary">Place Order</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">Products (click to add to order)</div>
                <div class="card-body row">
                    @foreach ($products as $product)
                        <div class="col-md-4 mb-3 text-center">
                            <a href="{{ route('admin.post_orders', $product->id) }}">
                                <img src="{{ asset('db_image/' . $product->product_image) }}" alt="{{ $product->product_name }}" style="width: 100px;"><br>
                                {{ $product->product_name }} ({{ $product->product_quantity }})
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <h3 class="mt-4">Order List</h3>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Date</th>
                <th>Status</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->phone }}</td>
                    <td>{{ $order->email }}</td>
                    <td>{{ $order->order_date }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->total }}</td>
                    <td>
                        <a href="{{ route('admin.view_order', $order->id) }}" class="btn btn-sm btn-info">View</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
