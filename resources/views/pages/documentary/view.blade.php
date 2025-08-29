@extends('layouts.app')
@section('content')
    <div class="section">

        {{-- Breadcrumb --}}
        <div class="pt-4">
            <ul class="flex items-center">
                <li>
                    <a href="/">Trang chủ</a>
                </li>
                <li class="pl-1 last:text-primary-600">
                    <x-heroicon-o-chevron-right class="relative top-[-1px] inline-block h-4 w-4 !text-gray-500" />
                    <a href="/thu-vien">Thư viên</a>
                </li>
                <li class="pl-1 last:text-primary-600">
                    <x-heroicon-o-chevron-right class="relative top-[-1px] inline-block h-4 w-4 !text-gray-500" />
                    <a href="/thu-vien">{{ $post->title }}</a>
                </li>
            </ul>
        </div>

        <div class="post-wrapper">

            <div class="grid grid-cols-12">


                {{-- Content --}}
                <div class="col-span-12">
                    <div class="grid grid-cols-4">

                        <div class="col-span-4 !max-w-full pr-4 prose-a:underline lg:col-span-3 ">
                            {{-- Post Title --}}
                            <div class="mb-[10px]">
                                <h2 class="text-2xl font-medium">{{ $post['title'] }}</h2>
                                {{-- <p class="mt-2 flex items-center text-sm text-slate-700">
                                    <x-heroicon-o-clock class="mr-1 h-4 w-4" />
                                    <span>{{ $post['created_at'] }}</span>
                                </p> --}}
                            </div>

                            {{-- <video class="w-full my-8" controls>
                                <source src="{{ $post->video?->getSignedUrl() }}" type="{{ $post->video?->type }}">
                            </video> --}}
                            <div class="mx-auto min-w-full grid place-items-center my-8 prose">
                                {!! $post->media_snippet !!}
                            </div>

                            {{-- Updated Time --}}
                            {{-- <div class="text-end italic text-slate-700">
                                <p>(Cập nhật lần cuối: {{ $post['updated_at'] }})</p>
                            </div> --}}
                        </div>
                        <div class="col-span-4 lg:col-span-1 lg:pl-4">
                            <h3 class="border-l-4 border-primary-500 pl-2 text-lg font-medium uppercase">Tin liên quan</h3>
                            <div class="mt-3">
                                <ul class="grid grid-cols-12">
                                    @foreach ($relatedPosts as $post)
                                        <li
                                            class="col-span-12 mb-3 pb-3 sm:col-span-6 md:col-span-4 lg:col-span-12 lg:border-b-[1px]">
                                            <div class="flex items-start gap-4">
                                                <a href="{{ $post['slug'] }}" class="w-2/5">
                                                    <img class="w-full overflow-hidden rounded object-cover lg:max-h-20 lg:w-32"
                                                        src="{{ empty($post['cover_path']) ? Vite::asset('resources/media/default_image.jpg') : $post->cover->getSignedUrl() }}"
                                                        alt="">
                                                </a>
                                                <div class="w-3/5">
                                                    <a href="{{ $post['slug'] }}"
                                                        class="text-sm font-medium">{{ $post['title'] }}</a>
                                                </div>
                                            </div>
                                            {{-- <p class="mt-2 flex items-center text-sm">
												<x-heroicon-o-clock class="mr-1 h-4 w-4" />
												<span>{{ $post['updated_at'] }}</span>
											</p> --}}
                                            {{-- <div class="mt-2 text-sm font-normal">
												<p> {{ \Carbon\Carbon::parse($post['updated_at'])->format('d/m/Y h:m') }}
												</p>
											</div> --}}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
