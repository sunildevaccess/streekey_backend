<html>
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
			<link href="{{asset('public/front/css/bootstrap.min.css')}}" rel="stylesheet" />
			<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
			<!-- <link href="{{asset('public/front/css/fontawesome-all.min.css')}}" rel="stylesheet"/> -->
			<link rel="stylesheet" href="{{asset('public/front/css/owl.carousel.min.css')}}" rel="stylesheet"/>
			<link rel="stylesheet" href="{{asset('public/front/fonts/remixicon.css')}}" rel="stylesheet"/>
			<link rel="stylesheet" href="{{asset('public/front/css/fontawesome-all.css')}}" rel="stylesheet"/>
			<link rel="stylesheet" href="{{asset('public/front/css/fontawesome.css')}}" rel="stylesheet"/>
			<link rel="stylesheet" href="{{asset('public/front/css/style.css')}}" rel="stylesheet"/>
			<link rel="stylesheet" href="{{asset('public/front/css/responsive.css')}}" rel="stylesheet"/>
			<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
			<link href="{{ asset('css/notification/jquery.toastmessage.css') }}" rel="stylesheet"/>
			<script src="{{ asset('js/jquery2.0.3.min.js') }}"></script>
			<script src="{{ asset('css/notification/jquery.toastmessage.js') }}" ></script>
			<meta name="csrf-token" content="{{ csrf_token() }}" />
			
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
			<header id="fixed-header">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<nav class="navbar navbar-expand-lg">
								<a class="navbar-brand header-view" href="{{route('user.dashboard')}}">
								<img src="{{WEBSITE_FRONT_IMG_URL}}logo.png">
								</a>
								<div class="nav-right">
									<ul class="header-info-icon">
										<?php $image = Auth::user()->image;
											if(empty($image)){
												$image = AVATAR_IMAGE_URL.'default-avatar.png';
											}else{
												$image = AVATAR_IMAGE_URL.$image;
											}
                								$amount = Auth::user()->amount;
				
											?> 
											
										<li class="profileImageBox">
										 <a href="{{route('User.Profile')}}"><img src="{{$image}}"/></a>
										</li>
                                       
										<li class="walletBox">
										 <a href="{{route('User.BuyKeys')}}">
										  <i class="ri-wallet-2-line"></i>
										  <span>${{$amount}}</span>
										  </a>
										</li>

										<?php 
										$Notifications='';
										$Notifications = DB::table('notifications')->where('user_id',Auth::id())->where('is_read',0)->where('is_read',0)->orderBy('created_at', 'DESC')->limit(5)->get();
										$notificationCount = count($Notifications);
										?>
										
										<li class="comm-bg-circle notifiy-btn"><a><i class="ri-notification-line"></i>
											@if($notificationCount > 0)
											<small class="notification-icon">{{$notificationCount}}</small> 
											@endif
											</a>
										</li>
									</ul>
									<div class="notification-blog" style="display:none">
										<div class="notification-blog-head">
											<h4>Notifications</h4>
											<a href="{{route('User.Notifications')}}" class="see-all">See all</a>
										</div>
									

										<div class="notification-blog-body">
											<ul class="notification-list">
												<?php $i=0 ?>
												@foreach ($Notifications as $Notification)
									
													<li class="notification_alert" id="{{$Notification->id}}">
														<figure>

															@if(!empty($Notification->image))
						                              <img src="{{STREEKS_IMAGE_URL.$Notification->image}}">
						                           @else
						                              <img src="{{WEBSITE_IMG_URL}}cydefav.png">
						                           @endif
														</figure>
														<figcaption>
															<div class="notify-head-R-inner">
																<h4>{{$Notification->title}}</h4>
																<?php
																	$time = date("H:i",strtotime($Notification->created_at));
																?>
																<small>{{$time}}</small>
															</div>
															<p>{{$Notification->message}}</p>
															<div class="notification_clear" style="float:right;" id="{{$Notification->id}}"><i class="fa fa-times" aria-hidden="true" ></i></div>
														</figcaption>
												   </li>
												   <?php $i++?>
												@endforeach
												<div class="notification-blog-head">
													<a href="javascript:void(0)" class="see-all clear_all" style="float:right;">Clear all</a>
												</div>
											</ul>
										</div>
									</div>
									<div class="menu-hedaer">
										<button class="btn" id="menu-button" type="button">
										<span class="navbar-toggler-icon comm-bg-circle">
										<i class="ri-menu-line"></i>
										</span>
										</button>
										<?php 
											$segment1   =  Request::segment(1);
											?>
										<div class="nave-bar" id="navbarSupportedContent">
											<ul class="navbar-nav hide-menu mr-auto" id="hide-menu">
												<span class="shape-3"><img src="{{WEBSITE_FRONT_IMG_URL}}shape-contact-us.png"></span>
												<span class="shape-4"><img src="{{WEBSITE_FRONT_IMG_URL}}circle-shape.png"></span>
												<a href="javascript:void(0)" class="closebtn" id="close" onclick="closeNav()">×</a>
												<li class="nav-item"><a class="nav-link {{ in_array($segment1 ,array('home')) ? 'active-nav' : '' }}" href="{{route('user.dashboard')}}">Home</a></li>
												<li class="nav-item"><a class="nav-link {{ in_array($segment1 ,array('my-streeks')) ? 'active-nav' : '' }}" href="{{route('User.MyStreeks')}}"> My Streeks</a></li>
												<li class="nav-item"><a class="nav-link {{ in_array($segment1 ,array('recent-streeks')) ? 'active-nav' : '' }}" href="{{route('User.RecentStreeks')}}"> Recent History</a></li>
												<li class="nav-item"><a class="nav-link {{ in_array($segment1 ,array('upcoming-streeks')) ? 'active-nav' : '' }}" href="{{route('User.UpcomingStreeks')}}">Upcoming Streeks</a></li>
												<li class="nav-item"><a class="nav-link {{ in_array($segment1 ,array('profile')) ? 'active-nav' : '' }}" href="{{route('User.Profile')}}">Profile</a></li>
												<li class="nav-item"><a class="nav-link {{ in_array($segment1 ,array('about-us')) ? 'active-nav' : '' }}" href="{{route('User.AboutUs')}}">About Us</a></li>
												<li class="nav-item"><a class="nav-link {{ in_array($segment1 ,array('contact-us')) ? 'active-nav' : '' }}" href="{{route('User.ContactUs')}}">Contact Us</a></li>
												<li class="nav-item"><a class="nav-link {{ in_array($segment1 ,array('terms-and-conditions')) ? 'active-nav' : '' }}" href="{{route('User.Terms')}}">Terms and Conditions</a></li>
												<li class="nav-item"><a class="nav-link {{ in_array($segment1 ,array('privacy-policy')) ? 'active-nav' : '' }}" href="{{route('User.Policy')}}">Privacy</a></li>
												<li class="nav-item"><a class="nav-link {{ in_array($segment1 ,array('help')) ? 'active-nav' : '' }}" href="{{route('User.help')}}">Help</a></li>
												<li class="nav-item"><a class="nav-link {{ in_array($segment1 ,array('logout')) ? 'active-nav' : '' }}" href="{{route('user.logout')}}">Logout</a></li>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</nav>
						</div>
					</div>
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
						<div class="row">
							<div class="col-md-6 footer-content">
								<div class="footer-top-left">
									<a class="footer-logo" href="{{route('user.dashboard')}}">
									<img src="{{WEBSITE_FRONT_IMG_URL}}logo.png">
									</a>
									<div class="footer-left-content mt-1">
										<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
									</div>
								</div>
							</div>
							<div class="col-md-3 footer-content">
								<h3>Get to Know Us</h3>
								<ul>
									<li><a href="{{route('User.AboutUs')}}">About Us </a></li>
									<li><a href="{{route('User.ContactUs')}}">Contact Us</a></li>
									<li><a href="{{route('User.Terms')}}">Terms and Conditions</a></li>
									<li><a href="{{route('User.Policy')}}">Privacy</a></li>
									<li><a href="{{route('User.help')}}">Help</a></li>
								</ul>
							</div>
							<div class="col-md-3 footer-content">
								<h3>Follow Us</h3>
								<ul class="footer-social">
									<li class="facebook-bg">
										<a href=<?php echo Config::get("Social.facebook"); ?>><i class="ri-facebook-fill"></i></a>
									</li>
									<li class="linkedin-bg">
										<a href=<?php echo Config::get("Social.twitter"); ?>><i class="ri-twitter-line"></i></a>
									</li>
									<li class="pinterest-bg">
										<a href=<?php echo Config::get("Social.instagram"); ?>><i class="ri-instagram-line"></i></a>
									</li>
									<li class="pinterest-bg">
										<a href=<?php echo Config::get("Social.tiktok"); ?>><i class="ri-music-fill"></i></a>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				<div class="footer-bottom">
					<div class="container">
						<div class="row align-items-center">
							<div class="col-md-12 copyright-text">
								<p>© Copyrights 2021 Streekey. All rights reserved</p>
							</div>
						</div>
					</div>
				</div>
			@include('front.layouts.sitemap')

			</footer>
			<script type="text/javascript" src="{{asset('public/front/js/jquery-3.3.1.min.js')}}"></script>
			<script type="text/javascript" src="{{asset('public/front/js/popper.min.js')}}"></script>
			<script type="text/javascript" src="{{asset('public/front/js/bootstrap.min.js')}}"></script>
			<script type="text/javascript" src="{{asset('public/front/js/owl.carousel.min.js')}}"></script>
			<script src="{{ URL::asset('css/notification/jquery.toastmessage.js') }}" ></script>
			@stack('js-library')

			<script>
				$(window).scroll(function(){var body=$('body'),scroll=$(window).scrollTop();if(scroll>=5){body.addClass('fixed');}else{body.removeClass('fixed');}});
			</script>
			<script type="text/javascript">
				$("form").on("change", ".file-upload-field", function(){ 
				  $(this).parent(".file-upload-wrapper").attr("data-text",         $(this).val().replace(/.*(\/|\\)/, '') );
				});
			</script>
			<script type="text/javascript">
				$(document).ready(function () {
				    $(".minus").click(function () {
				        var $input = $(this).parent().find("input");
				        var count = parseInt($input.val()) - 1;
				        count = count < 1 ? 1 : count;
				        $input.val(count);
				        $input.change();
				        return false;
				    });
				    $(".plus").click(function () {
				        var $input = $(this).parent().find("input");
				        $input.val(parseInt($input.val()) + 1);
				        $input.change();
				        return false;
				    });
				});
			</script>
			<!-- -----side menu------ -->
			<script>
				$('#menu-button').click(function(e) {
				    e.stopPropagation();
				    $('#hide-menu').toggleClass('show-menu');
				});
				$('#hide-menu').click(function(e) {
				    e.stopPropagation();
				});
				$('body,html,.closebtn').click(function(e) {
				    $('#hide-menu').removeClass('show-menu');
				});
			</script>
			<!-- -----side menu------ -->
			<script type="text/javascript">
				$('.home-banners').owlCarousel({
				    loop:true,
				    margin:0,
				    nav:false,
				    dots:true,
				    responsive:{
				        0:{
				            items:1
				        },
				        600:{
				            items:1
				        },
				        1000:{
				            items:1
				        }
				    }
				})
			</script>
			<script type="text/javascript">
				$('.people-say').owlCarousel({
				    loop:true,
				    margin:30,
				    nav:true,
				    dots:true,
				    responsive:{
				        0:{
				            items:1
				        },
				        600:{
				            items:2
				        },
				        1000:{
				            items:3
				        }
				    }
				})
			</script>
			<script type="text/javascript">
				$(document).ready(function(){
               $(".notifiy-btn").click(function(){
                  $(".notification-blog").slideToggle(700);
                  $(this).toggleClass("open");
               });
				});
			</script>
			<script type="text/javascript">
				$("form").on("change", ".file-upload-field", function(){ 
				$(this).parent(".file-upload-wrapper").attr("data-text",         $(this).val().replace(/.*(\/|\\)/, '') );
				});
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
@if(Request::url() != url("/my-wallet"))
<script src="https://www.gstatic.com/firebasejs/7.23.0/firebase.js"></script>
<script src="https://www.gstatic.com/firebasejs/7.23.0/firebase-messaging.js"></script>
<script>
  
    var firebaseConfig = {
		apiKey: "AIzaSyBlzPIE1i8Qmv-jY48L69UwjGx4ivn-nOA",
		authDomain: "streekey-a94d9.firebaseapp.com",
		projectId: "streekey-a94d9",
		storageBucket: "streekey-a94d9.appspot.com",
		messagingSenderId: "1075701674227",
		appId: "1:1075701674227:web:99e227ec0efd9fa7af4786",
		measurementId: "G-N2T2MDVTY9"
    }; 
      
    firebase.initializeApp(firebaseConfig); 
    const messaging = firebase.messaging();
  
    function initFirebaseMessagingRegistration() {

	
            messaging
            .requestPermission()
            .then(function () {
                return messaging.getToken()
            })
            .then(function(token) {
			
                console.log('======>',token);
   
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
  
			
                $.ajax({
					url: '{{ url("update-device-token") }}',
                    type: 'POST',
                    data: {
						"_token": "{{ csrf_token() }}",
						"user_id": '<?php echo Auth::id(); ?>',
						"device_token" : token
					},
                    dataType: 'JSON',
                    success: function (response) {
                        console.log('Token saved successfully.');
                    },
                    error: function (err) {
                        console.log('User Chat Token Error'+ err);
                    },
                });
  
            }).catch(function (err) {
                console.log('User Chat Token Error'+ err);
            });
     }  
      
    messaging.onMessage(function(payload) {
        const noteTitle = payload.notification.title;
        const noteOptions = {
            body: payload.notification.body,
            icon: payload.notification.icon,
        };
        new Notification(noteTitle, noteOptions);
    });
   

	initFirebaseMessagingRegistration();


	$('body').on('click','.notification_alert',function(){
		var id = $(this).attr('id');
		$.ajax({
			url: '{{ url("notificationRead") }}',
            type: 'POST',
            data: {
				"_token": "{{ csrf_token() }}",
				"id": id
			},
            success: function (result) {

				// console.log(result.count);
                $('.notification-list').html(result.notification);

                $('.notification-icon').text(result.count);
            }
        });
	})

	$('body').on('click','.clear_all',function(){
		$.ajax({
			url: '{{ url("notificationClear") }}',
            type: 'POST',
            data: {
				"_token": "{{ csrf_token() }}",
				"id": 1
			},
            success: function (result) {
                $('.notification-list').html(result.notification);
                $('.notification-icon').text(result.count);
            }
        });
	});

	$('body').on('click','.notification_clear',function(){
		var id = $(this).attr('id');
		$.ajax({
			url: '{{ url("notificationRead") }}',
            type: 'POST',
            data: {
				"_token": "{{ csrf_token() }}",
				"id": id
			},
            success: function (result) {

				// console.log(result.count);
                $('.notification-list').html(result.notification);

                $('.notification-icon').text(result.count);
            }
        });
	});
</script>
@endif
	</body>
</html>