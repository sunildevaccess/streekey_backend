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
        {{ trans('Affiliate Transaction History') }}
    </h1>
    <br>
    <ol class="breadcrumb">

        <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        <li><a href="{{ route($modelName.'.index')}}">{{ $sectionName }}</a></li>
        <li class="active"> {{ trans('Affiliate Transaction History') }}</li>
    </ol>

    <section class="content">
        <div class="box search-panel ">

            {{-- <div class="box-body ">
                {{ Form::open(['method' => 'get', 'role' => 'form', 'route' => array("$modelName.AffiliateTransactionHistory",$affiliateId), 'class' => 'row mws-form']) }}
                {{ Form::hidden('display') }}

                <!-- <div class="col-md-2 col-sm-2">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         </div> -->
                <div class="col-md-2 col-sm-2">
                    <div class="form-group ">
                        {!! Html::decode(Form::label('admin_cut', trans('Admin Cut Range') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                        {{ Form::text('admin_cut', isset($searchVariable['admin_cut']) ? $searchVariable['admin_cut'] : '', ['class' => 'form-control','id' => 'admin_cut','placeholder' => trans('Admin Cut Range')]) }}
                    </div>
                </div>
                <div class="col-md-2 col-sm-2">
                    <div class="form-group ">
                        {!! Html::decode(Form::label('name', trans('Name') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                        {{ Form::text('name', isset($searchVariable['name']) ? $searchVariable['name'] : '', ['class' => 'form-control','id' => 'name','placeholder' => trans('Name')]) }}
                    </div>
                </div>
                <div class="col-md-2 col-sm-2">
				<div class="form-group ">  
				{!! Html::decode( Form::label('date_from', trans("Live Date From").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::text('date_from',((isset($searchVariable['date_from'])) ? $searchVariable['date_from'] : ''), ['class' => 'form-control','id'=>'start_from','placeholder'=>trans('Date From')]) }}
				</div>
			</div>
			<div class="col-md-2 col-sm-2">
				<div class="form-group ">  
				{!! Html::decode( Form::label('date_to', trans("Live Date To").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::text('date_to',((isset($searchVariable['date_to'])) ? $searchVariable['date_to'] : ''), ['class' => 'form-control','id'=>'start_to','placeholder'=>trans('Date To')]) }}
				</div>
			</div>

                <div class="col-md-3 col-sm-3 paddingtop">

                    <button class="btn btn-primary"><i class='fa fa-search '></i> Search</button>
                    <a href='{{ route("$modelName.index") }}' class="btn btn-primary"> <i class="fa fa-refresh "></i>
                        {{ trans('Clear Search') }}</a>
                </div>
                {{ Form::close() }}
            </div> --}}
        </div>
        <br>
        <div class="box">
            <div class="box-body">
                <div class="box-header with-border pd-custom">
                    <h1 class="box-title">{{ trans('Affiliate Transaction History') }}</h1>
                    {{-- <div class="listing-btns">
                        <a href='{{ route("$modelName.add") }}' class="btn btn-success btn-small pull-right">
                            {{ trans('Add New ') }}{{ $sectionNameSingular }} </a>
                    </div> --}}
                </div>
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th width="5%">{{ trans('Sr.') }}</th>
                            <th>
                                {{
                                    link_to_route(
                                        "$modelName.index",
                                        trans("Id"),
                                        array(
                                        'sortBy' => 'user_id',
                                        'order' => ($sortBy == 'user_id' && $order == 'desc') ? 'asc' : 'desc',
                                        $query_string
                                        ),
                                        array('class' => (($sortBy == 'user_id' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'user_id' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
                                    )
                                }}
						    </th>
                            <th>
                                {{
                                    link_to_route(
                                        "$modelName.index",
                                        trans("Transaction Id"),
                                        array(
                                        'sortBy' => 'transaction_id',
                                        'order' => ($sortBy == 'transaction_id' && $order == 'desc') ? 'asc' : 'desc',
                                        $query_string
                                        ),
                                        array('class' => (($sortBy == 'transaction_id' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'transaction_id' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
                                    )
                                }}
						    </th> 
                            <th>
                                {{
                                    link_to_route(
                                        "$modelName.index",
                                        trans("Add Amount"),
                                        array(
                                        'sortBy' => 'amount',
                                        'order' => ($sortBy == 'amount' && $order == 'desc') ? 'asc' : 'desc',
                                        $query_string
                                        ),
                                        array('class' => (($sortBy == 'amount' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'amount' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
                                    )
                                }}
						    </th> 
                            <th>
                                {{
                                    link_to_route(
                                        "$modelName.index",
                                        trans("Affiliate User Bonus"),
                                        array(
                                        'sortBy' => 'affiliate_user_bonus',
                                        'order' => ($sortBy == 'affiliate_user_bonus' && $order == 'desc') ? 'asc' : 'desc',
                                        $query_string
                                        ),
                                        array('class' => (($sortBy == 'affiliate_user_bonus' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'affiliate_user_bonus' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
                                    )
                                }}
						    </th>   

                            <th>
                                {{
                                    link_to_route(
                                        "$modelName.index",
                                        trans("Transaction Date"),
                                        array(
                                        'sortBy' => 'created_at',
                                        'order' => ($sortBy == 'created_at' && $order == 'desc') ? 'asc' : 'desc',
                                        $query_string
                                        ),
                                        array('class' => (($sortBy == 'created_at' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'created_at' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
                                    )
                                }}
						    </th>  

                            <th width="10%" class="action-th">
                                {{ link_to_route(
                                    "$modelName.index",
                                    trans('Status'),
                                    [
                                        'sortBy' => 'status',
                                        'order' => $sortBy == 'is_active' && $order == 'desc' ? 'asc' : 'desc',
                                        $query_string,
                                    ],
                                    ['class' => $sortBy == 'is_active' && $order == 'desc' ? 'sorting desc' : ($sortBy == 'is_active' && $order == 'asc' ? 'sorting asc' : 'sorting')],
                                ) }}
                            </th>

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
                                    <td data-th='Name'>{{ $result->user_id }}</td>
                                    <td data-th='Name'>{{ $result->transaction_id }}</td>
                                     <td data-th='Name'>{{ $result->amount }}</td>
                                     <td>{{ $result->affiliate_user_bonus }}</td>
                                    
                                    <td data-th='Name'>
                                        {{ date(Config::get('Reading.date_format'), strtotime($result->created_at)) }}
                                    </td>
                                    
                                  
                                    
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

