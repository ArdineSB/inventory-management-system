@extends('layout.admin')

@section('title', 'Add Supplier')
@section('subtitle', 'Tambah supplier baru')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-5 max-w-xl">
        <form action="{{ route('admin.post_add_supplier') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="supplier_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Supplier Name</label>
                <input type="text" id="supplier_name" name="supplier_name" required
                       placeholder="cth: Milon Jaya"
                       class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label for="supplier_contact" class="block text-xs font-semibold text-slate-700 mb-1.5">Contact Info</label>
                <input type="text" id="supplier_contact" name="supplier_contact"
                       placeholder="cth: 0812-3456-7890"
                       class="w-full rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="flex items-center gap-3">
                <button type="submit"
                        class="rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5">
                    Add Supplier
                </button>
                <a href="{{ route('admin.view_supplier') }}" class="text-sm text-slate-500 hover:text-slate-700">Batal</a>
            </div>
        </form>
    </div>
@endsection
