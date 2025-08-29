<x-admin-layout>

	<x-slot:headerTitle>Tạo bài viết mới</x-slot:headerTitle>

	<x-admin.card>
		<form action="{{ route('admin.post.store') }}" method="post" enctype="multipart/form-data">
			@csrf
			<div class="grid grid-cols-12 gap-4">
				<div class="col-span-4">
					<x-forms.field-wrapper label="Tiêu đề" id="title" required>
						<x-forms.text-input id="title" class="mt-1 block w-full" type="text" name="title" required autofocus />
					</x-forms.field-wrapper>
				</div>
				<div class="col-span-4">
					<x-forms.field-wrapper label="Slug" id="slug" required>
						<x-forms.text-input id="slug" class="mt-1 block w-full" type="text" name="slug" required autofocus />
					</x-forms.field-wrapper>
				</div>
				<div class="col-span-4">
					<x-forms.field-wrapper label="Chuyên mục bài viết" id="post_type" required>
						<x-forms.select id="post_type_id">
							@foreach ($postTypes as $postType)
								<option value="{{ $postType['id'] }}">{{ $postType['name'] }}</option>
							@endforeach
						</x-forms.select>
					</x-forms.field-wrapper>
				</div>
				<div class="col-span-4">
					<x-forms.field-wrapper label="Ảnh bìa" id="cover">
						<x-forms.file-upload id="cover"></x-forms.file-upload>
					</x-forms.field-wrapper>
				</div>

				{{-- <textarea name="" id="description" cols="30" rows="10"></textarea> --}}

				<div class="col-span-12">
					<x-forms.field-wrapper label="Description" id="description">
						<x-forms.text-area id="description" rows="3" cols="50" maxLength="1000"></x-forms.text-area>
					</x-forms.field-wrapper>
				</div>

			</div>

			<x-forms.field-wrapper class="col-span-full pt-4" id="content" label="Nội dung">
				<x-forms.editor></x-forms.editor>
			</x-forms.field-wrapper>

			<div class="flex justify-end pt-6">
				<x-button type="submit">Tạo</x-button>
			</div>
		</form>
	</x-admin.card>

</x-admin-layout>
