@props([
    'footer' => null,
    'header' => null,
])

<div>
	<div class="block overflow-x-auto">
		<div class="w-full text-left text-sm text-gray-500">
			<table class="w-full text-left text-sm text-gray-500">
				@if ($header)
					<thead class="bg-gray-50 text-xs uppercase text-gray-700">
						<tr>
							{{ $header }}
						</tr>
					</thead>
				@endif

				<tbody @class(['divide-y whitespace-nowrap'])>
					{{ $slot }}
				</tbody>

				@if ($footer)
					<tfoot>
						<tr class="bg-gray-50">{{ $footer }}</tr>
					</tfoot>
				@endif
			</table>
		</div>

		@if (isset($paginator))
			<div {{ $attributes->class(['p-2']) }}>
				{{ $paginator }}
			</div>
		@endif
	</div>
</div>
