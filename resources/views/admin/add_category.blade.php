@extends('layout.admin')

@section('title', 'Add Category')
@section('subtitle', 'Tambah kategori produk baru')

@section('content')
    @if (session('add_category_message'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 flex items-center gap-2">
            <x-icon name="check" class="w-4 h-4"/>
            {{ session('add_category_message') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-5 max-w-xl">
        <form action="{{ route('admin.post_add_category') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="category_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Category Name</label>
                <input type="text" id="category_name" name="category_name" required
                       placeholder="cth: Elektronik"
                       class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="flex items-center gap-3">
                <button type="submit"
                        class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5">
                    Add Category
                </button>
                <a href="{{ route('admin.view_category') }}" class="text-sm text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    </div>
@endsection
