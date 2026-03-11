<!--A Design by W3layouts
	Author: W3layout
	Author URL: http://w3layouts.com
	License: Creative Commons Attribution 3.0 Unported
	License URL: http://creativecommons.org/licenses/by/3.0/
	-->
	<!DOCTYPE html>
<head>
<link rel="shortcut icon" href="{{WEBSITE_IMG_URL}}cydefav.png">
	<title><?php echo Config::get("Site.title"); ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="Visitors Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
		Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
	
		<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
	<!-- bootstrap-css -->
	<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}"  >
	<!-- //bootstrap-css -->
	<!-- Custom CSS -->
	<!-- font CSS -->
	<link href='//fonts.googleapis.com/css?family=Roboto:400,100,100italic,300,300italic,400italic,500,500italic,700,700italic,900,900italic' rel='stylesheet' type='text/css'>
	<!-- font-awesome icons -->
	<link rel="stylesheet" href="{{ asset('css/font.css') }}" type="text/css"/>
	<!-- <link href="{{ asset('css/font-awesome.css') }}"   rel="stylesheet"> -->
	<!-- <link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet"> -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css"/>
	
	<link href="{{ asset('css/notification/jquery.toastmessage.css') }}" rel="stylesheet"/>
	<link href="{{ URL::asset('css/daterangepicker/daterangepicker-bs3.css') }}" rel="stylesheet"/>
	<link href="{{ URL::asset('css/bootstrap-datetimepicker.css') }}" rel="stylesheet"/>
	<link href="{{ asset('css/style.css') }}"   rel='stylesheet' type='text/css' />
	<link href="{{ asset('css/style-responsive.css') }}" rel="stylesheet"/>
	<link href="{{ asset('css/developer.css') }}"   rel="stylesheet">
	<link rel="stylesheet" href="{{ asset('css/morris.css') }}"      type="text/css"/>
	<link rel="stylesheet" href="{{ asset('css/monthly.css') }}">
	<!-- //calendar -->
	<!-- //font-awesome icons -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.14.0/ckeditor.js"></script>
	<script src="{{ URL::asset('js/jquery2.0.3.min.js') }}" ></script>
	<script src="{{ URL::asset('js/formValidation.js') }}" ></script>

<script src="{{ URL::asset('js/framework/bootstrap.js') }}" ></script>
		<script src="{{ URL::asset('js/raphael-min.js') }}"></script>
	<script src="{{ URL::asset('js/morris.js') }}" ></script>
	<script src="{{ URL::asset('js/moment.js') }}" ></script>
	<script src="{{ URL::asset('js/bootstrap-datetimepicker.js') }}"></script>
	<script src="{{ URL::asset('css/notification/jquery.toastmessage.js') }}" ></script>
	<!-- <script src="https://www.gstatic.com/firebasejs/8.3.0/firebase-app.js"></script>
<script src="https://www.gstatic.com/firebasejs/8.3.0/firebase-messaging.js"></script>-->
<script src="{{ URL::asset('firebase-messaging-sw.js') }}"></script> 


