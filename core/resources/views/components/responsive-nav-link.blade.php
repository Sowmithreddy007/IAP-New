@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-claude-900 text-start text-base font-semibold text-claude-900 bg-claude-100 focus:outline-none focus:text-claude-900 focus:bg-claude-100 focus:border-claude-900 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-claude-800 hover:text-claude-900 hover:bg-claude-100 hover:border-claude-200 focus:outline-none focus:text-claude-900 focus:bg-claude-100 focus:border-claude-200 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
