@extends('layout.app')

@section('title', 'Update Supplier')

@section('content')
    <h2>Update Supplier</h2>
    <form action="{{ route('admin.post_update_supplier', $supplier->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Supplier Name</label>
            <input type="text" name="supplier_name" class="form-control" value="{{ $supplier->supplier_name }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Contact Info</label>
            <input type="text" name="supplier_contact" class="form-control" value="{{ $supplier->supplier_contact }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection
