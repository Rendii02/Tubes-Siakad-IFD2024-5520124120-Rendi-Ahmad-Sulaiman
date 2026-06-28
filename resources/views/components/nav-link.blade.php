@props(['href', 'active' => false])

@php
$classes = $active
    ? 'block rounded-lg bg-slate-700 px-4 py-3 text-sm font-medium text-white'
    : 'block rounded-lg px-4 py-3 text-sm font-medium text-slate-300 hover:bg-slate-700 hover:text-white';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
