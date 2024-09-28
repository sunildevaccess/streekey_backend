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
		<li><a href="{{ route('Cms.index')}}">{{ $sectionName }}</a></li>
		<li class="active">Edit {{ $sectionNameSingular }}</li>
	</ol>
</section>
<br>
<section class="content">
	<div class="box">
		<div class="box-body">
			<div class="row">
				<div class="col-md-6">
                {{ Form::open(['role' => 'form','url' => 'admin/cms-manager/edit-cms/'.$adminCmspage->id,'files' => true,'class' => 'mws-form']) }}
					<div class="mws-panel-body no-padding tab-content">
						<!-- <div class="form-group <?php echo ($errors->first('name')?'has-error':''); ?>">
							<div class="mws-form-row">
								{!! Html::decode( Form::label('name',trans("Page Name").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('name','', ['class' => 'form-control']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('name'); ?>
									</div>
								</div>
							</div>
						</div> -->
						<div class="form-group <?php echo ($errors->first('title')) ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('title', trans("Title").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('title',$adminCmspage->title, ['class' => 'form-control']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('title'); ?>
								</div>
							</div>
						</div>
						<div class="form-group <?php echo ($errors->first('en_name')?'has-error':''); ?>">
							<div class="mws-form-row">
								{!! Html::decode( Form::label('name',trans("Name").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('name',$adminCmspage->name, ['class' => 'form-control']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('name'); ?>
									</div>
								</div>
							</div>
						</div>
						
						<div class="form-group <?php echo $errors->first('description') ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('description',trans("Description").'<span class="requireRed"> *  </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::textarea("description",$adminCmspage->description, ['class' => 'form-control textarea_resize','id' => 'description' ,"rows"=>3,"cols"=>3]) }}
								<span class="error-message descriptionTypeError help-inline">
								<?php echo $errors->first('description') ? $errors->first('description') : ''; ?>
								</span>
							</div>
							<script>
								var description = 
								CKEDITOR.replace('description', {
								extraAllowedContent: 'div',
								height: 300,
								extraPlugins: 'uploadimage,image2',
								filebrowserUploadUrl : '<?php echo URL::to('base/uploder'); ?>',
								filebrowserUploadMethod: 'form',
										// filebrowserImageWindowWidth : '640',
										// filebrowserImageWindowHeight : '480',
										enterMode : CKEDITOR.ENTER_BR
								});
								
							</script>
						</div>
						<div class="form-group <?php echo ($errors->first('image')?'has-error':''); ?>">
						<div class="mws-form-row">

						{!! HTML::decode( Form::label('image', trans("Icon").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::file('image', ['class' => '' ,'accept'=>"image/*" ,'data-type'=>'image']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('image'); ?>
								</div>
							</div>
							@if($adminCmspage->image != "")	
										<br />
									<img height="50" width="50" src="{{CMS_IMAGE_URL.$adminCmspage->image }}" />
							@endif


						</div>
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
						<div class="mws-button-row">
							<input type="submit" value="{{ trans('Save') }}" class="btn btn-danger">
							<a href='{{ url("admin/cms-manager/edit-cms",$adminCmspage->id)}}' class="btn btn-primary"><i class=\"icon-refresh\"></i> {{ trans('Reset')  }}</a>
							<a href="{{URL::to('admin/cms-manager')}}" class="btn btn-info"><i class=\"icon-refresh\"></i> {{ trans('Cancel')  }}</a>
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