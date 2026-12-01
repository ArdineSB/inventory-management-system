@extends('layout.app')

@section('title', 'Update Category')

@section('content')
    <h1>Update Category</h1>

    <form method="post" action="{{ route('admin.post_update_category', ['id' => $category->id]) }}">
        @csrf
        <div class="mb-3">
            <label for="category_name" class="form-label">Category Name</label>
            <input type="text" class="form-control" name="category_name" value="{{ $category->category_name }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection
