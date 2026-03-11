@extends('admin.layouts.default')
@section('content')
<style>
.coin-wrapper {
    display: inline-flex;
    align-items: center;
}

.coin-icon img {
    height: 18px;
    width: 18px;
    display: block;
}

.coin-value {
    margin-left: 6px;
	margin-top: 3px;
}
</style>
<section class="content-header">
	<h1>
		View {{ $sectionNameSingular }}
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li><a href="{{ route($modelName.'.deleted')}}">{{ trans('Deleted User') }}</a></li>
		<li class="active">View {{ $sectionNameSingular }}</li>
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
								<th  width="30%" class="text-right txtFntSze">First Name : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($model->first_name) ? $model->first_name :'' }}</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Last Name : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($model->last_name) ? $model->last_name :'' }}</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Email : </th>
								<td data-th='Category Name' class="txtFntSze">{{ $model->email }}</td>
							</tr> 
							<tr>
								<th  width="30%" class="text-right txtFntSze">Username : </th>
								<td data-th='Category Name' class="txtFntSze">{{ $model->username }}</td>
							</tr> 
							<tr>
								<th width="30%" class="text-right txtFntSze">User ID : </th>
								<td data-th='User Id' class="txtFntSze">{{ $model->user_id ?? "N/A"}}</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Mobile Number : </th>
								<td data-th='Category Name' class="txtFntSze">{{ $model->mobile_number }}</td>
							</tr>
							<tr> 
								<th  width="30%" class="text-right txtFntSze">Image : </th>
								<td data-th='Category Name' class="txtFntSze"> 
									@if($model->image != "")
										<img height="50" width="50" src="{{ AVATAR_IMAGE_URL.$model->image }}" />
										@else 
										<img height="50" width="50" src="{{ asset('/public/avatar_images/av05@2x.png') }}" />
									@endif
								</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Last login : </th>
								<td data-th='Category Name' class="txtFntSze">{{ date(Config::get("Reading.date_format"),strtotime($model->created_at))}}</td>
							</tr>
							<tr>
								<th width="30%" class="text-right txtFntSze">Last Active : </th>
								<td data-th='Category Name' class="txtFntSze">{{ $model->last_active ?? 'N/A'}} ({{ $model->last_active_on ?? 'N/A' }})</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Registered On : </th>
								<td data-th='Category Name' class="txtFntSze">{{ date(Config::get("Reading.date_format"),strtotime($model->created_at)) }}</td>
							</tr>
							<tr>
								<th width="30%" class="text-right txtFntSze">Status : </th>
								<td data-th='Status' class="txtFntSze">
									@if($model->is_active==1)
									<span class="label label-success" >{{ trans("Activated") }}</span>
									@elseif($model->is_active== 0 && $model->is_deleted == 1)
									<span class="label label-danger">{{ trans("Deleted") }}</span>
									@else
									<span class="label label-warning" >{{ trans("Deactivated") }}</span>
									@endif  
								</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Amount Balance : </th>
								<td data-th='Category Name' class="txtFntSze">
									@if(!empty($model->amount))
									$ {{$model->amount}}
									@else
									$ 0.00
									@endif
								</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Coins Balance : </th>
								<td data-th='Category Name' class="txtFntSze">
									<div class="coin-wrapper">
										<div class="coin-icon">
											<img src="{{ asset('public/images/dollor.png') }}" alt="Coins">
										</div>
										<div class="coin-value">
											{{ number_format($model->coins_balance ?? 0) }}
										</div>
									</div>
								</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Total Amount Won : </th>
								<td data-th='Category Name' class="txtFntSze">
								@if(!empty($won_amount))
									$ {{ number_format($won_amount, 2) }}
									@else
									$ 0.00
									@endif 
								</td>
							</tr>
							<tr>
								<th  width="30%" class="text-right txtFntSze">Total Amount Invested : </th>
								<td data-th='Category Name' class="txtFntSze">
									@if(!empty($UserInvestAmount))
									$ {{$UserInvestAmount}}
									@else
									$ 0.00
									@endif
								</td>
							</tr>


							

							<tr>
								<th width="30%" class="text-right txtFntSze">Referral Code : </th>
								<td data-th='Category Name' class="txtFntSze">{{ $model->getReferralCode->referral_code ?? 'N/A'}}</td>
							</tr>

							<?php 
							$chip = getChipBalance($model->id);
							// pr($chip); die;
							?>
							<tr>
								<th width="30%" class="text-right txtFntSze">Chip Balance Taken From User Chip Balance :</th>
								<td class="txtFntSze">$ {{$chip->amount}}</td>
							</tr>
							<tr>
								<th width="30%" class="text-right txtFntSze">Chip Coin Taken From User Chip Coins :</th>
								<td class="txtFntSze">
									<div class="coin-wrapper">
										<div class="coin-icon">
											<img src="{{ asset('public/images/dollor.png') }}" alt="Coins">
										</div>
										<div class="coin-value">
										{{$chip->coins}}
										</div>
									</div>
								</td>
							</tr>

							<tr>
								<th  width="30%" class="text-right txtFntSze">Deleted At </th>
								<td data-th='Category Name' class="txtFntSze">{{ date(Config::get("Reading.date_format"), strtotime($chip->created_at))}}</td>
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
            <h3 class="box-title">Active Streeks</h3>
         </div>
         <div class="row">
            <div class="col-md-12 col-sm-6">
               <div id="info1"></div>
               						 						
               <table class="table table-striped table-responsive">
                  <thead>
                     <tr>
                        <th width="15%">{{ trans("Sr.") }}</th>
                        <th width="15%">{{ trans("Streek ID") }}</th>
                        <th width="15%">{{ trans("Streek Name") }}</th>
                        <th width="15%">{{ trans("Thumbnail Icon") }}</th>
						<th width="15%">{{ trans("Status") }}</th>
                        <th width="25%">{{ trans("Action") }}</th>
                     </tr>
                  </thead>
				  <tbody id="powerwidgets">
					  <?php  $number  =  1;  ?> 
						@if(!$Activestreeks->isEmpty())
					  @foreach ($Activestreeks as $streek )
                     <tr class="items-inner">
                        <td>{{ $number++ }}</td>
                        <td>{{$streek->streek_id}}</td>
                        <td>{{$streek->name}}</td>
                        <td> 
							@if($streek->image != "")
							<img height="50" width="50" src="{{STREEKS_IMAGE_URL.$streek->image }}" />
							@else 
							<img height="50" width="50" src="{{WEBSITE_FRONT_IMG_URL.'logo.png' }}" />
							@endif
						</td>
						  <td>{{streek_status[$streek->status]}}</td>
                        <td><a href='{{route("Users.detailActiveStreeks","$streek->streek_id")}}' class="btn btn-info" title="View"> <span class="fa fa-eye"> </span></a> </td>
                     </tr>
					 @endforeach
					 @else
							<tr>
								<td colspan="8" class="alignCenterClass text-center" > {{ trans("Record not found.") }}</td>
							</tr>
						@endif 

               </table>
               
            </div>
         </div>
      </div>
   </div>
   <div class="box">
      <div class="box-body">
         <div class="box-header with-border">
            <h3 class="box-title">History Streeks</h3>
         </div>
         <div class="row">
            <div class="col-md-12 col-sm-6">
               <div id="info1"></div>
               						 						
               <table class="table table-striped table-responsive">
                  <thead>
                     <tr>
                        <th width="15%">{{ trans("Sr.") }}</th>
                        <th width="15%">{{ trans("Streek ID") }}</th>
                        <th width="15%">{{ trans("Streek Name") }}</th>
                        <th width="15%">{{ trans("Thumbnail Icon") }}</th>
						<th width="15%">{{ trans("Status") }}</th>
                        <th width="25%">{{ trans("Action") }}</th>
                     </tr>
                  </thead>
				  	 <?php  $number  =  1;  ?> 
						@if(!$Historystreeks->isEmpty())
					   @foreach ($Historystreeks as $streek )		
                     <tr class="items-inner">
                        <td>{{$number++}}</td>
                        <td>{{$streek->streek_id}}</td>
                        <td>{{$streek->name}}</td>
                        <td>
							@if($streek->image != "")
							<img height="50" width="50" src="{{STREEKS_IMAGE_URL.$streek->image }}" />
							@else 
							<img height="50" width="50" src="{{WEBSITE_FRONT_IMG_URL.'logo.png' }}" />
							@endif
						</td>
						<td>{{streek_status[$streek->status]}}</td>
                        <td><a href='{{route("Users.detailHistoryStreeks","$streek->streek_id")}}' class="btn btn-info" title="View"> <span class="fa fa-eye"> </span></a> </td>
                     </tr>
					  @endforeach
					  @else
							<tr>
								<td colspan="8" class="alignCenterClass text-center"> {{ trans("Record not found.") }}</td>
							</tr>
					  @endif 
               </table>
               
            </div>
         </div>
      </div>
   </div>


</section>

@stop
