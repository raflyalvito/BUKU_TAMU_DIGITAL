@props([
    'size' => 'md',
    'badge' => true,
    'alt' => 'Logo PetroChina International Jabung Ltd',
])

@php
    $sizeClasses = match ($size) {
        'xs' => 'h-6 w-6 rounded-lg p-0.5',
        'sm' => 'h-8 w-8 rounded-xl p-1',
        'lg' => 'h-12 w-12 rounded-2xl p-1.5',
        'xl' => 'h-14 w-14 rounded-2xl p-2',
        default => 'h-9 w-9 sm:h-10 sm:w-10 rounded-xl p-1',
    };

    $imgOnlyClasses = match ($size) {
        'xs' => 'h-6 w-6',
        'sm' => 'h-8 w-8',
        'lg' => 'h-12 w-12',
        'xl' => 'h-14 w-14',
        default => 'h-9 w-9 sm:h-10 sm:w-10',
    };
@endphp

@if ($badge)
    <div {{ $attributes->merge(['class' => "brand-logo-badge inline-flex shrink-0 items-center justify-center bg-white shadow-md shadow-black/20 ring-1 ring-white/80 $sizeClasses"]) }}>
        <img src="{{ asset('images/logo-petrochina.png') }}"
             alt="{{ $alt }}"
             class="h-full w-full object-contain">
    </div>
@else
    <img src="{{ asset('images/logo-petrochina.png') }}"
         alt="{{ $alt }}"
         {{ $attributes->merge(['class' => "shrink-0 object-contain $imgOnlyClasses"]) }}>
@endif
