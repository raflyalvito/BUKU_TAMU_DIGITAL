@props(['area'])

@php
    $styles = match ($area) {
        'Area Operasional' => 'bg-amber-50 text-amber-900 ring-amber-600/20',
        'Camp' => 'bg-violet-50 text-violet-800 ring-violet-600/20',
        default => 'bg-orange-50 text-orange-800 ring-orange-600/20',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold tracking-wide ring-1 ring-inset {$styles}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
    {{ $area }}
</span>
