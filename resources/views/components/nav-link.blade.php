@props(['active'])

@php
$classes = ($active ?? false)
            ? 'nav-link-active inline-flex items-center rounded-xl border px-4 py-2 text-sm font-semibold transition duration-200 focus:outline-none focus:ring-2 focus:ring-cyan-400/50'
            : 'inline-flex items-center rounded-xl border border-transparent px-4 py-2 text-sm font-medium text-slate-400 transition duration-200 hover:border-white/10 hover:bg-white/[0.04] hover:text-white focus:outline-none focus:ring-2 focus:ring-cyan-400/50';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
