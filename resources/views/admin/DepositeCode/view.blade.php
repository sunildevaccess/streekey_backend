@extends('admin.layouts.default')
@section('content')
<section class="content-header">
	<h1>
		View Detail
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li><a href="{{ route('Deposite.list')}}">{{ $sectionName }}</a></li>
		<li class="active">View Detail</li>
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
								<th width="30%" class="text-right txtFntSze">Name : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($model->name) ? $model->name :'' }}</td>
							</tr>
                            <tr>
								<th width="30%" class="text-right txtFntSze">Code : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($model->code) ? $model->code :'' }}</td>
							</tr>
                            <tr>
								<th width="30%" class="text-right txtFntSze">Bound Percentage : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($model->bouns_percentage) ? $model->bouns_percentage .'%' :'' }}</td>
							</tr>
							<tr>
								<th width="30%" class="text-right txtFntSze">End Date : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($model->end_date) ? $model->end_date  :'' }}</td>
							</tr>
                            <tr>
								<th width="30%" class="text-right txtFntSze">Description : </th>
								<td data-th='Name' class="txtFntSze">{{ isset($model->description) ? $model->description :'' }}</td>
							</tr>
                            <tr>
								<th width="30%" class="text-right txtFntSze">status : </th>
								<td data-th='Name' class="txtFntSze">
                                @if($model->status == 1)
								<span class="label label-success">{{ trans("Activated") }}</span>
								@elseif($model->status == 2)
								<span class="label label-danger">{{ trans("Expired") }}</span>
								@elseif($model->status == 3)
								<span class="label label-danger">{{ trans("Deleted") }}</span>
								@else
								<span class="label label-warning">{{ trans("Deactivated") }}</span>
								@endif
                                </td>
							</tr>
                            <tr>
								<th width="30%" class="text-right txtFntSze">Created At : </th>
								<td data-th='Name' class="txtFntSze">{{ date(Config::get('Reading.date_format'), strtotime($model->created_at)) }}</td>
							</tr>

						</tbody> 
					</table>
				</div>
			</div>
		</div>
	</div>
</section>

@stop