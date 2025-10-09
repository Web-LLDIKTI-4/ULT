@props(['active'])

@php
$classes = ($active ?? false)
            ? 'active'
            : '';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} style="background: {{ $attributes['background'] }};">
    {{-- Icon --}}
    {{ $slot }}
</a>
