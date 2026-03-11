@extends('admin.layouts.default')
@section('content')
<section class="content-header">
	<h1>
		View Admin House Amount Details
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li><a href="{{ route($modelName.'.index')}}">{{ $sectionName }}</a></li>
		<li class="active">View Admin House Amount Details</li>
	</ol>
</section>
<br>
<section class="content">
    <div class="box">
		<div class="box-body">
			<div class="box-header with-border">
				<h3 class="box-title">Basic Info</h3>				
			</div>	
			<div class="row">		
				<div class="col-md-12 col-sm-6">		
					<div id="info1"></div>						 						
					<table class="table table-striped table-responsive"> 
						<tbody>  
                            @if($type == "")
							<tr>
								<th width="30%" class="text-right txtFntSze">Streek Name : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($model->streek->name) ? $model->streek->name :'' }}</td>
							</tr>
							<tr>
								<th width="30%" class="text-right txtFntSze">Total Max Users : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($model->streek->maximum_users) ? $model->streek->maximum_users :'' }}</td>
							</tr>
							<tr>
								<th width="30%" class="text-right txtFntSze">Total Participants : </th>
								<td data-th='Category Name' class="txtFntSze">{{ $model->streekParticeipent->count() ?? 'N/A' }}</td>
							</tr> 
							<tr>
								<th width="30%" class="text-right txtFntSze">Entery Fees : </th>
								<td data-th='Category Name' class="txtFntSze">{{ $model->streek->entry_fee ?? 'N/A' }}</td>
							</tr> 
							<tr>
								<th width="30%" class="text-right txtFntSze">Total Paid Postions : </th>
								<td data-th='User Id' class="txtFntSze">{{ $model->streek->paid_position ?? "N/A"}}</td>
							</tr>
							<tr>
								<th width="30%" class="text-right txtFntSze">Total Price Amount : </th>
								<td data-th='Category Name' class="txtFntSze">{{ getTotalPayouts($model->streek_id) ?? 'N/A'}}</td>
							</tr>

							<tr>
								<th width="30%" class="text-right txtFntSze">Streek Status : </th>
								<td class="txtFntSze"><p style="font-weight: bolder;color:black;">{{ streek_status[$model->streek->status] }}</p></td>
							</tr>

							<tr>
								<th width="30%" class="text-right textFntSze">Total Holdings : </th>
								<td class="txtFntSze">{{$model->amount ?? 0}}</td>
							</tr>

                            @else 
                            <tr>
								<th width="30%" class="text-right txtFntSze">Username : </th>
								<td data-th='Category Name' class="txtFntSze">{{ $model->users->username ?? 'N/A'}}</td>
							</tr>

                            <tr>
								<th width="30%" class="text-right txtFntSze">Email : </th>
								<td data-th='Category Name' class="txtFntSze">{{ $model->users->email ?? 'N/A'}}</td>
							</tr>

                            <tr>
								<th width="30%" class="text-right txtFntSze">Reason : </th>
								<td data-th='Category Name' class="txtFntSze">{{ $model->reason ?? 'N/A'}}</td>
							</tr>

							<tr>
								<th width="30%" class="text-right txtFntSze">Amount : </th>
								<td data-th='Category Name' class="txtFntSze">${{ $model->amount ?? 'N/A'}}</td>
							</tr>

                            

                            @endif
							<tr>
								<th width="30%" class="text-right txtFntSze">Coins : </th>
								<td data-th='Category Name' class="txtFntSze"><i class="fa fa-coins"></i> {{ $model->admin_holding_coins ?? 'N/A'}}</td>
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
				<h3 class="box-title">User's List</h3>
			</div>
			<div class="row">
				<div class="col-md-12 col-sm-6">
					<div id="info1"></div>
					<table class="table table-striped table-responsive">
						<thead>
							<tr>
								<th width="5%">{{ trans("User Name") }}</th>
								<th width="5%">{{ trans("Email") }}</th>
								<th width="5%">{{ trans("Joined By") }}</th>
								<th width="5%">{{ trans("Amount") }}</th>
								<th width="5%">{{ trans("Coins") }}</th>
							</tr>
						</thead>
						<tbody id="powerwidgets">
							<?php  $number  =  1;  ?> 
							@if(!empty($users))
								@foreach($users as $value)
								<tr class="items-inner">
									<td>{{$value->users->username}}</td>
									<td>{{$value->users->email}}</td>
									<td>
										@if($value->amount != "")
										{{ trans("Wallet Amount") }}
										@else 
										{{ trans("Coins") }}
										@endif
									</td>
									<td>@if($value->amount != "") ${{ $value->amount }} @endif</td>
									<td>@if($value->coins != "") <i class="fa fa-coins"></i>{{ $value->coins }} @endif</td>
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