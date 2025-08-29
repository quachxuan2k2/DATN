@php

@endphp

<div class="fixed top-0 h-screen w-60 border-r-[1px] bg-white pt-[70px]">
    <div>
        {{-- SideNav --}}
        <ul class="m-4 flex flex-col gap-1">
            {{-- <li>
				<x-admin.nav-item :active="true" class="">User</x-admin.nav-item>
			</li>
			<li>
				<x-admin.nav-item class="">Role</x-admin.nav-item>
			</li> --}}
            <li>
                <x-admin.nav-item href="{{ route('admin.post-type.index') }}" class="">Chuyên mục bài
                    viết</x-admin.nav-item>
            </li>
            <li>
                <x-admin.nav-item href="{{ route('admin.post.index') }}" class="">Bài viết</x-admin.nav-item>
            </li>
            <li>
                <x-admin.nav-item href="{{ route('admin.menu.index') }}" class="">Menu</x-admin.nav-item>
            </li>
        </ul>
    </div>
</div>
