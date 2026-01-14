<?php
use App\Models\Setting;
$setting=Setting::where('status', 1)->where('id',1)->first();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CARDEKHO</title>
    <link rel="icon" type="image/x-icon" href="{{url('frontend/assets/images/secrvice-page-img/16613336747981.png')}}">
    <link rel="stylesheet" href="{{url('frontend/assets/css/bootstrap-5.3.3/dist/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{url('frontend/assets/css/bootstrap-icons-1.11.3/font/bootstrap-icons.min.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">



    <link rel="stylesheet" href="{{url('frontend/assets/css/style.css')}}">
    <link rel="stylesheet" href="{{url('frontend/assets/css/responsive.css')}}">


    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/all.min.js"
        integrity="sha512-b+nQTCdtTBIRIbraqNEwsjB6UvL3UEMkXnhzd8awtCYh0Kcsjl9uEgwVFVbhoj3uu1DO1ZMacNvLoyJJiNfcvg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> 
    <style>
    .svg-inline--fa {
        height: 2em !important;
    }
</style>
</head>

<body>

    @php
        $settings=\DB::table('settings')->where('id',1)->first();
        $services=\DB::table('services')->where('status',1)->get();       
    @endphp

    <section id="contact-details" class="d-none d-lg-block" >
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-2">
                    <div class="d-flex gap-2">
                        <i class="bi bi-envelope-open"></i>
                        <p>{{$settings->email}}</p>
                    </div>

                </div>
                <div class="col-lg-5 ">
                    <div class="d-flex gap-2">
                        <i class="bi bi-geo"></i>
                        <p> {{$settings->address}}</p>
                    </div>
                </div>
                <div class="col-lg-2 ">
                    <div class="d-flex gap-2">
                        <i class="bi bi-telephone-inbound"></i>
                        <p>{{$settings->phone}}</p>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="d-flex gap-2">
                        <p class="follow-us">Follow Us
                            <hr class="header-hr">
                        </p>
                        <div class="d-flex gap-4 ms-0">
                        @if($settings->facebook_link)
                         <a href="{{ @$settings->facebook_link }}" target="_blank" title="Facebook">
                         <i class="bi bi-facebook" style="color:white"></i>
                        </a>
                        @endif
                        @if($settings->twitter_link)
                         <a href="{{@$settings->twitter_link }}" target="_blank" title="Twitter">                         
                            <i class="bi bi-twitter-x" style="color: white"></i>
                            </a>
                        @endif
                        @if($settings->whatsapp_link)
                         <a href="{{ $settings->whatsapp_link }}" target="_blank" title="WhatsApp">
                            <i class="bi bi-whatsapp" style="color: white"></i>
                            </a>
                        @endif
                        @if($settings->instagram_link)
                         <a href="{{ $settings->instagram_link }}" target="_blank" title="Instagram">
                            <i class="bi bi-instagram" style="color: white"></i>
                            </a>
                        @endif
                        
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====================contact-info-sm-screen====================== -->
    <div class="social-contacts d-block d-sm-none">
        <div class="container">
            <div class="d-flex gap-3">
                <p class="follow-us color4 mb-0 pb-0">Follow Us
                    <hr class="header-hr">
                </p>
                <div class="d-flex gap-3 ps-0 ms-0">
                    <i class="bi bi-facebook ms-0 ps-0"></i>
                    <i class="bi bi-twitter-x"></i>
                    <i class="bi bi-whatsapp"></i>
                    <i class="bi bi-instagram"></i>
                    <i class="bi bi-linkedin"></i>
                </div>
            </div>

        </div>

    </div>

    <!-- ================================================navbar============================ -->



    <nav class="navbar navbar-expand-lg ">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{url('/')}}"><img src="{{asset(@$setting->image)}}"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto">
                    
                    <li class="nav-item">
                        <a class="nav-link " aria-current="page" href="{{url('/')}}">HOME</a>
                    </li>
                    
                    <li class="nav-item start-business">
                        <a class="nav-link " href="#">ALL LATEST CARS </a>
                    </li>
                    
                    

                </ul>
                <ul class="navbar-nav ms-auto gap-4">

                    <li class="nav-item">
                        <a href="{{url('/contact')}}" class="btn my_button"><span class="my-span">CONTACT US</span></a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
