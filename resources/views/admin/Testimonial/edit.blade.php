@extends('admin.layouts.default')
@section('content') 
{{ Html::script('js/admin/bootstrap-multiselect.js') }}
{{ Html::style('css/admin/bootstrap-multiselect.css') }}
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
					<div class="form-group <?php echo ($errors->first('name')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('name', trans("Name").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('name',$model->name, ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('name'); ?>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group <?php echo $errors->first('description') ? 'has-error' : ''; ?>">
						{!! Html::decode( Form::label('description',trans("Description").'<span class="requireRed"> *  </span>', ['class' => 'mws-form-label'])) !!}
						<div class="mws-form-item">
							{{ Form::textarea("description",$model->description, ['class' => 'form-control textarea_resize','id' => 'description' ,"rows"=>3,"cols"=>3]) }}
							<span class="error-message descriptionTypeError help-inline">
							<?php echo $errors->first('description') ? $errors->first('description') : ''; ?>
							</span>
						</div>
						<script>
							var description = 
							CKEDITOR.replace('description', {
							extraAllowedContent: 'div',
							height: 300
							});
							
						</script>
					</div>
					
					<div class="form-group
						<div class="mws-form-row">
							{!! HTML::decode( Form::label('image', trans("Image").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::file('image', ['class' => '' ,'accept'=>"image/*" ,'data-type'=>'image']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('image'); ?>
									</div>
									@if($model->image != "")	
										<br />
										<img height="50" width="50" src="{{ $model->image }}" />
									@endif
								</div>
							</div>
						</div>
					</div> 

			</div>
			<div class="mws-button-row mt-10">
				<input type="submit" value="{{ trans('Save') }}" class="btn btn-danger">
				<a href='{{ route("$modelName.edit",$model->id)}}' class="btn btn-primary reset_form"><i class=\"icon-refresh\"></i> {{ trans('Clear') }}</a>
				<a href="{{ route($modelName.'.index') }}" class="btn btn-info"><i class=\"icon-refresh\"></i> {{ trans('Cancel')  }}</a>
			</div>
			{{ Form::close() }} 
		</div>
	</div>  
</section>
<style>
	.help-inline{
	 color:red;
	 }
	 .error-message{
	 color:red;
	 }
 </style>
 <style>
	 .datetimepicker{ position: relative; }
 </style>
 <script>
	 jQuery(document).ready(function(){
		 $('#start_time').datetimepicker({
			 format: 'YYYY-MM-DD hh:mm',
		 
		 }); 
		 $('#end_time').datetimepicker({
			 format: 'YYYY-MM-DD hh:mm',
		 
		 }); 
		 
		 
	 });
	 </script>
@stop
