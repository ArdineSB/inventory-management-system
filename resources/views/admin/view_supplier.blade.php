@extends('layout.app')

@section('title', 'View Supplier')

@section('content')
    <h1>Suppliers</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Supplier Name</th>
                <th>Supplier Contact</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->supplier_name }}</td>
                    <td>{{ $supplier->supplier_contact }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
