<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokalwear — Gaya Lokal, Kualitas Distro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <style>
        .font-display { font-family: 'Fraunces', Georgia, serif; }
    </style>
</head>
<body class="bg-[#FAF9F6] text-stone-900 font-sans antialiased">

{{-- ================= NAV ================= --}}
<header class="sticky top-0 z-50 bg-[#FAF9F6]/90 backdrop-blur border-b border-stone-200/70">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-blue-600 grid place-items-center">
                <x-icon name="package" class="w-4.5 h-4.5 text-white"/>
            </span>
            <span class="font-display font-bold text-lg tracking-tight">Lokalwear</span>
        </a>
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-stone-600">
            <a href="#koleksi" class="hover:text-stone-900 transition">Koleksi</a>
            <a href="#kategori" class="hover:text-stone-900 transition">Kategori</a>
            <a href="#cara-belanja" class="hover:text-stone-900 transition">Cara Belanja</a>
            <a href="#testimoni" class="hover:text-stone-900 transition">Testimoni</a>
        </nav>
        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}" class="text-sm font-semibold text-stone-700 hover:text-stone-900 px-3 py-2 transition">Masuk</a>
            <a href="{{ route('register') }}" class="text-sm font-semibold bg-stone-900 text-white rounded-full px-5 py-2.5 hover:bg-stone-700 transition">Daftar</a>
        </div>
    </div>
</header>

{{-- ================= HERO ================= --}}
<section class="max-w-6xl mx-auto px-6 pt-16 pb-20 grid lg:grid-cols-2 gap-14 items-center">
    <div>
        <span class="inline-flex items-center gap-2 rounded-full border border-stone-300 bg-white px-4 py-1.5 text-xs font-semibold text-stone-600">
            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
            Koleksi lokal, langsung dari gudang
        </span>
        <h1 class="font-display text-5xl sm:text-6xl font-bold leading-[1.05] tracking-tight mt-6">
            Gaya lokal,<br>
            <em class="text-blue-600">kualitas distro.</em>
        </h1>
        <p class="mt-6 text-lg text-stone-600 leading-relaxed max-w-md">
            Kaos, kemeja, jaket, sampai celana — stok yang kamu lihat selalu tersedia, karena persediaan kami kelola real-time dari gudang sendiri.
        </p>
        <div class="mt-8 flex items-center gap-4">
            <a href="{{ route('user.catalog') }}" class="rounded-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-7 py-3.5 transition">
                Mulai Belanja →
            </a>
            <a href="#kategori" class="rounded-full border border-stone-300 bg-white text-sm font-semibold text-stone-700 px-7 py-3.5 hover:border-stone-400 transition">
                Lihat Kategori
            </a>
        </div>
        <div class="mt-10 flex items-center gap-8 text-sm">
            <div><span class="font-display text-3xl font-bold">{{ $stats['products'] }}+</span><span class="block text-stone-500 text-xs mt-1">Produk siap kirim</span></div>
            <div class="w-px h-10 bg-stone-300"></div>
            <div><span class="font-display text-3xl font-bold">{{ $stats['categories'] }}</span><span class="block text-stone-500 text-xs mt-1">Kategori koleksi</span></div>
            <div class="w-px h-10 bg-stone-300"></div>
            <div><span class="font-display text-3xl font-bold">{{ $stats['orders'] }}+</span><span class="block text-stone-500 text-xs mt-1">Pesanan diproses</span></div>
        </div>
    </div>
    <div class="relative">
        <div class="absolute -top-6 -left-6 w-48 h-48 rounded-full bg-amber-100 blur-2xl opacity-70"></div>
        <div class="absolute -bottom-8 -right-6 w-56 h-56 rounded-full bg-blue-100 blur-2xl opacity-70"></div>
        <div class="relative grid grid-cols-2 gap-5 rotate-1">
            @php $heroPicks = [$featured->get(0), $featured->get(3), $featured->get(1), $featured->get(4)]; @endphp
            @foreach ($heroPicks as $i => $p)
                @if ($p)
                    <div class="{{ $i % 2 === 0 ? '' : 'translate-y-8' }} bg-white rounded-3xl border border-stone-200/80 p-4 shadow-sm hover:shadow-md transition">
                        <div class="rounded-2xl overflow-hidden bg-stone-100 aspect-square">
                            @if ($p->product_image)
                                <img src="{{ asset('db_image/' . $p->product_image) }}" alt="{{ $p->product_name }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="mt-3 text-sm font-semibold truncate">{{ $p->product_name }}</div>
                        <div class="text-xs text-stone-500">{{ $p->category_name }}@if($p->size) · {{ $p->size }}@endif</div>
                        <div class="mt-1 text-sm font-bold text-blue-600">Rp{{ number_format($p->product_price, 0, ',', '.') }}</div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

