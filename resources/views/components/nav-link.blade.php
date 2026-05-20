@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-emerald-500 dark:border-emerald-400 text-sm font-medium leading-5 text-emerald-900 dark:text-emerald-100 focus:outline-none focus:border-emerald-600 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-emerald-700 dark:text-emerald-200 hover:text-emerald-900 dark:hover:text-emerald-100 hover:border-emerald-300 dark:hover:border-emerald-500 focus:outline-none focus:text-emerald-900 dark:focus:text-emerald-100 focus:border-emerald-300 dark:focus:border-emerald-500 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
