@props(['status', 'kedaluwarsa' => false])

@php
    $styles = match ($status) {
        'Disetujui' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'Ditolak' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        'Selesai' => 'bg-slate-100 text-slate-700 ring-slate-500/20',
        default => 'bg-sky-50 text-sky-700 ring-sky-600/20',
    };

    $dot = match ($status) {
        'Disetujui' => 'bg-emerald-500',
        'Ditolak' => 'bg-rose-500',
        'Selesai' => 'bg-slate-400',
        default => 'bg-sky-500',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold tracking-wide ring-1 ring-inset {$styles}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $status }}
    @if($kedaluwarsa && $status === 'Terdaftar')
        <span class="text-[10px] font-semibold text-amber-700">(Kedaluwarsa)</span>
    @endif
</span>
