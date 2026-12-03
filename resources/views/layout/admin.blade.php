<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IMS Admin') — IMS Admin</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100 font-sans antialiased">
<div class="flex min-h-screen">
    <aside class="w-16 shrink-0 bg-white border-r border-slate-200 flex flex-col items-center py-5 sticky top-0 h-screen">
        <div class="w-9 h-9 rounded-xl bg-blue-600 grid place-items-center mb-4">
            <x-icon name="package" class="w-5 h-5 text-white"/>
        </div>
        <nav class="flex flex-col gap-1">
            <a href="{{ route('dashboard') }}"
               class="w-10 h-10 rounded-lg grid place-items-center {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-100 hover:text-slate-700' }}"
               title="Dashboard">
                <x-icon name="home" class="w-5 h-5"/>
            </a>
            <a href="{{ route('admin.view_orders') }}"
               class="w-10 h-10 rounded-lg grid place-items-center {{ request()->routeIs('admin.view_orders') || request()->routeIs('admin.view_order') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-100 hover:text-slate-700' }}"
               title="Orders">
                <x-icon name="receipt" class="w-5 h-5"/>
            </a>
            <a href="{{ route('admin.view_stock') }}"
               class="w-10 h-10 rounded-lg grid place-items-center {{ request()->routeIs('admin.view_stock') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-100 hover:text-slate-700' }}"
               title="Restock">
                <x-icon name="sliders" class="w-5 h-5"/>
            </a>
            <a href="{{ route('admin.view_product') }}"
               class="w-10 h-10 rounded-lg grid place-items-center {{ request()->routeIs('admin.*product*') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-100 hover:text-slate-700' }}"
               title="Products">
                <x-icon name="package" class="w-5 h-5"/>
            </a>
            <a href="{{ route('admin.view_category') }}"
               class="w-10 h-10 rounded-lg grid place-items-center {{ request()->routeIs('admin.*category*') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-100 hover:text-slate-700' }}"
               title="Categories">
                <x-icon name="tag" class="w-5 h-5"/>
            </a>
            <a href="{{ route('admin.view_supplier') }}"
               class="w-10 h-10 rounded-lg grid place-items-center {{ request()->routeIs('admin.*supplier*') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-100 hover:text-slate-700' }}"
               title="Suppliers">
                <x-icon name="truck" class="w-5 h-5"/>
            </a>
        </nav>
        <div class="mt-auto flex flex-col items-center gap-3">
            <a href="{{ route('profile.edit') }}"
               class="w-10 h-10 rounded-lg grid place-items-center {{ request()->routeIs('profile.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-500 hover:bg-slate-100 hover:text-slate-700' }}"
               title="Pengaturan Akun">
                <x-icon name="settings" class="w-5 h-5"/>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-10 h-10 rounded-lg grid place-items-center text-slate-400 hover:bg-slate-100 hover:text-red-500" title="Logout">
                    <x-icon name="power" class="w-5 h-5"/>
                </button>
            </form>
            <div class="w-8 h-8 rounded-full bg-blue-200 text-blue-900 font-bold text-sm grid place-items-center" title="{{ auth()->user()->name }}">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </aside>

    <main class="flex-1 min-w-0">
        <header class="px-8 pt-6 pb-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">@yield('title')</h1>
                <p class="text-sm text-slate-500 mt-0.5">@yield('subtitle')</p>
            </div>
            <div class="flex items-center gap-3">
                @yield('header-actions')
            </div>
        </header>

        <div class="px-8 py-6">
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
