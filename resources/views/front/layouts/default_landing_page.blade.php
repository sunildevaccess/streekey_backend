<html>
   <head>
      <meta charset="utf-8">
      <link rel="shortcut icon" href="{{WEBSITE_IMG_URL}}cydefav.png">
      <title><?php echo Config::get("Site.title"); ?></title>
      <!--responsive-meta-here-->
      <meta name="viewport" content="minimum-scale=1.0, maximum-scale=1.0,width=device-width, user-scalable=no">
      <meta name="apple-mobile-web-app-capable" content="yes">
      <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
      <!--responsive-meta-end-->
      <script type="text/javascript" src="{{asset('public/marketing_page/js/jquery-3.3.1.min.js')}}"></script>
      <link href="{{asset('public/marketing_page/css//bootstrap.min.css')}}" rel="stylesheet">
      <link rel="stylesheet" href="{{asset('public/marketing_page/css//owl.carousel.min.css')}}" rel="stylesheet" />
      <link rel="stylesheet" href="{{asset('public/marketing_page/css//all.min.css')}}" rel="stylesheet" />
      <link rel="stylesheet" href="{{asset('public/marketing_page/fonts/remixicon.css')}}" rel="stylesheet" />
      <link rel="stylesheet" href="{{asset('public/marketing_page/css//animation.css')}}" rel="stylesheet" />
      <link rel="stylesheet" href="{{asset('public/marketing_page/css//style.css')}}" rel="stylesheet" />
      <link rel="stylesheet" href="{{asset('public/marketing_page/css//root-css.css')}}" rel="stylesheet" />
      <link rel="stylesheet" href="{{asset('public/marketing_page/css//responsive.css')}}" rel="stylesheet" />
      <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap"
         rel="stylesheet">
   </head>
   <body>
      <div id="loader_img">
         <center><img src="<?php echo WEBSITE_IMG_URL.'loderimage.gif';?>" /></center>
      </div>
      <style>
         #loader_img{
         background-color: #000  !important;
         height:100%  !important;
         top:0  !important;
         left:0  !important;
         position: fixed  !important;
         width: 100%  !important;
         z-index: 5000000  !important;
         opacity:0.5  !important;
         display:none ;
         padding-top: 18%;
         }
      </style>
      <header class="topHeader" id="fixed-header">
         <div class="container">
         <div>
            <nav class="navbar navbar-expand-lg ">
               <div class="navbar-inner-box">
                  <div class="nav-L">
                     <a class="navbar-brand" href="{{route('User.home')}}"><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/logo.png"></a>
                  </div>
                  <div class="nav-R">
                     <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                     <span class="navbar-toggler-icon"><i class="ri-menu-3-line"></i>
                     </span>
                     </button>
                     <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                           <li class="nav-item"><a href="{{url('')}}" class="nav-link">Home</a></li>
                           <li class="nav-item"><a href="{{route('User.aboutStreekey')}}" class="nav-link">About us</a></li>
                           <li class="nav-item"><a href="{{url('')}}#howtoplay" aria-current="page" class="nav-link active">How to play</a></li>
                           <li class="nav-item"><a href="{{route('User.Faqs')}}" class="nav-link">FAQ</a></li>
                           <li class="nav-item"><a href="{{route('User.contactStreekey')}}" class="nav-link">Contact us</a></li>
                           <li class="nav-item"><a class="nav-link">Download the app</a></li>
                           <li class="mob-view-btn" style="display:none">
                              <div class="header-btn-group"><a class="white-btn header-btn" href="{{route('User.signup')}}">Sign Up</a>
                                 <a class="brand-login black-btn header-btn" href="{{route('User.index')}}" >Log In </a>
                              </div>
                           </li>
                        </ul>
                     </div>
                     <div class="header-btn-group desktop-view-btn"><a class=" white-btn header-btn " href="{{route('User.signup')}}">Sign Up</a>
                        <a class="brand-login black-btn header-btn green-btn "  href="{{route('User.index')}}">Log In</a>
                     </div>
                  </div>
               </div>
            </nav>
         </div>
      </header>
      <!--header end-->
      <!--main content start-->
      <aside class="right-side">
         @if(Session::has('error'))
         <script type="text/javascript"> 
            $(document).ready(function(e){
                show_message("{{{ Session::get('error') }}}",'error');
            });
         </script>
         @endif
         @if(Session::has('success'))
         <script type="text/javascript"> 
            $(document).ready(function(e){
                show_message("{{{ Session::get('success') }}}",'success');
            });
         </script>
         @endif
         @if(Session::has('flash_notice'))
         <script type="text/javascript"> 
            $(document).ready(function(e){
                show_message("{{{ Session::get('flash_notice') }}}",'success');
            });
         </script>
         @endif
         @yield('content')
      </aside>
      <!-- footer -->
      <footer>
         <div class="footer-menu">
            <div class="container">
             <div class="footer-top-content">  
               <div class="row">
                  <div class="col-md-3 footer-content">
                     <div class="foot-logo-des">
                        <div class="foot-logo">
                           <a class="footer-logo" href="{{route('User.home')}}">
                           <img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/footer-logo.png">
                           </a>   
                        </div>
                        <p>Streekey™, as well as its Site and Service, is not in any way affiliated with any
                           professional or amateur sports league, or with any players association or collection of
                           players.
                        </p>
                     </div>
                  </div>
                  <div class="col-md-3 footer-content ps-4">
                     <h3>Get to Know Us</h3>
                     <ul>
                        <li><a href="{{route('User.aboutStreekey')}}">About Streekey </a></li>
                        <li ><a href="{{route('User.Rules')}}">Rules and Scoring</a></li>
                        <li><a href="{{route('User.Faqs')}}">FAQ</a></li>
                        <li><a href="{{route('User.contactStreekey')}}">Contact Us</a></li>
                        <li><a href="{{route('User.Conditions')}}">Terms and Conditions</a></li>
                        <li><a href="{{route('User.policy')}}">Privacy</a></li>
                        <li><a href="{{url('sitemap.xml')}}">Site Map</a></li>
                     </ul>
                  </div>
                  <div class="col-md-3 footer-content">
                     <h3>Contact</h3>
                     <ul class="contact-info">
                        <li>
                           <a href="<?php echo Config::get("Contact.phone_number"); ?>"><?php echo Config::get("Contact.phone_number"); ?></a>
                        </li>
                        <li>
                           <a href="mailto:<?php echo Config::get("Contact.email"); ?>"><?php echo Config::get("Contact.email"); ?></a>
                        </li>
                        <li>
                           <a>  <?php echo Config::get("Contact.address"); ?></a>
                        </li>
                     </ul>
                  </div>
                  <div class="col-md-3 footer-content">
                     <div class="follow-us-content">
                        <h3>Follow Us</h3>
                        <ul class="footer-social">
                           <li class="facebook-bg">
                              <a href=<?php echo Config::get("Social.facebook"); ?>><i class="ri-facebook-fill"></i></a>
                           </li>
                           <li class="linkedin-bg">
                              <a href=<?php echo Config::get("Social.twitter"); ?>><i class="ri-twitter-fill"></i></a>
                           </li>
                           <li class="pinterest-bg">
                              <a href=<?php echo Config::get("Social.instagram"); ?>><i class="ri-instagram-fill"></i></a>
                           </li>
                           <li class="linkedin-bg">
                              <a href=<?php echo Config::get("Social.tiktok"); ?>><i class="ri-music-fill"></i></a>
                           </li>
                           {{-- 
                           <li class="pinterest-bg">
                              <a href="javascript:;"><i class="ri-youtube-fill"></i></a>
                           </li>
                           <li class="pinterest-bg">
                              <a href="javascript:;"><i class="fab fa-tiktok"></i></a>
                           </li>
                           --}}
                        </ul>
                     </div>
                  </div>
               </div>
             </div>

               <div class="bottom-content-footer">
                  <p>Copyright © 2024 All Right Reserved by Streekey</p>
                  <ul class="payment-methods-list">
                     <li><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/Visa_Inc._logo.png"></li>
                     <li><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/Mastercard-logo.png"></li>
                     <li><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/Discover_Card_logo.png"></li>
                     <li><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/PayPal.png"></li>
                  </ul>
               </div>
            </div>
         </div>
      </footer>
      <script src="{{asset('public/marketing_page/js/bootstrap.bundle.min.js')}}"></script>
      <script src="{{asset('public/marketing_page/js/owl.carousel.min.js')}}"></script>
      <script src="{{ URL::asset('css/notification/jquery.toastmessage.js') }}" ></script>
      <link href="{{ asset('css/notification/jquery.toastmessage.css') }}" rel="stylesheet"/>
      {{-- <script src="{{ asset('js/jquery2.0.3.min.js') }}"></script> --}}
      <script>
         window.onscroll = function() {
             myFunction()
         };
         var header = document.getElementById("fixed-header");
         var sticky = header.offsetTop;
         
         function myFunction() {
             if (window.pageYOffset > sticky) {
                 header.classList.add("sticky");
             } else {
                 header.classList.remove("sticky");
             }
         }
      </script>
      <script type="text/javascript">
         function show_message(message,message_type) {
             $().toastmessage('showToast', { 
                 text: message,
                 sticky: false,
                 position: 'top-right',
                 type: message_type,
             });
         }
         
      </script>
      <script type="text/javascript">
         $('.owl-carousel.slider-owl').owlCarousel({
             loop: false,
             margin: 20,
             nav: false,
             dot: true,
             //animateOut: 'fadeOut',
             //animateOut: 'slideOutleft',
             //animateIn: 'flipInX',
             responsive: {
                 0: {
                     items: 1
                 },
                 481: {
                     items: 2
                 },
                 1000: {
                     items: 3
                 }
             }
         });
      </script>
      <script type="text/javascript">
         $('#play').on('click', function(e) {
             e.preventDefault();
             $("#player")[0].src += "?autoplay=1";
             $('#player').show();
             $('#video-cover').hide();
             $('#play').hide();
         })
      </script>
   </body>
</html>
