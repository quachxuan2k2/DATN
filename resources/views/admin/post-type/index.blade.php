<x-admin-layout>
	<x-slot:headerTitle>Chuyên mục bài viết</x-slot:headerTitle>

	<x-slot:actions>
		<x-button>
			<a href="{{ route('admin.post-type.create') }}" class="block">Tạo chuyên mục mới</a>
		</x-button>
	</x-slot:actions>

	<x-admin.card>
		<x-tables.table>
			<x-slot:header>
				<x-tables.header-cell>Tên chuyên mục</x-tables.header-cell>
				<x-tables.header-cell>slug</x-tables.header-cell>
				<x-tables.header-cell>Created At</x-tables.header-cell>
				<x-tables.header-cell>Updated At</x-tables.header-cell>
				<x-tables.header-cell></x-tables.header-cell>
			</x-slot:header>

			@foreach ($postTypes as $postType)
				<x-tables.row>
					<x-tables.cell>
						{{ $postType->name }}
					</x-tables.cell>
					<x-tables.cell>
						{{ $postType->slug }}
					</x-tables.cell>
					<x-tables.cell>
						{{ $postType->created_at }}
					</x-tables.cell>
					<x-tables.cell>
						{{ $postType->updated_at }}
					</x-tables.cell>

					<x-tables.actions class="{{ $postType->id == '1' ? '!hidden' : '' }}">
						<x-tables.actions.action color="blue" :href="route('admin.post-type.edit', $postType)" label="Sửa">
							<x-slot:icon>
								<x-heroicon-o-pencil class="h-5 w-5 text-blue-600" />
							</x-slot:icon>
						</x-tables.actions.action>
						<x-tables.actions.delete-action color="secondary" :href="route('admin.post-type.destroy', $postType)" label="Xóa">
							<x-slot:icon>
								<x-heroicon-m-trash class="h-5 w-5 text-danger-600" />
							</x-slot:icon>
						</x-tables.actions.delete-action>
					</x-tables.actions>
				</x-tables.row>
			@endforeach
		</x-tables.table>
	</x-admin.card>

</x-admin-layout>
