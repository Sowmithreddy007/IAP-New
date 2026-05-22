@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-claude-900 text-sm font-semibold leading-5 text-claude-900 focus:outline-none focus:border-claude-900 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-claude-800 hover:text-claude-900 hover:border-claude-200 focus:outline-none focus:text-claude-900 focus:border-claude-200 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
