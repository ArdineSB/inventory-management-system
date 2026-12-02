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
    <aside class="w-44 shrink-0 bg-slate-900 flex flex-col sticky top-0 h-screen">
        <div class="px-4 pt-5 pb-2 text-white font-bold text-[15px]">
            📦 IMS Admin
        </div>
        <nav class="mt-2 px-3 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="block rounded-lg px-3 py-2 text-sm {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                📊&nbsp; Dashboard
            </a>
            <a href="{{ route('admin.view_orders') }}"
               class="block rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.view_orders') || request()->routeIs('admin.view_order') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                🧾&nbsp; Orders
            </a>
            <a href="{{ route('admin.view_product') }}"
               class="block rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.*product*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                📦&nbsp; Products
            </a>
            <a href="{{ route('admin.view_category') }}"
               class="block rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.*category*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                🏷️&nbsp; Categories
            </a>
            <a href="{{ route('admin.view_supplier') }}"
               class="block rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.*supplier*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                🚚&nbsp; Suppliers
            </a>
        </nav>
        <div class="mt-auto border-t border-slate-800 p-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left rounded-lg px-3 py-2 text-sm text-slate-400 hover:text-white hover:bg-slate-800">
                    ⏻&nbsp; Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 min-w-0">
        <header class="px-8 pt-6 pb-2 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">@yield('title')</h1>
                <p class="text-sm text-slate-500 mt-0.5">@yield('subtitle')</p>
            </div>
            <div class="flex items-center gap-3">
                <input type="text" placeholder="🔍  Cari..."
                       class="hidden sm:block w-44 rounded-lg border-slate-200 text-sm placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                <div class="w-8 h-8 rounded-full bg-indigo-200 text-indigo-900 font-bold text-sm grid place-items-center">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <div class="px-8 py-6">
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
