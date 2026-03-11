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
{{-- <br>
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
</div> --}}
{{-- <div class="row">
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
</div> --}}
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
                {{-- <h1 class="box-title text-center" style="color:red;">Total Admin Holding: ${{$results->sum('amount')}} | Total Admin Coins Holding: {{ $results->sum('admin_holding_coins') }}</h1> --}}
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th width="10%">{{ trans('Sr.') }}</th>
                            <th width="10%"> Streek Name </th>
                            <th width="10%">Total Participents</th>
                            <th width="10%">Total Joining Amount + From Admin </th>
                            <th width="10%">Total Joining Coins </th>
                            <th width="10%">No. Of Paid Position </th>
                            <th width="10%">Payout Amount </th>
                            <th width="10%">Fee Remain</th>
                            <th  width="10%">Status</th>
                            <!-- <th width="10%">{{ trans("Action") }}</th> -->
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
                            <?php $adminAmount =  $result->getStreek->total_reciece_from_admin_chip ?? 0 ?>
                            <td>{{ $number++ }}</td>
                            <td>{{ $result->getStreek->name ?? 'N/A'}}</td>
                            <td>{{ $result->total_participants ?? 'N/A' }}</td>
                            <td>$ {{ $result->total_amount + $adminAmount ?? 'N/A' }}</td>
                            <td data-th='Name'><i class="fa fa-coins"></i> {{ $result->total_join_coins ?? 'N/A' }}</td>
                            <td data-th='Name'>{{ $result->getStreek->paid_position ?? 'N/A'}}</td>
                            <td>$ {{ $result->getStreek ? $result->getStreek->payouts->sum('amount') : 'N/A' }}</td>

                            <td>$ {{ $result->getStreek ? $result->getStreek->remain_fees : 0.00 }}</td>
                            <td data-th=''>
                                <p style="font-weight: bolder;color:black;">
                                    {{ $result->getStreek ? streek_status[$result->getStreek->status] : 'N/A' }}
                                </p>
                            </td>
                            <?php
                            if (isset($result->users->username) && $result->users->username != "") {
                                $type = "/delete";
                            } else {
                                $type = "";
                            }
                            ?>
                            <!-- <td>
                                <a title="View" href="{{URL::to('admin/admin-housing-amount-history-detail/'.$result->id . $type)}}" class="btn btn-primary"><span class="fas fa-eye"></span></a>
                            </td> -->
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