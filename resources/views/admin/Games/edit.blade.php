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
					<!-- <div class="form-group <?php echo ($errors->first('name')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('name', trans("Name").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('name',$model->name, ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('name'); ?>
								</div>
							</div>
						</div>
					</div>  -->
					<div class="form-group <?php echo ($errors->first('question')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('question', trans("Question").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('question',$model->question, ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('question'); ?>
								</div>
							</div>
						</div>
					</div>   
					<div class="form-group <?php echo ($errors->first('option_one')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('option_one', trans("Option One").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('option_one',$model->option_one, ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('option_one'); ?>
								</div>
							</div>
						</div>
					</div>  
					<div class="form-group <?php echo ($errors->first('option_two')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('option_two', trans("Option Two").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('option_two',$model->option_two, ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('option_two'); ?>
								</div>
							</div>
						</div>
					</div>  
					<!-- <div class="form-group <?php echo ($errors->first('answerhint')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('answerhint', trans("Answer Hint").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('answerhint',$model->answerhint, ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('answerhint'); ?>
								</div>
							</div>
						</div>
					</div> -->

					<?php $current_time =  strtotime("now");
                            $game_end_time =  strtotime($model->end_time);
                            ?>
							
					 <!-- @if($game_end_time  < $current_time)
					<div class="form-group <?php echo ($errors->first('answer')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('answer', trans("Release Answer").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
						<br>
							<label class="radio-inline">
							<input type="radio"  id="option_one" name="answer" value="option_one"  {{ ($model->answer=="option_one")? "checked" : "" }} > <b>Option One</b></label>
							<label class="radio-inline">
							<input type="radio" id="option_two" name="answer" value="option_two" {{ ($model->answer=="option_two")? "checked" : "" }} ><b>Option Two</b></label>
						</div>
					</div>
					@endif  -->
					
					@if($model->status < 1)
						<div class="form-group <?php echo ($errors->first('start_time')?'has-error':''); ?>">
							<div class="mws-form-row " >
								{!! Html::decode( Form::label('start_time', trans("Game Release Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text("start_time",$model->start_time, ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'start_time'] ) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('start_time'); ?>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group <?php echo ($errors->first('end_time')?'has-error':''); ?>">
							<div class="mws-form-row " >
								{!! Html::decode( Form::label('end_time', trans("Game Start Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text("end_time",$model->end_time, ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'end_time' ] ) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('end_time'); ?>
									</div>
								</div>
							</div>
						</div>
					@else
						<div class="form-group <?php echo ($errors->first('start_time')?'has-error':''); ?>">
							<div class="mws-form-row " >
								{!! Html::decode( Form::label('start_time', trans("Game Release Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text("start_time",$model->start_time, ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'','readonly'=>'readonly'] ) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('start_time'); ?>
									</div>
								</div>
							</div>
						</div>
					
						<div class="form-group <?php echo ($errors->first('end_time')?'has-error':''); ?>">
							<div class="mws-form-row " >
								{!! Html::decode( Form::label('end_time', trans("Game Start Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text("end_time",$model->end_time, ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'','readonly'=>'readonly' ] ) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('end_time'); ?>
									</div>
								</div>
							</div> 
						</div>
						
					@endif
					
					<div class="form-group <?php echo $errors->first('hint') ? 'has-error' : ''; ?>">
						{!! Html::decode( Form::label('hint',trans("Hint").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::textarea("hint",$model->hint, ['class' => 'form-control textarea_resize','id' => 'conditions' ,"rows"=>2,"cols"=>2]) }}
								<span class="error-message descriptionTypeError help-inline">
									<?php echo $errors->first('hint') ? $errors->first('hint') : ''; ?>
								</span>
							</div>
						{{-- <script>
							var conditions = 
							CKEDITOR.replace('conditions', {
							extraAllowedContent: 'div',
							height: 300
							
							});
							
						</script> --}}
					</div>	

					<div class="form-group <?php echo ($errors->first('option_one_image')?'has-error':''); ?>">
						<div class="mws-form-row">

							{!! HTML::decode( Form::label('option_one_image', trans("Option One Image").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::file('option_one_image', ['class' => '' ,'accept'=>"image/*" ,'data-type'=>'image','id'=>"option_one_image"]) }}
								<p id="error1" style="display:none; color:#FF0000;">
									Invalid Image Format! Image Format Must Be JPG, JPEG OR PNG .
									</p>
									<p id="error2" style="display:none; color:#FF0000;">
									Maximum File Size Limit is 10MB.
									</p>
									@if($model->option_one_image != "")	
										<br />
										<img height="50" width="50" src="{{ GAME_OPTION_IMAGE_URL .$model->option_one_image }}" />
									@endif
								<div class="error-message help-inline">
									<?php echo $errors->first('option_one_image'); ?>
								</div>
							</div>
						</div>
					</div> 
					<div class="form-group <?php echo ($errors->first('option_two_image')?'has-error':''); ?>">
						<div class="mws-form-row">

							{!! HTML::decode( Form::label('option_two_image', trans("Option Two Image").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::file('option_two_image', ['class' => '' ,'accept'=>"image/*" ,'data-type'=>'image','id'=>"option_two_image"]) }}
								<p id="error1" style="display:none; color:#FF0000;">
									Invalid Image Format! Image Format Must Be JPG, JPEG OR PNG .
									</p>
									<p id="error2" style="display:none; color:#FF0000;">
									Maximum File Size Limit is 10MB.
									</p>
									@if($model->option_two_image != "")	
										<br />
										<img height="50" width="50" src="{{ GAME_OPTION_IMAGE_URL .$model->option_two_image }}" />
									@endif
								<div class="error-message help-inline">
									<?php echo $errors->first('option_two_image'); ?>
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
	$(function () {
       $('#start_time').datetimepicker({ format: 'YYYY-MM-DD HH:mm:ss'
	   										,minDate:new Date()
											,maxDate:new Date('{{$model->end_time}}')
												});
       $('#end_time').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss',
		minDate:new Date(),
   		useCurrent: false 
   });
       $("#start_time").on("dp.change", function (e) {
           $('#end_time').data("DateTimePicker").minDate(e.date);
       });
       $("#end_time").on("dp.change", function (e) {
           $('#start_time').data("DateTimePicker").maxDate(e.date);
       });
   });

	 </script>
@stop
