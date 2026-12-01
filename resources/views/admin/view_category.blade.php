@extends('layout.app')

@section('title', 'View Category')

@section('content')
    <h1>Categories</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Category ID</th>
                <th>Category Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->category_name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
