@props([
    'color' => 'primary',
    'href' => null,
    'label' => 'Action',
])
<div {{ $attributes->class(['text-sm']) }}>

	<a href="{{ $href }}"
		{{ $attributes->class([
		    'hover:decoration-auto hover:underline underline-offset-2 flex flex-row space-x-1',
		    'text-' . $color . '-500',
		]) }}>
		@if ($icon)
			<div class="my-auto mr-2 h-4 w-4">
				{{ $icon }}
			</div>
		@endif
		{{ $label }}
	</a>
</div>
