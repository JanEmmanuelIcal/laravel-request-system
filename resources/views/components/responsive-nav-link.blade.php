@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-xl border border-cyan-300/20 bg-cyan-300/[0.08] px-4 py-3 text-start text-sm font-semibold text-cyan-200 transition focus:outline-none focus:ring-2 focus:ring-cyan-400/50'
            : 'block w-full rounded-xl border border-transparent px-4 py-3 text-start text-sm font-medium text-slate-400 transition hover:border-white/10 hover:bg-white/[0.04] hover:text-white focus:outline-none focus:ring-2 focus:ring-cyan-400/50';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
