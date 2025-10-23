@extends('admin.layouts.default')
@section('content')
<h1>
    {{ $sectionName }}
</h1>
<br>
<ol class="breadcrumb">
    <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
    <li class="active"> {{ $sectionName }}</li>
</ol>
<br>
<div class="row">
    <div class="col-sm-12">
        <div class="market-updates">
            <a href="javascript:void(0)">
                <div class="col-md-4 market-update-gd">
                    <div class="market-update-block clr-block-1">
                        <div class="col-md-4 market-update-right">
                        <i class="fas fa-dollar-sign" style="font-size: 3em;color: #fff;text-align: left;"></i>
                        </div>
                        <div class="col-md-8 market-update-left">
                            <h4>Total Holidngs Amount From Streeks</h4>
                            <h3>${{$results->whereNotNull('streek_id')->sum('amount')}}</h3>
                        </div>
                        <div class="clearfix"> </div>
                    </div>
                </div>
            </a>
        
            <a href="javascript:void(0)">
                <div class="col-md-4 market-update-gd">
                    <div class="market-update-block clr-block-2">
                        <div class="col-md-4 market-update-right">
                        <i class="fas fa-dollar-sign" style="font-size: 3em;color: #fff;text-align: left;"></i>
                        </div>
                        <div class="col-md-8 market-update-left">
                            <h4>Total Holidngs Amount From Others</h4>
                            <h3>${{$results->whereNull('streek_id')->sum('amount')}}</h3>
                        </div>
                        <div class="clearfix"> </div>
                    </div>
                </div>
            </a>

            <a href="javascript:void(0)">
                <div class="col-md-4 market-update-gd">
                    <div class="market-update-block clr-block-3">
                        <div class="col-md-4 market-update-right">
                            <i class="fa fa-coins" style="font-size: 3em;color: #fff;text-align: left;"></i>
                        </div>
                        <div class="col-md-8 market-update-left">
                            <h4>Total Holidngs Coins From Streeks</h4>
                            <h3>{{$results->whereNotNull('streek_id')->sum('admin_holding_coins')}}</h3>
                        </div>
                        <div class="clearfix"> </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-sm-12">
        <div class="market-updates">
            <a href="javascript:void(0)">
                <div class="col-md-4 market-update-gd">
                    <div class="market-update-block clr-block-4">
                        <div class="col-md-4 market-update-right">
                            <i class="fa fa-coins" style="font-size: 3em;color: #fff;text-align: left;"></i>
                        </div>
                        <div class="col-md-8 market-update-left">
                            <h4>Total Holidngs Amount From Others</h4>
                            <h3>{{$results->whereNull('streek_id')->sum('admin_holding_coins')}}</h3>
                        </div>
                        <div class="clearfix"> </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
<br>
<section class="content">
    <div class="box search-panel ">
        <div class="box-body form-dash-box ">
            {{ Form::open(['method' => 'get', 'role' => 'form', 'route' => "$modelName.index", 'class' => 'row mws-form']) }}
            {{ Form::hidden('display') }}
            <div class="col-md-2 col-sm-2">
                <div class="form-group ">
                    {!! Html::decode(Form::label('name', trans('Streek Name') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                    {{ Form::text('name', isset($searchVariable['name']) ? $searchVariable['name'] : '', ['class' => 'form-control', 'id' => 'name', 'placeholder' => trans('Streek Name')]) }}
                </div>
            </div>
            <div class="col-md-2 col-sm-2">
                <div class="form-group ">
                    {!! Html::decode(Form::label('username', trans('User Name') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                    {{ Form::text('username', isset($searchVariable['username']) ? $searchVariable['username'] : '', ['class' => 'form-control', 'id' => 'username', 'placeholder' => trans('User Name')]) }}
                </div>
            </div>
            <div class="col-md-2 col-sm-2">
                <div class="form-group ">
                    {!! Html::decode(Form::label('email', trans('Email') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                    {{ Form::text('email', isset($searchVariable['email']) ? $searchVariable['email'] : '', ['class' => 'form-control', 'id' => 'email', 'placeholder' => trans('Email')]) }}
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
                <h1 class="box-title">{{ $sectionName }}'s List</h1>
                <div class="listing-btns">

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
                <h1 class="box-title text-center" style="color:red;">Total Admin Holding: ${{$results->sum('amount')}} | Total Admin Coins Holding: {{ $results->sum('admin_holding_coins') }}</h1>
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>{{ trans('Sr.') }}</th>
                            <th>
                                {{ link_to_route(
                                        "$modelName.index",
                                        trans('Streek Name'),
                                        [
                                            'sortBy' => 'streek_id',
                                            'order' => $sortBy == 'streek_id' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'streek_id' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'streek_id' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                            </th>
                            <th>
                                {{ link_to_route(
                                        "$modelName.index",
                                        trans('Username'),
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
                            <th>
                                {{ link_to_route(
                                        "$modelName.index",
                                        trans('Reason'),
                                        [
                                            'sortBy' => 'reason',
                                            'order' => $sortBy == 'reason' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'reason' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'reason' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                            </th>
                            <th>
                                {{ link_to_route(
                                        "$modelName.index",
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
                                        "$modelName.index",
                                        trans('Coins'),
                                        [
                                            'sortBy' => 'admin_holding_coins',
                                            'order' => $sortBy == 'admin_holding_coins' && $order == 'desc' ? 'asc' : 'desc',
                                            $query_string,
                                        ],
                                        [
                                            'class' =>
                                                $sortBy == 'admin_holding_coins' && $order == 'desc'
                                                    ? 'sorting desc'
                                                    : ($sortBy == 'admin_holding_coins' && $order == 'asc'
                                                        ? 'sorting asc'
                                                        : 'sorting'),
                                        ],
                                    ) }}
                            </th>
                            <th>{{ trans("Action") }}</th>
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
                            <td data-th='Name'>{{ $result->streek->name ?? 'N/A'}}</td>
                            <td>{{ $result->users->username ?? 'N/A' }}</td>
                            <td>{{ $result->users->email ?? 'N/A' }}</td>
                            <td data-th='Name'>{{ $result->reason ?? 'N/A' }}</td>
                            <td data-th='Name'>{{ $result->amount ?? 'N/A' }}</td>
                            <td>{{ $result->admin_holding_coins ?? 0 }}</td>
                            <?php
                            if (isset($result->users->username) && $result->users->username != "") {
                                $type = "/delete";
                            } else {
                                $type = "";
                            }
                            ?>
                            <td>
                                <a title="View" href="{{URL::to('admin/admin-housing-amount-history-detail/'.$result->id . $type)}}" class="btn btn-primary"><span class="fas fa-eye"></span></a>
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


@stop