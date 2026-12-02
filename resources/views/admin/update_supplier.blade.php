@extends('layout.admin')

@section('title', 'Update Supplier')
@section('subtitle', 'Edit supplier #' . $supplier->id)

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-5 max-w-xl">
        <form action="{{ route('admin.post_update_supplier', $supplier->id) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="supplier_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Supplier Name</label>
                <input type="text" id="supplier_name" name="supplier_name" required
                       value="{{ $supplier->supplier_name }}"
                       class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label for="supplier_contact" class="block text-xs font-semibold text-slate-700 mb-1.5">Contact Info</label>
                <input type="text" id="supplier_contact" name="supplier_contact"
                       value="{{ $supplier->supplier_contact }}"
                       class="w-full rounded-lg border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="flex items-center gap-3">
                <button type="submit"
                        class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5">
                    Update
                </button>
                <a href="{{ route('admin.view_supplier') }}" class="text-sm text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    </div>
@endsection
