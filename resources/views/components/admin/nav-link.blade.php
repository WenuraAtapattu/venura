@props(['active' => false, 'href' => '#'])

@php
$classes = $active
    ? 'flex items-center px-4 py-2 text-sm font-medium text-white bg-indigo-800 rounded-md group'
    : 'flex items-center px-4 py-2 text-sm font-medium text-indigo-100 rounded-md hover:bg-indigo-600 hover:text-white group';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    <span class="flex items-center">
        {{ $slot }}
    </span>
</a>