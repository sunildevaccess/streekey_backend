@extends('admin.layouts.default')
@section('content')
<!-- CKeditor ends-->
<!-- CKeditor ends-->
<section class="content-header">
	<h1>
        Update Delete Policy
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li class="active">Update Delete Policy</li>
	</ol>
</section>
<br>
<section class="content">
	<div class="box">
		<div class="box-body">
			<div class="row">
				<div class="col-md-6">
                {{ Form::open(['role' => 'form','url' => 'admin/delete-policy-update','files' => true,'class' => 'mws-form']) }}
					<div class="mws-panel-body no-padding tab-content">
		
						<div class="form-group <?php echo ($errors->first('title')) ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('title', trans("Title").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('title',$data->title, ['class' => 'form-control']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('title'); ?>
								</div>
							</div>
						</div>
						
						<div class="form-group <?php echo $errors->first('description') ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('description',trans("Description").'<span class="requireRed"> *  </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::textarea("description",$data->description, ['class' => 'form-control textarea_resize','id' => 'description' ,"rows"=>3,"cols"=>3]) }}
								<span class="error-message descriptionTypeError help-inline">
								<?php echo $errors->first('description') ? $errors->first('description') : ''; ?>
								</span>
							</div>
						</div>
					
						<div class="mws-button-row">
							<input type="submit" value="{{ trans('Save') }}" class="btn btn-danger">
						</div>
					</div>
					{{ Form::close() }} 
				</div>
			</div>
		</div>
	</div>
</section>

<script>
    CKEDITOR.replace('description', {
    extraAllowedContent: 'div',
    height: 300,
    extraPlugins: 'uploadimage,image2',
    filebrowserUploadUrl: '<?php echo URL::to('base/uploder'); ?>',
    filebrowserUploadMethod: 'form',
    enterMode: CKEDITOR.ENTER_BR,
    // on: {
    //     fileUploadRequest: function(evt) {
    //         var xhr = evt.data.fileLoader.xhr;
    //         var formData = new FormData();
    //         var file = evt.data.fileLoader.file;

    //         // Add the uploaded file and CSRF token to the form data
    //         formData.append('upload', file);
    //         var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    //         formData.append('_token', token);

    //         // Send the form data
    //         xhr.send(formData);

    //         // Stop the default request behavior
    //         evt.stop();
    //     }
    // }
});

								
</script>
@stop