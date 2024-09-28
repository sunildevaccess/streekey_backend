@extends('admin.layouts.default')
@section('content')
<!-- CKeditor ends-->
<!-- CKeditor ends-->
<section class="content-header">
	<h1>
		Edit {{ $sectionNameSingular }}
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li><a href="{{ route('Banners.index')}}">{{ $sectionName }}</a></li>
		<li class="active">Edit {{ $sectionNameSingular }}</li>
	</ol>
</section>
<br>
<section class="content">
	<div class="box">
		<div class="box-body">
			<div class="row">
				<div class="col-md-6">
                {{ Form::open(['role' => 'form','url' => 'admin/banners/edit-banner-images/'.$ImageSlider->id,'class' => 'mws-form', 'files' => true]) }}
					<div class="mws-panel-body no-padding tab-content">
					<div class="form-group <?php echo ($errors->first('title')) ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('title', trans("Title").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('title',$ImageSlider->title, ['class' => 'form-control']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('title'); ?>
								</div>
							</div>
						</div>
					
					<div class="form-group <?php echo ($errors->first('image')?'has-error':''); ?>">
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
									Maximum File Size Limit is 3MB.
									</p>
								@if($ImageSlider->image != "")	
									<br />
									<img height="50" width="50" src="{{ $ImageSlider->image }}" />
								@endif
							</div>
						</div>
					</div> 
						
						<div class="mws-button-row">
							<input type="submit" value="{{ trans('Save') }}" class="btn btn-danger">
							<a href='{{ route("Banners.edit",$ImageSlider->id)}}'  class="btn btn-primary"><i class=\"icon-refresh\"></i> {{ trans('Reset')  }}</a>
							<a href="{{URL::to('admin/banners')}}" class="btn btn-info"><i class=\"icon-refresh\"></i> {{ trans('Cancel')  }}</a>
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
		if (picsize > 3000000){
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