@props([
    'id' => null,
    'label' => null,
    'required' => null,
])
<div {{ $attributes->class(['w-full']) }}>
	@if ($label)
		<x-forms.field-wrapper.label :required="$required"
			for="{{ $id }}">{{ $label }}</x-forms.field-wrapper.label>
	@endif
	{{ $slot }}
	@error($id)
		<x-forms.field-wrapper.error-message> {{ $message }}</x-forms.field-wrapper.error-message>
	@enderror
</div>
