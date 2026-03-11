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
    <script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_SANDBOX_API_CLIENT_ID') }}"></script>
    <style type="text/css">
        .modal-inner-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #F7760D;
            color: #fff;
            padding: 14px 20px;
            /* border-top-left-radius: 20px;
            border-top-right-radius: 20px; */
        }

        .modal-style .modal-body {
            padding: 0;
            background: black;
        }

        form.modal-style-form {
            background-color: black;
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
            color: white;
            background: transparent;
            font-weight: 700;
        }

        input#amount_field::-webkit-input-placeholder {
            /* Edge */
            color: white;
            font-weight: 50;
            font-size: 42px;
        }

        input#amount_field:-ms-input-placeholder {
            /* Internet Explorer 10-11 */
            color: white;
            font-weight: 700;
        }

        input#amount_field::placeholder {
            color: white !important;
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
            background-color: #25282b;
            color: white;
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
    </style>
</head>
 
<body style="background-color: black;">

    <div class="modal-dialog " role="document">
        <div class="modal-content modal-style" style="background-color: black; padding: 0px;">
            {{-- <div class="modal-head"   >
					<h5 class="modal-title">Add Keys</h5>
				</div> --}}
            <div class="modal-body">
                <div class="modal-inner-head">
                    <h5>Current Total Balance:</h5>
                    <?php $user_id = Request::segment(2);
                    if (!empty($user_id)) {
                        $amount = DB::table('users')->where('id', $user_id)->pluck('amount')->first();
                    } else {
                        $amount = 0;
                    }
                    
                    ?>
                    <h6>${{ $amount }}</h6>
                </div>
                <form class="modal-style-form">
                    <div class="form-group mb-0">
                        <label style="color:white;">Enter Money to add</label>
                        <input type="number" name="" id="amount_field" placeholder="$0.00" class="form-control"
                            limit='8'>
                        <span class="help-block error_msg" style="color: red;">&nbsp;</span>
                    </div>
                    <ul class="key-list mb-5">
                        {{-- <button type="button" class="enterkey" value="{{ 10 }}">$10.00</button> --}}
                        <li class="enterkey" value="{{ 10 }}"><span>$10.00</span></li>
                        <li class="enterkey" value="{{ 50 }}"><span>$50.00</span></li>
                        <li class="enterkey" value="{{ 100 }}"><span>$100.00</span></li>
                    </ul>
                    {{-- <img src="{{WEBSITE_FRONT_IMG_URL}}PayPal-Logo.png"></button> --}}

                    <div class="form-group mb-3">
                        <label style="color:white;">Have an Affiliate Code or Referral Code or Deposite Code?</label>
                        <input type="text" id="affiliate_code" placeholder="Enter your code (optional)"
                            class="form-control" style="text-align:center; background:#25282b; color:white; border:0;">
                        <span class="help-block error_msg_1" style="color: red;">&nbsp;</span>
                    </div>
                    <div id="paypal-button-container"></div>
                </form> 
            </div>
        </div>
    </div>
    <?php $user_id = Request::segment(2); ?>
    <script>
        // $(document).keyup(function(e) {
        // 	if ($("#amount_field").is(":focus") && e.key == "Enter") {
        // 		e.preventDefault();
        // 		//$('#submit').click();
        // 	}
        // });

        var paypal_amount = 0;
        var user_id = "{{ Auth::id() }}";
        $(".enterkey").click(function() {
            paypal_amount = $(this).val()

            $("#amount_field").val(paypal_amount);
        });
        $('#amount_field').on('input', function() {
            paypal_amount = $(this).val()
            $("#amount_field").val(paypal_amount);
        });



        paypal.Buttons({

            // 🔴 STEP 1: VALIDATE BEFORE PAYPAL OPENS
            createOrder: function (data, actions) {

                 // 🔴 AMOUNT VALIDATION FIRST
                if (!paypal_amount || parseFloat(paypal_amount) <= 0) {
                    $('.error_msg').text('Please enter amount');
                    $('#amount_field').css('border', '1px solid red');
                    return false; // ⛔ stop PayPal popup
                }

                $('.error_msg').text('');
                $('#amount_field').css('border', '0');

                let code = $('#affiliate_code').val();

                return new Promise(function (resolve, reject) {

                    $.ajax({
                        url: '{{ url("validate-affiliate") }}',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            affiliate_code: code,
                            _token: '{{ csrf_token() }}'
                        }
                    })
                    .done(function () {
                        resolve(actions.order.create({
                            purchase_units: [{
                                amount: { value: paypal_amount }
                            }]
                        }));
                    })
                    .fail(function (xhr) {

                        let message = xhr.responseJSON?.message || 'Invalid affiliate code.';
                        showAffiliateError(message);

                        reject(); // ⛔ stop PayPal
                    });

                });
            },

            // 🟢 STEP 2: PAYMENT APPROVED
            onApprove: function(data, actions) {

                return actions.order.capture().then(function(orderData) {

                    let transaction = orderData.purchase_units[0].payments.captures[0];

                    return $.ajax({
                            url: '{{ url('app-payment') }}/{{ $user_id }}',
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                total_amount: transaction.amount.value,
                                status: transaction.status,
                                transaction_id: transaction.id,
                                affiliate_code: $('#affiliate_code').val()
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        })
                        .then(function(res) {
                            toastr.success('Successfully added amount to your wallet.');
                            window.location.href = '{{ url('payment/success') }}';
                        })
                        .catch(function() {
                            toastr.error('Payment captured but saving failed. Contact support.');
                        });
                });
            },

            onCancel: function() {
                // optional
            }

        }).render('#paypal-button-container');

        function showAffiliateError(message) {
            
            $('.error_msg_1').text(message);
            $('#affiliate_code').css('border', '1px solid red');
        }
        $('#affiliate_code').on('input', function() {
            $('.error_msg_1').text('');
            $(this).css('border', '0');
        });
    </script>
</body>

</html>
