<html>

<head>
    <meta charset="utf-8">
    <link rel="shortcut icon" href="{{ WEBSITE_IMG_URL }}cydefav.png">
    <title><?php echo Config::get('Site.title'); ?></title>
    <!--responsive-meta-here-->
    <meta name="viewport" content="minimum-scale=1.0, maximum-scale=1.0, width=device-width, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <!--responsive-meta-end-->
    <link href="{{ asset('public/front/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link href="{{ asset('public/front/css/fontawesome-all.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('public/front/css/owl.carousel.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('public/front/fonts/remixicon.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('public/front/css/fontawesome-all.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('public/front/css/fontawesome.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('public/front/css/style.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('public/front/css/responsive.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap"
        rel="stylesheet">
    <link href="{{ asset('css/notification/jquery.toastmessage.css') }}" rel="stylesheet" />
    <script src="{{ asset('js/jquery2.0.3.min.js') }}"></script>
    <script src="{{ asset('css/notification/jquery.toastmessage.js') }}"></script>

</head>

<body>
    <div class="d-flex flex-column justify-content-center align-items-center" style="height: 100vh;">
        <i class="fa fa-times-circle" style="font-size:36vh; color: red;" aria-hidden="true"></i>
        <p style="margin-top: 20px;">Something went wrong</p>
    </div>
</body>

</html>