{{-- ================= KATEGORI ================= --}}
<section id="kategori" class="bg-white border-y border-stone-200/70 py-20">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center max-w-xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-widest text-blue-600">Kategori</span>
            <h2 class="font-display text-4xl font-bold mt-2">Lengkap untuk setiap gaya</h2>
            <p class="text-stone-600 mt-3">Dari kaos harian sampai jaket statement — semua dikelola stoknya di satu sistem.</p>
        </div>
        <div class="mt-12 grid grid-cols-2 md:grid-cols-5 gap-5">
            @foreach ($categories as $category)
                <div class="group bg-[#FAF9F6] rounded-3xl border border-stone-200/80 p-6 text-center hover:border-blue-300 hover:-translate-y-1 transition">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-50 text-blue-600 grid place-items-center">
                        <x-icon name="{{ ['Kaos' => 'package', 'Kemeja' => 'doc', 'Jaket' => 'package', 'Celana' => 'tag', 'Aksesoris' => 'ban'][$category->category_name] ?? 'package' }}" class="w-7 h-7"/>
                    </div>
                    <div class="font-semibold mt-4">{{ $category->category_name }}</div>
                    <div class="text-xs text-stone-500 mt-1">{{ $categoryCounts[$category->category_name] ?? 0 }} produk tersedia</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= KOLEKSI ================= --}}
<section id="koleksi" class="max-w-6xl mx-auto px-6 py-20">
    <div class="flex items-end justify-between gap-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-blue-600">Koleksi Unggulan</span>
            <h2 class="font-display text-4xl font-bold mt-2">Pilihan minggu ini</h2>
        </div>
        <a href="{{ route('user.catalog') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 whitespace-nowrap">
            Lihat semua →
        </a>
    </div>
    <div class="mt-10 grid grid-cols-2 md:grid-cols-3 gap-6">
        @foreach ($featured as $product)
            <div class="bg-white rounded-3xl border border-stone-200/80 overflow-hidden group hover:shadow-md transition">
                <div class="relative aspect-square bg-stone-100 overflow-hidden">
                    @if ($product->product_image)
                        <img src="{{ asset('db_image/' . $product->product_image) }}" alt="{{ $product->product_name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @endif
                    <span class="absolute top-3 left-3 rounded-full bg-white/90 backdrop-blur px-3 py-1 text-[11px] font-bold text-stone-700">
                        {{ $product->category_name }}@if($product->size) · {{ $product->size }}@endif
                    </span>
                </div>
                <div class="p-5">
                    <div class="font-semibold truncate">{{ $product->product_name }}</div>
                    <p class="text-xs text-stone-500 mt-1 line-clamp-2">{{ $product->product_description }}</p>
                    <div class="mt-3 flex items-center justify-between">
                        <span class="font-bold text-blue-600">Rp{{ number_format($product->product_price, 0, ',', '.') }}</span>
                        <span class="text-[11px] font-bold {{ $product->product_quantity <= 5 ? 'text-amber-600 bg-amber-50' : 'text-emerald-600 bg-emerald-50' }} rounded-full px-2.5 py-1">
                            sisa {{ $product->product_quantity }}
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ================= CARA BELANJA ================= --}}
<section id="cara-belanja" class="bg-stone-900 text-white py-20">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center max-w-xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-widest text-blue-400">Cara Belanja</span>
            <h2 class="font-display text-4xl font-bold mt-2">Tiga langkah, langsung kirim</h2>
        </div>
        <div class="mt-12 grid md:grid-cols-3 gap-6">
            <div class="rounded-3xl bg-stone-800/60 border border-stone-700 p-7">
                <span class="font-display text-5xl font-bold text-blue-400">01</span>
                <div class="font-semibold text-lg mt-4">Daftar & masuk</div>
                <p class="text-stone-400 text-sm mt-2 leading-relaxed">Buat akun sekali — data pesanan kamu tersimpan dan bisa dilacak kapan saja.</p>
            </div>
            <div class="rounded-3xl bg-stone-800/60 border border-stone-700 p-7">
                <span class="font-display text-5xl font-bold text-blue-400">02</span>
                <div class="font-semibold text-lg mt-4">Pilih dari katalog</div>
                <p class="text-stone-400 text-sm mt-2 leading-relaxed">Klik produk untuk masuk keranjang, atur jumlah, lalu Place Order. Stok terkunci otomatis.</p>
            </div>
            <div class="rounded-3xl bg-stone-800/60 border border-stone-700 p-7">
                <span class="font-display text-5xl font-bold text-blue-400">03</span>
                <div class="font-semibold text-lg mt-4">Lacak pesanan</div>
                <p class="text-stone-400 text-sm mt-2 leading-relaxed">Tim gudang kami memproses pesananmu — statusnya kelihatan di halaman Pesanan Saya.</p>
            </div>
        </div>
    </div>
</section>

