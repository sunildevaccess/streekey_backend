@extends('admin.layouts.default')
@section('content')

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
<section class="content-header">
    <h1>
        {{ trans("Referral List") }}
    </h1>
    <br>
    <ol class="breadcrumb">
        <li><a href="{{route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
        <li class="active"> {{ trans("Refferal List") }}</li>
    </ol>

</section>

<section class="content">
    <!-- {{ Form::open(['method' => 'get','role' => 'form','route' => "$modelName.referralRequests",'class' => 'mws-form','id'=>"index_search"]) }}
    {{ Form::hidden('display') }}
    <div class="row">
        <div class="col-md-2 col-sm-2">
            <div class="form-group ">
                {!! Html::decode( Form::label('Select Status', trans("Select Status").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                {{ Form::select('status',array(''=>trans('All'),1=>trans('Created'),0=>trans('Pending')),((isset($searchVariable['status'])) ? $searchVariable['status'] : ''), ['class' => 'form-control']) }}
            </div>
        </div>
        <div class="col-md-2 col-sm-2">
            <div class="form-group ">
                {!! Html::decode( Form::label('user_name', trans("User Name").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                {{ Form::text('user_name',((isset($searchVariable['user_name'])) ? $searchVariable['user_name'] : ''), ['class' => 'form-control small','placeholder'=>"Name"]) }}
            </div>
        </div>
        <div class="col-md-2 col-sm-2">
            <div class="form-group ">
                {!! Html::decode( Form::label('email', trans("Email").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                {{ Form::text('email',((isset($searchVariable['email'])) ? $searchVariable['email'] : ''), ['class' => 'form-control small','placeholder'=>"Email"]) }}
            </div>
        </div>
        <div class="col-md-3 col-sm-3 paddingtop">
            <button class="btn btn-primary"><i class='fa fa-search '></i> Search</button>
            <a href='{{ route("$modelName.referralRequests")}}' class="btn btn-primary btn-small"><i class="fa fa-refresh"></i> {{ trans("Clear Search") }}</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-2 col-sm-2 pull-right">
            <div class="form-group">

            </div>
        </div>
    </div>
    {{ Form::close() }} -->
    <div class="box">
        <div class="box-body">
            <div class="box-header with-border pd-custom">
                <h1 class="box-title"></h1><br>
                <h1 class="box-title" style="color:red;">
                    
                </h1>
                <div class="listing-btns">
                    <a href='javascript:void(0)' class="btn btn-success btn-small pull-right opemModalForm">
                        <span class="fa fa-cogs"></span> {{ trans("Setting") }}
                    </a>
                </div>
            </div>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="5%">{{ trans("Sr.") }}</th>
                        <th width="10%">
                            {{ trans("Code"),}}
                        </th>
                        <th width="15%">
                            {{trans("Referrer User Name"),}}
                        </th>
                        <th width="15%">
                            {{ trans("Referred User Name"),}}
                        </th>
                        <th>{{ trans('Total Deposite Amount') }}</th>
                        <th width="15%">{{ trans("Referrer User Bouns") }}</th>
                        <th width="15%">{{ trans("Referred User Bouns") }}</th>
                        
                        <th width="15%">{{ trans("Created At") }}</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $number  =  1;  ?>
                    @if(!$results->isEmpty())
                    <?php
                    $page = $results->currentPage();
                    $pagelimit = Config::get("Reading.records_per_page");
                    $number = ($page * $pagelimit) - ($pagelimit);
                    $number++;
                    ?>
                    @foreach($results as $result)
                    <tr class="items-inner">
                        <td>{{ $number++ }}</td>
                        <td>{{ $result->code }}</td>
                        <td>{{ $result->referrer->getUser->fullname ?? '' }}</td>
                        <td>{{ $result->usedByUser->fullname ?? '' }}</td>
                        <td>$ {{ $result->deposit_amount }}</td>
                        <td><i class="fa fa-coins"></i> {{ $result->owner_bonus }}</td>
                        <td><i class="fa fa-coins"></i> {{ $result->user_bonus }}</td>
                        <td>{{ date(Config::get("Reading.date_format"),strtotime($result->created_at)) }}</td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="12" class="alignCenterClass"> {{ trans("Record not found.") }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="box-footer clearfix">
            <div class="col-md-3 col-sm-4 "></div>
            <div class="col-md-9 col-sm-8 text-right ">@include('pagination.default', ['paginator' => $results])</div>
        </div>
    </div>
</section>
<div class="modal fade" id="commonModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><b>Update Referral Commission settings</h4>
                    </div>
                    <div class="modal-body">
                        <div class="box-body">
                            {{ Form::open(['role' => 'form', 'url' => route('Referrar.setting'), 'class' => 'mws-form', 'id' => 'editGameform', 'files' => true, 'autocomplete' => 'off']) }}
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group <?php echo $errors->first('cradit_bonus') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row ">
                                            {!! Html::decode(
                                                Form::label('referral_code_expire_time', trans('Referral Code Expire Time') . '<span class="requireRed"></span>', [
                                                    'class' => 'mws-form-label',
                                                ]),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::date('referral_code_expire_time',
                                                    isset($setting) ? $setting->referral_code_expire_time : '',
                                                    ['class' => 'form-control']
                                                ) }}
                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('referral_code_expire_time'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group <?php echo $errors->first('cradit_bonus') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row ">
                                            {!! Html::decode(
                                                Form::label('referral_code_percent_user', trans('Referral Code Bouns Percentage (For User)') . '<span class="requireRed"></span>', [
                                                    'class' => 'mws-form-label',
                                                ]),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('referral_code_percent_user',
                                                    isset($setting) ? $setting->referral_code_percent_user : '',
                                                    ['class' => 'form-control']
                                                ) }}

                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('referral_code_percent_user'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group <?php echo $errors->first('cradit_bonus') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row ">
                                            {!! Html::decode(
                                                Form::label('referral_code_percent_referrer_user', trans('Referral Code Bouns Percentage (For Referrer  User)') . '<span class="requireRed"></span>', [
                                                    'class' => 'mws-form-label',
                                                ]),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('referral_code_percent_referrer_user',
                                                    isset($setting) ? $setting->referral_code_percent_referrer_user : '',
                                                    ['class' => 'form-control']
                                                ) }}

                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('referral_code_percent_referrer_user'); ?>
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
<style>
    .paddingtop {
        padding-top: 22px;
    }

    .requireRed {
        color: red;
    }
</style>
@if ($errors->any())
<script>
    $(document).ready(function() {
        $('#commonModal').modal('show');
    });
</script>
@endif
<script>
    $(document).on('click', '.opemModalForm', function() {
        $('#commonModal').modal('show');
        // Get user_id and user_name from button
    })


    $(document).ready(function() {


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $('#referralForm').on('submit', function(e) {
            e.preventDefault();

            let form = $(this);
            let actionUrl = form.attr('action');

            $.ajax({
                url: actionUrl,
                type: "POST",
                data: form.serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status === "success") {
                        toastr.success('Referral code created successfully.');
                        $('#myModal').modal('hide');
                        location.reload(); // reload table or page to see new entry
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // clear old errors
                        $('.error-message').html('');

                        // show new errors
                        $.each(errors, function(key, value) {
                            $('#error-' + key).html('<span class="text-danger">' + value[0] + '</span>');
                        });
                    }
                }
            });
        });
    });
</script>


@stop