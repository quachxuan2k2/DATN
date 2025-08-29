<?php use Carbon\Carbon; ?>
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
                    <a href="">Thư viện</a>
                </li>
            </ul>
        </div>

        <div class="post-wrapper">
            <div class="grid grid-cols-12">

                <div class="col-span-12">
                    <div class="">
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                            @foreach ($posts as $post)
                                <div class="">
                                    <x-card-video is-horizontal="false" url="{{ '/thu-vien/' . $post['slug'] }}"
                                        title="{{ $post['title'] }}" description="{{ $post['description'] }}"
                                        cover="{{ $post->cover?->getSignedUrl() }}" :cover="$post->media_snippet"
                                        time="{{ Carbon::parse($post['updated_at'])->format('Y-m-d') }}"></x-card-video>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="pt-4">
                        {{ $posts->links('vendor.pagination.guest', ['paginator' => $posts]) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
@endsection
