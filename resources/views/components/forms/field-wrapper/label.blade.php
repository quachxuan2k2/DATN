@props([
    'error' => false,
    'required' => false,
])

<label {{ $attributes->class(['mb-1 block items-center space-x-3 rtl:space-x-reverse']) }}>
	<span @class([
		'text-md font-semibold leading-4',
		'text-gray-700' => !$error,
		'text-danger-700' => $error,
	])>
		{{ $slot }}

		@if ($required)
			<sup class="text-danger-700 font-medium">*</sup>
		@endif
	</span>
</label>
