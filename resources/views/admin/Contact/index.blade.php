@extends('admin.layouts.default')
@section('content')


<section class="content-header">
	<h1>
	  {{ trans("Contact Us Enquiry") }}
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li class="active"> {{ trans("Contact Us Enquiry") }}</li>
	</ol>
	
</section>

<section class="content">
	{{ Form::open(['method' => 'get','role' => 'form','route' => "$modelName.index",'class' => 'mws-form','id'=>"index_search"]) }}
	{{ Form::hidden('display') }}
	<div class="row">
		<div class="col-md-2 col-sm-2">
			<div class="form-group ">
				{!! Html::decode( Form::label('name', trans("Name").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
				{{ Form::text('name',((isset($searchVariable['name'])) ? $searchVariable['name'] : ''), ['class' => 'form-control small','placeholder'=>"Name"]) }}
			</div>
		</div>
		<div class="col-md-2 col-sm-2">
			<div class="form-group ">
				{!! Html::decode( Form::label('email', trans("Email").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
				{{ Form::text('email',((isset($searchVariable['email'])) ? $searchVariable['email'] : ''), ['class' => 'form-control small','placeholder'=>"Email"]) }}
			</div>
		</div>
		<div class="col-md-2 col-sm-2">
			<div class="form-group ">
				{!! Html::decode( Form::label('message', trans("Message").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
				{{ Form::text('message',((isset($searchVariable['message'])) ? $searchVariable['message'] : ''), ['class' => 'form-control small','placeholder'=>"Message"]) }}
			</div>
		</div>
		<div class="col-md-3 col-sm-3 paddingtop">
			<button class="btn btn-primary"><i class='fa fa-search '></i> Search</button>
			<a href='{{ route("$modelName.index")}}'  class="btn btn-primary btn-small"><i class="fa fa-refresh"></i> {{ trans("Clear Search") }}</a>
		</div>
	</div>
	
	<div class="row">
		 <div class="col-md-2 col-sm-2 pull-right">
			<div class="form-group">  
					
			</div>
		</div>
	</div>
	{{ Form::close() }}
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
	<div class="box">
		<div class="box-body">
		<div class="table-responsive table-res-common">
			<table class="table table-hover">
			<thead>
				<tr>
					<th width="10%">{{ trans("Sr.") }}</th>
					<th width="20%">
						{!!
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
						!!}
					</th>
					<th width="20%">
						{!!
							link_to_route(
							"$modelName.index",
							trans("Email"),
							array(
								'sortBy' => 'email',
								'order' => ($sortBy == 'email' && $order == 'desc') ? 'asc' : 'desc',
								
							),
							array('class' => (($sortBy == 'email' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'email' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
							)
						!!}
					</th>
					<!-- <th width="25%">{{ trans("Subject") }}</th> -->
					<th width="25%">{{ trans("Message") }}</th>
					<th width="15%">
						{!!
							link_to_route(
							"$modelName.index",
							trans("Reported On"),
							array(
								'sortBy' => 'created_at',
								'order' => ($sortBy == 'created_at' && $order == 'desc') ? 'asc' : 'desc',
								
							),
							array('class' => (($sortBy == 'created_at' && $order == 'desc') ? 'sorting desc' : (($sortBy == 'created_at' && $order == 'asc') ? 'sorting asc' : 'sorting')) )
							)
						!!}
					</th>
					<th  width="10%">{{ trans("Action") }}</th>
				</tr>
			</thead>
			<tbody>
			<?php  $number  =  1;  ?> 
				@if(!$model->isEmpty())
					<?php
					$page = $model->currentPage();
					$pagelimit = Config::get("Reading.records_per_page");
					$number = ($page * $pagelimit) - ($pagelimit);
					$number++;
					?>
					@foreach($model as $result)
					<tr class="items-inner">
						<td data-th='Name'>{{ $number++ }}</td>
						<td data-th='{{ trans("Name") }}'>{{ $result->name }}</td>
						
						<!-- <td data-th='{{ trans("Email") }}'><a href="mailTo: {{ $result->email }} "> {{ $result->email }} </a></td> -->
						<td data-th='{{ trans("Email") }}'>{{ $result->email }} </td>
						<!-- <td data-th='{{ trans("Name") }}'>{{ $result->subject }}</td> -->
						<td data-th='{{ trans("Message") }}'>{{strip_tags( $result->message) }}</td>
						<td>{{ date(Config::get("Reading.date_format"),strtotime($result->created_at)) }}</td>
						<td data-th='{{ trans("Action") }}'>
							<a href='{{ route("$modelName.view","$result->id")}}' class="btn btn-info" title="View"> <i class="fa fa-eye"></i> </a>
							<!-- <a href='{{ route("$modelName.view","$result->id")}}#reply' data-delete="delete" class="btn btn-success " title="Reply"> <i class="fa fa-share"></i> </a> -->
							<a href='{{route("$modelName.delete","$result->id")}}' data-delete="delete"  class="delete_any_item btn btn-danger" title="Delete" data-confirm = 'Are you sure?' >
											<span class="fas fa-trash-alt   "></span>
										</a> 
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
		</div>
		<div class="box-footer clearfix">	
			<div class="col-md-3 col-sm-4 "></div>
			<div class="col-md-9 col-sm-8 text-right ">@include('pagination.default', ['paginator' => $model])</div>
		</div>
	</div>
</section> 
<style>
	.paddingtop{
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

	$(function(){
		$(document).on('click', '.delete_any_item', function(e){ 
			e.stopImmediatePropagation();
			url = $(this).attr('href');
			bootbox.confirm("Are you sure want to delete this ?",
			function(result){
				if(result){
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
		$(document).on('click', '.status_any_item', function(e){ 
			e.stopImmediatePropagation();
			url = $(this).attr('href');
			bootbox.confirm("Are you sure want to change status ?",
			function(result){
				if(result){
					window.location.replace(url);
				}
			});
			e.preventDefault();
		});
	});
</script>
@stop
