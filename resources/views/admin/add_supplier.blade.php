@extends('layout.app')

@section('title', 'Add Supplier')

@section('content')
    <h2>Add Supplier</h2>
    <form action="{{ route('admin.post_add_supplier') }}" method="post">
        @csrf
        <div class="mb-3">
            <label class="form-label">Supplier Name</label>
            <input type="text" name="supplier_name" class="form-control" placeholder="Enter supplier name">
        </div>
        <div class="mb-3">
            <label class="form-label">Contact Info</label>
            <input type="text" name="supplier_contact" class="form-control" placeholder="Enter contact info">
        </div>
        <button type="submit" class="btn btn-primary">Add Supplier</button>
    </form>
@endsection
