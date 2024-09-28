<!DOCTYPE html>
<html>
<head>
	<link rel="shortcut icon" href="{{WEBSITE_IMG_URL}}cydefav.png">
<title><?php echo Config::get("Site.title"); ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="Visitors Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
	Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
	<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
	<!-- bootstrap-css -->
	<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" >

	<!-- //bootstrap-css -->
	<!-- Custom CSS -->
	<link href="{{ asset('css/style.css') }}" rel='stylesheet' type='text/css' />
	<link href="{{ asset('css/style-responsive.css') }}" rel="stylesheet"/>
	<link href="{{ asset('css/notification/jquery.toastmessage.css') }}" rel="stylesheet"/>
	<link href="{{ asset('css/developer.css') }}"   rel="stylesheet">
	<!-- font CSS -->
	<link href='//fonts.googleapis.com/css?family=Roboto:400,100,100italic,300,300italic,400italic,500,500italic,700,700italic,900,900italic' rel='stylesheet' type='text/css'>
	<!-- font-awesome icons -->
	<link rel="stylesheet" href="{{ asset('css/font.css') }}" type="text/css"/>
	<link href="{{ asset('css/font-awesome.css') }}" rel="stylesheet"> 
	<!-- //font-awesome icons -->
	<script src="{{ asset('js/jquery2.0.3.min.js') }}"></script>
	<script src="{{ URL::asset('js/formValidation.js') }}" ></script>
	<script src="{{ URL::asset('css/notification/jquery.toastmessage.js') }}" ></script>
<script src="{{ URL::asset('js/framework/bootstrap.js') }}"></script>
</head>
	<body class="hold-transition login-page  pace-done">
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
	</body>
</html>

