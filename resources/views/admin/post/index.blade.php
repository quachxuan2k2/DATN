<x-admin-layout>
	<x-slot:headerTitle>Danh sách bài viết</x-slot:headerTitle>

	<x-slot:actions>
		<x-button>
			<a href="{{ route('admin.post.create') }}" class="block">Tạo bài viết mới</a>
		</x-button>
	</x-slot:actions>

	<x-admin.card>
		<x-tables.table>
			<x-slot:header>
				<x-tables.header-cell>Tiêu đề</x-tables.header-cell>
				<x-tables.header-cell>Slug</x-tables.header-cell>
				<x-tables.header-cell>Ảnh bìa</x-tables.header-cell>
				<x-tables.header-cell>Created At</x-tables.header-cell>
				<x-tables.header-cell>Updated At</x-tables.header-cell>
				<x-tables.header-cell></x-tables.header-cell>
			</x-slot:header>

			@foreach ($posts as $post)
				<x-tables.row>
					<x-tables.cell>
						{{ $post->title }}
					</x-tables.cell>
					<x-tables.cell>
						{{ $post->slug }}
					</x-tables.cell>
					<x-tables.cell>
						{{ $post->cover_path }}
					</x-tables.cell>
					<x-tables.cell>
						{{ $post->created_at }}
					</x-tables.cell>
					<x-tables.cell>
						{{ $post->updated_at }}
					</x-tables.cell>
					{{-- <x-tables.cell>
						<div class="flex items-center justify-center gap-4">
							<a href="{{ route('admin.post.edit', $post) }}">
								<x-heroicon-o-pencil class="h-5 w-5 text-blue-600" />
							</a>
							<a>
								<x-heroicon-s-trash class="h-5 w-5 text-danger-600" />
							</a>
						</div>
					</x-tables.cell> --}}

					<x-tables.actions>
						<x-tables.actions.action color="blue" :href="route('admin.post.edit', $post)" label="Sửa">
							<x-slot:icon>
								<x-heroicon-o-pencil class="h-5 w-5 text-blue-600" />
							</x-slot:icon>
						</x-tables.actions.action>
						<x-tables.actions.delete-action color="secondary" :href="route('admin.post.destroy', ['post' => $post->id])" label="Xóa">
							<x-slot:icon>
								<x-heroicon-m-trash class="h-5 w-5 text-danger-600" />
							</x-slot:icon>
						</x-tables.actions.delete-action>
					</x-tables.actions>
				</x-tables.row>
			@endforeach

			<x-slot:paginator>
				{{ $posts->links('vendor.pagination.tailwind', ['paginator' => $posts]) }}
			</x-slot:paginator>
		</x-tables.table>

	</x-admin.card>

</x-admin-layout>
