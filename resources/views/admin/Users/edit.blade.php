@extends('admin.layouts.default')
@section('content') 
<section class="content-header">
	<h1>
		Edit {{ $sectionNameSingular }}
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li><a href="{{ route($modelName.'.index')}}">{{ $sectionName }}</a></li>
		<li class="active">Edit {{ $sectionNameSingular }}</li>
	</ol>
</section>

<br>
<section class="content"> 
	<div class="box">
		<div class="box-body">
			{{ Form::open(['role' => 'form','url' =>  route("$modelName.edit",$model->id),'class' => 'mws-form', 'files' => true,"autocomplete"=>"off"]) }}
			<div class="row">
				<div class="col-md-6">	
						<div class="form-group <?php echo ($errors->first('first_name')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('first_name', trans("First Name").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('first_name',$model->first_name, ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('first_name'); ?>
								</div>
							</div>
						</div>
					</div>   
					<div class="form-group <?php echo ($errors->first('last_name')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('last_name', trans("Last Name").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('last_name',$model->last_name, ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('last_name'); ?>
								</div>
							</div>
						</div>
					</div>  
					 
					<div class="form-group <?php echo ($errors->first('mobile_number')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('mobile_number', trans("Mobile Number").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('mobile_number',$model->mobile_number, ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('mobile_number'); ?>
								</div>
							</div>
						</div>
					</div> 
					<div class="form-group <?php echo ($errors->first('email')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('email', trans("Email").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('email',$model->email, ['class' => 'form-control small','readonly'=>'readonly']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('email'); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="mws-button-row">
				<input type="submit" value="{{ trans('Save') }}" class="btn btn-danger">
				<a href='{{ route("$modelName.edit",$model->id)}}' class="btn btn-primary reset_form"><i class=\"icon-refresh\"></i> {{ trans('Clear') }}</a>
				<a href="{{ route($modelName.'.index') }}" class="btn btn-info"><i class=\"icon-refresh\"></i> {{ trans('Cancel')  }}</a>
			</div>
			{{ Form::close() }} 
		</div>
	</div>  
</section>
@stop
