<?php
use App\Models\Setting;
$setting = Setting::where('status', 1)->where('id', 1)->first();
?>
<footer id="footer">
        <div class="container pt-5 pb-3">
            <div class="row">
                <div class="col-md-4">                    
                    <img src="{{asset(@$setting->image)}}" class="bg-white" height="60px" data-aos="fade-up"
                        data-aos-duration="1000">                        
                    <p class="pt-5" data-aos="fade-up" data-aos-duration="1200">{{@$setting->address}}</p>                       
                    <div class="d-flex gap-2 pt-lg-5 footer-gaps" data-aos="fade-up" data-aos-duration="1500">
                        <div> @if(@$setting->facebook_link)
                         <a href="{{ @$setting->facebook_link }}" target="_blank" title="Facebook">
                         <i class="bi bi-facebook" style="color:white" ></i>
                        </a>
                        @endif</div>
                        <div> @if(@$setting->twitter_link)
                         <a href="{{@$setting->twitter_link }}" target="_blank" title="Twitter">                         
                            <i class="bi bi-twitter-x" style="color: white"></i>
                            </a>
                        @endif</div>
                        <div> @if(@$setting->whatsapp_link)
                         <a href="{{ $setting->whatsapp_link }}" target="_blank" title="WhatsApp">
                            <i class="bi bi-whatsapp" style="color: white"></i>
                            </a>
                        @endif</div>
                        <div> @if(@$setting->instagram_link)
                         <a href="{{ $setting->instagram_link }}" target="_blank" title="Instagram">
                            <i class="bi bi-instagram" style="color: white"></i>
                            </a>
                        @endif</div>
                        <div>@if(@$setting->linkedin_link)
                         <a href="{{ $setting->linkedin_link }}" target="_blank" title="LinkedIn">
                            <i class="bi bi-linkedin" style="color: white"></i>
                            </a>
                        @endif</div>
                    </div>
                    <div class="pt-3" data-aos="fade-up" data-aos-duration="1700">
                        <img src="{{url('frontend/assets/images/index-page-images/icons-img/car1.avif')}}" height="70px">
                    </div>
                </div>
                <div class="col-md-2 footer-gap ">
                    <h5 class="mb-4" data-aos="fade-up" data-aos-duration="1000">Phone</h5>
                    
                    <p><i class="bi bi-telephone-outbound" data-aos="fade-up" data-aos-duration="1200"></i>
                        <a class="contact-footer" href="tel: 98765845454"> {{@$setting->phone}}</a>
                    </p>
                    {{-- <p><i class="bi bi-telephone-outbound" data-aos="fade-up" data-aos-duration="1400"></i>
                        <a class="contact-footer" href="tel:0987654321"> {{$setting->phone}}</a>
                    </p>
                    <p><i class="bi bi-telephone-outbound" data-aos="fade-up" data-aos-duration="1600"></i>
                        <a class="contact-footer" href="tel: 7973772350"> {{$setting->phone}}</a>
                    </p> --}}
                    

                    <h5 class="pt-4 mb-4" data-aos="fade-up" data-aos-duration="1800">Email</h5>
                    <a data-aos="fade-up" data-aos-duration="2000" class="contact-footer"
                        href="email: Info@codegenit.com">{{@$setting->email}}</a>
                </div>
                <div class="col-md-2 footer-gap">
                    <h5 class="mb-4 ps-lg-4" data-aos="fade-up" data-aos-duration="1000">Important links</h5>
                    <div class="d-grid gap-3 ps-lg-4">
                        <a class="footer-anchor" data-aos="fade-up" data-aos-duration="1200" href="{{url('blog')}}">Blog</a>
                        <a class="footer-anchor" data-aos="fade-up" data-aos-duration="1400" href="{{url('portfolio')}}">Portfolio</a>
                        <a class="footer-anchor" data-aos="fade-up" data-aos-duration="1600" href="{{url('about')}}">About Us</a>
                        <a class="footer-anchor" data-aos="fade-up" data-aos-duration="1800" href="{{url('contact')}}">Contact Us</a>
                    </div>

                </div>
                <div class="col-md-4 footer-gap">
                    @if(session('success'))
                        <div class="alert alert-success text-center" id ="successMessage">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    <div class="row pt-4" data-aos="fade-up" data-aos-duration="1700">
                        <div class="col-md-4 col-4 footer-img-center">
                            <img src="{{url('frontend/assets/images/index-page-images/icons-img/car1.avif')}}" height="45px">
                        </div>
                        <div class="col-md-4 col-4 footer-img-center">
                            <img src="{{url('frontend/assets/images/index-page-images/icons-img/car2.avif')}}" height="45px">
                        </div>
                        <div class="col-md-4 col-4 footer-img-center">
                            <img src="{{url('frontend/assets/images/index-page-images/icons-img/car3.avif')}}" height="45px"
                                width="">
                        </div>

                    </div>
                </div>

                <div class="pt-5">
                    <hr class="footer-hr">
                </div>
                <div class="d-flex footer-botm">
                    <p class="pt-2 mb-0 pb-2 " data-aos="fade" data-aos-duration="1200">Copyright © 2026 - All
                        Rights
                        Reserved By <span><a href="https://codegenit.com/">Cardekho</a></span></p>

                    <div class="ms-auto pt-2 pb-2 " data-aos="fade" data-aos-duration="1200">
                        <div class="d-flex gap-4">
                            <a href="{{url('termcondition')}}">Terms and Conditions</a>
                            <a href="{{url('privacy')}}"> Privacy & Policy</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </footer>

    <script src="{{url('frontend/assets/js/script.js')}}"></script>
    <script src="{{url('frontend/assets/css/bootstrap-5.3.3/dist/js/bootstrap.bundle.min.js')}}"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">

        <div class="offcanvas-body">
            <div class="offcanvas-header ">
                <button type="button" class="btn-close me-0 mt-2" data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
            </div>
            <div class="pt-4">
                <a><img class="bg-white" src="{{asset(@$setting->image)}}" height="60px"></a>
                <p class="pt-3 color4">{{@$setting->description}}</p>
                <div class="pt-5">
                    <h4>Get In Touch</h4>
                    <div class="pt-4 d-flex align-items-center gap-3">
                        <i class="fs-4 bi bi-telephone-outbound"></i>
                        <div>
                            <p class="mb-0 color4">Call Now</p>
                            <a class="color4" href="tel:9876543211">{{@$setting->phone}}</a>
                        </div>
                    </div>

                    <div class="pt-4 d-flex align-items-center gap-3">
                        <i class="bi fs-4 bi-envelope-paper-fill"></i>
                        <div>
                            <p class="mb-0 color4">Quick Email</p>
                            <a class="color4" href="mail:Info@codegenit.com">{{@$setting->email}}</a>
                        </div>
                    </div>
                    <div class="pt-4 d-flex align-items-center gap-3">
                        <i class="bi fs-4 bi-pin-map"></i>
                        <div>
                            <p class="mb-0 color4">Address</p>
                            <a class="color4" href="tel:9876543211">{{@$setting->address}}</a>

                            <a class="fw-light" href="https://g.co/kgs/YWZ8YMd">View On Map</a>
                        </div>


                    </div>

                    <hr class="offcanvas-hr mt-5 pb-4">
                    <div class="d-flex gap-3 pb-5">
                        <div class="offcanvas-icon">@if(@$setting->facebook_link)
                         <a href="{{ @$setting->facebook_link }}" target="_blank" title="Facebook">
                         <i class="bi bi-facebook" style="color:white" ></i>
                        </a>
                        @endif</div>
                        <div class="offcanvas-icon">@if(@$setting->twitter_link)
                         <a href="{{@$setting->twitter_link }}" target="_blank" title="Twitter">                         
                            <i class="bi bi-twitter-x" style="color: white"></i>
                            </a>
                        @endif</div>
                        <div class="offcanvas-icon">@if(@$setting->linkedin_link)
                         <a href="{{ $setting->linkedin_link }}" target="_blank" title="LinkedIn">
                            <i class="bi bi-linkedin" style="color: white"></i>
                            </a>
                        @endif</div>
                        <div class="offcanvas-icon">@if(@$setting->instagram_link)
                         <a href="{{ $setting->instagram_link }}" target="_blank" title="Instagram">
                            <i class="bi bi-instagram" style="color: white"></i>
                            </a>
                        @endif</div>
                        <div class="offcanvas-icon">@if(@$setting->whatsapp_link)
                         <a href="{{ $setting->whatsapp_link }}" target="_blank" title="WhatsApp">
                            <i class="bi bi-whatsapp" style="color: white"></i>
                            </a>
                        @endif</div>
                    </div>

                </div>

            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox-plus-jquery.js"
        integrity="sha512-0rYcJjaqTGk43zviBim8AEjb8cjUKxwxCqo28py38JFKKBd35yPfNWmwoBLTYORC9j/COqldDc9/d1B7dhRYmg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="assets/css/bootstrap-5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
<script>
    setTimeout(function() {
        let msg= document.getElementById('successMessage');    
        if (msg){
            msg.style.display = 'none';
        }    
    }, 5000);
</script>


</body>

</html>

