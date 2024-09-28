@extends('admin.layouts.default')
@section('content')
<section class="content-header">
   <h1>
      View Active Streeks
   </h1>
   <br>
   <ol class="breadcrumb">
      <li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
      <li><a href="{{ route($modelName.'.index')}}">{{ $sectionName }}</a></li>
      <li class="active">View Active Streeks</li>
   </ol>
</section>
<br>
<section class="content">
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
                        <th width="15%">{{ trans("Thum bnail Icon") }}</th>
						<th width="15%">{{ trans("Status") }}</th>
                        <th width="25%">{{ trans("Action") }}</th>
                     </tr>
                  </thead>
                  <tbody id="powerwidgets">
					  <?php  $number  =  1;  ?> 
						@if(!$streeks->isEmpty())
					  @foreach ($streeks as $streek )
                     <tr class="items-inner">
                        <td>{{ $number++ }}</td>
                        <td>{{$streek->streek_id}}</td>
                        <td>{{$streek->name}}</td>
                        <td><img height="50" width="50" src="{{STREEKS_IMAGE_URL.$streek->image }}" /></td>
						  <td>{{streek_status[$streek->status]}}</td>
                        <td><a href='{{route("Users.detailActiveStreeks","$streek->streek_id")}}' class="btn btn-info" title="View"> <span class="fa fa-eye"> </span></a> </td>
                     </tr>
					 @endforeach
					 @else
							<tr>
								<td colspan="8" class="alignCenterClass"> {{ trans("Record not found.") }}</td>
							</tr>
						@endif 
                  </tbody>
               </table>
               
            </div>
         </div>
      </div>
   </div>
</section>
@stop