</head>
<body >
	<section id="container">
		<!--header start-->
		<header class="header fixed-top clearfix">
			<div class="brand">
				<a href="{{ route('dashboard')}}" class="logo">
					<img height="70%" width="60%" src="{{WEBSITE_IMG_URL}}cydelogo.png" />
				</a>
				<div class="sidebar-toggle-box">
					<div class="fa fa-bars"></div>
				</div>
			</div>
			<div class="top-nav clearfix">
				<ul class="nav pull-right top-menu">
					
					<li>
						<a href="{{ route('Admin.transaction') }}" style="padding: 10px; background: #7dc23b; color: #fff; border-radius: 32px; margin-right: 5px; font-size: 13px; text-decoration: none; display: inline-block;">
							<span class="fa fa-eye"></span> View Amounts
						</a>
					</li>
					<li class="dropdown">
						<?php $image  =    Auth::user()->image; ?>
						<a data-toggle="dropdown" class="dropdown-toggle" href="#">
							@if(USER_IMAGE_URL.$image != "")    
							<img height="35" width="20" src="{{WEBSITE_IMG_URL}}cydelogo.png" />
							@endif
							<span class="username">{{Auth::user()->first_name}}</span>
							<b class="caret"></b>
						</a>
						<ul class="dropdown-menu extended logout">
							<li><a href="{{ URL('admin/myaccount')}}"><i class=" fa fa-suitcase"></i>Profile</a></li>
							<li><a href="{{ URL('admin/bankdetail')}}"><i class="fa fa-suitcase"></i>Bank Details</a></li>
							<li><a href="{{ URL('admin/change-password')}}"><i class="fa fa-cog"></i> Change Password</a></li>
							<li><a href="{{ URL('admin/logout')}}"><i class="fa fa-key"></i> Log Out</a></li>
						</ul>
					</li>
					</ul>
			</div>
		</header>
		<!--header end-->
		<!--sidebar start-->
		<aside>
			<?php 
				//$segment1	=	Request::segment(1);
				$segment1	=	Request::segment(2); 
				$segment2	=	Request::segment(3); 
				$segment3	=	Request::segment(4); 
			?>
			<div id="sidebar" class="nav-collapse">
				<!-- sidebar menu start-->
				<div class="leftside-navigation">
					<ul class="sidebar-menu" id="nav-accordion">
						<li>
							<a class="{{ in_array($segment1 ,array('dashboard')) ? 'active' : '' }}" href="{{ route('dashboard')}}">
							<i class="fas fa-tachometer-alt"></i>
							<span>Dashboard</span>
							</a>
						</li>

						<?php $admin_role_id     =    Auth::user()->admin_role_id; 
							$modulesIds =    DB::table('admin_roles')->where('id',$admin_role_id)->pluck('modules')->first();
							$modules = explode(",",$modulesIds);
								
							$moduleName =   DB::table('modules')->whereIn('id',$modules)->pluck('name')->toArray();

							//echo '<pre>'; print_r($moduleName);
						?>
						
						@if (in_array("User Management", $moduleName) ||  Auth::user()->user_role_id == SUPER_ADMIN_ROLE_ID)
						<li class="sub-menu">
							<a href="javascript:;"  class="{{ in_array($segment1 ,array('users','vendors','drivers')) ? 'active' : '' }}" >
							<i class="fas fa-users"></i>
							<span>User Management</span>
							</a>
							<ul class="sub" style="{{ in_array($segment1 ,array('users','vendors','drivers')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment2=='add-new-user' || ($segment1=='users' || $segment2=='view-user' || $segment2=='edit-user')) class="active" @endif>
								<a href="{{ route('Users.index')}}"  >User Management</a>
								</li>

								<li @if(($segment1=='users' || $segment2=='deleted-user')) class="active" @endif>
									<a href="{{ route('Users.deleted')}}"  >Deleted Users</a>
									</li>
								
							</ul>
						</li>
						@endif
						
						<li class="sub-menu">
							<a href="javascript:;"  class="{{ in_array($segment1 ,array('games')) ? 'active' : '' }}" >
							<i class="fas fa-gamepad"></i>
							<span>Game Management</span>
							</a>
							<ul class="sub" style="{{ in_array($segment1 ,array('games')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment2=='add-new-game' || ($segment1=='games' || $segment2=='view-game' || $segment2=='edit-game')) class="active" @endif>
								<a href="{{ route('Games.index')}}"  >Game Management</a>
								</li>
							</ul>
						</li>

						<li class="sub-menu">
							<a href="javascript:;"  class="{{ in_array($segment1 ,array('avatar')) ? 'active' : '' }}" >
							<i class="fas fa-users"></i>
							<span>Avatar Management</span>
							</a>
							<ul class="sub" style="{{ in_array($segment1 ,array('avatar')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment2=='add-new-avatar' || ($segment1=='avatar' || $segment2=='view-avatar' || $segment2=='edit-avatar')) class="active" @endif>
								<a href="{{ route('Avatar.index')}}"  >Avatar Management</a>
								</li>
							</ul>
						</li>

						<li class="sub-menu">
							<a href="javascript:;"  class="{{ in_array($segment1 ,array('streeks','cancel-streeks')) ? 'active' : '' }}" >
							<i class="fas fa-users"></i>
							<span>Streeks Management</span>
							</a>
							<ul class="sub" style="{{ in_array($segment1 ,array('streeks','cancel-streeks')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment2=='add-new-streek' || ($segment1=='streeks' || $segment2=='view-streek' || $segment2=='edit-streek')) class="active" @endif>
								<a href="{{ route('Streeks.index')}}"  >Streeks Management</a>
								</li>

								<li @if(($segment1=='cancel-streeks' || $segment2=='view')) class="active" @endif>
									<a href="{{ route('Streeks.cancel')}}"  >Cancel Streek</a>
									</li>
							</ul>
						</li>
						<!-- <li class="sub-menu">
							<a href="{{ route('Streeks.index')}}" @if($segment2=='add-new-streek' || ($segment1=='streeks' || $segment2=='view-streek' || $segment2=='edit-streek')) class="active" @endif>
							<i class="fa fa-gift"></i>
							<span>Streeks Management</span>
							</a>
						</li> -->
						<li class="sub-menu">
							<a href="javascript:;"  class="{{ in_array($segment1 ,array('payment','wallet','transaction-history','join-streek-transaction-history')) ? 'active' : '' }}" >
							<i class="fas fa-wallet"></i>
							<span>Wallet & Payment Management</span>
							</a>
							<ul class="sub" style="{{ in_array($segment1 ,array('wallet')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment2=='add-new-wallet' || ($segment1=='wallet' || $segment2=='view-wallet' || $segment2=='edit-wallet')) class="active" @endif>
								<a href="{{ route('Wallet.index')}}"  >Wallet Management</a>
								</li>
							</ul>
							<ul class="sub" style="{{ in_array($segment1 ,array('payment')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment2=='add-new-payment' || ($segment1=='payment' || $segment2=='view-payment' || $segment2=='edit-payment')) class="active" @endif>
								<a href="{{ route('Payment.index')}}">Payment Management</a>
								</li>
							</ul>
							<ul class="sub" style="{{ in_array($segment1 ,array('transaction-history')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment2=='add-new-payment' || ($segment1=='transaction-history' || $segment2=='view-payment' || $segment2=='edit-payment')) class="active" @endif>
								<a href="{{ route('TransactionHistory.index')}}">Transactions Management</a>
								</li>
							</ul>
							<!-- <ul class="sub" style="{{ in_array($segment1 ,array('join-streek-transaction-history')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment2=='add-new-payment' || ($segment1=='join-streek-transaction-history' || $segment2=='view-payment' || $segment2=='edit-payment')) class="active" @endif>
								<a href="{{ route('TransactionHistory.joinStreek')}}">Join Streek Transactions Management</a>
								</li>
							</ul> -->
							<ul class="sub" style="{{ in_array($segment1 ,array('withdraw-request')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment1=='withdraw-request') class="active" @endif>
								<a href="{{ route('payment.withdraw_request')}}">Withdraw Request</a> 
								</li>
							</ul>

							<!-- <ul class="sub" style="{{ in_array($segment1 ,array('admin-housing-amount-history')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment1=='admin-housing-amount-history') class="active" @endif>
								<a href="{{ route('AdminHAmount.index')}}">Admin Housing Amount Management</a>
								</li>
							</ul> -->
						</li>
						{{-- <li class="sub-menu">
							<a href="{{ route('Transaction.index')}}" @if($segment2=='add-new-transaction' || ($segment1=='transaction' || $segment2=='view-transaction' || $segment2=='edit-transaction')) class="active" @endif>
							<i class="fa fa-gift"></i>
							<span>transaction Management</span>
							</a>
						</li> --}}
						{{-- <li class="sub-menu">
							<a href="javascript:;"  class="{{ in_array($segment1 ,array('games')) ? 'active' : '' }}" >
							<i class="fas fa-users"></i>
							<span>Team Management</span>
							</a>
							<ul class="sub" style="{{ in_array($segment1 ,array('team')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment2=='add-new-team' || ($segment1=='team' || $segment2=='view-team' || $segment2=='edit-team')) class="active" @endif>
								<a href="{{ route('TeamMember.index')}}"  >Team Management</a>
								</li>
							</ul>
						</li> --}}


						<li class="sub-menu">
							<a href="javascript:;"  class="{{ in_array($segment1 ,array('admin-housing-amount-history-detail','admin-housing-amount-history')) ? 'active' : '' }}" >
								<i class="fas fa-dollar-sign"></i>
								<span>Fee Management</span>
								</a>
							{{-- <a href="{{ route('AdminHAmount.index')}}" @if($segment1=='admin-housing-amount-history-detail' || ($segment1=='admin-housing-amount-history')) class="active" @endif>
							<i class="fas fa-house-user"></i>
							<span>Admin Housing Management</span>
							</a> --}}

							<ul class="sub" style="{{ in_array($segment1 ,array('admin-housing-amount-history-detail','admin-housing-amount-history')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment1=='admin-housing-amount-history-detail' || ($segment1=='admin-housing-amount-history')) class="active" @endif>
								<a href="{{ route('AdminHAmount.index')}}">Admin Fee Management</a>
								</li>
								
							</ul>
						</li>
 
						<li class="sub-menu">
							<a href="javascript:;"  class="{{ in_array($segment1 ,array('affiliate-partners','add-affiliate-partners','edit-affiliate-partners','affiliate-transcation-view','deposite-code','deposite-code-add','referrar-list','affiliate-transcation-history','deposite-transaction-history')) ? 'active' : '' }}" >
							<i class="fas fa-bullhorn"></i>
							<!-- <span>Marketing Management</span> -->
							<span>Promos Management</span>
							</a>
							<ul class="sub" style="{{ in_array($segment1 ,array('affiliate-partners','add-affiliate-partners','edit-affiliate-partners')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment1=='affiliate-partners' || $segment1=='add-affiliate-partners' || $segment1=='affiliate-transcation-history') class="active" @endif>
									<a href="{{ route('AffiliatePartners.index')}}">Affiliated Partners Promo</a>
								</li>
								<li @if($segment1=='deposite-code' || $segment1=='deposite-code-add' || $segment1=='deposite-transaction-history') class="active" @endif>
									<a href="{{ route('Deposite.list')}}">Deposite Promo</a>
								</li>
								<li @if(($segment1=='referrar-list')) class="active" @endif>
									<a href="{{ route('Referrar.list')}}"  >Referral Promo List</a>
								</li>
							</ul>
						</li>
					

						<!-- <li class="sub-menu">
							<a href="javascript:;"  class="{{ in_array($segment1 ,array('referrar-list')) ? 'active' : '' }}" >
							<i class="fas fa-gamepad"></i>
							<span>Referral Management</span>
							</a>
							<ul class="sub" style="{{ in_array($segment1 ,array('referrar-list')) ? 'display:block;' : 'display:none;' }}">
								<li @if(($segment1=='referrar-list')) class="active" @endif>
								<a href="{{ route('Referrar.list')}}"  >Referral List</a>
								</li>
							</ul>
						</li> -->


					
						<li class="sub-menu">
							<a href="javascript:;"  class="{{ in_array($segment1 ,array('issue-manager','contact-manager')) ? 'active' : '' }}" >
							<i class="fas fa-bug"></i>
							<span>Contact Management</span>
							</a>
							<ul class="sub" style="{{ in_array($segment1 ,array('issue-manager','contact-manager')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment1=='contact-manager' || $segment2=='view-contact' ) class="active" @endif>
								<a href="{{ route('Contact.index')}}"  >Contact Management</a>
								</li>
								<!-- 
									<li @if($segment1=='issue-manager' || $segment2=='view-issue' ) class="active" @endif>
										<a href="{{ route('Issue.index')}}"  >Issue Management</a>
									</li>
								 -->
							</ul>
						</li>
					
						@if (in_array("Email Template", $moduleName) ||  Auth::user()->user_role_id == SUPER_ADMIN_ROLE_ID)
						<li class="sub-menu">
							<a href="javascript:;" class="{{ in_array($segment1 ,array('email-manager','email-logs')) ? 'active' : '' }}"  >
							<i class="fa fa-envelope"></i>
							<span>Email Template</span>
							</a>
							<ul class="sub"  style="{{ in_array($segment1 ,array('email-manager','email-logs')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment2=='add-template' || ($segment1=='email-manager' || $segment2=='view-template' || $segment2=='edit-template')) class="active" @endif>
								<a href="{{ route('EmailTemplate.index')}}">Email Template</a>
								</li>
								<li @if(($segment1=='email-logs')) class="active" @endif>
								<a href="{{ route('EmailLogs.listEmail')}}">Email Logs</a>
								</li>
							</ul>
						</li>
						@endif
						<li class="sub-menu">
							<a href="javascript:;" class="{{ in_array($segment1 ,array('notification-template','send-notification')) ? 'active' : '' }}"  >
							<i class="fa fa-bell"></i>
							<span>Notification Template</span>
							</a>
							<ul class="sub"  style="{{ in_array($segment1 ,array('notification-template','send-notification')) ? 'display:block;' : 'display:none;' }}">
								<!-- 								
									<li @if($segment2=='add-notification-template' || ($segment1=='notification-template' || $segment2=='view-notification-template' || $segment2=='edit-notification-template')) class="active" @endif>
										<a href="{{ route('Notification.index')}}">Notification Template</a>
									</li> 
								-->
								<li @if(($segment1=='send-notification')) class="active" @endif>
								<a href="{{ route('PushNotification.index')}}">Push notification</a>
								</li>
							</ul>
						</li>
						
						{{-- <li class="sub-menu">
							<a href="javascript:;"  class="{{ in_array($segment1 ,array('banners')) ? 'active' : '' }}" >
							<i class="fas fa-image"></i>
							<span>Banner Management</span>
							</a>
							<ul class="sub" style="{{ in_array($segment1 ,array('banners')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment2=='add-new-banner' || ($segment1=='banners' || $segment2=='view-banner' || $segment2=='edit-banner')) class="active" @endif>
									<a href="{{ route('Banners.index')}}">Banner Management</a>
								</li>
							</ul>
						</li> --}}
						{{-- <li class="sub-menu">
							<a href="{{ route('Banners.index')}}" @if($segment2=='add-new-banner' || ($segment1=='banners' || $segment2=='view-banner' || $segment2=='edit-banner')) class="active" @endif>
							<i class="fa fa-image"></i>
							<span>Banner Management</span>
							</a>
						</li> --}}
						@if (in_array("Page Management", $moduleName) ||  Auth::user()->user_role_id == SUPER_ADMIN_ROLE_ID)
						<li class="sub-menu">
							<a href="javascript:;" class="{{ in_array($segment1 ,array('cms-manager','faqs-manager','team-members')) ? 'active' : '' }}"  >
							<i class="fas fa-file"></i>
							<span>Page Management</span>
							</a>
							<ul class="sub"  style="{{ in_array($segment1 ,array('cms-manager','faqs-manager','team-members')) ? 'display:block;' : 'display:none;' }}">

								<li  @if($segment2=='add-cms' || ($segment1=='cms-manager' || $segment2=='view-cms' || $segment2=='edit-cms')) class="active" @endif>
								<a href="{{ route('Cms.index')}}">Cms Page Management</a>
								</li>


								<li  @if($segment2=='add-faqs' || ($segment1=='faqs-manager' || $segment2=='view-faqs' || $segment2=='edit-faqs')) class="active" @endif>
								<a href="{{ route('Faq.index')}}">Faqs Management</a>
								</li>
								<li @if($segment2=='add-new-team-member' || ($segment1=='team-members' || $segment2=='view-team-member' || $segment2=='add-team-member')) class="active" @endif>
									<a href="{{ route('TeamMember.index')}}"  >Team Management</a>
									</li>
									<li @if($segment2=='add-new-testimonial' || ($segment1=='testimonials' || $segment2=='view-testimonial' || $segment2=='add-testimonial')) class="active" @endif>
										<a href="{{ route('Testimonial.index')}}"  >Testimonials</a>
										</li>
									<li>
									<a href="{{ url('admin/delete-policy')}}">Delete Policy</a>
									</li>	
							</ul>
						</li>
						@endif
						@if (in_array("Settings", $moduleName)||  Auth::user()->user_role_id == SUPER_ADMIN_ROLE_ID)
						<li class="sub-menu">
							<a href="javascript:;" class="{{ in_array($segment1 ,array('settings')) ? 'active' : '' }}">
							<i class="fa fa-cogs"></i>
							<span>Settings</span>
							</a>
							<ul class="sub"  style="{{ in_array($segment1 ,array('settings')) ? 'display:block;' : 'display:none;' }}">
								<li @if($segment1=='settings' && $segment3=='Site') class="active" @endif>
								<a href="{{ URL('admin/settings/prefix/Site')}}">Site Setting</a>
								</li>
								<li  @if($segment1=='settings' && $segment3=='Reading') class="active" @endif>
								<a href="{{ URL('admin/settings/prefix/Reading')}}">Reading Setting</a>
								</li >
								<li  @if($segment1=='settings' && $segment3=='Social') class="active" @endif>
								<a href="{{ URL('admin/settings/prefix/Social')}}" >Social Setting</a>
								</li>
								<li  @if($segment1=='settings' && $segment3=='Contact') class="active" @endif>
								<a href="{{ URL('admin/settings/prefix/Contact')}}" >Contact Setting</a>
								</li>
								<li  @if($segment1=='settings' && $segment3=='App') class="active" @endif>
								<a href="{{ URL('admin/settings/prefix/App')}}" >App Version</a>
								</li>
							</ul>
						</li>
						@endif
					</ul>
				</div>
				<!-- sidebar menu end-->
			</div>
		</aside>
		<!--sidebar end-->
		<!--main content start-->
		<section id="main-content">
			<section class="wrapper">
				</aside>
				<!-- Main Container Start -->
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
			</section>
		</section>
		<!-- footer -->
		<!-- <div class="footer">
			<div class="wthree-copyright">
			  <p><?php echo Config::get("Site.copyright_text"); ?></p>
			</div>
			         </div> -->
		<!-- / footer -->
		<!--main content end-->
	</section>
	<script src="{{ URL::asset('js/bootstrap.js') }}"></script>
	<script src="{{ URL::asset('js/jquery.dcjqaccordion.2.7.js') }}"></script>
	<script src="{{ URL::asset('js/scripts.js') }}"  ></script>
	<script src="{{ URL::asset('js/jquery.slimscroll.js') }}"></script>
	<script src="{{ URL::asset('js/bootbox.js') }}"></script>
	<script src="{{ URL::asset('js/jquery.nicescroll.js') }}"></script>
	<!--[if lte IE 8]><script language="javascript" type="text/javascript" src="js/flot-chart/excanvas.min.js"></script><![endif]-->
	<script  src="{{ URL::asset('js/jquery.scrollTo.js') }}"></script>
	<script  src="{{ URL::asset('js/plugins/fancybox/jquery.fancybox.js') }}"></script>
	<link href="{{ URL::asset('js/plugins/fancybox/jquery.fancybox.css') }}" rel="stylesheet">
	<link href="{{ URL::asset('MultiSelect/jquery.multiselect.css') }}"   rel="stylesheet">
	<script src="{{ URL::asset('MultiSelect/jquery.multiselect.js') }}"></script>

	<!-- morris JavaScript -->	
	<script>


	$('#streek_users').multiselect({
			columns: 1,
			placeholder: 'Select Users',
			search: true,
			selectAll: true
	});

		$(document).ready(function() {
			//BOX BUTTON SHOW AND CLOSE
		   jQuery('.small-graph-box').hover(function() {
			  jQuery(this).find('.box-button').fadeIn('fast');
		   }, function() {
			  jQuery(this).find('.box-button').fadeOut('fast');
		   });
		   jQuery('.small-graph-box .box-close').click(function() {
			  jQuery(this).closest('.small-graph-box').fadeOut(200);
			  return false;
		   });
		   
		    //CHARTS
		    function gd(year, day, month) {
				return new Date(year, month - 1, day).getTime();
			}
			
			graphArea2 = Morris.Area({
				element: 'hero-area',
				padding: 10,
		       behaveLikeLine: true,
		       gridEnabled: false,
		       gridLineColor: '#dddddd',
		       axes: true,
		       resize: true,
		       smooth:true,
		       pointSize: 0,
		       lineWidth: 0,
		       fillOpacity:0.85,
				data: [
					{period: '2015 Q1', iphone: 2668, ipad: null, itouch: 2649},
					{period: '2015 Q2', iphone: 15780, ipad: 13799, itouch: 12051},
					{period: '2015 Q3', iphone: 12920, ipad: 10975, itouch: 9910},
					{period: '2015 Q4', iphone: 8770, ipad: 6600, itouch: 6695},
					{period: '2016 Q1', iphone: 10820, ipad: 10924, itouch: 12300},
					{period: '2016 Q2', iphone: 9680, ipad: 9010, itouch: 7891},
					{period: '2016 Q3', iphone: 4830, ipad: 3805, itouch: 1598},
					{period: '2016 Q4', iphone: 15083, ipad: 8977, itouch: 5185},
					{period: '2017 Q1', iphone: 10697, ipad: 4470, itouch: 2038},
				
				],
				lineColors:['#eb6f6f','#926383','#eb6f6f'],
				xkey: 'period',
		           redraw: true,
		           ykeys: ['iphone', 'ipad', 'itouch'],
		           labels: ['All Visitors', 'Returning Visitors', 'Unique Visitors'],
				pointSize: 2,
				hideHover: 'auto',
				resize: true
			});
			
		   
		});
	</script>
	<!-- calendar -->
	<script type="text/javascript"  src="{{ URL::asset('js/monthly.js') }}"></script>
	<script type="text/javascript">
		$(window).load( function() {
		
			$('#mycalendar').monthly({
				mode: 'event',
				
			});
		
			$('#mycalendar2').monthly({
				mode: 'picker',
				target: '#mytarget',
				setWidth: '250px',
				startHidden: true,
				showTrigger: '#mytarget',
				stylePast: true,
				disablePast: true
			});
		
		switch(window.location.protocol) {
		case 'http:':
		case 'https:':
		// running on a server, should be good.
		break;
		case 'file:':
		alert('Just a heads-up, events will not work when run locally.');
		}
		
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
				
		$(function(){
			$('.fancybox').fancybox();
			$('.fancybox-buttons').fancybox({
				openEffect  : 'none',
				closeEffect : 'none',
				prevEffect : 'none',
				nextEffect : 'none',
			});
			
			$(document).on('click', '.delete_any_item', function(e){ 
				e.stopImmediatePropagation();
				url = $(this).attr('href');
				bootbox.confirm("Are you sure want to delete this ?",
				function(result){
					if(result){
						window.location.replace(url);
					}
				});
				e.preventDefault();
			});
			
			/**
			 * Function to change status
			 *
			 * @param null
			 *
			 * @return void
			 */
			$(document).on('click', '.status_any_item', function(e){ 
				e.stopImmediatePropagation();
				url = $(this).attr('href');
				bootbox.confirm("Are you sure want to change status ?",
				function(result){
					if(result){
						window.location.replace(url);
					}
				});
				e.preventDefault();
			});
			
			$('.open').parent().addClass('active');
			$('.fancybox').fancybox();
			$('.fancybox-buttons').fancybox({
				openEffect  : 'none',
				closeEffect : 'none',
				prevEffect : 'none',
				nextEffect : 'none',
			});
		
		
			$('.sidebar > .sidebar-menu > li > a').click(function(e) {
				if(!($(this).next().hasClass("open"))) { 
					$(".treeview-menu").addClass("closed");
					$(".treeview-menu").removeClass("open");
					$(".treeview-menu.open").slideUp();
					$('.skin-black .sidebar > .sidebar-menu > li').removeClass("active");
				  
					$(this).next().slideDown();
					$(this).next().addClass("open");  
					$(this).parent().addClass("active"); 
					 
				}else {  
					e.stopPropagation(); 
					return false;  
				}
			}); 
			/**
			 * For match height of div 
			 */
			$('.items-inner').equalHeights();
			/**
			 * For tooltip
			 */
			var tooltips = $( "[title]" ).tooltip({
				position: {
					my: "right bottom+50",
					at: "right+5 top-5"
				}
			});
		
			$('.sidebar').slimscroll({
				height: '100%',
				size: '5px',
				color: '#ec7e07',
				alwaysVisible: false,
				distance: '0px',
		     		opacity: 0.5
			});
		
			$('.data-equal').equalHeights();
		});
	</script>



{{-- 
<script src="https://www.gstatic.com/firebasejs/8.3.2/firebase.js"></script>
<script>
    var firebaseConfig = {
        apiKey: "AIzaSyDSyj5yROuGX2Dgt0Sv9s8H7iT8GMIgPks",
    authDomain: "streekey-e14dd.firebaseapp.com",
    projectId: "streekey-e14dd",
    storageBucket: "streekey-e14dd.appspot.com",
    messagingSenderId: "781897423728",
    appId: "1:781897423728:web:7b725692d643eabced8db5",
    measurementId: "G-0WDWQ0BMPZ"
    };
    firebase.initializeApp(firebaseConfig);
    const messaging = firebase.messaging();
    function startFCM() {
		alert();
        messaging
            .requestPermission()
            .then(function () {
                return messaging.getToken()
            })
            .then(function (response) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: '{{ route("store.token") }}',
                    type: 'POST',
                    data: {
                        token: response
                    },
                    dataType: 'JSON',
                    success: function (response) {
                        alert('Token stored.');
                    },
                    error: function (error) {
                        alert(error);
                    },
                });
            }).catch(function (error) {
                alert(error);
            });
    }
    messaging.onMessage(function (payload) {
        const title = payload.notification.title;
        const options = {
            body: payload.notification.body,
            icon: payload.notification.icon,
        };
        new Notification(title, options);
    });

	startFCM();
	
</script> --}}
<script>
	$(document).on('change', '.pagging', function(e) {
        $(".pagging_form").submit();
    });
</script>
</body>
</html>