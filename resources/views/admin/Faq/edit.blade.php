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
                {{ Form::open(['role' => 'form','url' => 'admin/faqs-manager/edit-faqs/'.$faq->id,'class' => 'mws-form']) }}
					<div class="mws-panel-body no-padding tab-content">
					<div class="form-group <?php echo ($errors->first('question')?'has-error':''); ?>">
							<div class="mws-form-row">
								{!! Html::decode( Form::label('question',trans("Question").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('question',$faq->question, ['class' => 'form-control']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('question'); ?>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group <?php echo $errors->first('answer') ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('answer',trans("Answer").'<span class="requireRed"> *  </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::textarea("answer",$faq->answer, ['class' => 'form-control textarea_resize','id' => 'answer' ,"rows"=>3,"cols"=>3]) }}
								<span class="error-message descriptionTypeError help-inline">
								<?php echo $errors->first('answer') ? $errors->first('answer') : ''; ?>
								</span>
							</div>
							<script>
								var answer = 
								CKEDITOR.replace('answer', {
								extraAllowedContent: 'div',
								height: 300
								});
								
							</script>
						</div>
						
						
						<div class="mws-button-row">
							<input type="submit" value="{{ trans('Save') }}" class="btn btn-danger">
							<a href='{{ route("$modelName.edit",$faq->id)}}'  class="btn btn-primary"><i class=\"icon-refresh\"></i> {{ trans('Reset')  }}</a>
							<a href="{{URL::to('admin/faqs-manager')}}" class="btn btn-info"><i class=\"icon-refresh\"></i> {{ trans('Cancel')  }}</a>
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