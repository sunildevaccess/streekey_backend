@extends('admin.layouts.default')
@section('content')
<section class="content-header">
	<h1>
		View {{ $sectionNameSingular }}
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li><a href="{{ route($modelName.'.index')}}">{{ $sectionName }}</a></li>
		<li class="active">View {{ $sectionNameSingular }}</li>
	</ol>
</section>
<br>
<section class="content"> 
	<div class="box">
		<div class="box-body">
			<div class="box-header with-border">
				<h3 class="box-title">Game Info</h3>				
			</div>	
			<div class="row">		
				<div class="col-md-12 col-sm-6">		
					<div id="info1"></div>						 						
					<table class="table table-striped table-responsive"> 
						<tbody> 
							<!-- <tr>
								<th  width="30%" class="text-right txtFntSze">Name</th>
								<td data-th='Name' class="txtFntSze">{{ isset($model->name) ? $model->name :'' }}</td>
							</tr> -->
							<tr>
								<th  width="30%" class="text-right txtFntSze">Question</th>
								<td data-th='Question' class="txtFntSze">{{ isset($model->question) ? $model->question :'' }}</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Option One</th>
								<td data-th='Option One' class="txtFntSze">{{ $model->option_one }}</td>
							</tr> 
							<tr>
								<th  width="30%" class="text-right txtFntSze">Option Two</th>
								<td data-th='Option Two' class="txtFntSze">{{ $model->option_two }}</td>
							</tr>
							{{-- <tr>
								<th  width="30%" class="text-right txtFntSze">Answer Hint</th>
								<td data-th='Option Two' class="txtFntSze">{{ $model->answerhint }}</td>
							</tr> --}}
							<tr>
								<th  width="30%" class="text-right txtFntSze">Answer</th>
								<td data-th='Answer' class="txtFntSze">{{ $model->answer }}</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Game Released Time</th>
								<td data-th='Start Time' class="txtFntSze">{{ $model->start_time }}</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Game Start Time</th>
								<td data-th='Start Time' class="txtFntSze">{{ $model->end_time }}</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Hint</th>
								<td data-th='Conditions' class="txtFntSze">{!! $model->hint !!}</td>
							</tr>
							<tr>
								<th width="30%" class="text-right txtFntSze">Option One Images</th>
								<td data-th='Option One Images'>
									<img src="{{GAME_OPTION_IMAGE_URL . $model->option_one_image}}" alt="" srcset="" height="40px" width="50px">
								</td>
							</tr>
							<tr>
								<th width="30%" class="text-right txtFntSze">Option Two Images</th>
								<td data-th='Option One Images'>
									<img src="{{GAME_OPTION_IMAGE_URL . $model->option_two_image}}" alt="" srcset="" height="40px" width="50px">
								</td>
							</tr>
							<?php
							// echo "<pre>"; print_r($streeks); 

							// foreach ($streeks as $key => $value) {
							// 	# code...
							// 	echo $value->name; 
							// }
							// die;
							?>
							<tr>
								<th width="30%" class="text-right txtFntSze">Game Assign In Streeks</th>
								@foreach($streeks as $key => $value)
								<td class="txtFntSze">{{ $value->name }} , </td>
								@endforeach
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Registered On</th>
								<td data-th='Category Name' class="txtFntSze">{{ date(Config::get("Reading.date_format"),strtotime($model->created_at)) }}</td>
							</tr>
							<tr>
								<th width="30%" class="text-right txtFntSze">Status</th>
								<td data-th='Status' class="txtFntSze" style="color: black"><b>{{ Game_status[$model->status] }}</b>
									{{-- @if($model->is_active	==1)
									<span class="label label-success" >{{ trans("Activated") }}</span>
									@else
									<span class="label label-warning" >{{ trans("Deactivated") }}</span>
									@endif  --}}
								</td>
							</tr> 
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>


	<div class="box">
		<div class="box-body">
			<div class="box-header with-border">
				<h3 class="box-title">Streeks</h3>
			</div>
			<div class="row">
				<div class="col-md-12 col-sm-6">
					<div id="info1"></div>
					<table class="table table-striped table-responsive">
						<thead>
							<tr>
								<th width="5%">{{ trans("Name") }}</th>
								<th width="5%">{{ trans("Publish Date") }}</th>
								<th width="5%">{{ trans("Live date") }}</th>
							</tr>
						</thead>
						<tbody id="powerwidgets">
							<?php  $number  =  1;  ?> 
							@if(!empty($streeks))
								@foreach($streeks as $value)
								<tr class="items-inner">
									<td>{{$value->name}}</td>
									<td>{{$value->publish_date_time}}</td>
									<td>{{$value->live_date_time}}</td>
								</tr>
								@endforeach
							@endif
					</table>
				</div>
			</div>
		</div>
	</div>
</section>

@stop
