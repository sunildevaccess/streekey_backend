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
      <link href="{{asset('public/front/css/fontawesome-all.min.css')}}" rel="stylesheet"/>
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
   </head>
   <body>
<div id="loader_img"><center><img src="<?php echo WEBSITE_IMG_URL.'loderimage.gif';?>" /></center></div>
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
        

         <script type="text/javascript" src="{{asset('public/front/js/jquery-3.3.1.min.js')}}"></script>
         <script type="text/javascript" src="{{asset('public/front/js/popper.min.js')}}"></script>
         <script type="text/javascript" src="{{asset('public/front/js/bootstrap.min.js')}}"></script>
         <script type="text/javascript" src="{{asset('public/front/js/owl.carousel.min.js')}}"></script>
         <script src="{{ URL::asset('css/notification/jquery.toastmessage.js') }}" ></script>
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
         
         </body>
    </html>