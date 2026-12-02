@extends('layout.admin')

@section('title', 'Update Category')
@section('subtitle', 'Edit category #' . $category->id)

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-5 max-w-xl">
        <form action="{{ route('admin.post_update_category', $category->id) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="category_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Category Name</label>
                <input type="text" id="category_name" name="category_name" required
                       value="{{ $category->category_name }}"
                       class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="flex items-center gap-3">
                <button type="submit"
                        class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5">
                    Update
                </button>
                <a href="{{ route('admin.view_category') }}" class="text-sm text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    </div>
@endsection
