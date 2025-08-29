@inject('Teacher', 'App\Models\Teacher')
@php
    $teachers = $Teacher::query()->where('is_pinned', '=', 1)->take(6)->select('name', 'slug', 'position', 'cover_path')->get();
@endphp

<style>
    .team-img {
        width: 100%;
        height: 250px;
        position: relative;
    }
    .team-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-5">
            <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Giáo viên</h5>
            <h1>Giới thiệu giáo viên của khoa</h1>
        </div>
        <div class="row">
            @foreach ($teachers as $teacher)
            <div class="col-md-6 col-lg-3 text-center team mb-4">
                <div class="team-item rounded overflow-hidden mb-2">
                    <div class="team-img">
                        @if ($teacher->cover)
                        <img class="img-fluid" src="{{ $teacher->cover->getSignedUrl() ?? Vite::asset('resources/media/default_image.jpg') }}" alt="{{ $teacher->name }}">
                       @else
                            <img class="img-fluid" src="{{ Vite::asset('resources/media/default_image.jpg') }}" alt="Default Image">
                        @endif
                        <div class="team-social position-absolute w-100 h-100 d-flex justify-content-center align-items-center">
                            <a class="btn btn-outline-light btn-square mx-1" href="{{ $teacher['slug'] }}"><i class="fas fa-search"></i></a>
                            <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="bg-secondary p-4">
                        <h5>{{ $teacher->name }}</h5>
                        <p class="m-0">{{ $teacher->position }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div>
            <h5 class="text-center">
                <a href="">Xem thêm</a>
            </h5>
        </div>
    </div>
</div>
    