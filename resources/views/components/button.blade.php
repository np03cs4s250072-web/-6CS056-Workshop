@props(['variant' => 'primary', 'size' => 'md', 'href' => null])

@php
    $variants = [
        'primary' => 'border-transparent bg-blue-600 text-white hover:bg-blue-700',
        'secondary' => 'border-gray-300 bg-white text-gray-700 hover:bg-gray-100',
        'danger' => 'border-red-300 bg-white text-red-700 hover:bg-red-50',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5',
        'md' => 'px-4 py-2.5',
    ];

    $classes = 'inline-flex items-center justify-center rounded-md border text-sm font-medium whitespace-nowrap cursor-pointer '
        .'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 '
        .'disabled:pointer-events-none disabled:opacity-50 '
        .$variants[$variant].' '.$sizes[$size];
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
