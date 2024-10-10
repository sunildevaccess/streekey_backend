@extends('front.layouts.default')
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    
    <script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_SANDBOX_API_CLIENT_ID') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
    <div class="wraper-inner bg-grey space-home">
        <div class="">
            <div class="header-tabs header-tabs-space">
                <div class="container">
                    <h2 class="inner-title text-center">Buy Keys</h2>
                    <div class="current-total-bal">
                        <h4 class="cureent-title">Current Total Balance: <b class="text-green">$
                                <?php
                                if (!empty(Auth::user()->amount)) {
                                    echo Auth::user()->amount;
                                } else {
                                    echo '0';
                                } ?> </b></h4>
                        <a class="common-btn green-btn hvr-sweep-to-right" data-toggle="modal" data-target="#add-key">Add
                            Keys</a>
                    </div>
                    <div class="tabs-comm">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="tab-1" data-toggle="tab" href="#tab1" role="tab"
                                    aria-controls="home" aria-selected="true">Recent Winning</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-2" data-toggle="tab" href="#tab2" role="tab"
                                    aria-controls="profile" aria-selected="false">Withdraw to bank account</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-3" data-toggle="tab" href="#tab3" role="tab"
                                    aria-controls="profile" aria-selected="false">Transaction History</a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link" id="tab-4" data-toggle="tab" href="#tab4" role="tab"
                                    aria-controls="profile" aria-selected="false">Bank Details</a>
                            </li> --}}
                        </ul>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="tab-content mt-5 pt-4" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab-1">
                        <div class="row">
                            @if (!$wonStreeks->isEmpty())
                                <?php $i = 1; ?>
                                @foreach ($wonStreeks as $wonStreek)
                                    <?php if ($i == 4) {
                                        break;
                                    } ?>
                                    <div class="col-md-6">
                                        <div class="upcoming-box-main">
                                            <div class="upcoming-box">
                                                <div class="upcoming-box-L">
                                                @if(isset($wonStreek->image) && !empty($wonStreek->image))
                                                    <figure><img src="{{ STREEKS_IMAGE_URL . $wonStreek->image }}">
                                                    </figure>
                                                @endif
                                                </div>
                                                <div class="upcoming-box-R">
                                                    <div class="upcoming-box-R-top">
                                                        <div class="upcoming-box-R-top-left">
                                                            <small class="tag-no">#{{ $wonStreek->id }}</small>
                                                            <h4 class="title-name-up">{{ $wonStreek->name }}</h4>
                                                        </div>
                                                        <div class="upcoming-box-R-top-right">
                                                            <span
                                                                class="price small-price">${{ $wonStreek->amount }}</span>
                                                            <small class="paid-position">Paid Position:
                                                                {{ $wonStreek->paid_position }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="upcoming-text mt-2">
                                                        <span class="user-registarion">Winning Amount :
                                                            ${{ $wonStreek->won_amount }} | Users Registered:
                                                            {{ $wonStreek->participants }}/{{ $wonStreek->maximum_users}}</span>
                                                    </div>
                                                    <div class="upcoming-box-R-middle">
                                                        <div class="calander-box">
                                                            <figure><i class="ri-calendar-line"></i></figure>
                                                            <figcaption>
                                                                <h6>publish</h6>
                                                                <?php $newDateTime = date('d-m-Y & h:i A', strtotime($wonStreek->publish_date_time)); ?>
                                                                <p>{{ $newDateTime }}</p>
                                                            </figcaption>
                                                        </div>
                                                        <div class="calander-box">
                                                            <figure><i class="ri-calendar-line"></i></figure>
                                                            <figcaption>
                                                                <h6>END DATE & TIME</h6>
                                                                <?php $newDateTime = date('d-m-Y & h:i A', strtotime($wonStreek->end_date_time)); ?>
                                                                <p>{{ $newDateTime }}</p>
                                                            </figcaption>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php $i++; ?>
                                @endforeach
                            @else
                                <div class="no-data-box">
                                    <img src="{{ WEBSITE_FRONT_IMG_URL }}noData.svg">
                                    <h4 style="text-align: center"> {{ trans('Record not found.') }}</h4>
                                </div>

                            @endif
                          
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab-2">
                        <div class="enter-key-withdraw">
                            <div class="form-group withdraw-form">
                                <div id="cwppButton"></div>

                                @if (empty(Auth::user()->paypal_email))
                                    <p> No paypal account added</p>
                                @else
                                    <p>Paypal Account:</p>
                                    <p> {{Auth::user()->paypal_email}}</p> 
                                @endif
                            </div>
                            

                            @if (!empty(Auth::user()->paypal_email))
                            <div class="form-group">
                                <div>
                                <h4 class="text-center withdraw-title pb-4 pt-5">Enter Key to withdraw <i  title="Make sure your email registered on paypal." class="fa fa-info-circle" style="font-size:18px"></i></h4>
                                </div>
                                {{-- {{ Form::open(['role' => 'form','url' => '#','id' => 'withdraw-form','class' => 'withdraw-form','files' => true,'autocomplete' => 'off','enctype' => 'multipart/form-data']) }} --}}
                                <form action="javascript::void(0)" id='withdraw-form' class='withdraw-form'>
                                    @csrf
                                {{ Form::hidden('user_id', Auth::user()->id, ['class' => 'form-control', 'readonly' => 'readonly']) }}
                                {{ Form::hidden('user_amount', Auth::user()->amount, ['class' => 'form-control', 'readonly' => 'readonly', 'id' => 'user_amount']) }}


                                    @if (!empty(Auth::user()->paypal_email))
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
                                {{-- {{ Form::close() }} --}}
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab-3">
                        <div class="row">
                            @if (!empty($transactionHistory))
                                @foreach ($transactionHistory as $History)
                                    <div class="col-md-6">
                                        <div class="transaction-history-box">
                                            <div class="transaction-history-box-L">
                                                <h4>{{ $History->reason }}</h4>
                                                <?php $newDateTime = date('d-m-Y & h:i A', strtotime($History->created_at)); ?>
                                                <small>{{ $newDateTime }}</small>
                                            </div>
                                            <div class="transaction-history-box-R">
                                                <h5>${{ $History->amount }}</h5>
                                                @if( $History->type == 'Credit')
                                                    <small class="Winning-text" >{{ $History->type }}</small>
                                                @elseif($History->type == 'Withdraw')
                                                    <small   class="withdraw-text" >{{ $History->type }}</small>
                                                @elseif($History->type == 'Failed')
                                                    <small class="failed-text">{{ $History->type }}</small>
                                                @else
                                                    <small>{{ $History->type }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                <!--@if (isset($History->status) && $History->status == '3')
                                        <div class="col-md-6">
                                            <div class="transaction-history-box">
                                                <div class="transaction-history-box-L">
                                                    <h4>Won Streek</h4>
                                                    $newDateTime = date('d-m-Y & h:i A', strtotime($History->created_at)); 
                                                    <small>{{ $newDateTime }}</small>
                                                </div>
                                                <div class="transaction-history-box-R">
                                                    <h5>${{ $History->won_amount }}</h5>
                                                    <small>credited</small>
                                                </div>
                                            </div>
                                        </div>
                                    @endif -->
                                @endforeach
                            @endif
                            <!-- @if (!empty($payments_history))
                                @foreach ($payments_history as $history)
                                    <div class="col-md-6">
                                        <div class="transaction-history-box">
                                            <div class="transaction-history-box-L">
                                                <h4>Add to Wallet</h4>
                                                 $newDateTime = date('d-m-Y & h:i A', strtotime($history->created_at));
                                                <small>{{ $newDateTime }}</small>
                                            </div>
                                            <div class="transaction-history-box-R">
                                                <h5>${{ $history->amount }}</h5>
                                                <small>Deposit</small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif -->
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab4" role="tabpanel" aria-labelledby="tab-4">
                        <div class="enter-key-withdraw">

                            {{ Form::open(['role' => 'form','url' => '','id' => 'bank_details_form','class' => 'withdraw-form','files' => true,'autocomplete' => 'off','enctype' => 'multipart/form-data']) }}

                            <div class="form-group">
                                {{ Form::hidden('user_id', isset($bankDetails->user_id) ? $bankDetails->user_id : null, ['class' => 'form-control','readonly' => 'readonly']) }}
                                {{ Form::text('account_holder_name',isset($bankDetails->account_holder_name) ? $bankDetails->account_holder_name : null,['class' => 'form-control', 'id' => '', 'placeholder' => 'Account Holder Name']) }}
                                <div class="error-message help-inline">
                                    <?php echo $errors->first('account_holder_name'); ?>
                                </div>
                            </div>



                            <div class="form-group">
                                {{ Form::text('bank_name', isset($bankDetails->bank_name) ? $bankDetails->bank_name : null, ['class' => 'form-control','id' => '','placeholder' => 'Bank Name']) }}
                                <div class="error-message help-inline">
                                    <?php echo $errors->first('bank_name'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                {{ Form::text('account_number', isset($bankDetails->account_number) ? $bankDetails->account_number : null, ['class' => 'form-control','id' => '','placeholder' => 'Account Number']) }}
                                <div class="error-message help-inline">
                                    <?php echo $errors->first('account_number'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                {{ Form::text('account_type', isset($bankDetails->account_type) ? $bankDetails->account_type : null, ['class' => 'form-control','id' => '','placeholder' => 'Account Type']) }}
                                <div class="error-message help-inline">
                                    <?php echo $errors->first('account_type'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                {{ Form::text('iban_number', isset($bankDetails->iban_number) ? $bankDetails->iban_number : null, ['class' => 'form-control','id' => '','placeholder' => 'IBAN Number']) }}
                                <div class="error-message help-inline">
                                    <?php echo $errors->first('iban_number'); ?>
                                </div>
                            </div>
                            <button type="button" onclick="bank_details_form_submit();"
                                class="btn common-btn green-btn mt-4 full-btn">Proceed</button>
                            {{ Form::close() }}
                        </div>
                    </div>



                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Modal-add-key -->
    <div class="modal fade common-modal" id="add-key" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="ri-close-line"></i></span>
                </button>
                <div class="modal-head">
                    <h5 class="modal-title">Add Keys</h5>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label>Enter keys to add</label>
                            <input type="text" name="" id="amount_field" placeholder="Enter Keys add "
                                class="form-control" oninput="this.value=this.value.replace(/[^0-9]/g,'');">
                            <span class="help-block error_msg" style="color: red;">&nbsp;</span>

                        </div>
                        <ul class="key-list mt-4 mb-4">
                            {{-- <button type="button" class="enterkey" value="{{ 10 }}">$10.00</button> --}}
                            <li class="enterkey" value="{{ 10 }}"><span>$10.00</span></li>
                            <li class="enterkey" value="{{ 50 }}"><span>$50.00</span></li>
                            <li class="enterkey" value="{{ 100 }}"><span>$100.00</span></li>
                        </ul>
                        {{-- <img src="{{WEBSITE_FRONT_IMG_URL}}paypal-btn.png"></button> --}}
                          <div id="paypal-button-container"></div>

                    </form>
                </div>
            </div>
        </div>
    </div>



    <script>
        var paypal_amount = 0;
        var user_id = "{{ Auth::id() }}";
        $(".enterkey").click(function() {
            paypal_amount = $(this).val()
            $("#amount_field").val(paypal_amount);
        });
        $('#amount_field').on('input', function() {
            paypal_amount = $(this).val()
            //  this.value = this.value.replace(/[^0-9\.]/g,'');
            //  var number =/^[\+\-]?\d*\.?\d+(?:[Ee][\+\-]?\d+)?$/;
            //  if(paypal_amount.match(number)){
            //     $('.error_msg').text('');
            //  }else{
            //       $('.error_msg').text('Please input Only Numbers');
            //       return false;
            //  }

            $("#amount_field").val(paypal_amount);
        });




        paypal.Buttons({

            // Sets up the transaction when a payment button is clicked
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: paypal_amount // Can reference variables or functions. Example: `value: document.getElementById('...').value`
                        }
                    }]
                });
            },
            onError: function(err) {

                // err=json.parse(err);

                 $(".error_msg").text('Please enter valid details.').show().delay(2000).fadeOut();
                toastr.success('Please enter valid details.');
                // $('.error_msg').text('This field is required');
            },

            // Finalize the transaction after payer approval
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(orderData) {
                    // Successful capture! For dev/demo purposes:
                    // console.log('Capture result', orderData, JSON.stringify(orderData, null, 2));
                    var transaction = orderData.purchase_units[0].payments.captures[0];
                    //   alert('Transaction ' + transaction.status + ': ' + transaction.id +
                    //       '\n\nSee console for all available details');

                    var payment_status = transaction.status;
                    var order_amount = transaction.amount.value;
                    var payment_id = transaction.id;

                    $.ajax({
                        url: '{{ URL('/add_payment') }}',
                        type: 'post',
                        data: {
                            'user_id': user_id,
                            'total_amount': order_amount,
                            'status': payment_status,
                            'transaction_id': payment_id
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(result) {
                            const myArr = JSON.parse(result);
                            if (myArr.status == 1) {
                                location.reload()
                            }
                        }
                    })

                });
            }
        }).render('#paypal-button-container');
    </script>
    <script>
        function bank_details_form_submit() {
            //   $("#loader_img").show();
            $('.help-inline').removeClass('error');
            $('.help-inline').html('');
            $("#loader_img").show();
            $.ajax({
                url: 'bank-details',
                data: new FormData($("#bank_details_form")[0]),
                dataType: 'json',
                async: false,
                type: 'post',
                processData: false,
                contentType: false,
                success: function(r) {

                    error_array = JSON.stringify(r);
                    data = JSON.parse(error_array);

                    if (data['success'] == 1) {
                        $.each(data['errors'], function(index, html) {
                            $("input[name = " + index + "]").next().addClass('error');
                            $("input[name = " + index + "]").next().html(html);
                            $("#loader_img").hide();
                        });

                    } else {
                        toastr.success('Bank Details save successfully.');
                        location.reload()
                        $("#loader_img").hide();
                    }
                    //  $("#loader_img").hide();
                }
            });
        }

        function withdraw_payment() {
            $("#loader_img").show();
                $('.help-inline').removeClass('error');
                $('.help-inline').html('');
                $("#loader_img").show();
                $.ajax({
                    url: 'withdraw-payment',
                    data: new FormData($("#withdraw-form")[0]),   
                    dataType: 'json',
                    async: false,
                    type: 'post',
                    processData: false,
                    contentType: false,
                    success: function(r) {

                        error_array = JSON.stringify(r);
                        data = JSON.parse(error_array);

                        if (data['status'] == 0) {
                            
                            $("#withdraw_amount").next().html(data['message']).addClass("error-message"); // chained methods
                            $("#loader_img").hide();
                        }else{
                            toastr.success('Withdrawal amount request send successfully.');
                            window.setTimeout(function() {
                               location.reload()
                            }, 3000);
                            $("#loader_img").hide();
                        }
                        //  $("#loader_img").hide();
                    }
                   
                });
                
        }
    </script>
@push('js-library')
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
    "returnurl":'<?= url('/')?>/payment/getConnectcode'
  });
});
</script>
@endpush

@stop
