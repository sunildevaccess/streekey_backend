@extends('admin.layouts.default')
@section('content') 

<meta name="csrf-token" content="{{ csrf_token() }}" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />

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
			{{ Form::open(['role' => 'form','route' => "$modelName.add",'class' => 'mws-form','enctype'=>'multipart/form-data','files' => true,"autocomplete"=>"off"]) }}
			<div class="row">
				<div class="col-md-6">
				<div class="form-group <?php echo ($errors->first('id')?'has-error':''); ?>">
						<!-- <div class="mws-form-row">
						{!! Html::decode( Form::label('id', trans("Id").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('id','', ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('id'); ?>
								</div>
							</div>
						</div> -->
					</div>
					<div class="form-group <?php echo ($errors->first('name')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('name', trans("Name").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('name','', ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('name'); ?>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group <?php echo ($errors->first('entry_fee')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('entry_fee', trans("Entry Fee").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('entry_fee','', ['class' => 'form-control small','maxlength'=>"10",'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('entry_fee'); ?>
								</div>
							</div>
						</div>
					</div>
					<!-- <div class="form-group <?php echo ($errors->first('entry_coins')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('entry_coins', trans("Entry Coins").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('entry_coins','', ['class' => 'form-control small','maxlength'=>"10",'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('entry_coins'); ?>
								</div>
							</div>
						</div>
					</div> -->
					<div class="form-group <?php echo ($errors->first('minimum_users')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('minimum_users', trans("Minimum Users").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('minimum_users','', ['class' => 'form-control small','maxlength'=>"10",'id'=>'minimum_users','oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('minimum_users'); ?>
								</div> 
							</div>
						</div>
					</div>
					<div class="form-group <?php echo ($errors->first('maximum_users')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('maximum_users', trans("Maximum Users").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('maximum_users','', ['class' => 'form-control small' ,'id'=>'maximum_users','maxlength'=>"10",'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
								<div class="error-message help-inline maximum_users">
									<?php echo $errors->first('maximum_users'); ?>
								</div>
							</div>
						</div>
					</div>
					<!-- <div class="form-group <?php echo ($errors->first('admin_cut')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('admin_cut', trans("Admin Cut (%)").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('admin_cut','', ['class' => 'form-control small','maxlength'=>"10",'pattern'=>"^\d*(\.\d{0,2})?$"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('admin_cut'); ?>
								</div>
							</div>
						</div>
					</div> -->
					<div class="form-group <?php echo ($errors->first('publish_date_time')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('publish_date_time', trans("Publish Date").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('publish_date_time','', ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('publish_date_time'); ?>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group <?php echo ($errors->first('live_date_time')?'has-error':''); ?>" id="live_date" >
						<div class="mws-form-row">
						{!! Html::decode( Form::label('live_date_time', trans("Live Date").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('live_date_time','', ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('live_date_time'); ?>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group <?php echo ($errors->first('number_of_contest')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('number_of_contest', trans("Number of Contest/Games").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('number_of_contest','', ['class' => 'form-control small','id'=>'number_of_contest','maxlength'=>"10",'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('number_of_contest'); ?>
								</div>
							</div>
						</div>
					</div>
					{{-- <div class="form-group <?php echo ($errors->first('paid_position')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('paid_position', trans("Paid Position").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('paid_position','', ['class' => 'form-control small','maxlength'=>"10",'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('paid_position'); ?>
								</div>
							</div>
						</div>
					</div> --}}
					{!! Html::decode( Form::label('paid_position', trans("Paid Positions").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
					<div class=" project_detailSection">	
						<div class="projectDetailsInnerSection ace_left_sec" >
							<table  >
								<tr >
									<td width="300px">
										<div class="form-group <?php echo ($errors->first('position')) ? 'has-error' : ''; ?>">
											{!! Html::decode( Form::label('position', trans("position").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
											<div class="mws-form-item">
												{{ Form::text('data[1][position]',1,['class'=>'form-control payout','readonly'=>'readonly','oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
												<div class="error-message help-inline">
													<?php echo $errors->first('position'); ?>
												</div>
											</div>
										</div>
									</td>
							
									<td width="300px">
										<div class="form-group <?php echo ($errors->first('amount')) ? 'has-error' : ''; ?>">
											{!! Html::decode( Form::label('amount', trans("Amount").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
											<div class="mws-form-item">
												{{ Form::text('data[1][amount]','',['class'=>'form-control','maxlength'=>"10", 'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');" , 'required'=>'required']) }}
												<div class="error-message help-inline">
													<?php echo $errors->first('amount'); ?>
												</div>
											</div>
										</div>
									</td>
									<td style="padding-top: 23px;" width="300px">
										<div class="form-group">
										
											<input type="hidden" name="count" value="1" id="add_more_count">
											<a href="javascript:void(0);" id="addMore" class="btn btn-primary add_new_btn add_more_new_supp" value="Add More">Add More</a> 
										</div>
									</td>
								</tr>
							</table>
						</div>
					</div>
					<div class="form-group <?php echo ($errors->first('image')?'has-error':''); ?>">
						<div class="mws-form-row">

							{!! HTML::decode( Form::label('image', trans("Icon").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::file('image', ['class' => '' ,'accept'=>"image/*" ,'data-type'=>'image','id'=>"picture"]) }}
								<p id="error1" style="display:none; color:#FF0000;">
									Invalid Image Format! Image Format Must Be JPG, JPEG OR PNG .
									</p>
									<p id="error2" style="display:none; color:#FF0000;">
									Maximum File Size Limit is 10MB.
									</p>
								<div class="error-message help-inline">
									<?php echo $errors->first('image'); ?>
								</div>
							</div>
						</div>
					</div>
					{{-- <div class="form-group <?php echo ($errors->first('streek_games')?'has-error':''); ?>" >

						<div class="mws-form-row ">
							{!! Html::decode( Form::label('streek_games', trans("Select Games").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::select("streek_games[]",$streek_games,'', ['class' => 'form-control selectpicker','id'=>'streek_games','multiple' ,'data-live-search'=>"true",'data-max-options'=>"3"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('streek_games'); ?>
								</div>
							</div>
						</div>
					</div> --}}
					{{-- <div class="form-group">
						<button id="addMoreGame" class="btn btn-primary add_new_btn add_more_new_supp" value="Add More Game">Add More Game</button> 
					</div> --}}
					<div class="form-group <?php echo $errors->first('description') ? 'has-error' : ''; ?>">
						{!! Html::decode( Form::label('description',trans("Description").'<span class="requireRed"> *  </span>', ['class' => 'mws-form-label'])) !!}
						<div class="mws-form-item">
							{{ Form::textarea("description",'', ['class' => 'form-control textarea_resize','id' => 'description' ,"rows"=>3,"cols"=>3]) }}
							<span class="error-message descriptionTypeError help-inline">
							<?php echo $errors->first('description') ? $errors->first('description') : ''; ?>
							</span>
						</div>
						<script>
							var description = 
							CKEDITOR.replace('description', {
							extraAllowedContent: 'div',
							height: 300,
							autoParagraph: false , // Disable automatic <p> wrapping
							enterMode: CKEDITOR.ENTER_BR, // Insert <br> instead of <p> tags
							shiftEnterMode: CKEDITOR.ENTER_BR,
							autoParagraph: false, // Disable automatic paragraph creation
							allowedContent: true, // Allow all content without modification
							fillEmptyBlocks: false, // Prevent CKEditor from filling empty blocks with &nbsp;
							});
							
						</script>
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
	
<!-- Modal add game -->
<div id="addGamemodel" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Add Game</h4>
      </div>
      <div class="modal-body">
       <div class="box-body">
			{{ Form::open(['role' => 'form','url' => '','class' => 'mws-form','id'=>'addGameform','files' => true,"autocomplete"=>"off"]) }}
			<div class="row">
				<div class="col-md-6">	
					<div class="form-group <?php echo ($errors->first('name')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('name', trans("Name").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('name','', ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('name'); ?>
								</div>
							</div>
						</div>
					</div> 
					<div class="form-group <?php echo ($errors->first('question')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('question', trans("Question").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('question','', ['class' => 'form-control small']) }}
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
								{{ Form::text('option_one','', ['class' => 'form-control small']) }}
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
								{{ Form::text('option_two','', ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('option_two'); ?>
								</div>
							</div>
						</div>
					</div> 
					{{-- <div class="form-group <?php echo ($errors->first('answerhint')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('answerhint', trans("Answer Hint").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('answerhint','', ['class' => 'form-control small']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('answerhint'); ?>
								</div>
							</div>
						</div>
					</div>    --}}
					{{-- <div class="form-group <?php echo ($errors->first('start_time')?'has-error':''); ?>">
						<div class="mws-form-row " >
							{!! Html::decode( Form::label('start_time', trans("Start Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text("start_time",'', ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'start_time'] ) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('start_time'); ?>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group <?php echo ($errors->first('end_time')?'has-error':''); ?>">
						<div class="mws-form-row " >
							{!! Html::decode( Form::label('end_time', trans("End Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text("end_time",'', ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'end_time'] ) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('end_time'); ?>
								</div>
							</div>
						</div>
					</div> --}}
					<div class="form-group <?php echo $errors->first('hint') ? 'has-error' : ''; ?>">
						{!! Html::decode( Form::label('conditions',trans("Hint").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::textarea("hint",'', ['class' => 'form-control textarea_resize','id' => 'conditions' ,"rows"=>2,"cols"=>2]) }}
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
				</div>
			</div>
			<div class="mws-button-row">
				<input type="button" value="{{ trans('Save') }}" onclick="storeGame();" class="btn btn-danger">
				
			</div>
			{{ Form::close() }} 
		</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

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
<script type="text/javascript">
	$(document).ready(function() {
		$('select').selectpicker();
	});
	$(function () {
       $('#publish_date_time').datetimepicker({ format: 'YYYY-MM-DD HH:mm:ss',minDate:new Date() });
			$('#live_date_time').datetimepicker({
				format: 'YYYY-MM-DD HH:mm:ss',
				minDate:new Date(),
				useCurrent: false 
		});
       $("#publish_date_time").on("dp.change", function (e) {
		//    $('#live_date').show();
           $('#live_date_time').data("DateTimePicker").minDate(e.date);
       });
       $("#live_date_time").on("dp.change", function (e) {
           $('#publish_date_time').data("DateTimePicker").maxDate(e.date);
       });
   });
	

	jQuery(document).ready(function(){
		$("#maximum_users").keyup(function(){
			var maximum_users = 	$('#maximum_users').val();
			var minimum_users = 	$('#minimum_users').val()

			// alert(maximum_users)
			// alert(minimum_users)

			if (parseInt(minimum_users) >= parseInt(maximum_users)){
				$(".maximum_users").html('Maximum user should be greater than minimum users');
			}else{
				$(".maximum_users").html('');
			}
		});
	});

	// jQuery(document).ready(function(){
	// 	$("#maximum_users").keyup(function(){
	// 		var maximum_users = 	$('#maximum_users').val();
	// 		var numItems = $('.payout').length
		

	// 		alert(numItems)
			

	// 		// if (parseInt(minimum_users) >= parseInt(maximum_users)){
	// 		// 	$(".maximum_users").html('Maximum user should be greater than minimum users');
	// 		// }else{
	// 		// 	$(".maximum_users").html('');
	// 		// }
	// 	});
	// });







$('#addMore').click(function(){
    var count = $('#add_more_count').val();
	var new_count = parseInt(count)+parseInt(1);
	var maximum_users = 	$('#maximum_users').val();
	if (parseInt(count) >= parseInt(maximum_users)){
		toastr.error('Paid Positions should not be greater than maximum users');
	}else{	
		
		$.ajax({
			url: '{{ URL("admin/streeks/add-more-payout") }}',
			type:'post',
			
			data: {
				"_token": "{{ csrf_token() }}",
				"offset": new_count
				},
			async : false,
			success: function(r){
				if(r ) {
					$('#add_more_count').val(new_count);
					$('.project_detailSection').append(r);
				}else{
					alert('There is an error please try again.')
				}
				$('#loader_img').hide();
			}
		});
	}
});

function removeSection(id) {
	bootbox.confirm("Are you sure want to remove this?",
	function(result){
		if(result){
			$('.projectDetailsInnerSection_'+id).remove();
		}
	});
}


//tarun
$('#number_of_contest').on('input', function() {
	var gamevalue = $(this).val()
});




// jQuery(document).ready(function($) {
//     if (window.jQuery().datetimepicker) {
//         $('#publish_date_time').datetimepicker({
//             // Formats
//             // follow MomentJS docs: https://momentjs.com/docs/#/displaying/format/
//             format: 'DD-MM-YYYY HH:mm:ss',

//             // Your Icons
//             // as Bootstrap 4 is not using Glyphicons anymore
//             icons: {
//                 time: 'fa fa-clock-o',
//                 date: 'fa fa-calendar',
//                 up: 'fa fa-chevron-up',
//                 down: 'fa fa-chevron-down',
//                 previous: 'fa fa-chevron-left',
//                 next: 'fa fa-chevron-right',
//                 today: 'fa fa-check',
//                 clear: 'fa fa-trash',
//                 close: 'fa fa-times'
//             }
//         });
//     }
// });


function assignCategory() {
	//$('#myModal').trigger("reset");

	$('#myModal').modal('show');
	//$("#add_category_form input[name=product_id]").val($product_id);
	//$('#myModal').modal('hide');
}
	</script>


<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	{{ Form::open(['role' => 'form','url' => '','class' => 'mws-form','files'=>'true','id'=>'add_category_form']) }}
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="exampleModalLabel">Category Modal</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">	
						<div class="form-group <?php echo ($errors->first('name')?'has-error':''); ?>">
							<div class="mws-form-row">
							{!! Html::decode( Form::label('name', trans("Name").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('name','', ['class' => 'form-control small']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('name'); ?>
									</div>
								</div>
							</div>
						</div> 
						<div class="form-group <?php echo ($errors->first('question')?'has-error':''); ?>">
							<div class="mws-form-row">
							{!! Html::decode( Form::label('question', trans("Question").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('question','', ['class' => 'form-control small']) }}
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
									{{ Form::text('option_one','', ['class' => 'form-control small']) }}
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
									{{ Form::text('option_two','', ['class' => 'form-control small']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('option_two'); ?>
									</div>
								</div>
							</div>
						</div> 
						<div class="form-group <?php echo ($errors->first('answerhint')?'has-error':''); ?>">
							<div class="mws-form-row">
							{!! Html::decode( Form::label('answerhint', trans("Answer Hint").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('answerhint','', ['class' => 'form-control small']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('answerhint'); ?>
									</div>
								</div>
							</div>
						</div>   
						<div class="form-group <?php echo ($errors->first('answer')?'has-error':''); ?>">
							<div class="mws-form-row">
							{!! Html::decode( Form::label('answer', trans("Answer").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
							<br>
								<label class="radio-inline">
								<input type="radio"  id="option_one" name="answer" value="option_one"> <b>Option One</b></label>
								<label class="radio-inline">
								<input type="radio" id="option_two" name="answer" value="option_two"><b>Option Two</b></label>
							</div>
						</div>  
						<div class="form-group <?php echo ($errors->first('start_time')?'has-error':''); ?>">
							<div class="mws-form-row " >
								{!! Html::decode( Form::label('start_time', trans("Start Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text("start_time",'', ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'start_time'] ) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('start_time'); ?>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group <?php echo ($errors->first('end_time')?'has-error':''); ?>">
							<div class="mws-form-row " >
								{!! Html::decode( Form::label('end_time', trans("End Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text("end_time",'', ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'end_time'] ) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('end_time'); ?>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group <?php echo $errors->first('hint') ? 'has-error' : ''; ?>">
							{!! Html::decode( Form::label('conditions',trans("Hint").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::textarea("hint",'', ['class' => 'form-control textarea_resize','id' => 'conditions' ,"rows"=>2,"cols"=>2]) }}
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
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				<button type="submit"  class="btn btn-primary">Save</button>
			</div>
		</div>
	</div>
	{{ Form::close() }}
</div>

<script>
 $('#number_of_contest').on('input', function() {
            var gameValue = $('#number_of_contest').val();
  			
  $('.selectpicker').selectpicker({
      maxOptions:gameValue
  });

});

	 $("#addMoreGame").click(function(e) {
		 e.preventDefault();
		 $('#addGamemodel').modal('show');
		 $("#addGameform").trigger("reset" );        		 
   })



   	function storeGame(){
		$('.help-inline').removeClass('error');
		$('.help-inline').html('');
		var dataString = $("#addGameform").serialize();
		$.ajax({
			url: '{{ url("admin/games/store-new-game") }}',
			type:'post',
			data: dataString,
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: function(r){
				console.log(r);
				error_array 	= 	JSON.stringify(r);
				data			=	JSON.parse(error_array);
				if(data['success'] == 1) {
					$.each(data['errors'],function(index,html){
						$("input[name = "+index+"]").next().addClass('error');
						$("input[name = "+index+"]").next().html(html);
						});
				}else{
					 myArr = JSON.parse(r);
					$('.selectpicker').append('<option value="'+myArr.game_id+'">'+myArr.game_name+'</option>');
					 $('.selectpicker').selectpicker("refresh");
					$("#addGameform").trigger("reset" );
					 $('#addGamemodel').modal('hide');
					toastr.success('Game has been added successfully');
				}
			}
		});
	
	}
	
	$(function () {
       $('#start_time').datetimepicker({ format: 'YYYY-MM-DD HH:mm:ss',});
       $('#end_time').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss',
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
<script>
// $('input[type="submit"]').prop("disabled", true);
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