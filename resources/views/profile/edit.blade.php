@extends(auth()->user()->type === 'admin' ? 'layout.admin' : 'layout.user')

@section('title', 'Pengaturan Akun')
@section('subtitle', 'Kelola profil, password, dan hapus akun')

@section('content')
    <div class="max-w-2xl space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <x-icon name="doc" class="w-4 h-4 text-slate-400"/>
                Informasi Profil
            </h2>
            <div class="mt-4">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <h2 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                <x-icon name="lock" class="w-4 h-4 text-slate-400"/>
                Ganti Password
            </h2>
            <div class="mt-4">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-red-200 p-5">
            <h2 class="text-sm font-bold text-red-600 flex items-center gap-2">
                <x-icon name="alert" class="w-4 h-4 text-red-400"/>
                Zona Berbahaya
            </h2>
            <div class="mt-4">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
