@extends('layout.app')

@section('title', 'View Supplier')

@section('content')
    <h1>Suppliers</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Supplier Name</th>
                <th>Supplier Contact</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->supplier_name }}</td>
                    <td>{{ $supplier->supplier_contact }}</td>
                    <td>
                        <a href="{{ route('admin.update_supplier', $supplier->id) }}" class="btn btn-success">Update</a>
                        <a href="{{ route('admin.delete_supplier', $supplier->id) }}"
                           class="btn btn-danger"
                           onclick="return confirm('Are you sure you want to delete this supplier?')">
                            Delete
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
