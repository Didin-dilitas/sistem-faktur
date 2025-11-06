@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full px-4 py-2 text-start text-sm font-medium text-indigo-700 bg-indigo-50 rounded-md focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full px-4 py-2 text-start text-sm font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 rounded-md focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>