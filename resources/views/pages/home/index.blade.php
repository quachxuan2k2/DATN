@extends('layouts.app')

@section('content')
<style>
    body {
    font-family: Arial, sans-serif;
}

</style>
    <div class="">
        @include('pages.home._section-banner-slider')
        {{-- Contact --}}
        {{-- <div class="pt-20 section">  
        </div> --}}
        @include('pages.home._section-introduction')
        @include('pages.home._section-plan')

        {{-- @include('pages.home._section-research') --}}


        @include('pages.home._section-admission')

        {{-- @include('pages.home._section-article') --}}

        @include('pages.home._section-post')

        @include('pages.home._section-active')
        @include('pages.home._section-teacher')

    </div>
@endsection
