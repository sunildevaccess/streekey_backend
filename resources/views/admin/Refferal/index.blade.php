@extends('admin.layouts.default')
@section('content')

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
<section class="content-header">
    <h1>
        {{ trans("Referral Requests") }}
    </h1>
    <br>
    <ol class="breadcrumb">
        <li><a href="{{route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
        <li class="active"> {{ trans("Refferal Requests") }}</li>
    </ol>

</section>

<section class="content">
    {{ Form::open(['method' => 'get','role' => 'form','route' => "$modelName.referralRequests",'class' => 'mws-form','id'=>"index_search"]) }}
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
    {{ Form::close() }}
    <div class="box">
        <div class="box-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="5%">{{ trans("Sr.") }}</th>
                        <th width="10%">
                            {!!
                            link_to_route(
                            "$modelName.referralRequests",
                            trans("Name"),
                            array(
                            'sortBy' => 'name',
                            'order' => ($sortBy == 'name' && $order == 'desc') ? 'asc' : 'desc',
                            $query_string
                            ),
                            array('class' => (($sortBy == 'name' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'name' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
                            )
                            !!}
                        </th>
                        <th width="15%">
                            {!!
                            link_to_route(
                            "$modelName.referralRequests",
                            trans("Email"),
                            array(
                            'sortBy' => 'email',
                            'order' => ($sortBy == 'email' && $order == 'desc') ? 'asc' : 'desc',

                            ),
                            array('class' => (($sortBy == 'email' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'email' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
                            )
                            !!}
                        </th>
                        <th width="15%">{{ trans("Type") }}</th>
                        <th width="15%">{{ trans('Referral Code') }}</th>
                        <th width="10%">{{ trans("Status") }}</th>
                        <th width="10%">{{ trans("Action") }}</th>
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
                        <td data-th='Name'>{{ $number++ }}</td>
                        <td>{{ $result->getUser->username }}</td>
                        <td>{{ $result->getUser->email }}</td>
                        <td>{{ $result->type }}</td>
                        <td>{{ $result->referral_code ?? 'N/A' }}</td>
                        <td data-th=''>
                            @if($result->status == 1)
                            <span class="label label-success">{{ trans("Created") }}</span>
                            @else
                            <span class="label label-warning">{{ trans("Pending") }}</span>
                            @endif
                        </td>
                        <td data-th='{{ trans("Action") }}'>
                            @if($result->status == 0)
                            <a href="javascript:void(0)" class="btn btn-info opemModalForm" title="Create Referral Code" data-user_id="{{ $result->getUser->id }}" data-user_name="{{ $result->getUser->username }}"><i class="fa fa-edit"></i></a>
                            @endif
                        </td>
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
<style>
    .paddingtop {
        padding-top: 22px;
    }

    .requireRed {
        color: red;
    }
</style>
<script>
    $(document).on('click', '.opemModalForm', function() {
        $('#myModal').modal('show');
        // Get user_id and user_name from button
        let userId = $(this).data('user_id');
        let userName = $(this).data('user_name');

        // Set values in hidden fields
        $('.user_id').val(userId);
        $('.user_name').val(userName);

        // Generate referral code: USERNAME + random 2-digit
        userName = userName.toUpperCase().replace(/\s+/g, ''); // remove spaces
        let randomNum = Math.floor(10 + Math.random() * 90); // 10–99
        let referralCode = userName + randomNum;

        console.log('referral_code', referralCode);

        // Put into referral_code input
        $('.referral_code').val(referralCode);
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


<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <form method="POST" action="{{ route('Refferal.saveReferralRequest') }}"
        role="form" class="mws-form" enctype="multipart/form-data" id="referralForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="exampleModalLabel">Create Refferral Code</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        {{ Form::hidden('user_id','',  ['class' => 'form-control user_id']) }}
                        {{ Form::hidden('user_name','',  ['class' => 'form-control user_name']) }}
                        <div class="row">
                            <div class="col-sm-4">
                                {!! HTML::decode( Form::label('referral_code', trans("Referral Code").'<span class="requireRed"> *</span>', ['class' => 'mws-form-label'])) !!}
                                {{ Form::text('referral_code','',  ['class' => 'form-control referral_code','id'=>'referral_code']) }}
                                <div class="error-message help-inline" id="error-referral_code"></div>

                            </div>

                            <div class="col-sm-4">
                                {!! HTML::decode( Form::label('referrer_coins', trans("Referrer Coins").'<span class="requireRed"> *</span>', ['class' => 'mws-form-label'])) !!}
                                {{ Form::text('referrer_coins','',  ['class' => 'form-control referrer_coins']) }}
                                <div class="error-message help-inline" id="error-referrer_coins"></div>
                            </div>

                            <div class="col-sm-4">
                                {!! HTML::decode( Form::label('referee_coins', trans("Referee Coins").'<span class="requireRed"> *</span>', ['class' => 'mws-form-label'])) !!}
                                {{ Form::text('referee_coins','',  ['class' => 'form-control referee_coins' ]) }}
                                <div class="error-message help-inline" id="error-referee_coins"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </form>
</div>

@stop