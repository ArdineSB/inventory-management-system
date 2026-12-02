@extends('layout.admin')

@section('title', 'Suppliers')
@section('subtitle', $suppliers->count() . ' supplier terdaftar')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-4">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Suppliers</h2>
            <a href="{{ route('admin.add_supplier') }}"
               class="flex items-center gap-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2">
                <x-icon name="plus" class="w-3.5 h-3.5"/>
                Tambah
            </a>
        </div>
        <table class="w-full mt-3 text-sm">
            <thead>
                <tr class="text-left text-[10px] uppercase tracking-wide text-slate-500 border-b border-slate-100">
                    <th class="py-2 font-semibold">ID</th>
                    <th class="py-2 font-semibold">Supplier Name</th>
                    <th class="py-2 font-semibold">Contact</th>
                    <th class="py-2 font-semibold text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($suppliers as $supplier)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 text-slate-400">{{ $supplier->id }}</td>
                        <td class="py-3 font-semibold text-slate-900">{{ $supplier->supplier_name }}</td>
                        <td class="py-3 text-slate-500">{{ $supplier->supplier_contact }}</td>
                        <td class="py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.update_supplier', $supplier->id) }}"
                                   class="inline-grid place-items-center w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100" title="Update">
                                    <x-icon name="pencil" class="w-4 h-4"/>
                                </a>
                                <a href="{{ route('admin.delete_supplier', $supplier->id) }}"
                                   onclick="return confirm('Hapus supplier {{ $supplier->supplier_name }}?')"
                                   class="inline-grid place-items-center w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100" title="Delete">
                                    <x-icon name="trash" class="w-4 h-4"/>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-8 text-center text-slate-400 text-sm">Belum ada supplier</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
