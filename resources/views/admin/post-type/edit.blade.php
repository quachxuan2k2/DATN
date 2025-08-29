@props(['mainPostTypes'])

<x-admin-layout>

	<x-slot:headerTitle>Cập nhật chuyên mục bài viết</x-slot:headerTitle>


	<x-admin.card>
		<form action="{{ route('admin.post-type.update', $postType) }}" method="post">
			@csrf
			@method('PUT')
			<div class="grid grid-cols-12 gap-3">
				<div class="col-span-6">
					<x-forms.field-wrapper label="Tên chuyên mục" required>
						<x-forms.text-input value="{{ old('name', $postType->name) }}" id="name" class="mt-1 block w-full" type="text"
							name="name" required />
					</x-forms.field-wrapper>
				</div>
				<div class="col-span-6">
					<x-forms.field-wrapper label="Slug" required>
						<x-forms.text-input value="{{ old('slug', $postType->slug) }}" id="slug" class="mt-1 block w-full"
							type="text" name="slug" required />
					</x-forms.field-wrapper>
				</div>

			</div>


			{{-- Submit --}}
			<div class="flex justify-end pt-4">
				<x-button type="submit">Cập nhật</x-button>
			</div>
		</form>

	</x-admin.card>

</x-admin-layout>
