@props(['area'])

@php
    $styles = match ($area) {
        'Area Operasional' => 'bg-amber-50 text-amber-800 ring-amber-600/20',
        'Camp' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
        default => 'bg-teal-50 text-teal-700 ring-teal-600/20',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset {$styles}"]) }}>
    {{ $area }}
</span>
