@extends('admin.layouts.default')
@section('content')
    <script>
        // jQuery(document).ready(function() {
        //     $('#start_from').datetimepicker({
        //         format: 'YYYY-MM-DD'
        //     });
        //     $('#start_to').datetimepicker({
        //         format: 'YYYY-MM-DD'
        //     });

        // });

        $(function () {
            $('#start_from').datetimepicker({ format: 'YYYY-MM-DD',});
            $('#start_to').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: false 
        });
            $("#start_from").on("dp.change", function (e) {
                $('#start_to').data("DateTimePicker").minDate(e.date);
            });
            $("#start_to").on("dp.change", function (e) {
                $('#start_from').data("DateTimePicker").maxDate(e.date);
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
         <div class="col-md-8">
        <div class="box search-panel ">
           
             <div class="box-body ">
                {{ Form::open(['method' => 'get', 'role' => 'form', 'route' => "$modelName.index", 'class' => 'row mws-form']) }}
                {{ Form::hidden('display') }}
            
           <div class="col-md-3 col-sm-3">
				<div class="form-group ">  
				{!! Html::decode( Form::label('date_from', trans("Date From").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::text('date_from',((isset($searchVariable['date_from'])) ? $searchVariable['date_from'] : ''), ['class' => 'form-control','id'=>'start_from','placeholder'=>trans('Date From')]) }}
				</div>
			</div>
			<div class="col-md-3 col-sm-3">
				<div class="form-group ">  
				{!! Html::decode( Form::label('date_to', trans("Date To").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::text('date_to',((isset($searchVariable['date_to'])) ? $searchVariable['date_to'] : ''), ['class' => 'form-control','id'=>'start_to','placeholder'=>trans('Date To')]) }}
				</div>
			</div>
            <div class="col-md-3 col-sm-3">
                <div class="form-group ">
                    {!! Html::decode(Form::label('username', trans('Username') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
                    {{ Form::text('username', isset($searchVariable['username']) ? $searchVariable['username'] : '', ['class' => 'form-control','id' => 'username','placeholder' => trans('Username')]) }}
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
        </div>
            <!-- <div class="col-md-4">
                <?php $TotalEarning = DB::table('streek_participant')->sum('amount'); ?>
                <h3><b>Total Earnings:{{$TotalEarning }}</b></h3>
            </div> -->



        </div>
        
       
        <div class="box">
            <div class="box-body">
                <div class="box-header with-border pd-custom col-md-12" >
                    <h1 class="box-title">{{ $sectionName }}'s List</h1>
                    <!-- <div class="listing-btns">
                        <a href='' class="btn btn-success btn-small pull-right">
                            {{ trans('Add New ') }}{{ $sectionNameSingular }} </a>
                    </div>  -->
              <br>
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
                </div>
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th width="5%">{{ trans('Sr.') }}</th>
                            <th>
                                {{
                                    link_to_route(
                                        "$modelName.index",
                                        trans("username"),
                                        array(
                                        'sortBy' => 'username',
                                        'order' => ($sortBy == 'username' && $order == 'desc') ? 'asc' : 'desc',
                                        $query_string
                                        ),
                                        array('class' => (($sortBy == 'username' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'username' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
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
                                        trans("Transaction Type"),
                                        array(
                                        'sortBy' => 'transaction_type',
                                        'order' => ($sortBy == 'transaction_type' && $order == 'desc') ? 'asc' : 'desc',
                                        $query_string
                                        ),
                                        array('class' => (($sortBy == 'transaction_type' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'transaction_type' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
                                    )
                                }}
						    </th> 
                            <th>
                                {{
                                    link_to_route(
                                        "$modelName.index",
                                        trans("Total Amount"),
                                        array(
                                        'sortBy' => 'total_amount',
                                        'order' => ($sortBy == 'total_amount' && $order == 'desc') ? 'asc' : 'desc',
                                        $query_string
                                        ),
                                        array('class' => (($sortBy == 'total_amount' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'total_amount' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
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
                                    <td data-th='Name'>{{ $result->username }}</td>
                                    <td data-th='Name'>{{ $result->transaction_id }}</td>
                                    <td data-th='Name'>{{$result->transaction_type}}</td>
                                     <td data-th='Name'>{{ $result->total_amount }}</td>
                                     <td data-th='Name'>{{ $result->amount }}</td>
                                    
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

