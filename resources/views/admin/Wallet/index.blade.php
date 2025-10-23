@extends('admin.layouts.default')
@section('content')

<style>
    .box-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
</style>
<script>
    jQuery(document).ready(function() {
        $('#start_from').datetimepicker({
            format: 'YYYY-MM-DD'
        });
        $('#start_to').datetimepicker({
            format: 'YYYY-MM-DD'
        });

    });
</script>

<h1>
    {{ $sectionName }}
</h1>
<br>
<ol class="breadcrumb">
    <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
    <li class="active"> {{ $sectionName }}</li>
</ol>

<section class="content">
    <div class="box search-panel "> 

        <div class="box-body ">
            {{ Form::open(['method' => 'get', 'role' => 'form', 'route' => "$modelName.index", 'class' => 'row mws-form']) }}
            {{ Form::hidden('display') }}
            <div class="col-md-2 col-sm-2">
                <div class="form-group ">
                    {!! Html::decode(Form::label('Select Status', trans('Select Status') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                    {{ Form::select('status', ['' => trans('All'),  1 => trans('Active'), 0 => trans('In Active'),  'is_deleted'=> trans('Deleted')], isset($searchVariable['status']) ? $searchVariable['status'] : '', ['class' => 'form-control']) }}
                </div>
            </div>

            <div class="col-md-2 col-sm-2">
                <div class="form-group ">
                    {!! Html::decode(Form::label('fullname', trans('Fullname') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                    {{ Form::text('fullname', isset($searchVariable['fullname']) ? $searchVariable['fullname'] : '', ['class' => 'form-control', 'placeholder' => trans('Fullname'), 'autocomplete' => 'off']) }}
                </div>
            </div>
            <div class="col-md-2 col-sm-2">
                <div class="form-group ">
                    {!! Html::decode(Form::label('username', trans('User Name') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                    {{ Form::text('username', isset($searchVariable['username']) ? $searchVariable['username'] : '', ['class' => 'form-control', 'placeholder' => trans('User Name'), 'autocomplete' => 'off']) }}
                </div>
            </div>
            <div class="col-md-2 col-sm-2">
                <div class="form-group ">
                    {!! Html::decode(Form::label('email', trans('Email') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                    {{ Form::text('email', isset($searchVariable['email']) ? $searchVariable['email'] : '', ['class' => 'form-control', 'placeholder' => trans('Email'), 'autocomplete' => 'off']) }}
                </div>
            </div>
            <div class="col-md-3 col-sm-3 paddingtop">

                <button class="btn btn-primary"><i class='fa fa-search '></i> Search</button>
                <a href='{{ route("$modelName.index") }}' class="btn btn-primary"> <i class="fa fa-refresh "></i>
                    {{ trans('Clear Search') }}</a>
            </div>
            {{ Form::close() }}
        </div>
    </div>
    <div class="box-body">
        <div class="box-header with-border d-flex justify-content-between align-items-center">

            {{ Form::open(['method' => 'get','role' => 'form','route' => "$modelName.index",'class' => 'pagging_form mws-form']) }}
            <select name="paging" class="pagging">
                <option value="">Per Page</option>
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="15">15</option>
                <option value="20">20</option>
                <option value="25">25</option>
                <option value="30">30</option>

            </select>
            {{ Form::close() }}

            <!-- This button use for open modal for add money into user's wallet -->
           
            <div class="d-flex gap-2">
                <button id="addCraditbtn" class="btn btn-success"
                    title="Click To Credit Amount"><span class="fa fa-plus"> </span></button>

                <button id="dabitBtb" class="btn btn-success"
                    title="Click To Debit Amount"><span class="fa fa-minus"> </span></button>
            </div>

        </div>
    </div>
    <br>
   
    <div class="table-responsive table-res-common">
        <h1 class="box-title text-center" style="color:red;">Total Holding Amount: ${{$total_holding + $totals->total_amount}} | Total Holding Coins: {{ $results->sum('coins_balance') + $totals->total_coins }}</h1>
    <!-- <h1 class="box-title text-center" style="color:red;">Total Holding: {{$total_holding}}</h1>  -->
        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th width="10%"> <input type="checkbox" id="checkAll" class='check_box_all'>All</th>
                    <th width="10%">{{ trans('Sr.') }}</th>
                    <th width="10%">
                        {{ link_to_route(
                            "$modelName.index",
                            trans('Fullname'),
                            [
                                'sortBy' => 'fullname',
                                'order' => $sortBy == 'fullname' && $order == 'desc' ? 'asc' : 'desc',
                                $query_string,
                            ],
                            [
                                'class' =>
                                    $sortBy == 'fullname' && $order == 'desc'
                                        ? 'sorting desc'
                                        : ($sortBy == 'fullname' && $order == 'asc'
                                            ? 'sorting asc'
                                            : 'sorting'),
                            ],
                        ) }}
                    </th>
                    <th width="10%">
                        {{ link_to_route(
                            "$modelName.index",
                            trans('Username'),
                            [
                                'sortBy' => 'username',
                                'order' => $sortBy == 'username' && $order == 'desc' ? 'asc' : 'desc',
                                $query_string,
                            ],
                            [
                                'class' =>
                                    $sortBy == 'username' && $order == 'desc'
                                        ? 'sorting desc'
                                        : ($sortBy == 'username' && $order == 'asc'
                                            ? 'sorting asc'
                                            : 'sorting'),
                            ],
                        ) }}
                    </th>
                    <th width="10%">
                        {{ link_to_route(
                                "$modelName.index",
                                trans('Email'),
                                [
                                    'sortBy' => 'email',
                                    'order' => $sortBy == 'email' && $order == 'desc' ? 'asc' : 'desc',
                                    $query_string,
                                ],
                                [
                                    'class' =>
                                        $sortBy == 'email' && $order == 'desc'
                                            ? 'sorting desc'
                                            : ($sortBy == 'email' && $order == 'asc'
                                                ? 'sorting asc'
                                                : 'sorting'),
                                ],
                            ) }}
                    </th>

                    <th width="10%">
                        {{ link_to_route(
                                "$modelName.index",
                                trans('Status'),
                                [
                                    'sortBy' => 'is_active',
                                    'order' => $sortBy == 'is_active' && $order == 'desc' ? 'asc' : 'desc',
                                    $query_string,
                                ],
                                [
                                    'class' =>
                                        $sortBy == 'is_active' && $order == 'desc'
                                            ? 'sorting desc'
                                            : ($sortBy == 'is_active' && $order == 'asc'
                                                ? 'sorting asc'
                                                : 'sorting'),
                                ],
                            ) }}
                    </th>

                    <th width="10%">
                        {{ link_to_route(
                            "$modelName.index",
                            trans('Current Wallet Balance'),
                            [
                                'sortBy' => 'amount',
                                'order' => $sortBy == 'amount' && $order == 'desc' ? 'asc' : 'desc',
                                $query_string,
                            ],
                            [
                                'class' =>
                                    $sortBy == 'amount' && $order == 'desc'
                                        ? 'sorting desc'
                                        : ($sortBy == 'amount' && $order == 'asc'
                                            ? 'sorting asc'
                                            : 'sorting'),
                            ],
                        ) }}
                    </th>
                    <th width="10%">
                        {{ link_to_route(
                            "$modelName.index",
                            trans('Current Coins Balance'),
                            [
                                'sortBy' => 'coins_balance',
                                'order' => $sortBy == 'coins_balance' && $order == 'desc' ? 'asc' : 'desc',
                                $query_string,
                            ],
                            [
                                'class' =>
                                    $sortBy == 'coins_balance' && $order == 'desc'
                                        ? 'sorting desc'
                                        : ($sortBy == 'coins_balance' && $order == 'asc'
                                            ? 'sorting asc'
                                            : 'sorting'),
                            ],
                        ) }}
                    </th>
                    {{-- <th>
                                {{
                                    link_to_route(
                                        "$modelName.index",
                                        trans("Registered On"),
                                        array(
                                        'sortBy' => 'created_at',
                                        'order' => ($sortBy == 'created_at' && $order == 'desc') ? 'asc' : 'desc',
                                        $query_string
                                        ),
                                        array('class' => (($sortBy == 'created_at' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'created_at' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
                                    )
                                }}
                    </th> --}}
                    <th width="10%"x>{{ trans('Credit Amount') }}</th>
                </tr>
            </thead>
            <tbody id="powerwidgets">
                <?php $number = 1; ?>
                @if (!$results->isEmpty())


                <?php
                $page = $results->currentPage();
                $pagelimit = Config::get('Reading.records_per_page');
                $number = $page * $pagelimit - $pagelimit;
                $number++;
                ?>
                @foreach ($results as $result)
                <tr class="items-inner">
                    <td><input type="checkbox" name="user_ids[]" value="{{$result->id}}"></td>
                    <td data-th='Name'>{{ $number++ }}</td>
                    <td data-th='Name'>{{ $result->fullname }}</td>
                    <td data-th='Name'>{{ $result->username }}</td>
                    <td>{{ $result->email }}</td>
                    <td>
                        @if($result->is_active == 1)
                        <span class="label label-success">{{ trans("Activated") }}</span>
                        @elseif($result->is_deleted == 1)
                        <span class="label label-danger">{{ trans('Deleted') }}</span>
                        @elseif($result->is_active == 0)
                        <span class="label label-warning">{{ trans("Deactivated") }}</span>
                        @endif
                    </td>
                    {{-- @if (@getimagesize($result->image))
                                            <img src="{{$result->image }}" width="50" height="50">

                    </td>
                    @else

                    <img title="No image" height="50" width="50" src="{{WEBSITE_IMG_URL}}no_img.png" />
                    @endif --}}
                    <td data-th='Name'>
                        @if (!empty($result->amount))
                        {{ $result->amount }}
                        @else
                        0
                        @endif
                    </td>
                    <td>{{ $result->coins_balance ?? 0 }}</td>
                    <td>
                        <button id="addCradit" onclick="addCradit('{{ $result->id }}')" class="btn btn-success ceditBtn"
                            title="Click To Cradit Amount"><span class="fa fa-plus"> </span></button>

                        <button id="dabit" onclick="dabit('{{ $result->id }}')" class="btn btn-success debitbtn"
                            title="Click To Debit Amount"><span class="fa fa-minus"> </span></button>

                    </td>
                    {{-- <td data-th='Name'>
                                        {{ date(Config::get('Reading.date_format'), strtotime($result->created_at)) }}
                    </td> --}}
                    <td data-th='Name'>{{ $result->status }}</td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="8" class="alignCenterClass"> {{ trans('Record not found.') }}</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="box-footer clearfix">
        <div class="col-md-3 col-sm-4 "></div>
        <div class="col-md-9 col-sm-8 text-right ">@include('pagination.default', ['paginator' => $results,])</div>
    </div>
    </div>
</section>

<style>
    .paddingtop {
        padding-top: 22px;
    }
</style>


<script>
    function addCradit(user_id) {


        $('#editGameform')[0].reset();
        $("#commonModal").modal().reset;
        $('#user_id').val(user_id);
        $("#commonModal").modal('show');

    }

    function dabit(user_id) {


        $('#editUserAmountform')[0].reset();
        $("#commonModal1").modal().reset;
        $('#user_id_dabit').val(user_id);
        $("#commonModal1").modal('show');

    }

    $("#checkAll").click(function() {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });
    var $submit = $("#addCraditbtn").hide();
    var $debitBtn = $("#dabitBtb").hide();
    $(document).ready(function() {
        $('input[name="user_ids[]"]').click(function() {
            let isAnyChecked = $('input[name="user_ids[]"]:checked').length > 0;
            $submit.toggle(isAnyChecked);
            $debitBtn.toggle(isAnyChecked);
            $(".ceditBtn, .debitbtn").prop('disabled', isAnyChecked);
        });

    });
    // Select all checkboxes when master checkbox is clicked
    $('.check_box_all, #checkAll').click(function() {
        let isChecked = this.checked;
        $('input[name="user_ids[]"]').prop('checked', isChecked);
        $submit.toggle(isChecked);
        $debitBtn.toggle(isChecked);
        $(".ceditBtn, .debitbtn").prop('disabled', isChecked);
    });

    $(document).on('click', '#addCraditbtn', function() {
        var selectedIds = $("input[name='user_ids[]']:checked").map(function() {
            return $(this).val();
        }).get();

        $('#user_id').val(selectedIds.join(','));
        $('#commonModal').modal('show');
    });


    // Handle debit button click
    $(document).on('click', '#dabitBtb', function() {
        var selectedIds = $("input[name='user_ids[]']:checked").map(function() {
            return $(this).val();
        }).get();

        $('#user_id_dabit').val(selectedIds.join(','));
        $('#commonModal1').modal('show');
    });
</script>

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
                        {{ Form::open(['role' => 'form','url' => route("$modelName.updateCradit"),'class' => 'mws-form','id'=>'editGameform','files' => true,"autocomplete"=>"off"]) }}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group <?php echo ($errors->first('cradit_bonus') ? 'has-error' : ''); ?>">
                                    <div class="mws-form-row ">
                                        {{ Form::hidden('user_id','',  ['class' => 'form-control','id'=>'user_id']) }}
                                        {!! Html::decode( Form::label('cradit_bonus', trans("Credit Bonus").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
                                        <div class="mws-form-item">
                                            {{ Form::text("cradit_bonus",'', ['class' => 'form-control', 'autocomplete'=>"off", 'id'=>'cradit_bonus', 'placeholder'=>'0', 'oninput'=>"this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g, '$1');", 'maxlength'=>"10"]) }}

                                            <div class="error-message help-inline">
                                                <?php echo $errors->first('cradit_bonus'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group <?php echo ($errors->first('cradit_bonus_coins') ? 'has-error' : ''); ?>">
                                    <div class="mws-form-row ">
                                        {!! Html::decode( Form::label('cradit_bonus_coins', trans("Credit Bonus Coins").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
                                        <div class="mws-form-item">
                                            {{ Form::text("cradit_bonus_coins",'', ['class' => 'form-control', 'autocomplete'=>"off", 'id'=>'cradit_bonus_coins', 'placeholder'=>'0', 'oninput'=>"this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g, '$1');", 'maxlength'=>"10"]) }}

                                            <div class="error-message help-inline">
                                                <?php echo $errors->first('cradit_bonus_coins'); ?>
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
                    <h4 class="modal-title"><b>Debit Amount</h4>
                </div>
                <div class="modal-body">
                    <div class="box-body">
                        {{ Form::open(['role' => 'form','url' => route("$modelName.updateDabit"),'class' => 'mws-form','id'=>'editUserAmountform','files' => true,"autocomplete"=>"off"]) }}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group <?php echo ($errors->first('dabit_bonus') ? 'has-error' : ''); ?>">
                                    <div class="mws-form-row ">
                                        {{ Form::hidden('user_id','',  ['class' => 'form-control','id'=>'user_id_dabit']) }}
                                        {!! Html::decode( Form::label('dabit_bonus', trans("Debit").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
                                        <div class="mws-form-item">
                                            {{ Form::text("dabit_bonus",'', ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'cradit_bonus','placeholder'=>'0','oninput'=>"this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g, '$1');",'maxlength'=>"10"] ) }}
                                            <div class="error-message help-inline">
                                                <?php echo $errors->first('dabit_bonus'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group <?php echo ($errors->first('dabit_bonus_coins') ? 'has-error' : ''); ?>">
                                    <div class="mws-form-row ">
                                        {!! Html::decode( Form::label('dabit_bonus_coins', trans("Debit Coins").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
                                        <div class="mws-form-item">
                                            {{ Form::text("dabit_bonus_coins",'', ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'dabit_bonus_coins','placeholder'=>'0','oninput'=>"this.value=this.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g, '$1');",'maxlength'=>"10"] ) }}
                                            <div class="error-message help-inline">
                                                <?php echo $errors->first('dabit_bonus_coins'); ?>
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

@stop