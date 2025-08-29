@extends('layouts.app')
@section('content')
    <section class="section py-16">
        <h1 class="font-bold text-4xl">Kết quả tìm kiếm cho từ khóa: {{ $keyword }}</h1>
        @if ($results->total() > 0)
            <ul class="grid grid-cols-3 gap-4 my-8">
                @foreach ($results as $result)
                    <li class="border p-6">
                        <div>
                            {{ $result->title }}
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="text-2xl my-8">Không tồn tại kết quả cho từ khóa {{ $keyword }}</div>
        @endif
    </section>
@endsection
