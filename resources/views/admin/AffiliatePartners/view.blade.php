@extends('admin.layouts.default')
@section('content')
<section class="content-header">
	<h1>
		View {{ $sectionName }}
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li><a href="{{ route($modelName.'.index')}}">{{ $sectionName }}</a></li>
		<li class="active">View {{ $sectionName }}</li>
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
							<tr>
								<th  width="30%" class="text-right txtFntSze">Affiliate Partner : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($data->name) ? $data->name :'' }}</td>
							</tr>
                            <tr>
								<th  width="30%" class="text-right txtFntSze">Email : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($data->email) ? $data->email :'' }}</td>
							</tr>
                            <tr>
								<th  width="30%" class="text-right txtFntSze">Phone : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($data->phone) ? $data->phone :'' }}</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Affiliate Code : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($data->code) ? $data->code :'' }}</td>
							</tr>
                            <tr>
								<th  width="30%" class="text-right txtFntSze">Commission Type : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($data->commission_type) ? ucfirst($data->commission_type) :'' }}</td>
							</tr>
                            <tr>
                                <th width="30%" class="text-right textFntSze">Commission Value</th>
                                <td data-th='Name' class="txtFntSze">{{ isset($data->commission_value) ? $data->commission_value . '%': '' }}</td>
                            </tr>
                            <tr>
                                <th width="30%" class="text-right textFntSze">Coins Bonus</th>
                                <td data-th='Name' class="txtFntSze"><i class="fa fa-coins"></i> {{ isset($data->coins_bonus) ? $data->coins_bonus : '' }}</td>
                            </tr>
                            <tr>
                                <th width="30%" class="text-right textFntSze">Total Referrals</th>
                                <td data-th='Name' class="txtFntSze">{{ isset($data->total_referrals) ? $data->total_referrals : '' }}</td>
                            </tr>
                            <tr>
                                <th width="30%" class="text-right textFntSze">Total Referrals</th>
                                <td data-th='Name' class="txtFntSze">{{ isset($data->total_referrals) ? $data->total_referrals : '' }}</td>
                            </tr>
                            <tr>
                                <th width="30%" class="text-right textFntSze">Total Earned</th>
                                <td data-th='Name' class="txtFntSze">${{ isset($data->total_earned) ? $data->total_earned : '' }}</td>
                            </tr>
                            <tr>
                                <th width="30%" class="text-right textFntSze">Total Earned</th>
                                <td data-th='{{ trans("Status") }}'>
                                    @if($data->status == 1) 
                                    <span class="label label-success">{{ trans("Activated") }}</span>
									@elseif($data->status == 2)
									<span class="label label-danger">{{ trans("Expired") }}</span>
                                    @else
                                    <span class="label label-warning">{{ trans("Deactivated") }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th width="30%" class="text-right textFntSze">Created At</th>
                                <td data-th='Name' class="txtFntSze">{{ isset($data->created_at) ? date(Config::get('Reading.date_format'), strtotime($data->created_at)) : '' }}</td>
                            </tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>


    <!-- <div class="box">
		<div class="box-body">
			<div class="box-header with-border">
				<h3 class="box-title">Refferal Users </h3>
			</div>
			<div class="row">
				<div class="col-md-12 col-sm-6">
					<div id="info1"></div>
					<table class="table table-striped table-responsive">
						<thead>
							<tr>
								<th width="5%">{{ trans("User Name") }}</th>
								<th width="5%">{{ trans("email") }}</th>
                                <th width="5%">{{ trans('Bonus Coins') }}</th>
                                <th width="5%">{{ trans('Created At') }}</th>
							</tr>
						</thead>
						<tbody id="powerwidgets">
							<?php  $number  =  1;  ?> 
							@if(!empty($data))
								@foreach($data->transactions as $transaction)
								<tr class="items-inner">
									<td>{{$transaction->users->username}}</td>
									<td>{{$transaction->users->email}}</td>
                                    <td>{{$transaction->affiliate_user_bonus}}</td>
                                    <td>{{date(Config::get('Reading.date_format'), strtotime($transaction->created_at))  }}</td>
								</tr>
								@endforeach
							@endif
					</table>
				</div>
			</div>
		</div>
	</div> -->
</section>

@stop
