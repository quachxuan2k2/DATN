@inject('Introduce', 'App\Models\Introduce')
@php
    $introduce = $Introduce
        ::query()
        ->take(1)
        ->select('gioithieu','quatrinhphattrien','sumenh','tamnhin')
        ->get();
@endphp
<style>
    img {
        max-width: 100% !important;
    }

    .modal-dialog {
        max-width: 1000px;
        /* Max width of the modal */
    }
</style>
<div class="container-fluid">
    <div class="container py-5">
        <div class="flex flex-wrap lg:flex-nowrap items-center gap-4">
            <div class="w-full lg:w-auto">
                @foreach ($imageAlls as $image)
                    <img class="img-fluid rounded mb-4 mb-lg-0 sm:w-[600px] w-[370px] object-cover"
                    src="{{ $image['cover']?->getSignedUrl() }}" alt="">
                @endforeach
            </div>
            <div class="w-full lg:flex-1">
                <div class="text-left mb-4">
                    <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Giới thiệu</h5>
                    <h2>Khoa Công Nghệ Thông Tin</h2>
                </div>
                <p class="text-justify">
                    {{ $introduce->gioithieu }} </p>
                <a href="#" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2" data-toggle="modal"
                    data-target="#learnMoreModal">Xem thêm</a>
            </div>
        </div>
    </div>
</div>
<!-- Modal HTML -->
<div class="modal fade" id="learnMoreModal" tabindex="-1" role="dialog" aria-labelledby="learnMoreModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="learnMoreModalLabel">Thông Tin Chi Tiết</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4 p-4 bg-orange-100 border border-orange-300 rounded-md">
                    <h3 class="text-lg font-semibold text-orange-600">Quá trình phát triển</h3>
                    <p class="text-sm md:text-base break-words">
                        {{ $introduce->quatrinhphattrien }}
                    </p>
                </div>
                <div class="mb-4 p-4 bg-orange-100 border border-orange-300 rounded-md">
                    <h3 class="text-lg font-semibold text-orange-600">Sứ mệnh</h3>
                    <p class="text-sm md:text-base break-words">
                        {{ $introduce->sumenh }}
                    </p>
                </div>
                <div class="mb-4 p-4 bg-orange-100 border border-orange-300 rounded-md">
                    <h3 class="text-lg font-semibold text-orange-600">Tầm nhìn</h3>
                    <p class="text-sm md:text-base break-words">
                        {{ $introduce->tamnhin }} </p>
                </div>
                <div class="mb-4 p-4 bg-orange-100 border border-orange-300 rounded-md">
                    <h3 class="text-lg font-semibold text-orange-600">Sơ đồ tổ chức</h3>
                    <img src="{{ Vite::asset('resources/media/sodotochuc.png') }}" alt=""
                        class="w-full max-w-sm mx-auto">
                </div>
                <!-- Add more content as needed -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS and dependencies (jQuery and Popper.js) -->
{{-- <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> --}}