{{-- ================= FITUR ================= --}}
<section class="max-w-6xl mx-auto px-6 py-20">
    <div class="grid md:grid-cols-3 gap-6">
        <div class="rounded-3xl bg-white border border-stone-200/80 p-7">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 grid place-items-center">
                <x-icon name="check" class="w-5 h-5"/>
            </div>
            <div class="font-semibold mt-4">Stok real-time</div>
            <p class="text-sm text-stone-600 mt-2 leading-relaxed">Setiap pesanan langsung memotong stok gudang — nggak ada habis pas checkout.</p>
        </div>
        <div class="rounded-3xl bg-white border border-stone-200/80 p-7">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 grid place-items-center">
                <x-icon name="receipt" class="w-5 h-5"/>
            </div>
            <div class="font-semibold mt-4">Pesanan tercatat utuh</div>
            <p class="text-sm text-stone-600 mt-2 leading-relaxed">Order kamu tersimpan lengkap dengan detail item dan totalnya — transparan dari awal.</p>
        </div>
        <div class="rounded-3xl bg-white border border-stone-200/80 p-7">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 grid place-items-center">
                <x-icon name="truck" class="w-5 h-5"/>
            </div>
            <div class="font-semibold mt-4">Diproses cepat</div>
            <p class="text-sm text-stone-600 mt-2 leading-relaxed">Dari konveksi dan distro partner pilihan — koleksi {{ $stats['suppliers'] }} supplier terkurasi.</p>
        </div>
    </div>
</section>

{{-- ================= TESTIMONI ================= --}}
<section id="testimoni" class="bg-white border-y border-stone-200/70 py-20">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center max-w-xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-widest text-blue-600">Testimoni</span>
            <h2 class="font-display text-4xl font-bold mt-2">Kata mereka</h2>
        </div>
        <div class="mt-12 grid md:grid-cols-3 gap-6">
            <div class="rounded-3xl bg-[#FAF9F6] border border-stone-200/80 p-7">
                <p class="font-display italic text-lg leading-relaxed">"Flanelnya tebal banget, jahitannya rapi. Size-nya juga pas sesuai chart."</p>
                <div class="mt-6 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 font-bold text-sm grid place-items-center">RK</span>
                    <div><div class="text-sm font-semibold">Rina K.</div><div class="text-xs text-stone-500">Pelanggan sejak drop pertama</div></div>
                </div>
            </div>
            <div class="rounded-3xl bg-[#FAF9F6] border border-stone-200/80 p-7">
                <p class="font-display italic text-lg leading-relaxed">"Beli bombernya selasa, status pesanan jelas — packingnya juga aman."</p>
                <div class="mt-6 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 font-bold text-sm grid place-items-center">FN</span>
                    <div><div class="text-sm font-semibold">Fajar N.</div><div class="text-xs text-stone-500">Langganan jaket</div></div>
                </div>
            </div>
            <div class="rounded-3xl bg-[#FAF9F6] border border-stone-200/80 p-7">
                <p class="font-display italic text-lg leading-relaxed">"Stok di katalog beneran real-time. Diklik, ada. Nggak kayak toko lain."</p>
                <div class="mt-6 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 font-bold text-sm grid place-items-center">DL</span>
                    <div><div class="text-sm font-semibold">Dewi L.</div><div class="text-xs text-stone-500">Kolektor kemeja linen</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= CTA ================= --}}
<section class="max-w-6xl mx-auto px-6 py-20">
    <div class="rounded-[2.5rem] bg-blue-600 px-8 py-16 text-center text-white relative overflow-hidden">
        <div class="absolute -top-16 -left-16 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 -right-10 w-72 h-72 rounded-full bg-white/10"></div>
        <div class="relative">
            <h2 class="font-display text-4xl sm:text-5xl font-bold">Siap tampil <em>beda</em> besok?</h2>
            <p class="mt-4 text-blue-100 max-w-lg mx-auto">Daftar sekarang, koleksi minggu ini stoknya tinggal beberapa potong.</p>
            <div class="mt-8 flex items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="rounded-full bg-white text-blue-700 text-sm font-bold px-8 py-3.5 hover:bg-blue-50 transition">Daftar Gratis</a>
                <a href="{{ route('login') }}" class="rounded-full border border-white/40 text-sm font-semibold text-white px-8 py-3.5 hover:bg-white/10 transition">Masuk</a>
            </div>
        </div>
    </div>
</section>

{{-- ================= FOOTER ================= --}}
<footer class="border-t border-stone-200/70 bg-white">
    <div class="max-w-6xl mx-auto px-6 py-10 flex flex-col sm:flex-row items-center justify-between gap-6">
        <div class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-lg bg-blue-600 grid place-items-center">
                <x-icon name="package" class="w-4 h-4 text-white"/>
            </span>
            <span class="font-display font-bold">Lokalwear</span>
        </div>
        <nav class="flex items-center gap-6 text-sm text-stone-500">
            <a href="#koleksi" class="hover:text-stone-900">Koleksi</a>
            <a href="#kategori" class="hover:text-stone-900">Kategori</a>
            <a href="{{ route('login') }}" class="hover:text-stone-900">Masuk</a>
            <a href="{{ route('register') }}" class="hover:text-stone-900">Daftar</a>
        </nav>
        <p class="text-xs text-stone-400">© {{ date('Y') }} Lokalwear — PA Pemrograman Framework, PENS.</p>
    </div>
</footer>

</body>
</html>
