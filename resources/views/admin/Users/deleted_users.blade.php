@extends('admin.layouts.default')
@section('content')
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
        Deleted {{ $sectionName }}
    </h1>
    <br>
    <ol class="breadcrumb">

        <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        <li class="active">Deleted {{ $sectionName }}</li>
    </ol>

    <section class="content">
        <div class="box search-panel "> 

            <div class="box-body  form-dash-box ">
                {{ Form::open(['method' => 'get', 'role' => 'form', 'route' => "$modelName.deleted", 'class' => 'row mws-form']) }}
                {{ Form::hidden('display') }}
                <div class="col-md-2 col-sm-2">

                    <div class="form-group ">
                        {!! Html::decode(
                            Form::label(
                                'Select Status',
                                trans('Select Status') .
                                    '<span class="requireRed">
                                            </span>',
                                ['class' => 'mws-form-label'],
                            ),
                        ) !!}
                        {{ Form::select('is_active', ['' => trans('All'), 1 => trans('Active'), 0 => trans('Inactive')], isset($searchVariable['is_active']) ? $searchVariable['is_active'] : '', ['class' => 'form-control']) }}
                    </div>
                </div>
                <div class="col-md-2 col-sm-2">

                    <div class="form-group ">
                        {!! Html::decode(
                            Form::label('first_name', trans('First Name') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label']),
                        ) !!}
                        {{ Form::text('first_name', isset($searchVariable['first_name']) ? $searchVariable['first_name'] : '', ['class' => ' form-control', 'placeholder' => 'First Name']) }}
                    </div>
                </div>
                <div class="col-md-2 col-sm-2">

                    <div class="form-group ">
                        {!! Html::decode(
                            Form::label('email', trans('Email') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label']),
                        ) !!}
                        {{ Form::text('email', isset($searchVariable['email']) ? $searchVariable['email'] : '', ['class' => ' form-control', 'placeholder' => 'Email']) }}
                    </div>
                </div>
                <div class="col-md-2 col-sm-2">

                    <div class="form-group ">
                        {!! Html::decode(
                            Form::label(
                                'mobile_number',
                                trans('Mobile Number') .
                                    '<span class="requireRed">
                                            </span>',
                                ['class' => 'mws-form-label'],
                            ),
                        ) !!}
                        {{ Form::text('mobile_number', isset($searchVariable['mobile_number']) ? $searchVariable['mobile_number'] : '', ['class' => ' form-control', 'placeholder' => 'Mobile Number']) }}
                    </div>
                </div>

                <div class="col-md-3 col-sm-3 paddingtop btn-dash-group">
                    <button class="btn btn-primary"><i class='fa fa-search '></i> Search</button>
                    <a href='{{ route("$modelName.deleted") }}' class="btn btn-primary"> <i class="fa fa-refresh "></i>
                        {{ trans('Clear Search') }}</a>
                </div>
                {{ Form::close() }}
            </div>
        </div>
        <br>
        <div class="box">
            <div class="box-body">
                <div class="box-header with-border pd-custom">
                    <h1 class="box-title">Deleted {{ $sectionName }}'s List</h1><br>
                    {{-- <h1 class="box-title" style="color:red;">
                    Total User And Admin Holding: ${{ $total_holding + $totals->total_amount }}
                    |
                    Total User And Admin Coins Holding: {{ $results->sum('coins_balance') + $totals->total_coins }}
                </h1> --}}
                    <!-- <h1 class="box-title" style="color:red;">Total Holding: {{ $total_holding }}</h1>  -->
                    {{-- <div class="listing-btns">
                        <a href='{{ route("$modelName.add") }}' class="btn btn-success btn-small pull-right">
                            {{ trans('Add New ') }}{{ $sectionNameSingular }}
                        </a>
                    </div> --}}
                </div>

                <div class="box-body">
                    {{ Form::open(['method' => 'get', 'role' => 'form', 'route' => "$modelName.index", 'class' => 'pagging_form mws-form']) }}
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
                </div>
                <div class="table-responsive table-res-common">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th width="5%">{{ trans('Sr.') }}</th>

                                <th>
                                    {{ link_to_route(
                                        "$modelName.deleted",
                                        trans('User ID'),
                                        [
                                            'sortBy' => 'user_id',
                                            'order' => $sortBy == 'user_id' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [ 
                                            'class' =>
                                                $sortBy == 'user_id' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'user_id' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>
                                    {{ link_to_route(
                                        "$modelName.deleted",
                                        trans('Full Name'),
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
                                <th>
                                    {{ link_to_route(
                                        "$modelName.deleted",
                                        trans('User Name'),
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
                                <th>
                                    {{ link_to_route(
                                        "$modelName.deleted",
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
                                <th>
                                    {{ link_to_route(
                                        "$modelName.deleted",
                                        trans('Mobile Number'),
                                        [
                                            'sortBy' => 'mobile_number',
                                            'order' => $sortBy == 'mobile_number' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'mobile_number' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'mobile_number' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>
                                    {{ link_to_route(
                                        "$modelName.deleted",
                                        trans('Amount'),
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
                                <th>
                                    {{ link_to_route(
                                        "$modelName.deleted",
                                        trans('Coins Balance'),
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
                                <th>
                                    {{ link_to_route(
                                        "$modelName.deleted",
                                        trans('Last Login'),
                                        [
                                            'sortBy' => 'last_login',
                                            'order' => $sortBy == 'last_login' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'last_login' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'last_login' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>

                                <th>
                                    {{ link_to_route(
                                        "$modelName.deleted",
                                        trans('Last Active'),
                                        [
                                            'sortBy' => 'last_active',
                                            'order' => $sortBy == 'last_active' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'last_active' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'last_active' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>

                                <th>
                                    {{ link_to_route(
                                        "$modelName.deleted",
                                        trans('Registered On'),
                                        [
                                            'sortBy' => 'created_at',
                                            'order' => $sortBy == 'created_at' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'created_at' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'created_at' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>

                                <th class="action-th">
                                    {{ link_to_route(
                                        "$modelName.deleted",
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
                                <th width="15%">{{ trans('Action') }}</th>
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
                                        <td data-th='Name'>{{ $number++ }}</td>
                                        <td data-th="User Id">{{ $result->user_id ?? 'N/A' }}</td>
                                        <td data-th='Name'>{{ $result->fullname }}</td>
                                        <td>{{ $result->username }}</td>
                                        <td data-th='Email'>{{ $result->email }}</td>
                                        <td data-th='Mobile Number'>{{ $result->mobile_number }}</td>
                                        <td data-th='Mobile Number'>${{ $result->amount ?? 0 }}</td>
                                        <td>{{ $result->coins_balance ?? 0 }}</td>
                                        <td data-th='lastlogin'>{{ $result->last_login }}</td>
                                        <td>{{ $result->last_active ? date(Config::get('Reading.date_format'), strtotime($result->last_active)) : 'N/A' }}
                                        </td>
                                        <td>{{ date(Config::get('Reading.date_format'), strtotime($result->created_at)) }}
                                        </td>
                                        <td data-th=''>
                                            <span class="label label-danger">{{ trans('Deleted') }}</span>
                                        </td>
                                        <td data-th='' class="action-td">
                                            <a href='{{ route("$modelName.deletedView", "$result->id") }}' class="btn btn-info"
                                                title="View">
                                                <span class="fa fa-eye"></span></a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="13" class="alignCenterClass"> {{ trans('Record not found.') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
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
    </style>
    <script>
        // $('.confirm').on('click', function (e) {
        //         if (confirm($(this).data('confirm'))) {
        //             return true;
        //         }
        //         else {
        //             return false;
        //         }
        //     });

        $(function() {
            $(document).on('click', '.delete_any_item', function(e) {
                e.stopImmediatePropagation();
                url = $(this).attr('href');
                bootbox.confirm("Are you sure want to delete this ?",
                    function(result) {
                        if (result) {
                            window.location.replace(url);
                        }
                    });
                e.preventDefault();
            });

            /**
             * Function to change status
             *
             * @param null
             *
             * @return void
             */
            $(document).on('click', '.status_any_item', function(e) {
                e.stopImmediatePropagation();
                url = $(this).attr('href');
                bootbox.confirm("Are you sure want to change status ?",
                    function(result) {
                        if (result) {
                            window.location.replace(url);
                        }
                    });
                e.preventDefault();
            });

            $(document).on('change', '.pagging', function(e) {
                $(".pagging_form").submit();
            });
        });
    </script>


@stop
