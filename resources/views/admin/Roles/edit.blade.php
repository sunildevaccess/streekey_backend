@extends('admin.layouts.default')

@section('content')
<!-- CKeditor start here-->
<!-- CKeditor ends-->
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
		    <div class="row">
				<div class="col-md-6">
					
					{{ Form::open(['role' => 'form','url' =>  route("$modelName.edit",$model->id),'class' => 'mws-form', 'files' => true,"autocomplete"=>"off"]) }}
					<div class="mws-panel-body no-padding tab-content"> 
						
						<div class=" form-group <?php echo ($errors->first('role')?'has-error':''); ?>">
							<div class="mws-form-row">
							{!! Html::decode( Form::label('role', trans("Role").'<span class="requireRed">*  </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('role',$model->role,  ['class' => 'form-control']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('role'); ?>
									</div>
								</div>
							</div>
						</div> 
						
						<div class=" form-group <?php echo ($errors->first('modules')?'has-error':''); ?>">
							<div class="mws-form-row">
							{!! Html::decode( Form::label('modules', trans("Select modules").'<span class="requireRed">* </span>', ['class' => 'mws-form-label'])) !!}
							
								<div class="mws-form-item">
								@foreach($modules as $key=>$value)
									<label>{{ Form::checkbox('modules[]',$key,in_array($key, @explode(',', $model->modules)) ? true : false) }} &nbsp {{ $value }}</label>
									<br/>
								
								@endforeach
									<div class="error-message help-inline">
										<?php echo $errors->first('modules'); ?>
									</div>
								</div>
							</div>
						</div> 
						
						
						<div class="mws-button-row">
							<input type="submit" value="{{ trans('Save') }}" class="btn btn-danger">
							<a href='{{ route("$modelName.edit",$model->id)}}' class="btn btn-primary reset_form"><i class=\"icon-refresh\"></i> {{ trans('Clear') }}</a>
							<a href="{{ route($modelName.'.index') }}" class="btn btn-info"><i class=\"icon-refresh\"></i> {{ trans('Cancel')  }}</a>
						</div>
					</div>
					{{ Form::close() }} 
				</div>
			</div>
		</div>
	</div>
</section>
<style>
	.textarea_resize {
		resize: vertical;
	}
</style>
@stop
