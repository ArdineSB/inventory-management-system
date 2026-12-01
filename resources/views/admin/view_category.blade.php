@extends('layout.app')

@section('title', 'View Category')

@section('content')
    <h1>Categories</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Category ID</th>
                <th>Category Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->category_name }}</td>
                    <td>
                        <a href="{{ route('admin.update_category', $category->id) }}" class="btn btn-success">Update</a>
                        <a href="{{ route('admin.delete_category', $category->id) }}"
                           class="btn btn-danger"
                           onclick="return confirm('Are you sure?')">
                            Delete
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
