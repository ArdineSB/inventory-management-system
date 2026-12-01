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
@endsection
