@props(['status'])

@php
    $colors = [
        'pending' => 'bg-blue-100 text-blue-700',
        'disiapkan' => 'bg-amber-100 text-amber-700',
        'dikirim' => 'bg-indigo-100 text-indigo-700',
        'selesai' => 'bg-emerald-100 text-emerald-700',
        'dibatalkan' => 'bg-red-100 text-red-700',
    ];
    $labels = [
        'pending' => 'Pending',
        'disiapkan' => 'Disiapkan',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
@endphp

<span {{ $attributes->class(['rounded-full px-2 py-0.5 text-[10px] font-bold', $colors[$status] ?? 'bg-slate-100 text-slate-600']) }}>
    {{ $labels[$status] ?? $status }}
</span>
