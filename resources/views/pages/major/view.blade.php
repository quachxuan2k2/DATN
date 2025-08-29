@inject('Infomation', 'App\Models\Infomation')
@php
//  use App\Models\Infomation;
//      $infomation = Infomation::query()
//             ->where('slug', $slug)
//             ->where('type', 'Chuyên ngành')
//             ->first(); 
@endphp
@extends('layouts.app')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <!-- Favicon -->
    <link href="{{ asset('img/favicon.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet"> 
</head>

<body>
@section('content')
<div class="container-fluid py-5">
    <div class="container py-5">
    
        <div class="row align-items-center">
            {{-- <div class="col-lg-5">
                <img class="img-fluid rounded mb-4 mb-lg-0" src="{{ $Infomation->cover ? $Infomation->cover->getSignedUrl() : '' }}" alt="{{ $Infomation->title }}">
            </div> --}}
            <div class="col-lg-7">
                <div class="text-left mb-4">
                    <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Chuyên ngành</h5>
                    <h1>{{ $infomation->title }}</h1>
                </div>
                <p>{{ $infomation->content }}</p>
            </div>
        </div>
        
    </div>
</div>
@endsection
</body>
</html>