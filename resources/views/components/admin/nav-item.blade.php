@props(['active'])

@php
	$classes = $active ?? false ? 'block text-base font-medium' : '';
@endphp

<a
	{{ $attributes->class(['block text-base font-sm rounded-lg hover:bg-gray-100 px-2 py-2 cursor-pointer'])->merge(['class' => $classes]) }}>
	{{ $slot }}
</a>
