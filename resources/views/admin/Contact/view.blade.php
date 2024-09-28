@extends('admin.layouts.default')

@section('content')
<section class="content-header">
	<h1>
		{{ trans("View Contact") }} 
	</h1>
	<ol class="breadcrumb">
		<!-- <li class="top-btn"><a class="btn btn-primary" href="{{URL::previous()}}">Back</a></li> -->
		<li><a href="{{route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li><a href='{{ route("$modelName.index")}}'>Contact Us Enquiry</a></li>
		<li class="active">{{ trans("View Contact") }}</li>
	</ol>
</section>
<section class="content"> 
	<div class="box">
		<div class="box-body">
			<div class="box-header with-border">
				<h3 class="box-title">Contact Info</h3>				
			</div>	
			<div class="row">		
				<div class="col-md-12 col-sm-6">		
					<div id="info1"></div>						 						
					<table class="table table-striped table-responsive"> 
						<tbody>
						<tr>
							<th width="30%" class="text-right">{{ trans("Name") }}</th>
							<td data-th='{{ trans("Name") }}'>{{ $model->name }}</td>
						</tr>
						<tr>
							<th width="30%" class="text-right">{{ trans("Email") }}</th>
							<td data-th='{{ trans("Email") }}'>{{ $model->email }}</td>
						</tr>
						<tr>
							<th width="30%" valign="top" class="text-right">{{ trans("Message") }}</th>
							<td data-th='{{ trans("Message") }}'>{!! nl2br($model->message) !!}</td>
						</tr>
						<tr>
							<th width="30%" class="text-right">{{ trans("Created") }}</th>
							<td data-th='{{ trans("Created") }}'>{{ date(Config::get("Reading.date_format") , strtotime($model->created_at)) }}</td>
						</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- View contact detail end here -->
<!-- reply section start here -->
<div class="box box-warning "> 
	<div class="row pad">
		<div class="col-md-9 col-sm-8" id="reply">	
			<div class="mws-panel-header">
				<span>
					<i class="fa fa-exclamation-circle "  title= "Message will be attached in email"></i>
					{{ trans("Reply")}}
				</span>
			</div>
			<br>
			<div class="mws-panel-body no-padding dataTables_wrapper">
				<span class="contactMsg"></span>
				{{ Form::open(['role' => 'form','url'=>route("$modelName.reply","$modelId"),'class' => 'mws-form']) }}
				<div class="mws-form-inline">
					<!-- <div class="mws-form-row">
						<div class="mws-form-message info">{{ trans("Message will be attached in email") }}</div>
					</div> -->
					<div class="mws-from-row contactMessageBox">
						{{  Form::label('body', trans("Message"), ['class' => 'mws-form-label']) }}
						{{ Form::textarea("message",'', ['id' => 'body','rows' => 5,'cols'=>80,'class'=>'form-control contactHeight','required']) }}
					</div>
					<div class="error-message help-inline">
						{{ $errors->first('message') }}
					</div>
				</div>
			</div>
			<div class="clearfix">
				<br />
				<div class="mws-button-row">
					<input type="submit" value='{{ trans("Reply") }}' class="btn btn-danger">
					<a href="{{Request::url()}}" class="btn btn-primary"><i class=\"icon-refresh\"></i> {{ trans("Reset") }} </a>
					
					<a href="{{route($modelName.'.index')}}" class="btn btn-info"><i class=\"icon-refresh\"></i> {{ trans('Cancel')  }}</a>
				</div>
			</div>
			{{ Form::close() }}
		</div>
	</div>
</div>
<style>
	
</style>
@stop
