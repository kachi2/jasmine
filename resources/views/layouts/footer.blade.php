<footer class="footer-area-wrapper">
    <!-- Start Footer Widget Area -->
    <div class="footer-widget-area">
        <div class="container">
            <div class="row mtm-30">
                <div class="col-lg-4">
                    <!-- Start Single Footer Widget-item -->
                    <div class="widget-item">
                        <div class="widget-body" >
                            <img class="mb-24" src="{{asset('/assets/logo.png')}}" alt="Logo" style="background: white" />
                            <p>{{$settings->about}}.</p>
                            <div class="social-icons social-icons--two mt-22">
                                <a href="{{$settings->facebook}}"><i class="fa fa-facebook"></i></a>
                                <a href="{{$settings->twitter}}"><i class="fa fa-twitter"></i></a>
                                {{-- <a href="{{$settings->linkedIn}}"><i class="fa fa-linkedin"></i></a> --}}
                                <a href="{{$settings->instagram}}"><i class="fa fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Footer Widget-item -->
                </div>

                <div class="col-md-6 col-lg-4">
                    <!-- Start Single Footer Widget-item -->
                    <div class="widget-item">
                        <div class="widget-body">
                            <div class="widget-title">
                                <h3>Help Links</h3>
                            </div>

                            <div class="widget-body">
                                <ul class="list list-6">
                                    @foreach ($menus as $menu )
                                    <li > 
                                        @if($menu->name == 'Home') <a style="color:#fdf9f9"  href="{{route('index')}}">{{$menu->name}}</a> @else <a style="color:#f9f9f9" href="{{route('pages', $menu->slug)}}">{{$menu->name}}</a> @endif
                                       </li>
                                    @endforeach
                               
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Footer Widget-item -->
                </div>

                <div class="col-md-6 col-lg-4">
                    <!-- Start Single Footer Widget-item -->
                    <div class="widget-item">
                        <div class="widget-body">
                            <div class="widget-title">
                                <h3>Our Office</h3>
                            </div>

                            <div class="widget-body">
                                <div class="office-info">
                                    <p><i class="fa fa-map-marker"></i> {{$settings->address}}.</p>
                                    <p><i class="fa fa-phone"></i>  {{$settings->site_phone}}</p>
                                    <p><i class="fa fa-envelope-o"></i>  {{$settings->site_email}}</p>
                                    <p><i class="fa fa-clock-o"></i>  {{$settings->opening_hours}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Footer Widget-item -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Footer Widget Area -->

    <!-- Start Footer Bottom Area -->
    <div class="footer-bottom-area">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="copyright-text">
                        <p> &copy; Copyrights
                             <script>
                                //document.write(new Date().getFullYear())
                            </script>
                           {{$settings->site_copyright}}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Footer Bottom Area -->
</footer>
<!--== End Footer Area Wrapper ==-->

<!-- Start Off Canvas Menu Wrapper -->
<aside class="off-canvas-wrapper" id="mobile-menu" aria-label="Menu">
    <div class="off-canvas-overlay"></div>
    <div class="off-canvas-inner">
        <div class="off-canvas-content">
            <a class="off-canvas-logo" href="{{route('index')}}"><img src="{{asset('/assets/logo.png')}}" alt="{{$settings->site_name}}"/></a>

            <div class="res-mobile-menu">
                <!-- Filled from the main menu by active.js -->
            </div>

            <div class="off-canvas-footer">
                <a class="off-canvas-call" href="tel:{{str_replace(' ', '', (string) $settings->site_phone)}}"><i class="fa fa-phone" aria-hidden="true"></i> {{$settings->site_phone}}</a>
                <a class="off-canvas-mail" href="mailto:{{$settings->site_email}}">{{$settings->site_email}}</a>
                <div class="social-icons">
                    <a href="{{$settings->facebook}}" aria-label="Facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                    <a href="{{$settings->twitter}}" aria-label="Twitter"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                    <a href="{{$settings->instagram}}" aria-label="Instagram"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>

        <button type="button" class="btn-close" aria-label="Close menu"><i class="fa fa-close" aria-hidden="true"></i></button>
    </div>
</aside>

@include('layouts.js')
