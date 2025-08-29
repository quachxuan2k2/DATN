@inject('Active', 'App\Models\Active')
@php
    $actives = $Active::query()->take(3)->select('title', 'slug', 'cover_path')->get();
@endphp
<!DOCTYPE html>
<html lang="en">


    <meta charset="utf-8">
    <title>Hoạt động sinh viên</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

<style>
    .testimonial-carousel .owl-item img {
        width: 200px !important;
        height: 200px !important;
        border-radius: 50% !important;
    }
</style>
<body class="">

    <div class="container mx-auto py-10">
        <div class="text-center mb-10">
            <h1 class="font-bold">Hoạt động của sinh viên</h1>
        </div>
        <div class="flex justify-center">
            <div class="w-full lg:w-2/3">
                <div class="owl-carousel testimonial-carousel">
                    @foreach ($actives as $active)
                        <div class="text-center bg-white p-10">
                            @if ($active->cover)
                                <a href="{{ $active->slug }}">
                                    <img class="w-[200px] h-[200px] rounded-full object-cover mx-auto mb-5 border-4 border-primary" src="{{ $active->cover->getSignedUrl() ?? Vite::asset('resources/media/default_image.jpg') }}" alt="{{ $active->title }}">
                                </a>
                            @else
                                <img class="w-[200px] h-[200px] rounded-full object-cover mx-auto mb-5 border-4 border-primary" src="{{ Vite::asset('resources/media/default_image.jpg') }}" alt="Default Image">
                            @endif
                            <h4 class="text-xl font-bold">{{ $active->title }}</h4>                        
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        
    </div>
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <script>
        $(document).ready(function(){
            $(".testimonial-carousel").owlCarousel({
                items: 1,
                loop: true,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true
            });
        });
    </script>
</body>

</html>
