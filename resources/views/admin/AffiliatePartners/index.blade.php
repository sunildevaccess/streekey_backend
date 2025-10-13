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
			{{ Form::open(['method' => 'get','role' => 'form','route' => "$modelName.index",'class' => 'row mws-form']) }}
			{{ Form::hidden('display') }}
			<div class="col-md-2 col-sm-2">
					
				<div class="form-group ">  
				{!! Html::decode( Form::label('Select Status', trans("Select Status").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::select('status',array(''=>trans('All'),1=>trans('Active'),0=>trans('Inactive')),((isset($searchVariable['status'])) ? $searchVariable['status'] : ''), ['class' => 'form-control']) }}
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
					{!! Html::decode( Form::label('email', trans("Email").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::text('email',((isset($searchVariable['email'])) ? $searchVariable['email'] : ''), ['class' => 'form-control' , 'placeholder' => 'Email']) }}
				</div>
			</div>
			<div class="col-md-2 col-sm-2">
				<div class="form-group ">
					{!! Html::decode( Form::label('phone', trans("Phone").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
					{{ Form::text('phone',((isset($searchVariable['phone'])) ? $searchVariable['phone'] : ''), ['class' => 'form-control' , 'placeholder' => 'Phone']) }}
				</div>
			</div>
			<div class="col-md-3 col-sm-3 paddingtop">

				<button class="btn btn-primary"><i class='fa fa-search '></i> Search</button>
				<a href='{{ route("$modelName.index")}}' class="btn btn-primary"> <i class="fa fa-refresh "></i> {{ trans('Clear Search') }}</a>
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
					<a href='{{ route("$modelName.add") }}' class="btn btn-success btn-small pull-right"> {{ trans("Add New Affiliate Partner") }}</a>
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
							<th width="15%">
								{{
								link_to_route(
								"$modelName.index",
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
								"$modelName.index",
								trans("Email"),
								array(
									'sortBy' => 'email',
									'order' => ($sortBy == 'email' && $order == 'desc') ? 'asc' : 'desc',
									$query_string
								),
								array('class' => (($sortBy == 'email' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'email' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
								)
							}}
							</th>
							<th width="15%">
								{{
								link_to_route(
								"$modelName.index",
								trans("Phone"),
								array(
									'sortBy' => 'phone',
									'order' => ($sortBy == 'phone' && $order == 'desc') ? 'asc' : 'desc',
									$query_string
								),
								array('class' => (($sortBy == 'phone' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'phone' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
								)
							}}
							</th>
							<th width="15%">
								{{
								link_to_route(
								"$modelName.index",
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
							<th>{{ trans('status') }}</th>
							<th width="15%">
								{{
								link_to_route(
								"$modelName.index",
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
						@if(!$result->isEmpty())
						@foreach($result as $record)
						<tr class="items-inner">
							<td>{{ $record->name }}</td>
							<td>{{ $record->email }}</td>
							<td>{{ $record->phone }}</td>
							<td>{{ $record->code }}</td>
							<td>
								@if($record->status == 1)
								<span class="label label-success">{{ trans("Activated") }}</span>
								@else
								<span class="label label-warning">{{ trans("Deactivated") }}</span>
								@endif
							</td>
							<td>
								{{ date(Config::get("Reading.date_format") , strtotime($record->created_at)) }}
							</td>
							<td data-th='{{ trans("Action") }}'>
								<a title="Edit" href='{{ route("$modelName.edit", $record->id) }}' class="btn btn-primary"><span class="fas fa-edit"></span></a>
								@if($record->status == ACTIVE)
								<a title="Click To Deactivate" href='{{ route("$modelName.changeStatus", [$record->id, 0]) }}' class="btn btn-success btn-small status_any_item">
									<span class="fa fa-ban"></span>
								</a>
								@else
								<a title="Click To Activate" href='{{ route("$modelName.changeStatus", [$record->id, 1]) }}' class="btn btn-warning btn-small status_any_item">
									<span class="fa fa-check"></span>
								</a>
								@endif

								<a href='{{ route("$modelName.AffiliateTransactionHistory", $record->id) }}' class="btn btn-primary" data-bs-toggle="tooltip" title="Transaction History"><span class="fas fa-exchange-alt"></span></a>

								<a href='{{ route("$modelName.view", $record->id) }}' class="btn btn-primary" data-bs-toggle="tooltip" title="View"><span class="fas fa-eye"></span></a>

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
			<div class="col-md-9 col-sm-8 text-right ">@include('pagination.default', ['paginator' => $result])</div>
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