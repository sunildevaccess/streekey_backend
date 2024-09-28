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
					<div class="form-group <?php echo ($errors->first('designation')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('designation', trans("Designation	").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('designation',$model->designation, ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('designation'); ?>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group
						<div class="mws-form-row">
							{!! HTML::decode( Form::label('image', trans("Image").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::file('image', ['class' => '' ,'accept'=>"image/*" ,'data-type'=>'image','id'=>"picture"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('image'); ?>
								</div>
								<p id="error1" style="display:none; color:#FF0000;">
								Invalid Image Format! Image Format Must Be JPG, JPEG OR PNG .
								</p>
								<p id="error2" style="display:none; color:#FF0000;">
								Maximum File Size Limit is 10MB.
								</p>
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

<script>
	$('input[type="submit"]').prop("disabled", false);
	var a=0;
	//binds to onchange event of your input field
	$('#picture').bind('change', function() {
	if ($('input:submit').attr('disabled',false)){
		$('input:submit').attr('disabled',true);
		}
	var ext = $('#picture').val().split('.').pop().toLowerCase();
		if ($.inArray(ext, ['gif','png','jpg','jpeg']) == -1){
			$('#error1').slideDown("slow");
			$('#error2').slideUp("slow");
			a=0;
		}else{
			var picsize = (this.files[0].size);
			if (picsize > 10000000){
			$('#error2').slideDown("slow");
			a=0;
			}else{
			a=1;
			$('#error2').slideUp("slow");
			}
			$('#error1').slideUp("slow");
			if (a==1){
				$('input:submit').attr('disabled',false);
				}
		}
	});
		 </script>
@stop
