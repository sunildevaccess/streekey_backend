@extends('admin.layouts.default')
@section('content')

<h1>
	{{ $sectionName }}
</h1>
<br>
<ol class="breadcrumb">

	<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
	<li class="active"> {{ $sectionName }}</li>
</ol>

<section class="content">
	<div class="box search-panel ">

		<div class="box-body ">
			{{ Form::open(['method' => 'get','role' => 'form','route' => "Deposite.list",'class' => 'row mws-form']) }}
			{{ Form::hidden('display') }}
			<div class="col-md-2 col-sm-2">
					
				<div class="form-group ">  
				{!! Html::decode( Form::label('Select Status', trans("Select Status").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::select('status',array(''=>trans('All'),1=>trans('Active'),0=>trans('Inactive'),2=>trans('Expired'),3=>trans('Deleted')),((isset($searchVariable['status'])) ? $searchVariable['status'] : ''), ['class' => 'form-control']) }}
				</div>
			</div>
			<div class="col-md-2 col-sm-2">
				<div class="form-group ">
					{!! Html::decode( Form::label('name', trans("Name").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::text('name',((isset($searchVariable['name'])) ? $searchVariable['name'] : ''), ['class' => 'form-control' , 'placeholder' => 'Name']) }}
				</div>
			</div>

			<div class="col-md-2 col-sm-2">
				<div class="form-group ">
					{!! Html::decode( Form::label('code', trans("Code").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::text('code',((isset($searchVariable['code'])) ? $searchVariable['code'] : ''), ['class' => 'form-control' , 'placeholder' => 'Search By Code']) }}
				</div>
			</div>
			<div class="col-md-3 col-sm-3 paddingtop">

				<button class="btn btn-primary"><i class='fa fa-search '></i> Search</button>
				<a href='{{ route("Deposite.list")}}' class="btn btn-primary"> <i class="fa fa-refresh "></i> {{ trans('Clear Search') }}</a>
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
					<a href='{{ route("Deposite.add") }}' class="btn btn-success btn-small pull-right"> {{ trans("Add New Deposite Code") }}</a>
				</div>
			</div>
			<div class="table-responsive table-res-common">
				<table class="table table-hover table-striped">
					<thead>
						<tr>
							<th width="15%">
								{{
								link_to_route(
								"Deposite.list",
								trans("Name"),
								array(
									'sortBy' => 'name',
									'order' => ($sortBy == 'name' && $order == 'desc') ? 'asc' : 'desc',
									$query_string
								),
								array('class' => (($sortBy == 'name' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'name' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
								)
							}}
							</th>
							<th width="15%">
								{{
								link_to_route(
								"Deposite.list",
								trans("Code"),
								array(
									'sortBy' => 'code',
									'order' => ($sortBy == 'code' && $order == 'desc') ? 'asc' : 'desc',
									$query_string
								),
								array('class' => (($sortBy == 'code' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'code' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
								)
							}}
							</th>
                            <th width="15%">
							{{
								link_to_route(
								"Deposite.list",
								trans("Bound Percentage"),
								array(
									'sortBy' => 'bouns_percentage',
									'order' => ($sortBy == 'bouns_percentage' && $order == 'desc') ? 'asc' : 'desc',
									$query_string
								),
								array('class' => (($sortBy == 'bouns_percentage' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'bouns_percentage' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
								)
							}}
							</th>
							<th width="15%">
							{{
								link_to_route(
								"Deposite.list",
								trans("End Date"),
								array(
									'sortBy' => 'end_date',
									'order' => ($sortBy == 'end_date' && $order == 'desc') ? 'asc' : 'desc',
									$query_string
								),
								array('class' => (($sortBy == 'end_date' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'end_date' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
								)
							}}
							</th>
                            
							<th>
							{{
								link_to_route(
								"Deposite.list",
								trans('status'),
								array(
									'sortBy' => 'status',
									'order' => ($sortBy == 'status' && $order == 'desc') ? 'asc' : 'desc',
									$query_string
								),
								array('class' => (($sortBy == 'status' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'status' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
								)
							}}
							</th>
							<th width="15%">
								{{
								link_to_route(
								"Deposite.list",
								trans("Created At"),
								array(
									'sortBy' => 'created_at',
									'order' => ($sortBy == 'created_at' && $order == 'desc') ? 'asc' : 'desc',
									$query_string
								),
								array('class' => (($sortBy == 'created_at' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'created_at' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
								)
							}}
							</th>
							<th width="15%">{{ trans("Action") }}</th>
						</tr>
					</thead>
					<tbody id="powerwidgets">
						@if(!$results->isEmpty())
						@foreach($results as $record)
						<tr class="items-inner">
							<td>{{ $record->name }}</td>
							<td>{{ $record->code }}</td>
							<td>{{ $record->bouns_percentage }}%</td>
							<td>{{ $record->end_date ?? 'N/A' }}</td>
							<td>
								@if($record->status == 1)
								<span class="label label-success">{{ trans("Activated") }}</span>
								@elseif($record->status == 2)
								<span class="label label-danger">{{ trans("Expired") }}</span>
								@elseif($record->status == 3)
								<span class="label label-danger">{{ trans("Deleted") }}</span>
								@else
								<span class="label label-warning">{{ trans("Deactivated") }}</span>
								@endif
							</td>
							<td>
								{{ date(Config::get("Reading.date_format") , strtotime($record->created_at)) }}
							</td>
							<td data-th='{{ trans("Action") }}'>
							@if($record->status != 2 && $record->status != 3)
								@if($record->status == ACTIVE)
								<a title="Click To Deactivate" href='{{ route("Deposite.changeStatus", [$record->id, 0]) }}' class="btn btn-success btn-small status_any_item">
									<span class="fa fa-ban"></span>
								</a>
								@else
								<a title="Click To Activate" href='{{ route("Deposite.changeStatus", [$record->id, 1]) }}' class="btn btn-warning btn-small status_any_item">
									<span class="fa fa-check"></span>
								</a>
								@endif
								@endif

								<a title="View" href="{{ route('Deposite.view', $record->id) }}" class="btn btn-primary"><span class="fas fa-eye"></span></a>

								<a href='{{route("Deposite.delete","$record->id")}}' data-delete="delete"
                                    class="delete_any_item btn btn-danger" title="Delete" data-confirm='Are you sure?'>
                                    <span class="fas fa-trash-alt"></span> </a>

								<a href='{{ route("Deposite.transaction", $record->id) }}' class="btn btn-primary" data-bs-toggle="tooltip" title="Transaction History"><span class="fas fa-exchange-alt"></span></a>

								<td>
                                
                            </td>
							</td>
						</tr> 
						@endforeach
						@else
						<tr>
							<td class="alignCenterClass text-center" colspan="8">{{ trans("No Record Found") }}</td>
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
	});
</script>
@stop