@extends('admin.layouts.default')
@section('content')
    <script>
        $(function() {
            $('#start_from').datetimepicker({
                format: 'YYYY-MM-DD',
            });
            $('#start_to').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: false
            });
            $("#start_from").on("dp.change", function(e) {
                $('#start_to').data("DateTimePicker").minDate(e.date);
            });
            $("#start_to").on("dp.change", function(e) {
                $('#start_from').data("DateTimePicker").maxDate(e.date);
            });
        });

        $(function() {
            $('#publish_date_from').datetimepicker({
                format: 'YYYY-MM-DD',
            });
            $('#publish_date_to').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: false
            });
            $("#publish_date_from").on("dp.change", function(e) {
                $('#publish_date_to').data("DateTimePicker").minDate(e.date);
            });
            $("#publish_date_to").on("dp.change", function(e) {
                $('#publish_date_from').data("DateTimePicker").maxDate(e.date);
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
            <div class="box-body form-dash-box ">
                {{ Form::open(['method' => 'get', 'role' => 'form', 'route' => "$modelName.index", 'class' => 'row mws-form']) }}
                {{ Form::hidden('display') }}
                <div class="col-md-2 col-sm-2">
                    <div class="form-group ">
                        {!! Html::decode(Form::label('Select Status', trans('Select Status') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                        {{ Form::select('status', ['' => trans('All'), 1 => trans('Waiting'), 2 => trans('Publish'), 3 => trans('Active'), 4 => trans('Ended'), 5 => trans('Cancelled'), 6 => trans('Payment Done')], isset($searchVariable['status']) ? $searchVariable['status'] : '', ['class' => 'form-control']) }}
                    </div>
                </div>
                {{-- <div class="col-md-2 col-sm-2">
				<div class="form-group ">
					{!! Html::decode(Form::label('admin_cut', trans('Admin Cut Range') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::text('admin_cut', isset($searchVariable['admin_cut']) ? $searchVariable['admin_cut'] : '', ['class' => 'form-control','id' => 'admin_cut','placeholder' => trans('Admin Cut Range')]) }}
				</div>
			</div> --}}
                <div class="col-md-2 col-sm-2">
                    <div class="form-group ">
                        {!! Html::decode(Form::label('name', trans('Name') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                        {{ Form::text('name', isset($searchVariable['name']) ? $searchVariable['name'] : '', ['class' => 'form-control', 'id' => 'name', 'placeholder' => trans('Name')]) }}
                    </div>
                </div>
                <div class="col-md-2 col-sm-2">
                    <div class="form-group ">
                        {!! Html::decode(Form::label('entry_fee', trans('Entry Fee') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                        {{ Form::text('entry_fee', isset($searchVariable['entry_fee']) ? $searchVariable['entry_fee'] : '', ['class' => 'form-control', 'id' => 'entry_fee', 'placeholder' => trans('Entry Fee')]) }}
                    </div>
                </div>
                <div class="col-md-2 col-sm-2">
                    <div class="form-group ">
                        {!! Html::decode(Form::label('date_from', trans('Live Date From') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                        {{ Form::text('date_from', isset($searchVariable['date_from']) ? $searchVariable['date_from'] : '', ['class' => 'form-control', 'id' => 'start_from', 'placeholder' => trans('Date From')]) }}
                    </div>
                </div>
                <div class="col-md-2 col-sm-2">
                    <div class="form-group ">
                        {!! Html::decode(Form::label('date_to', trans('Live Date To') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                        {{ Form::text('date_to', isset($searchVariable['date_to']) ? $searchVariable['date_to'] : '', ['class' => 'form-control', 'id' => 'start_to', 'placeholder' => trans('Date To')]) }}
                    </div>
                </div>
                <div class="col-md-2 col-sm-2">
                    <div class="form-group ">
                        {!! Html::decode(Form::label('publish_date_from', trans('Publish Date From') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                        {{ Form::text('publish_date_from', isset($searchVariable['publish_date_from']) ? $searchVariable['publish_date_from'] : '', ['class' => 'form-control', 'id' => 'publish_date_from', 'placeholder' => trans('Publish Date From')]) }}
                    </div>
                </div>
                <div class="col-md-2 col-sm-2">
                    <div class="form-group ">
                        {!! Html::decode(Form::label('publish_date_to', trans('Publish Date To') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                        {{ Form::text('publish_date_to', isset($searchVariable['publish_date_to']) ? $searchVariable['publish_date_to'] : '', ['class' => 'form-control', 'id' => 'publish_date_to', 'placeholder' => trans('Publish Date To')]) }}
                    </div>
                </div>
                <div class="col-md-3 col-sm-3 paddingtop btn-dash-group">
                    <button class="btn btn-primary"><i class='fa fa-search '></i> Search</button>
                    <a href='{{ route("$modelName.index") }}' class="btn btn-primary"> <i class="fa fa-refresh "></i>
                        {{ trans('Clear Search') }}</a>
                </div>
                {{ Form::close() }}
            </div>
        </div>
        <br>
        <div class="box">
            <div class="box-body">
                <div class="box-header with-border pd-custom">
                    <h1 class="box-title">Streek's List</h1>
                    <div class="listing-btns">
                        <a href='{{ route("$modelName.add") }}' class="btn btn-success btn-small pull-right">
                            {{ trans('Add New ') }}{{ $sectionNameSingular }} </a>
                    </div>
                </div> 
                <div class="box-body">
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
                </div>
                <div class="table-responsive table-res-common">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>{{ trans('Sr.') }}</th>
                                <th>
                                    {{ link_to_route(
                                        "$modelName.index",
                                        trans('Streek Id'),
                                        [
                                            'sortBy' => 'id',
                                            'order' => $sortBy == 'id' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'id' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'id' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>
                                    {{ link_to_route(
                                        "$modelName.index",
                                        trans('Name'),
                                        [
                                            'sortBy' => 'name',
                                            'order' => $sortBy == 'name' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'name' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'name' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>
                                    {{ link_to_route(
                                        "$modelName.index",
                                        trans('Entry Fee'),
                                        [
                                            'sortBy' => 'entry_fee',
                                            'order' => $sortBy == 'entry_fee' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'entry_fee' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'entry_fee' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>
                                {{ link_to_route(
                                        "$modelName.index",
                                        trans('Entery Coins'),
                                        [
                                            'sortBy' => 'entry_coins',
                                            'order' => $sortBy == 'entry_coins' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'entry_coins' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'entry_coins' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>
                                    {{ link_to_route(
                                        "$modelName.index",
                                        trans('Minimum Users'),
                                        [
                                            'sortBy' => 'entry_fee',
                                            'order' => $sortBy == 'entry_fee' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'entry_fee' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'entry_fee' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>
                                    {{ link_to_route(
                                        "$modelName.index",
                                        trans('Maximum Users'),
                                        [
                                            'sortBy' => 'entry_fee',
                                            'order' => $sortBy == 'entry_fee' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'entry_fee' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'entry_fee' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>
                                    {{ link_to_route(
                                        "$modelName.index",
                                        trans('Publish Date'),
                                        [
                                            'sortBy' => 'publish_date_time',
                                            'order' => $sortBy == 'publish_date_time' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'publish_date_time' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'publish_date_time' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>
                                    {{ link_to_route(
                                        "$modelName.index",
                                        trans('Live Date'),
                                        [
                                            'sortBy' => 'live_date_time',
                                            'order' => $sortBy == 'live_date_time' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'live_date_time' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'live_date_time' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>
                                    {{ link_to_route(
                                        "$modelName.index",
                                        trans('End Date'),
                                        [
                                            'sortBy' => 'live_date_time',
                                            'order' => $sortBy == 'live_date_time' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'live_date_time' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'live_date_time' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>
                                    {{ link_to_route(
                                        "$modelName.index",
                                        trans('Toatal Max Game'),
                                        [
                                            'sortBy' => 'maximum_users',
                                            'order' => $sortBy == 'maximum_users' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'maximum_users' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'maximum_users' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>{{ trans('Total Game') }}</th>
                                <th>{{ trans('Total Active Game') }}</th>
                                <th class="action-th">
                                    {{ link_to_route(
                                        "$modelName.index",
                                        trans('Status'),
                                        [
                                            'sortBy' => 'status',
                                            'order' => $sortBy == 'status' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'status' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'status' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                                </th>
                                <th>{{ trans('Change Status') }}</th>
                                <th>{{ trans('Action') }}</th>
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
                                <?php //echo "<pre>"; print_r($results);die();
                                ?>
                                @foreach ($results as $result)
                                    <tr class="items-inner">
                                        <td data-th='Name'>{{ $number++ }}</td>
                                        <td data-th='Name'>{{ $result->id }}</td>
                                        <td data-th='Name'>{{ $result->name }}</td>
                                        <td data-th='Name'>{{ $result->entry_fee }}</td>
                                        <th>{{ $result->entry_coins ?? 0}}</th>
                                        <td data-th='Name'>{{ $result->minimum_users }}</td>
                                        <td data-th='Name'>{{ $result->maximum_users }}</td>
                                        <td data-th='Name'>
                                            {{ date(Config::get('Reading.date_format'), strtotime($result->publish_date_time)) }}
                                        </td>
                                        <td data-th='Name'>
                                            {{ date(Config::get('Reading.date_format'), strtotime($result->live_date_time)) }}
                                        </td>
                                        @if (!empty($result->end_date_time))
                                            <td data-th='Name'>
                                                {{ date(Config::get('Reading.date_format'), strtotime($result->end_date_time)) }}
                                            </td>
                                        @else
                                            <td data-th='Name'>
                                                {{ 'N/A' }}
                                            </td>
                                        @endif
                                        <td>{{ $result->number_of_contest }}</td>
                                        <td>{{ getAddedGameCount($result->id) }}</td>
                                        <td>{{ getAddedGameCount($result->id, 'active_games') }}</td> 
                                        <td data-th=''>
                                            <p style="font-weight: bolder;color:black;"> 
                                                {{ streek_status[$result->status] }}</p>
                                        </td>
                                        <td data-th='' class="action-td">
                                            @if ($result->status == 1)
                                                <a title="Click To Publish"
                                                    href='{{ route("Streeks.status", [$result->id, 2]) }}'
                                                    data-confirm='Are you sure?'
                                                    class="btn btn-warning btn-small status_publish">
                                                    <span class="fa fa-plus"></span>
                                                </a>
                                                <a disabled data-confirm='Are you sure?'
                                                    class="btn btn-success btn-small"><span class="fa fa-check"></span>
                                                </a>
                                                <a disabled data-confirm='Are you sure?'
                                                    class="btn btn-danger btn-small"><span class="fa fa-times"></span>
                                                </a>
                                            @elseif ($result->status == 2)
                                                <a disabled data-confirm='Are you sure?'
                                                    class="btn btn-warning btn-small"><span class="fa fa-plus"></span>
                                                </a>
                                                <a title="Click To Live"
                                                    href='{{ route('Streeks.status', [$result->id, 3]) }}'
                                                    data-confirm='Are you sure?'
                                                    class="btn btn-success btn-small status_active"><span
                                                        class="fa fa-check"></span>
                                                </a>
                                                <a title="Click To Cancel"
                                                    href='{{ route('Streeks.status', [$result->id, 5]) }}'
                                                    data-confirm='Are you sure?'
                                                    class="btn btn-danger btn-small status_cancel"><span
                                                        class="fa fa-times"></span>
                                                </a>
                                            @elseif ($result->status == 3)
                                                <a disabled data-confirm='Are you sure?'
                                                    class="btn btn-warning btn-small"><span class="fa fa-plus"></span>
                                                </a>
                                                <a disabled data-confirm='Are you sure?'
                                                    class="btn btn-success btn-small"><span class="fa fa-check"></span>
                                                </a>
                                                <a title="Click To Cancel"
                                                    href='{{ route('Streeks.status', [$result->id, 5]) }}'
                                                    data-confirm='Are you sure?'
                                                    class="btn btn-danger btn-small status_cancel"><span
                                                        class="fa fa-times"></span>
                                                </a>
                                            @elseif ($result->status == 4)
                                                <a disabled data-confirm='Are you sure?'
                                                    class="btn btn-warning btn-small"><span class="fa fa-plus"></span>
                                                </a>
                                                <a disabled data-confirm='Are you sure?'
                                                    class="btn btn-success btn-small"><span class="fa fa-check"></span>
                                                </a>
                                                <a disabled data-confirm='Are you sure?'
                                                    class="btn btn-danger btn-small"><span class="fa fa-times"></span>
                                                </a>
                                            @else
                                                <a disabled data-confirm='Are you sure?'
                                                    class="btn btn-warning btn-small"><span class="fa fa-plus"></span>
                                                </a>
                                                <a disabled data-confirm='Are you sure?'
                                                    class="btn btn-success btn-small"><span class="fa fa-check"></span>
                                                </a>
                                                <a disabled data-confirm='Are you sure?'
                                                    class="btn btn-danger btn-small"><span class="fa fa-times"></span>
                                                </a>
                                            @endif
										@if ($result->status == 3)
                                            <a title="Click To End Streek"
                                                href='{{ route('Streeks.status', [$result->id, 4]) }}'
                                                data-confirm='Are you sure?'
                                                class="btn btn-info btn-small status_end"><i class="fa-solid  fa fa-trophy"></i>
                                            </a>

											@endif
                                        </td>
                                        <td data-th='' class="action-td">
                                            @if ($result->status < 4)
                                                <a href='{{ route("$modelName.edit", "$result->id") }}'
                                                    class="btn btn-primary" title="Edit"> <span class="fas fa-edit">
                                                    </span></a>
                                            @endif
                                            <a href='{{ route("$modelName.view", "$result->id") }}'
                                                class="btn btn-info" title="View"> <span class="fa fa-eye"></span></a>

                                                <a href='{{ route("$modelName.ActiveGame", "$result->id") }}' class="btn btn-success" title="Release Answer"><span class="fa fa-gamepad"></span></a>

                                            @if ($result->status < 2)
                                                <a href='{{ route("$modelName.delete", "$result->id") }}'
                                                    data-delete="delete" class="delete_any_item btn btn-danger"
                                                    title="Delete" data-confirm='Are you sure?'>
                                                    <span class="fas fa-trash-alt   "></span>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="12" class="alignCenterClass"> {{ trans('Record not found.') }}</td>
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
    <script src="https://cdn.socket.io/4.5.0/socket.io.min.js"
        integrity="sha384-7EyYLQZgWBi67fBtVxw60/OWl1kjsfrPFcaU0pp0nAh+i8FD068QogUvg85Ewy1k" crossorigin="anonymous">
    </script>
    {{-- <script src="https://code.jquery.com/jquery-1.11.1.js"></script> --}}
    <script>
        var socket = io.connect("https://streekey.devtechnosys.tech:17150")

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
                            socket.emit("upcomingRefresh", "23111");
                            socket.emit("myStreekRefresh", "23111");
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
            $(document).on('click', '.status_publish', function(e) {
                e.stopImmediatePropagation();
                url = $(this).attr('href');
                bootbox.confirm("Do you really want to publish the Streek?",
                    function(result) {
                        if (result) {
                            socket.emit("homeRefresh", "23111");
                            window.location.replace(url);

                        }
                    });
                e.preventDefault();
            });
            $(document).on('click', '.status_active', function(e) {
                e.stopImmediatePropagation();
                url = $(this).attr('href');
                bootbox.confirm(
                    "Do you want to change the Active Date and Time to now and make this Streek Active now?",
                    function(result) {
                        if (result) {
                            socket.emit("upcomingRefresh", "23111");
                            socket.emit("myStreekRefresh", "23111");
                            window.location.replace(url);
                        }
                    });
                e.preventDefault();
            });
            $(document).on('click', '.status_cancel', function(e) {
                e.stopImmediatePropagation();

                // socket.on("refreshPage1",function(sender_id) {
                //     alert("3333");
                // });

                // return false;
                url = $(this).attr('href');
                bootbox.confirm("Do you really want to Cancel the Streek?",
                    function(result) {
                        if (result) {
                            socket.emit("upcomingRefresh", "23111");
                            socket.emit("myStreekRefresh", "23111");
                            window.location.replace(url);
                        }
                    });
                e.preventDefault();
            });

            $(document).on('click', '.status_end', function(e) {
                e.stopImmediatePropagation();
                url = $(this).attr('href');
                bootbox.confirm("Do you really want to End the Streek?",
                    function(result) {
                        if (result) {
                            socket.emit("upcomingRefresh", "23111");
                            socket.emit("myStreekRefresh", "23111");
                            window.location.replace(url);
                        }
                    });
                e.preventDefault();
            });

        });
    </script>
@stop
