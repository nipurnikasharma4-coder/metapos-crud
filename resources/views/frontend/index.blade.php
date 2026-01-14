
@extends('frontend.layouts.app')
@section('frontend.app')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
 
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
 

    <!-- /* ============================================banner=================================== */ -->
@php
$banners = DB::table('banner_management')->get();
$masters = DB::table('masters')->get();
$abouts= DB::table('abouts')->get();
$services = DB::table('services')->get();
@endphp



    <article id="banner">        
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 ps-lg-5 pt-lg-5 banner-text">
                    <div id="carouselExample1" class="carousel slide " data-bs-ride="carousel">
                        <div class="carousel-inner">
                             @foreach($banners as $key=>$banner)
                            <div class="carousel-item {{ $key==0?'active':''}} active pt-lg-4">
                                <div class="pt-5">
                                    <h6 class="vertical-line color3 ms-lg-2" data-aos="fade-up"
                                        data-aos-duration="1000"> {{@$banner->title}}</h6>                                     
                                       
                                    <h1 class="pt-2" data-aos="fade-up" data-aos-duration="1000">{{@$banner->short_title}}
                                    </h1>
                                    <div class="col-lg-11 pt-3" data-aos="fade-up" data-aos-duration="1000">
                                        <p class="color1">{{@$banner->description}}</p>
                                    </div>

                                    
                                </div>
                            </div>
                            @endforeach
                            <!-- <div class="carousel-item pt-lg-4">
                                <div class="pt-5">
                                    <h6 class="vertical-line color3" data-aos-mirror="true" data-aos="fade"
                                        data-aos-duration="100" data-aos-once="true"> This is cars company in the india</h6>                                        
                                        
                                    <h1 class="pt-2" data-aos="fade-up" data-aos-mirror="true" data-aos-duration="1"
                                        data-aos-duration="100" data-aos-once="false">Tata Seirra</h1>
                                    <div class="col-lg-11 pt-3" data-aos="fade-up" data-aos-once="true">
                                        <p class="color1">Tata Consultancy developed tata seirra</p>
                                    </div>                                    
                                </div>
                            </div> -->
                        </div>


                    </div>
                </div>

                <div class="col-lg-6 p-0 banner-text d-none d-lg-block">
                    <div class="col-lg-11 ms-auto">
                        <div id="carouselExample" class="carousel slide " data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($banners as $key=>$banner)
                                <div class="carousel-item  {{ $key==0?'active':''}}">
                                    <div class="">
                                        <div class="carousel-img-1" style="background-image: linear-gradient(180deg, #f685233b, #1077bc48), url({{asset($banner->home_slide)}});">
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                <!-- <div class="carousel-item">
                                    <div class="">
                                        <div class="carousel-img-2">
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                        <div class="button-container">
                            <div class="bg-button-carousel">
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample1"
                                    data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample1"
                                    data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- ==============================for sm-screen==================== -->
                <div class="button-container d-block d-sm-none">
                    <div class="bg-button-carousel">
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample1"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample1"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                </div>
            </div>
            <div class="col-lg-8 banner-info pt-4">
                <div class="col-md-6 ps-lg-5" data-aos="fade-up" data-aos-duration="1000">
                    <h3>400+</h3>
                    <p class="color4">CARS LAUNCHED</p>
                </div>
                <div class="col-md-6" data-aos="fade-up" data-aos-duration="1000">
                    <h3>15+</h3>
                    <p class="color4">COUNTRIES</p>
                </div>

            </div>
        </div>

    </article>

    <!-- /* ============================================our-company=================================== */ -->


    <section id="our-company">
        <div class="container pb-5">
            <div class="pt-5 pb-5 text-center">
                <div class="col-lg-2 m-auto" data-aos="fade-up" data-aos-duration="900">
                    <h6 class=" color3 ms-0 ps-0"><span class="vertical-line"></span> {{$masters[0]->title}}</h6>
                </div>
                <h4 class="pt-3" data-aos="fade-up" data-aos-duration="1400">{{$masters[0]->short_title}}</h3>                     
            </div>
            <div class="row">
                @foreach($abouts as $key=>$about)
                <div class="col-md-4 feature-box divider" data-aos="fade-up" data-aos-duration="1500">
                    <div class="icon-left">                       
                            
                            <img src="{{ asset($about->image) }}" class="img-fluid" alt="Mahindra XUV">                        
                    </div>

                    <h5>{{@$about->description}}</h5>
                    <p>{{@$about->detail}}</p>
                </div>
                @endforeach

                <!-- <div class="col-md-4 feature-box divider" data-aos="fade-up" data-aos-duration="1500">
                    <div class="icon-left">                        
                            
                            <img src="{{ asset('frontend/assets/images/index-page-images/icons-img/car2.avif') }}" class="img-fluid" alt="Mahindra XUV">                      
                    </div>
                    <h5>Mahindra XUV 7XO</h5>
                    <p>Rs18.66 - 30.92 Lakh*</p>
                </div>

                <div class="col-md-4 feature-box" data-aos="fade-up" data-aos-duration="1500">
                    <div class="icon-left">                        
                            
                            <img src="{{ asset('frontend/assets/images/index-page-images/icons-img/car3.avif') }}" class="img-fluid" alt="Mahindra XUV">                        
                    </div>
                    <h5>Mahindra XUV 7XO</h5>
                    <p>Rs23.66 - 42.92 Lakh*</p>
                </div>                 -->
            </div>
        </div>        
    </section>

    <!-- /* ============================================services=================================== */ -->


    <section id="our-company">
        <div class="container pb-5">
            <div class="pt-5 pb-5 text-center">
                <div class="col-lg-2 m-auto" data-aos="fade-up" data-aos-duration="900">
                    <h6 class=" color3 ms-0 ps-0"><span class="vertical-line"></span> {{$masters[1]->title}}
                        </h6>
                </div>
                <h4 class="pt-3" data-aos="fade-up" data-aos-duration="1400">{{$masters[1]->short_title}}</h3>                     
            </div>
            <div class="row">
                @foreach ($services as $key=>$service)
                
                
                <div class="col-md-4 feature-box divider" data-aos="fade-up" data-aos-duration="1500">
                    <div class="icon-left">                        
                            
                            <img src="{{ asset($service->image) }}" class="img-fluid" alt="Mahindra XUV">                        
                    </div>

                    <h5>{{@$about->description}}</h5>
                    <p>{{@$about->detail}}</p>
                </div>
                @endforeach

                <!-- <div class="col-md-4 feature-box divider" data-aos="fade-up" data-aos-duration="1500">
                    <div class="icon-left">                       
                            
                            <img src="{{ asset('frontend/assets/images/index-page-images/icons-img/car3.avif') }}" class="img-fluid" alt="Mahindra XUV">                      
                    </div>
                    <h5>Mahindra XUV 7XO</h5>
                    <p>Rs18.66 - 30.92 Lakh*</p>
                </div>

                <div class="col-md-4 feature-box" data-aos="fade-up" data-aos-duration="1500">
                    <div class="icon-left">                        
                            
                            <img src="{{ asset('frontend/assets/images/index-page-images/icons-img/car2.avif') }}" class="img-fluid" alt="Mahindra XUV">                        
                    </div>
                    <h5>Mahindra XUV 7XO</h5>
                    <p>Rs23.66 - 42.92 Lakh*</p>
                </div>                 -->
            </div>
        </div>        
    </section>

    

@endsection

    