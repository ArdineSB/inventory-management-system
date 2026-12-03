<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }} — Lokalwear</title>
    @vite('resources/css/app.css')
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .invoice-sheet { border: none !important; box-shadow: none !important; margin: 0 !important; }
        }
        body { background: #F1F5F9; }
    </style>
</head>
<body class="py-8 print:py-0">
    {{-- toolbar (hilang saat cetak) --}}
    <div class="no-print max-w-3xl mx-auto px-6 mb-4 flex items-center justify-between">
        <a href="{{ route('user.view_order', $order->id) }}"
           class="rounded-lg border border-slate-200 bg-white text-slate-600 text-sm font-semibold px-4 py-2 hover:bg-slate-50">
            ← Kembali ke Detail Pesanan
        </a>
        <button onclick="window.print()"
                class="flex items-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-5 py-2">
            <x-icon name="printer" class="w-4 h-4"/>
            Cetak / Simpan PDF
        </button>
    </div>

    {{-- lembar invoice --}}
    <div class="invoice-sheet max-w-3xl mx-6 md:mx-auto bg-white rounded-2xl shadow print:shadow-none p-10 text-slate-900">
        {{-- kepala --}}
        <div class="flex items-start justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-9 h-9 rounded-lg bg-blue-600 grid place-items-center">
                        <x-icon name="package" class="w-5 h-5 text-white"/>
                    </span>
                    <div>
                        <div class="font-bold text-lg tracking-tight">Lokalwear</div>
                        <div class="text-[11px] text-slate-400">Gaya lokal, kualitas distro.</div>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <h1 class="text-3xl font-extrabold tracking-tight">INVOICE</h1>
                <div class="text-sm font-bold text-blue-600 mt-1">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</div>
                <div class="text-xs text-slate-400 mt-0.5">{{ $order->order_date->translatedFormat('d F Y') }}</div>
            </div>
        </div>

        {{-- info pelanggan & status --}}
        <div class="mt-8 grid grid-cols-2 gap-6">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Ditagihkan kepada</div>
                <div class="mt-2 text-sm">
                    <div class="font-bold">{{ $order->customer_name }}</div>
                    <div class="text-slate-500 mt-0.5">{{ $order->address ?? '—' }}</div>
                    <div class="text-slate-500">{{ $order->phone ?? '' }}</div>
                    <div class="text-slate-500">{{ $order->email ?? '' }}</div>
                </div>
            </div>
            <div class="text-right">
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Status</div>
                <div class="mt-2 flex flex-col items-end gap-1.5">
                    <x-status_badge :status="$order->status"/>
                    @if ($order->payment_status === 'dibayar')
                        <span class="rounded-full bg-emerald-100 text-emerald-700 px-2.5 py-1 text-[10px] font-bold">Sudah Dibayar</span>
                    @else
                        <span class="rounded-full bg-amber-100 text-amber-700 px-2.5 py-1 text-[10px] font-bold">Belum Bayar</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- tabel item --}}
        <table class="w-full mt-8 text-sm">
            <thead>
                <tr class="text-left text-[10px] uppercase tracking-widest text-slate-400 border-b-2 border-slate-200">
                    <th class="py-2.5 font-bold">Produk</th>
                    <th class="py-2.5 font-bold text-center">Qty</th>
                    <th class="py-2.5 font-bold text-right">Harga</th>
                    <th class="py-2.5 font-bold text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($order->items as $item)
                    <tr>
                        <td class="py-3 font-semibold">
                            {{ $item->product->product_name }}
                            @if ($item->size)
                                <span class="ml-1 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold px-1.5 py-0.5">{{ $item->size->size }}</span>
                            @endif
                        </td>
                        <td class="py-3 text-center text-slate-500">{{ $item->quantity }}</td>
                        <td class="py-3 text-right text-slate-500">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="py-3 text-right font-bold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-6 text-center text-slate-400 text-sm">Tidak ada item</td></tr>
                @endforelse
            </tbody>
        </table>

        {{-- total --}}
        <div class="mt-4 flex justify-end">
            <div class="w-64">
                <div class="flex justify-between text-sm py-1.5">
                    <span class="text-slate-500">Total Item</span>
                    <span class="font-semibold">{{ $order->items->sum('quantity') }} pcs</span>
                </div>
                <div class="flex justify-between items-center border-t-2 border-slate-200 pt-2 mt-1">
                    <span class="font-bold">Total</span>
                    <span class="text-xl font-extrabold text-blue-600">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- info pembayaran --}}
        <div class="mt-8 rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm">
            <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Pembayaran — Transfer Bank</div>
            <div class="mt-2 grid grid-cols-3 gap-4">
                <div>
                    <div class="text-[11px] text-slate-400">Bank</div>
                    <div class="font-bold">BCA</div>
                </div>
                <div>
                    <div class="text-[11px] text-slate-400">No. Rekening</div>
                    <div class="font-bold tracking-wider">0123 4567 89</div>
                </div>
                <div>
                    <div class="text-[11px] text-slate-400">a.n.</div>
                    <div class="font-bold">LOKALWEAR STORE</div>
                </div>
            </div>
        </div>

        {{-- footer --}}
        <div class="mt-8 pt-4 border-t border-slate-100 text-center text-xs text-slate-400">
            Terima kasih sudah belanja di Lokalwear. Simpan invoice ini sebagai bukti pesanan.
        </div>
    </div>
</body>
</html>
