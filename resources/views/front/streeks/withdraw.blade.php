<html>

<head>
    <meta charset="utf-8">
    <link rel="shortcut icon" href="{{ WEBSITE_IMG_URL }}cydefav.png">
    <title><?php echo Config::get('Site.title'); ?></title>
    <!--responsive-meta-here-->
    <meta name="viewport" content="minimum-scale=1.0, maximum-scale=1.0,width=device-width, user-scalable=no">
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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script
        src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_SANDBOX_API_CLIENT_ID') }}">
    </script>
    <style type="text/css">
        .modal-inner-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #1b1e25;
            color: #fff;
            padding: 14px 20px;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .modal-style .modal-body {
            padding: 0;
            background: black;
        }

        form.modal-style-form {
            padding: 30px 20px;
            text-align: center;
        }

        .modal-inner-head h5,
        .modal-inner-head h6 {
            font-size: 14px;
            font-weight: 400;
        }

        input#amount_field {
            font-size: 42px;
            text-align: center;
            border: 0;
            padding: 0;
            height: 50px !important;
            color: #000;
            background: transparent;
            font-weight: 700;
        }

        input#amount_field::-webkit-input-placeholder {
            /* Edge */
            color: #b2b2b2;
            font-weight: 50;
            font-size: 42px;
        }

        input#amount_field:-ms-input-placeholder {
            /* Internet Explorer 10-11 */
            color: #4c4c4c;
            font-weight: 700;
        }

        input#amount_field::placeholder {
            color: #b4a9a9 !important;
            font-weight: 700;
        }

        .form-group label {
            font-size: 15px;
            padding-bottom: 6px;
            color: #b2b2b2;
        }

        input#amount_field:focus {
            outline: 0;
            box-shadow: none;
        }

        ul.key-list li {
            flex: 1;
            margin: 0 10px;
        }

        ul.key-list li span {
            width: 100%;
            height: 42px;
            display: flex;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            border: 0;
        }

        .add-button {
            background: #4ee907;
            background: -moz-linear-gradient(-45deg, rgba(78, 233, 7, 1) 1%, rgba(13, 162, 44, 1) 100%);
            background: -webkit-linear-gradient(-45deg, rgba(78, 233, 7, 1) 1%, rgba(13, 162, 44, 1) 100%);
            background: linear-gradient(135deg, rgba(78, 233, 7, 1) 1%, rgba(13, 162, 44, 1) 100%);
            filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#4ee907', endColorstr='#0da22c', GradientType=1);
            border: 0;
            width: 100%;
            color: #fff;
            margin-bottom: 15px;
            padding: 10px 10px;
            border-radius: 8px;
        }


        .inner_text{
            color:white;
        }
        input,
        textarea,
        select {
            color: #ffffff;   /* white text */
        }
        input::placeholder,
        textarea::placeholder {
            color: #ffffff;   /* light gray */
            opacity: 1;
        }
    </style>
</head>

<body style="background:black;">
    <div class="modal-dialog " role="document">
        <div class="modal-content modal-style" style="background: #fff;border-width: 0; padding: 0px;">
            {{-- <div class="modal-head"   >
					<h5 class="modal-title">Add Keys</h5>
				</div> --}}
            <div class="modal-body">
                <div class="form-group withdraw-form">
                    <div id="cwppButton"></div>
        
                    @if (empty($data->paypal_email))
                        <p class="inner_text mt-2"> No paypal account added</p>
                    @else
                        <p class="inner_text mt-2">Paypal Account:</p>
                        <p class="inner_text mt-2"> {{$data->paypal_email}}</p> 
                    @endif
                </div>
                {{-- <form class="modal-style-form">
                    <div>
                        <h4 class="text-center withdraw-title pb-4 pt-5">Enter Key to withdraw <i  title="Make sure your email registered on paypal." class="fa fa-info-circle" style="font-size:18px"></i></h4>
                    </div>
                    <form action="javascript::void(0)" id='withdraw-form' class='withdraw-form'>
                        @csrf
        
                        {{ Form::hidden('user_id', $data->id, ['class' => 'form-control', 'readonly' => 'readonly']) }}
                        {{ Form::hidden('user_amount', $data->amount, ['class' => 'form-control', 'readonly' => 'readonly', 'id' => 'user_amount']) }}

                        @if (!empty($data->paypal_email))
                            <div class="form-group">
                                {{ Form::text('amount','', ['class' => 'form-control', 'id' => 'withdraw_amount', 'placeholder' => 'amount']) }}
                                <div class="error-message help-inline">
                                    <?php echo $errors->first('amount'); ?>
                                </div>
                            </div>
                            <button type="button" onclick="withdraw_payment();"
                            class="btn common-btn green-btn mt-4 full-btn">Withdraw</button>
                            
                        @endif
                    </form>
                </form> --}}
            </div>
        </div>
    </div>
    <?php $user_id = Request::segment(2); ?>
    <script src='https://www.paypalobjects.com/js/external/api.js'></script>
    <script>
    paypal.use( ['login'], function (login) {
        login.render ({
            "appid":"{{ env('PAYPAL_SANDBOX_API_CLIENT_ID') }}",
            "authend":"live",
            "scopes":"email",
            "responseType":"code",
            "locale":"en-us",
            "buttonType":"LWP",
            "buttonShape":"pill",
            "containerid":"cwppButton",
            "buttonSize":"lg",
            "fullPage":"true",
            "returnurl":'<?= url('/')?>/app-withdraws'
        });
    });
    </script>
</body>

</html>
