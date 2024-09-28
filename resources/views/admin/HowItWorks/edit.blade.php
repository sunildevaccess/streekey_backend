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
                {{ Form::open(['role' => 'form','url' => 'admin/how-it-works/edit-how-it-works/'.$HowItWorks->id,'class' => 'mws-form', 'files' => true]) }}
					<div class="mws-panel-body no-padding tab-content">
					<div class="form-group <?php echo ($errors->first('title')) ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('title', trans("Title").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('title',$HowItWorks->title, ['class' => 'form-control']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('title'); ?>
								</div>
							</div>
						</div>
						<div class="form-group <?php echo ($errors->first('en_name')?'has-error':''); ?>">
							<div class="mws-form-row">
								{!! Html::decode( Form::label('name',trans("Name").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('name',$HowItWorks->name, ['class' => 'form-control']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('name'); ?>
									</div>
								</div>
							</div>
						</div>
						
						<div class="form-group <?php echo $errors->first('description') ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('description',trans("Description").'<span class="requireRed"> *  </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::textarea("description",$HowItWorks->description, ['class' => 'form-control textarea_resize','id' => 'description' ,"rows"=>3,"cols"=>3]) }}
								<span class="error-message descriptionTypeError help-inline">
								<?php echo $errors->first('description') ? $errors->first('description') : ''; ?>
								</span>
							</div>
							<script>
								var description = 
								CKEDITOR.replace('description', {
								extraAllowedContent: 'div',
								height: 300,
								filebrowserUploadUrl : '<?php echo URL::to('base/uploder'); ?>',
										// filebrowserImageWindowWidth : '640',
										// filebrowserImageWindowHeight : '480',
										enterMode : CKEDITOR.ENTER_BR
								});
								
							</script>
						</div>
					
						<!-- <div class="form-group <?php echo ($errors->first('meta_title')) ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('meta_title', trans("Meta Title").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('meta_title','', ['class' => 'form-control']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('meta_title'); ?>
								</div>
							</div>
						</div>
						<div class="form-group <?php echo ($errors->first('meta_description')) ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('meta_description', trans("Meta Description").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('meta_description','', ['class' => 'form-control']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('meta_description'); ?>
								</div>
							</div>
						</div>
						<div class="form-group <?php echo ($errors->first('meta_keywords')) ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('meta_keywords', trans("Meta Keywords").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('meta_keywords','', ['class' => 'form-control']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('meta_keywords'); ?>
								</div>
							</div>
						</div> -->
						<div class="form-group <?php echo ($errors->first('image')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! HTML::decode( Form::label('image', trans("Image").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::file('image', ['class' => '' ,'accept'=>"image/*" ,'data-type'=>'image']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('image'); ?>
								</div>
								@if($HowItWorks->image != "")	
									<br />
									<img height="50" width="50" src="{{ $HowItWorks->image }}" />
								@endif
							</div>
						</div>
					</div> 
						
						<div class="mws-button-row">
							<input type="submit" value="{{ trans('Save') }}" class="btn btn-danger">
							<a href='{{ route("$modelName.edit",$HowItWorks->id)}}'  class="btn btn-primary"><i class=\"icon-refresh\"></i> {{ trans('Reset')  }}</a>
							<a href="{{URL::to('admin/how-it-works')}}" class="btn btn-info"><i class=\"icon-refresh\"></i> {{ trans('Cancel')  }}</a>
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
	$('.colorpicker').colorpicker();
</script>
@stop