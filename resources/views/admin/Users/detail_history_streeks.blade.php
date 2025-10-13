@extends('admin.layouts.default')
@section('content')
<section class="content-header">
	<h1>
		Detail History Streeks
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li><a href='{{ route("Users.view","$streeks->user_id")}}'>View User</a></li>
		<li class="active">View History Streeks</li>
	</ol>
</section>
<br>
<section class="content"> 
	<div class="box">
		<div class="box-body">
			<div class="box-header with-border">
				<h3 class="box-title">History Streeks</h3>				
			</div>	
	
			<div class="row">		
				<div class="col-md-12 col-sm-6">		
					<div id="info1"></div>	
								 						
					<table class="table table-striped table-responsive"> 
						<tbody>
								<tr>
									<th  width="30%" class="text-right txtFntSze">Streek ID</th>
									<td data-th='Name' class="txtFntSze">{{$streeks->streek_id}}</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">Streek Name</th>
									<td data-th='Name' class="txtFntSze">{{$streeks->name}}</td>
								<tr>
									<th  width="30%" class="text-right txtFntSze">Thum bnail Icon</th>
									<td data-th='Name' class="txtFntSze">
										@if($streeks->image != "")
										<img height="50" width="50" src="{{STREEKS_IMAGE_URL.$streeks->image }}" />
										@else
										<img height="50" width="50" src="{{WEBSITE_FRONT_IMG_URL.'logo.png' }}" />
										@endif
									</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">Entry Fee:</th>
									<td data-th='Name' class="txtFntSze">{{$streeks->entry_fee}}</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">User’s Earnings:</th>
									<td data-th='Name' class="txtFntSze"> 
										@if(!empty($streeks->won_amount))
										{{$streeks->won_amount}}
										@else
										0 
										@endif
									</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">Status:</th>
									<td data-th='Name' class="txtFntSze">{{streek_status[$streeks->status]}}</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">Position Paid:</th>
									<td data-th='Name' class="txtFntSze">{{$streeks->paid_position}}</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">User’s Rank::</th>
									<td data-th='Name' class="txtFntSze">
										@if(!empty($streeks->rank))
										{{$streeks->rank}}
										@else
										0
										@endif
									</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">Minimum Users to Register</th>
									<td data-th='Name' class="txtFntSze">{{$streeks->minimum_users}}</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">Maximum Users to Register</th>
									<td data-th='Name' class="txtFntSze">{{$streeks->maximum_users}}</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">Publish Date and Time</th>
									<td data-th='Name' class="txtFntSze">{{$streeks->publish_date_time}}</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">Active/live Date and Time</th>
									<td data-th='Name' class="txtFntSze">{{$streeks->live_date_time}}</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">About</th>
									<td data-th='Name' class="txtFntSze">{!!$streeks->description!!}</td>
								</tr>
								<tr>
									<th  width="30%" class="text-right txtFntSze">Total Number of list of Contest/Games:</th>
									<td data-th='Name' class="txtFntSze">{{$streeks->number_of_contest}}</td>
								</tr>
								
							

						</tbody>
					</table>
					{{-- @endforeach --}}
				</div>
			</div>
			<div class="box">
				<div class="box-body">
					<div class="box-header with-border">
						<h3 class="box-title">Question List</h3>
					</div>
					<div class="row">
						<div class="col-md-12 col-sm-6">
						<div id="info1"></div>				 						
						<table class="table table-striped table-responsive">
							<thead>
								<tr>
									<th>{{ trans("Sr.") }}</th>
									<th>{{ trans("Game") }}</th>
									<th>{{ trans("Question") }}</th>
									<th>{{ trans("Option 1") }}</th>
									<th>{{ trans("Option 2") }}</th>
									<th>{{ trans("Answer") }}</th>
									<th>{{ trans("Released answer") }}</th>
									<th>{{ trans("Game Released Date & Time") }}</th>
									<th>{{ trans("Game Start Date & Time") }}</th>
									<th>{{ trans("Status") }}</th>
									</tr>
							</thead>
							<tbody id="powerwidgets">
								<?php  $number  =  1;  ?> 
									@if(!empty($GamesDetails))
									@foreach($GamesDetails as $GamesDetail)
									<tr class="items-inner">
										<td>{{$number++}}</td>
										<td>{{$GamesDetail->name}}</td>
										<td>{{$GamesDetail->question}}</td>
										<td>{{$GamesDetail->option_one}}</td>
										<td>{{$GamesDetail->option_two}}</td>
										@if(empty($GamesDetail->answer))
											<td></td>
										@elseif($GamesDetail->answer == 'option_one')
											<td>{{'Option 1'}}</td>
										@else
										<td>{{'Option 2'}}</td>
										@endif
										@if(!empty($GamesDetail->answer))
											<td>{{'Yes'}}</td>
										@else
											<td>{{'No'}}</td>
										@endif
									
										<td>{{$GamesDetail->start_time}}</td>
										<td>{{$GamesDetail->end_time}}</td>
	
										<?php $current_time =  strtotime("now");
										$game_end_time =  strtotime($GamesDetail->end_time);
										?>
										<td data-th='' style="font-weight: bolder;color:black;">
											{{ Game_status[$GamesDetail->status] }}
										</td>
	
										
											
									   
										  
									</tr>
									@endforeach
									@endif
						</table>
						
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
</section>

@stop
