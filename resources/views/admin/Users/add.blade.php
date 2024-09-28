@extends('admin.layouts.default')
@section('content') 

<section class="content-header">
	<h1>
		Add New {{ $sectionNameSingular }}
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li><a href="{{ route($modelName.'.index')}}">{{ $sectionName }}</a></li>
		<li class="active">Add New {{ $sectionNameSingular }}</li>
	</ol>
</section>
<br>
<section class="content"> 
	<div class="box">
		<div class="box-body">
			{{ Form::open(['role' => 'form','route' => "$modelName.add",'class' => 'mws-form', 'files' => true,"autocomplete"=>"off"]) }}
			<div class="row">
				<div class="col-md-6">	
					<div class="form-group <?php echo ($errors->first('username')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('username', trans("Username").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('username','', ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('username'); ?>
								</div>
							</div>
						</div>
					</div> 
					<div class="form-group <?php echo ($errors->first('first_name')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('first_name', trans("First Name").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('first_name','', ['class' => 'form-control small']) }}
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
								{{ Form::text('last_name','', ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('last_name'); ?>
								</div>
							</div>
						</div>
					</div>  
					
					<div class="form-group <?php echo ($errors->first('email')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('email', trans("Email").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('email','', ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('email'); ?>
								</div>
							</div>
						</div>
					</div> 
					<div class="form-group <?php echo ($errors->first('mobile_number')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('mobile_number', trans("Mobile Number").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('mobile_number','', ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('mobile_number'); ?>
								</div>
							</div>
						</div>
					</div> 
					<div class="form-group <?php echo ($errors->first('password')) ? 'has-error' : ''; ?>">
						{!! Html::decode( Form::label('password', trans("Password").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
						<div class="mws-form-item">
							{{ Form::password('password',['class'=>'userPassword form-control']) }}
							<div class="error-message help-inline">
								<?php echo $errors->first('password'); ?>
							</div>
						</div>
					</div>
					<div class="form-group <?php echo ($errors->first('confirm_password')) ? 'has-error' : ''; ?>">
						{!! Html::decode( Form::label('confirm_password', trans("Confirm Password").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
						<div class="mws-form-item">
							{{ Form::password('confirm_password',['class'=>'form-control']) }}
							<div class="error-message help-inline">
								<?php echo $errors->first('confirm_password'); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="mws-button-row">
				<input type="submit" value="{{ trans('Save') }}" class="btn btn-danger">
				<a href="{{ route($modelName.'.add')}}" class="btn btn-primary reset_form"><i class=\"icon-refresh\"></i> {{ trans('Clear') }}</a>
				<a href="{{ route($modelName.'.index') }}" class="btn btn-info"><i class=\"icon-refresh\"></i> {{ trans('Cancel')  }}</a>
			</div>
			{{ Form::close() }} 
		</div>
	</div>  	
</section>
@stop

<style>
   .help-inline{
	color:red;
    }
    .error-message{
	color:red;
    }
</style>