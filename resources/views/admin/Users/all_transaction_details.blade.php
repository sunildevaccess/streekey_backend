@extends('admin.layouts.default')
@section('content')
<style>
        .transaction-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .transaction-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #1f2430;
            padding: 15px;
            border-radius: 8px;
            color: #fff;
        }

        .transaction-card.credit {
            border-left: 4px solid #4caf50;
        }

        .transaction-card.debit {
            border-left: 4px solid #ff9800;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 30%;
        }

        .user img {
            width: 44px;
            height: 44px;
            border-radius: 50%;
        }

        .user small {
            color: #aaa;
        }

        .transaction-middle {
            text-align: center;
            width: 40%;
        }

        .transaction-middle .arrow {
            font-size: 22px;
            display: block;
        }

        .amount {
            font-size: 18px;
            font-weight: bold;
        }

        .amount.positive {
            color: #4caf50;
        }

        .amount.negative {
            color: #ff9800;
        }

        .time,
        .reason {
            display: block;
            font-size: 12px;
            color: #bbb;
        }
        .coin-wrapper {
            display: inline-flex;
            align-items: center;
        }

        .coin-icon img {
            height: 18px;
            width: 18px;
            display: block;
        }

        .coin-value {
            margin-left: 6px;
            margin-top: 3px;
        }

        .amount img {
            width: 18px;          /* adjust if needed */
            height: 18px;
            object-fit: contain;
            vertical-align: middle;
            margin-right: 4px;
        }

        .amount {
            display: inline-flex;
            align-items: center;   /* THIS fixes alignment */
            gap: 4px;
        }

        .coin-icon {
            width: 18px;
            height: 18px;
            object-fit: contain;
            display: inline-block;
        }
    </style>
    <section class="content-header">
        <h1> 
            {{ $sectionNameSingular }}
        </h1>
        <br>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
            <li><a href="javascript:void(0);">{{ $sectionName }}</a></li>
        </ol>
    </section>
    <br>

    <section class="content">
        <div class="box">
            <div class="box-body">
                <div class="box-header with-border">
                    <h3 class="box-title pull-left">Basic Info</h3>
                    <div class="clearfix"></div>
                </div>
                <div class="row"> 
                    <div class="col-md-12 col-sm-6">
                        <div id="info1"></div>
                        <table class="table table-striped table-responsive">
                            <tbody>
                                <!-- <tr>
                                            <th width="30%" class="text-right txtFntSze">Admin Wallet Balance : </th>
                                            <td data-th='Name' class="txtFntSze">${{ $authUser->amount }}</td>
                                        </tr> -->
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Overall Chip Balance : </th>
                                    <td data-th='Name' class="txtFntSze">
                                        ${{ $total_holding_users + $totals->total_amount }}</td>
                                </tr>

                                <tr> 
                                    <th width="30%" class="text-right txtFntSze">User Chip Balance : </th>
                                    <td data-th='Name' class="txtFntSze">${{ $total_holding_users ?? 0 }}</td>
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Admin Chip Balance : </th>
                                    <td data-th='Name' class="txtFntSze">${{ $totals->total_amount ?? 0 }}
                                        <a href="javascript:void(0)" class="btn btn-success btn-sm" id="addAmountAndCoins">
                                            <span class="fa fa-plus"></span></a>
                                        <a href="javascript:void(0)" class="btn btn-success btn-sm"
                                            id="withdrawAmountAndCoins">
                                            <span class="fa fa-minus"></span></a>
                                    </td>
                                </tr>

                                <!-- <tr>
                                            <th width="30%" class="text-right txtFntSze">Admin Coins balance : </th>
                                            <td data-th='Name' class="txtFntSze"><i class="fa fa-coins"></i> {{ $authUser->coins_balance ?? 0 }}</td>
                                        </tr> -->

                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Overall Chip Coin Balance : </th>
                                    <td data-th='Name' class="txtFntSze">

                                        <div class="coin-wrapper">
                                            <div class="coin-icon">
                                                <img src="{{ asset('public/images/dollor.png') }}" alt="Coins">
                                            </div>
                                            <div class="coin-value">
                                            {{ $total_holding_users_coins + $totals->total_coins }}
                                            </div>
                                        </div>
                                       
                                    </td>
                                        
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">User Chip Coin Balance : </th>
                                    <td class="txtFntSze">
                                        <div class="coin-wrapper">
                                            <div class="coin-icon">
                                                <img src="{{ asset('public/images/dollor.png') }}" alt="Coins">
                                            </div>
                                            <div class="coin-value">
                                            {{ $total_holding_users_coins ?? 0 }}
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Admin Chip Coin Balance : </th>
                                    <td class="txtFntSze">
                                        <div class="coin-wrapper">
                                            <div class="coin-icon">
                                                <img src="{{ asset('public/images/dollor.png') }}" alt="Coins">
                                            </div>
                                            <div class="coin-value">
                                            {{ $totals->total_coins }}
                                            </div>
                                        </div>
                                        <a href="javascript:void(0)" class="btn btn-success btn-sm" id="addCoins">
                                            <span class="fa fa-plus"></span></a>
                                        <a href="javascript:void(0)" class="btn btn-success btn-sm"
                                            id="withdrawCoins">
                                            <span class="fa fa-minus"></span></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="transaction-list">

            @foreach ($adminTranscationHistory as $txn)

                @php
                    // ✅ Proper Type Handling
                    $isCredit = in_array($txn->type, ['Deposit', 'Credit']);
                    $isDebit  = $txn->type === 'Debit';

                    $user = $txn->users; 
                    $streeks = $txn->streeks;
                    $affiliate = $txn->affiliate;
                @endphp

                <div class="transaction-card {{ $isCredit ? 'credit' : 'debit' }}">

                    {{-- ADMIN FIRST --}}
                    <div class="user left admin">
                        <img src="{{ asset('public/images/cydelogo.png') }}">
                        <div>
                            <strong>
                                @if(empty($txn->admin_id))
                                    {{ $user->fullname ?? 'Admin' }}
                                @else 
                                    Admin
                                @endif
                            </strong>
                            <small>{{ $txn->type }}</small>
                        </div>
                    </div>

                    {{-- ARROW + AMOUNT --}}
                    <div class="transaction-middle">

                        {{-- Arrow --}}
                        <span class="arrow">
                            {{ $isCredit ? '→' : '←' }}
                        </span>

                        {{-- Amount --}}
                        <span class="amount {{ $isCredit ? 'positive' : 'negative' }}">
                            {{ $isCredit ? '+' : '-' }}

                            @if ($txn->amount != '')
                                ${{ number_format($txn->amount, 2) }}

                            @elseif ($txn->coins != '')
                            <img src="{{ asset('public/images/dollor.png') }}" alt="Coins" class="coin-icon"> {{ $txn->coins }}

                            @elseif ($txn->admin_deposite_coins != '')
                            <img src="{{ asset('public/images/dollor.png') }}" alt="Coins" class="coin-icon"> {{ $txn->admin_deposite_coins }}
                            @endif
                        </span>

                        {{-- Transaction ID --}}
                        @if (!empty($txn->transaction_id))
                            <small style="display: block;">
                                Transaction ID : {{ $txn->transaction_id }}
                            </small>
                        @endif

                        {{-- Time --}}
                        <small class="time">
                            {{ \Carbon\Carbon::parse($txn->created_at)->format('d M Y, h:i A') }}
                        </small>

                        {{-- Reason --}}
                        <small class="reason">
                            {{ $txn->reason }}
                        </small>
                    </div>

                    {{-- USER / STREEK LAST --}}
                    <div class="user right">

                        @php
                            $isStreek = !empty($streeks);
                        @endphp

                        {{-- IMAGE --}}
                        @if ($isStreek)
                            <img height="50" width="50"
                                src="{{ $streeks->image ?? asset('/public/avatar_images/default-avatar.png') }}">

                        @elseif ($user && $user->image)
                            <img height="50" width="50"
                                src="{{ USER_IMAGE_URL . $user->image }}"> 

                        @elseif ($user && $user->id == 1)
                            <img src="{{ asset('public/images/cydelogo.png') }}">

                        @else
                            <img height="50" width="50"
                                src="{{ asset('/public/avatar_images/default-avatar.png') }}">
                        @endif

                        {{-- INFO --}}
                        <div>
                            @if ($isStreek)
                                <strong>{{ $streeks->name }}</strong>
                                <small>Streek ID: {{ $streeks->id }}</small>

                            @elseif ($user)
                                <strong>{{ $user->id == 1 ? 'Admin' : $user->fullname }}</strong>
                                <small>ID: {{ $user->user_id ?? $user->id }}</small>

                            @elseif ($affiliate)    
                                <strong>{{ $affiliate->name }}</strong>
                                <small>Affiliate Code: {{ $affiliate->code }}</small>

                            @elseif ($txn->user_id == 0 && $txn->admin_id == 1)
                                <strong>Admin</strong>
                            @else
                                <strong>Deleted User</strong>
                                <small>ID: N/A</small>
                            @endif
                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        
    </section>

    <div class="modal fade" id="commonModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><b>Update credit Bonus</h4>
                    </div>
                    <div class="modal-body">
                        <div class="box-body">
                            {{ Form::open(['role' => 'form', 'url' => route('Admin.updateCradit'), 'class' => 'mws-form', 'id' => 'editGameform', 'files' => true, 'autocomplete' => 'off']) }}
                            <input type="hidden" name="type" value="credit">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group <?php echo $errors->first('cradit_bonus') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row ">
                                            {{ Form::hidden('user_id', '', ['class' => 'form-control', 'id' => 'user_id']) }}
                                            {!! Html::decode(
                                                Form::label('cradit_bonus', trans('Credit Bonus') . '<span class="requireRed"></span>', [
                                                    'class' => 'mws-form-label',
                                                ]),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('cradit_bonus', '', ['class' => 'form-control', 'autocomplete' => 'off', 'id' => 'cradit_bonus', 'placeholder' => '0', 'oninput' => "this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g, '$1');", 'maxlength' => '10']) }}

                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('cradit_bonus'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mws-button-row">
                                <input type="submit" value="{{ trans('Save') }}" class="btn btn-danger" id="submit_form">

                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="commonModal1" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><b>Debit Chip Amount</h4>
                    </div>
                    <div class="modal-body">
                        <div class="box-body">
                            {{ Form::open(['role' => 'form', 'url' => route('Admin.updateCradit'), 'class' => 'mws-form', 'id' => 'editGameform', 'files' => true, 'autocomplete' => 'off']) }}
                            <input type="hidden" name="type" value="debit">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group <?php echo $errors->first('cradit_bonus') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row ">
                                            {{ Form::hidden('user_id', '', ['class' => 'form-control', 'id' => 'user_id']) }}
                                            {!! Html::decode(
                                                Form::label('debit_bonus', trans('Debit Chip Amount') . '<span class="requireRed"></span>', [
                                                    'class' => 'mws-form-label',
                                                ]),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('debit_bonus', '', ['class' => 'form-control', 'autocomplete' => 'off', 'id' => 'debit_bonus', 'placeholder' => '0', 'oninput' => "this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g, '$1');", 'maxlength' => '10']) }}

                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('debit_bonus'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mws-button-row">
                                <input type="submit" value="{{ trans('Save') }}" class="btn btn-danger"
                                    id="submit_form">

                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="modal fade" id="commonModal2" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><b>Credit Chip Coins</h4>
                    </div>
                    <div class="modal-body">
                        <div class="box-body">
                            {{ Form::open(['role' => 'form', 'url' => route('Admin.updateCraditCoins'), 'class' => 'mws-form', 'id' => 'editGameform', 'files' => true, 'autocomplete' => 'off']) }}
                            <input type="hidden" name="type" value="credit">
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group <?php echo $errors->first('cradit_bonus_coins') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row ">
                                            {!! Html::decode(
                                                Form::label('cradit_bonus_coins', trans('Credit Bonus Coins') . '<span class="requireRed"></span>', [
                                                    'class' => 'mws-form-label',
                                                ]),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('cradit_bonus_coins', '', ['class' => 'form-control', 'autocomplete' => 'off', 'id' => 'cradit_bonus_coins', 'placeholder' => '0', 'oninput' => "this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g, '$1');", 'maxlength' => '10']) }}

                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('cradit_bonus_coins'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mws-button-row">
                                <input type="submit" value="{{ trans('Save') }}" class="btn btn-danger"
                                    id="submit_form">

                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="commonModal3" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><b>Debit Chip Coins</h4>
                    </div>
                    <div class="modal-body">
                        <div class="box-body">
                            {{ Form::open(['role' => 'form', 'url' => route('Admin.updateCraditCoins'), 'class' => 'mws-form', 'id' => 'editGameform', 'files' => true, 'autocomplete' => 'off']) }}
                            <input type="hidden" name="type" value="debit">
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group <?php echo $errors->first('debit_bonus_coins') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row ">
                                            {!! Html::decode(
                                                Form::label('debit_bonus_coins', trans('Dedit Chip Coins') . '<span class="requireRed"></span>', [
                                                    'class' => 'mws-form-label',
                                                ]),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('debit_bonus_coins', '', ['class' => 'form-control', 'autocomplete' => 'off', 'id' => 'debit_bonus_coins', 'placeholder' => '0', 'oninput' => "this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g, '$1');", 'maxlength' => '10']) }}

                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('debit_bonus_coins'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mws-button-row">
                                <input type="submit" value="{{ trans('Save') }}" class="btn btn-danger"
                                    id="submit_form">

                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).on('click', '#addAmountAndCoins', function() {
            $("#commonModal").modal('show');
        })
        $(document).on('click', '#withdrawAmountAndCoins', function() {
            $("#commonModal1").modal('show');
        })


        $(document).on('click', '#addCoins', function() {
            $("#commonModal2").modal('show');
        })
        $(document).on('click', '#withdrawCoins', function() {
            $("#commonModal3").modal('show');
        })
    </script>

    

@stop
