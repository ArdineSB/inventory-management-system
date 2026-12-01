@extends('layout.app')

@section('title', 'Add Category')

@section('content')
    <h1>Add Category</h1>

    <form method="POST" action="{{ route('admin.post_add_category') }}">
        @csrf
        <div class="mb-3">
            <input type="text" name="category_name" placeholder="category name" class="form-control">
        </div>
        <input type="submit" name="submit" value="Add Category" style="background-color: green; color: white; padding: 8px;">
    </form>
@endsection
