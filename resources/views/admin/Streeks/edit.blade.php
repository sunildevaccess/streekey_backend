@extends('admin.layouts.default')
@section('content') 
<meta name="csrf-token" content="{{ csrf_token() }}" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

<section class="content-header">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />

<style>

div#addGamemodel .modal-dialog{margin-top: 210px;}
div#editGamemodel .modal-dialog{margin-top: 0px;}

</style>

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

					<div class="form-group <?php echo ($errors->first('id')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('id', trans("Unique Id").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('id',$model->id, ['class' => 'form-control small','readonly' => 'true']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('id'); ?>
								</div>
							</div>
						</div>
					</div>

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
					
						

	 				<div class="form-group <?php echo ($errors->first('entry_fee')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('entry_fee', trans("Entry Fee").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('entry_fee',$model->entry_fee, ['class' => 'form-control small','maxlength'=>"10",'readonly'=>"readonly",'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');",'disabled' => 'disabled']) }}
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
								{{ Form::text('entry_coins',$model->entry_coins, ['class' => 'form-control small','maxlength'=>"10",'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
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
								{{ Form::text('minimum_users',$model->minimum_users, ['class' => 'form-control small','maxlength'=>"10",'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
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
								{{ Form::text('maximum_users',$model->maximum_users, ['id'=>'maximum_users','maxlength'=>"10",'class' => 'form-control small','oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('maximum_users'); ?>
								</div>
							</div>
						</div>
					</div>
					<!-- <div class="form-group <?php echo ($errors->first('admin_cut')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('admin_cut', trans("Admin Cut(%)").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('admin_cut',$model->admin_cut, ['class' => 'form-control small','maxlength'=>"10",'pattern'=>"^\d*(\.\d{0,2})?$"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('admin_cut'); ?>
								</div>
							</div>
						</div>
					</div> -->

					<?php  $streek_status =  DB::table('streeks')->where('id',$model->id)->pluck('status')->first();
					//	print_r($streek_status); die;
					?>
					@if($streek_status >1)
						<div class="form-group <?php echo ($errors->first('publish_date&time')?'has-error':''); ?>">
							<div class="mws-form-row">
							{!! Html::decode( Form::label('publish_date_time', trans("Publish Date").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('publish_date_time',$model->publish_date_time, ['class' => 'form-control small','readonly'=>'readonly']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('publish_date_time'); ?>
									</div>
								</div>
							</div>
						</div>
						@else
						<div class="form-group <?php echo ($errors->first('publish_date&time')?'has-error':''); ?>">
							<div class="mws-form-row">
							{!! Html::decode( Form::label('publish_date_time', trans("Publish Date").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('publish_date_time',$model->publish_date_time, ['class' => 'form-control small']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('publish_date_time'); ?>
									</div>
								</div>
							</div>
						</div>
					@endif
					@if($streek_status >2)
						
						<div class="form-group <?php echo ($errors->first('live_date&time')?'has-error':''); ?>">
							<div class="mws-form-row">
							{!! Html::decode( Form::label('live_date_time', trans("Live Date").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('live_date_time',$model->live_date_time, ['class' => 'form-control small','readonly'=>'readonly']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('live_date_time'); ?>
									</div>
								</div>
							</div>
						</div>

					@else
						<div class="form-group <?php echo ($errors->first('live_date&time')?'has-error':''); ?>">
							<div class="mws-form-row">
							{!! Html::decode( Form::label('live_date_time', trans("Live Date").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::text('live_date_time',$model->live_date_time, ['class' => 'form-control small']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('live_date_time'); ?>
									</div>
								</div>
							</div>
						</div>
					@endif

					<div class="form-group <?php echo ($errors->first('number_of_contest')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('number_of_contest', trans("Number of Contest/Games").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('number_of_contest',$model->number_of_contest, ['class' => 'form-control small','readonly','oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');",'disabled' => 'disabled']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('number_of_contest'); ?>
								</div>
							</div>
						</div>
					</div>
					{{-- <div class="form-group <?php echo ($errors->first('paid_position')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('paid_position', trans("Position Paid").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('paid_position',$model->paid_position, ['class' => 'form-control small','oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('paid_position'); ?>
								</div>
							</div>
						</div>
					</div> --}}
					{!! Html::decode( Form::label('paid_position', trans("Paid Positions").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
					<div class="project_detailSection">
						<?php $i = 0;?>
						@if(!$attribute->isEmpty())
						@foreach($attribute as $order)
						<?php $i++;?>
						<div class="projectDetailsInnerSection_<?php echo $i;?> ace_left_sec" >
							<table  >
								<tr >
									<td width="300px">
										<div class="form-group <?php echo ($errors->first('position')) ? 'has-error' : ''; ?>">
											{!! Html::decode( Form::label('position', trans("position").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
											<div class="mws-form-item">
												{{ Form::text('data['.$i.'][position]',isset($order->position) ? $order->position :'',['class'=>'form-control','oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');",'readonly'=>'readonly']) }}
												<div class="error-message help-inline">
													<?php echo $errors->first('position'); ?>
												</div>
											</div>
										</div>
									</td>
									@if($model->status <= 2)

									<td width="300px">
										<div class="form-group <?php echo ($errors->first('amount')) ? 'has-error' : ''; ?>">
											{!! HTML::decode( Form::label('amount', trans("amount").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
											<div class="mws-form-item">
												{{ Form::text('data['.$i.'][amount]',isset($order->amount) ? $order->amount :'',['class'=>'form-control','maxlength'=>"10", 'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');" ,'required'=>'required']) }}
												<div class="error-message help-inline">
													<?php echo $errors->first('amount'); ?>
												</div>
											</div>
										</div>
									</td>
									@else
									<td width="300px">
										<div class="form-group <?php echo ($errors->first('amount')) ? 'has-error' : ''; ?>">
											{!! HTML::decode( Form::label('amount', trans("amount").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
											<div class="mws-form-item">
												{{ Form::text('data['.$i.'][amount]',isset($order->amount) ? $order->amount :'',['class'=>'form-control','maxlength'=>"10", 'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');" ,'required'=>'required','readonly'=> "readonly"]) }}
												<div class="error-message help-inline">
													<?php echo $errors->first('amount'); ?>
												</div>
											</div>
										</div>
									</td>
									@endif
									@if($model->status <= 2)
										@if($i == 1)
										<td style=" padding-top: 20px;" width="300px">
											<div class="form-group">
												<a href="javascript:void(0);" id="addMore" class="btn btn-primary add_new_btn" value="Add More">Add More</a>
											</div>
											
										</td>
										@else
										
										<td style=" padding-top: 20px;" width="300px">
											<div class="form-group">
												<input type="hidden" name="data[<?php echo $i;?>][entryID]" id="entryID_<?php echo $i;?>" value="{{$order->id}}">
												<?php if($i !=1){?>
												<a href="javascript:void(0);" class="btn btn-danger position-right" onclick="removeTableEntry('<?php echo $i;?>')" id="remove_'+new_count+'">Remove</a>
												<?php } ?>
										</td>
										@endif
									@endif
								</tr>
							</table >
						</div>			
						@endforeach
							<input type="hidden" name="count" value="<?php echo $i;?>" id="add_more_count" >
						@else
							<div class="projectDetailsInnerSection">
								<table  >
									<tr >
									<td width="300px">
										<div class="form-group <?php echo ($errors->first('position')) ? 'has-error' : ''; ?>">
											{!! Html::decode( Form::label('position', trans("position").'<span class="requireRed">  </span>', ['class' => 'mws-form-label','oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"])) !!}
											<div class="mws-form-item">
												{{ Form::text('data[1][position]','',['class'=>'form-control']) }}
												<div class="error-message help-inline">
													<?php echo $errors->first('position'); ?>
												</div>
											</div>
										</div>
									</td>
									<td width="300px">
											<div class="form-group <?php echo ($errors->first('amount')) ? 'has-error' : ''; ?>">
												{!! HTML::decode( Form::label('amount', trans("amount").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
												<div class="mws-form-item">
													{{ Form::text('data[1][amount]','',['class'=>'form-control','maxlength'=>"10", 'oninput'=>"this.value=this.value.replace(/[^0-9]/g,'');"]) }}
													<div class="error-message help-inline">
														<?php echo $errors->first('amount'); ?>
													</div>
												</div>
											</div>
										</td>
										{{-- <td style=" padding-top: 23px;" width="300px">
											<div class="form-group">
												<input type="hidden" name="count" value="1" id="add_more_count">
												<a href="javascript:void(0);" id="addMore" class="btn btn-primary add_new_btn add_more_new_supp" value="Add More">Add More</a> 
											</div>
										</td> --}}
									</tr>
								</table>
							</div>
							<input type="hidden" name="count" value="1" id="add_more_count" >
							@endif	
						
					</div>
					<div class="form-group <?php echo ($errors->first('image')?'has-error':''); ?>">
						<div class="mws-form-row">

						{!! HTML::decode( Form::label('image', trans("Icon").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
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
					{{-- <div class="form-group <?php echo ($errors->first('streek_games')?'has-error':''); ?>" >
						<div class="mws-form-row " >
							{!! Html::decode( Form::label('streek_games', trans("Select Games").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item" id="refresh">
								{{ Form::select("streek_games[]",$streek_games,$games, ['min'=>'2','class' => 'form-control selectpicker','id'=>'streek_games','multiple','data-live-search'=>"true",'data-max-options'=>"$model->number_of_contest"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('streek_games'); ?>
								</div>
							</div>
							
						</div>
					</div> --}}
					
					
					<div class="form-group <?php echo $errors->first('description') ? 'has-error' : ''; ?>">
						{!! Html::decode( Form::label('description',trans("Description").'<span class="requireRed"> *  </span>', ['class' => 'mws-form-label'])) !!}
						<div class="mws-form-item">
							{{ Form::textarea("description",$model->description, ['class' => 'form-control textarea_resize','id' => 'description' ,"rows"=>3,"cols"=>3]) }}
							<span class="error-message descriptionTypeError help-inline">
							<?php echo $errors->first('description') ? $errors->first('description') : ''; ?>
							</span>
						</div>
						<script>
							  var description = CKEDITOR.replace('description', {
								extraAllowedContent: 'div',
								height: 300,
								enterMode: CKEDITOR.ENTER_BR, // No <p> tags, use <br> instead
								shiftEnterMode: CKEDITOR.ENTER_BR, 
								autoParagraph: false, // Disable auto-paragraph creation
								fillEmptyBlocks: false, // Avoid auto-filling empty blocks with &nbsp;
								allowedContent: true // Retain all HTML formatting as entered
							});
							
						</script>
					</div>
				</div> 
			</div>
			<div class="mws-button-row mt-10">

				<input type="submit" value="{{ trans('Save') }}" class="btn btn-danger" id="submit_form">


				<a href='{{ route("$modelName.edit",$model->id)}}' class="btn btn-primary reset_form"><i class=\"icon-refresh\"></i> {{ trans('Clear') }}</a>
				<a href="{{ route($modelName.'.index') }}" class="btn btn-info"><i class=\"icon-refresh\"></i> {{ trans('Cancel')  }}</a>
			</div>
			{{ Form::close() }} 
		</div>
	</div> 



	

		<div class="row" style="margin-top: 20px">
			<div class="col-md-6">
			<div class="box-body">
				<div class="box-header with-border">
					<h3 class="box-title">Streek Games (number of contest :{{$model->number_of_contest}})</h3>
				</div>
				<div class="row">
					<div class="col-md-12 col-sm-6">
				
																		
						<table class="table table-striped table-responsive">
							<thead  class="thead-dark">
								<tr>
									
									<th>{{ trans("Sr.") }}</th>
									<th>{{ trans("Question") }}</th>
									<th>{{ trans("Game Start Date & Time") }}</th> 
									<th>{{ trans("Action") }}</th>
								</tr>
							</thead>
							<?php  $number  =  1;  ?> 
								@foreach ($streek_games as $game )		
								<tr class="items-inner">
									
									
									<td>{{$number++}}</td>
									{{-- <td data-th='Email'>{{ substr($game->question,0,50) }}</td> --}}
									<td data-th='Email'>{{ $game->question}}</td>
									<td>{{$game->end_time}}</td> 
									
									<td> 

									@if($game->status <= 0)
									<a title="Click To Remove" href='{{route("Streeks.RemoveGame",array($game->id,$model->id))}}' data-confirm = 'Are you sure?' class="btn btn-Danger btn-small status_any_item"><i class="fa fa-times-circle" style="font-size:32px;color:red"></i>
									</a> 
									@endif
									</td>
								</tr>

								@endforeach
						</table>
					
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-6">
			<div class="box-body">
				<div class="box-header with-border">
					<div class="form-group">
						<div class="col-md-10">
						<h3 class="box-title">Available Games</h3>
					</div>
						<div class="col-md-2">
						<button id="addMoreGame" class="btn btn-primary add_new_btn add_more_new_supp" value="Add More Game">Add More Game</button> 
					</div>
					</div>
					
				</div>
				<div class="row">
					<div class="col-md-12 col-sm-6">
				
																	
					<table class="table table-striped table-responsive">
						<thead  class="thead-dark">
							<tr>
								<th>{{ trans("Sr.") }}</th>
								<th>{{ trans("Question") }}</th>
								 <th>{{ trans("Game Start Date & Time") }}</th> 
								<th>{{ trans("Action") }}</th>
							</tr>
						</thead>
						<?php  $number  =  1;  ?> 
							@foreach ($allgames as $game )		  
							<tr class="items-inner">
								<td>{{$number++}}</td>
								{{-- <td data-th='Email'>{{ substr($game->question,0,50) }}</td> --}}
								<td data-th='Email'>{{ $game->question}}</td>
								<td>{{$game->end_time}}</td> 
								
								<td>
									<?php  $added_game = DB::table('streeks_games')->where('streek_id',$model->id)->count('id'); ?>
								<button id="editGameTime" onclick="editgametime({{ $game->id }},{{ $model->id }},'{{$game->start_time}}','{{$game->end_time}}','{{$model->number_of_contest}}','{{$added_game}}')" class="btn btn-success" title="Click To Add Game"><span class="fa fa-check"> </span></button>
								</td>
							</tr>

							@endforeach
					</table>
					
					</div>
				</div>
			</div>
		</div>
	</div>


<!-- Modal add game -->
<div id="addGamemodel" class="modal fade" role="dialog">
  <div class="modal-dialog modal-dialog-centered">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Add Game</h4>
      </div>
      <div class="modal-body">
       <div class="box-body">
			{{ Form::open(['role' => 'form','url' => '','class' => 'mws-form','id'=>'addGameform','files' => true,"autocomplete"=>"off",'enctype'=>'multipart/form-data']) }}
			<div class="row">
				<div class="col-md-12">	
				
					<div class="form-group <?php echo ($errors->first('question')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('question', trans("Question").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::textarea("question",'', ['class' => 'form-control textarea_resize','id' => 'question' ,"rows"=>5,"cols"=>2]) }}

								<!-- {{ Form::text('question','', ['class' => 'form-control small','maxlength'=>"500"]) }} -->
								<div class="error-message help-inline">
									<?php echo $errors->first('question'); ?>
								</div>
							</div>
						</div>
					</div>   
					
					<div class="form-group <?php echo ($errors->first('option_one')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('option_one', trans("Option A").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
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
						{!! Html::decode( Form::label('option_two', trans("Option B").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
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
					 <div class="form-group <?php echo ($errors->first('start_time')?'has-error':''); ?>">
						<div class="mws-form-row " >
							{!! Html::decode( Form::label('start_time', trans("Game Released Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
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
							{!! Html::decode( Form::label('end_time', trans("Game Start Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text("end_time",'', ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'end_time'] ) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('end_time'); ?>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group <?php echo $errors->first('hint') ? 'has-error' : ''; ?>">
						{!! Html::decode( Form::label('hint',trans("Hint").'<span class="requireRed">  </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::textarea("hint",'', ['class' => 'form-control textarea_resize','id' => 'hint' ,"rows"=>2,"cols"=>2]) }}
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

					<div class="form-group <?php echo ($errors->first('option_one_image') ? 'has-error' : ''); ?>">
						<div class="mws-form-row">

							{!! HTML::decode( Form::label('option_one_image', trans("Option One Image").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::file('option_one_image', ['class' => '' ,'accept'=>"image/*" ,'data-type'=>'image','id'=>"option_one_image"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('option_one_image'); ?>
								</div>
								<p id="error1" style="display:none; color:#FF0000;">
									Invalid Image Format! Image Format Must Be JPG, JPEG OR PNG .
								</p>
								<p id="error2" style="display:none; color:#FF0000;">
									Maximum File Size Limit is 10MB.
								</p>
							</div>
						</div>
					</div>
					<div class="form-group <?php echo ($errors->first('option_two_image') ? 'has-error' : ''); ?>">
						<div class="mws-form-row">

							{!! HTML::decode( Form::label('option_two_image', trans("Option Two Image").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::file('option_two_image', ['class' => '' ,'accept'=>"image/*" ,'data-type'=>'image','id'=>"option_two_image"]) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('option_two_image'); ?>
								</div>
								<p id="error1" style="display:none; color:#FF0000;">
									Invalid Image Format! Image Format Must Be JPG, JPEG OR PNG .
								</p>
								<p id="error2" style="display:none; color:#FF0000;">
									Maximum File Size Limit is 10MB.
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="mws-button-row">
				<input type="button" value="{{ trans('Save') }}" onclick="storeGame();" class="btn btn-danger storeGame">
				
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

<script src="https://cdn.socket.io/4.5.0/socket.io.min.js" integrity="sha384-7EyYLQZgWBi67fBtVxw60/OWl1kjsfrPFcaU0pp0nAh+i8FD068QogUvg85Ewy1k" crossorigin="anonymous"></script> 

 <script>

	var socket = io.connect("https://streekey.devtechnosys.tech:17150")
	socket.on("connect", () => {
		console.log(socket.id); // x8WIv7-mJelg7on_ALbx
	});

	$(document).ready(function() {
		$('select').selectpicker();
		
	});
	$(function () {
       $('#publish_date_time').datetimepicker({ format: 'YYYY-MM-DD HH:mm:ss',});
       $('#live_date_time').datetimepicker({
		format: 'YYYY-MM-DD HH:mm:ss',
   		useCurrent: false 
   });
//    $('#publish_date_time').data("DateTimePicker").maxDate('{{$model->publish_date_time}}');
		$('#live_date_time').data("DateTimePicker").minDate('{{$model->publish_date_time}}');
		$("#publish_date_time").on("dp.change", function (e) {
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
			
			if (parseInt(minimum_users) >= parseInt(maximum_users)){
				$(".maximum_users").html('Maximum user should be greater than minimum users');
			}else{
				$(".maximum_users").html('');
			}
		});
	});
	 </script>
	 <script type="text/javascript">

	$('#addMore').click(function(){
		var maximum_users = 	$('#maximum_users').val();
		var count = $('#add_more_count').val();
		var new_count = parseInt(count)+parseInt(1);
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
	
	
	
	function removeTableEntry(id) {
		bootbox.confirm("Are you sure want to remove this?",
		function(result){
			if(result){
				$('#loader_img').show();
				var entID = $('#entryID_'+id).val();
				$.ajax({
					url: '{{ URL("admin/streeks/delete-more-payout") }}',
					type:'post',
					data:{'id':entID},
					data: {
						"_token": "{{ csrf_token() }}",
						'id':entID
						},
					async : false,
					success: function(r){
						if(r == 1) {
							$('.projectDetailsInnerSection_'+id).remove();
						}else{
							alert('There is an error please try again.')
						}
						$('#loader_img').hide();
					}
				});	
			}
		});
	}	

	 $("#addMoreGame").click(function(e) {
		 e.preventDefault();
		 $('#addGamemodel').modal({backdrop: 'static', keyboard: false}, 'show');
		 $("#addGameform").trigger("reset" );
		           		 
   })

   	function storeGame(){
		$('.help-inline').removeClass('error');
		$('.help-inline').html('');
		var saveButton = $(".storeGame");  
		saveButton.prop('disabled', true);
		// var dataString = $("#addGameform").serialize(); 

		var form = document.getElementById("addGameform");
		var formData = new FormData(form);
		
		$.ajax({
			url: '{{ url("admin/games/store-new-game") }}', 
			type:'post',
			data: formData,
			contentType: false,
			processData: false,
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: function(r){
				error_array 	= 	JSON.stringify(r);
				data			=	JSON.parse(error_array);
				if(data['success'] == 1) {
					$.each(data['errors'],function(index,html){
						
						$('textarea#'+index).next().html(html);
						$("input[name = "+index+"]").next().addClass('error');
						$("input[name = "+index+"]").next().html(html);
					
					});

					saveButton.prop('disabled', false);
				}else{
					 myArr = JSON.parse(r);
					
					// $('.selectpicker').append('<option value="'+myArr.game_id+'">'+myArr.game_name+'</option>');
				
					//  $('.selectpicker').selectpicker("refresh");
					// $("#refresh").load(location.href+" #refresh>*","");

					// $('.selectpicker').selectpicker('refresh');
					// $("#addGameform").trigger("reset" );
					//  $('#addGamemodel').modal('hide');
					 location.reload();
					// toastr.success('Game has been added successfully');

				}
			}
			
		});
	
	}



		
	$(function () {
        $('#start_time').datetimepicker({ 
		    format: 'YYYY-MM-DD HH:mm:ss',
		    minDate:new Date(),
			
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



// $(function () {
//   $('#streek_games').selectpicker();
//   var gameValue = $('#streek_games').val();
// 	var count_elements = gameValue.length;

// 	alert(count_elements);

// });

// $("#streek_games").click(function(){   // 1st
// 	var gameValue = $('#streek_games').val();
// 	var count_elements = gameValue.length;

// 	alert(count_elements);



    
// });
		// $('#streek_games').on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) { 	
		// 	var gameValue = $('#streek_games').val();
		// 		var count_elements=0;
		// 		if(gameValue==null){
		// 		count_elements = 0;
		// 		}else{
		// 		count_elements = gameValue.length;
		// 		}
		// 		if((count_elements < {{$model->number_of_contest}})){
		// 			toastr.error('Please select minimum '+ {{$model->number_of_contest}} + ' Game');
		// 			$("#submit_form").attr('disabled',true);
		// 		}else{
		// 			$("#submit_form").attr('disabled',false);
		// 		}	
		// });

// $("#editGameTime").click(function() {
// 	alert('ssss');
// 	$("#editGamemodel").modal('show');
// })		

$(function () {
	$('#start_time_game').datetimepicker({ format: 'YYYY-MM-DD HH:mm:ss',minDate:new Date()});
	$('#end_time_game').datetimepicker({
	format: 'YYYY-MM-DD HH:mm:ss',
	minDate:new Date(),
	useCurrent: true 
});


	$("#start_time_game").on("dp.change", function (e) {
		$('#end_time_game').data("DateTimePicker").minDate(e.date);
	});
	$("#end_time_game").on("dp.change", function (e) {
		$('#start_time_game').data("DateTimePicker").maxDate(e.date);
		
	});


		// $('#start_time_game').data("DateTimePicker").minDate('{{$model->publish_date_time}}');
		// $('#end_time_game').data("DateTimePicker").minDate('{{$model->publish_date_time}}');
		// $("#start_time_game").on("dp.change", function (e) {
		// 	$('#end_time_game').data("DateTimePicker").minDate(e.date);
		// });
		// $("#start_time_game").on("dp.change", function (e) {
		// 	$('#end_time_game').data("DateTimePicker").maxDate(e.date);
		// });
});



function editgametime(game_id,streek_id,start_time,end_time,number_of_contest,added_game){
			$('#editGameform')[0].reset();

		if(parseInt(added_game)>=parseInt(number_of_contest)){
			toastr.error('Limit reached to add games in this streek.');
		}else{
			$("#editGamemodel").modal().reset;
			$('#game_id').val(game_id);
			$('#streek_id').val(streek_id);
			$('#start_time_game').val(start_time);
			$('#end_time_game').val(end_time); 
			$('#number_of').val(number_of_contest);

			$("#editGamemodel").modal('show');
		}
	}
	

   	// function storeGameTime(){
	// 	var dataString = $("#editGameform").serialize();
	// 	$.ajax({
	// 		url: '{{ url("admin/games/change-time") }}',
	// 		type:'post',
	// 		data: dataString,
	// 		headers: {
	// 			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	// 		},
	// 		success: function(r){
				
	// 			error_array 	= 	JSON.stringify(r);
	// 			data			=	JSON.parse(error_array);
	// 			if(data['success'] == '1') {
	// 				toastr.success('Invalid Request.');
	// 			}else{
    //                 location.reload();
	// 				$('#editGamemodel').modal('hide');
	// 				toastr.success('Time has been changed successfully');
	// 			}
	// 		}
	// 	});
	// }


	function storeGameTime(){
		
      $("#loader_img").show();
      $('.help-inline').removeClass('error');
      $('.help-inline').html('');
	  var dataString = $("#editGameform").serialize();

	 
      //$("#loader_img").show();
      $.ajax({
			url: '{{ url("admin/games/change-time") }}', 
			type:'post', 
			data: dataString, 
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
            success:function(r){
             
            error_array    =  JSON.stringify(r);
            data        =  JSON.parse(error_array);

            if(data['success'] == 1) {
               $.each(data['errors'],function(index,html){
                  $("input[name = "+index+"]").next().addClass('error');
                  $("input[name = "+index+"]").next().html(html); 
                  
                  $("#loader_img").hide();
               });
			}else{
				  location.reload();
				$('#editGamemodel').modal('hide');
				$("#editGamemodel").modal().reset;
				
            }
            $("#loader_img").hide();
         }
      });
   }
  




	</script>
   <!-- Modal edit game-->
<div id="editGamemodel" class="modal fade" role="dialog">
  <div class="modal-dialog modal-dialog-centered">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Edit Time</h4>
      </div>
      <div class="modal-body">
       <div class="box-body">
			{{ Form::open(['role' => 'form','url' => '','class' => 'mws-form','id'=>'editGameform','files' => true,"autocomplete"=>"off"]) }}
			<div class="row">
				<div class="col-md-6">	 
					<div class="form-group <?php echo ($errors->first('start_time')?'has-error':''); ?>">
						<div class="mws-form-row " >
							{{ Form::hidden('game_id','',  ['class' => 'form-control','id'=>'game_id']) }}
							{{ Form::hidden('streek_id','',  ['class' => 'form-control','id'=>'streek_id']) }}
							{{ Form::hidden('number_of_contest','',  ['class' => 'form-control','id'=>'number_of']) }}
							{!! Html::decode( Form::label('start_time', trans("Game Released Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text("start_time",'', ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'start_time_game'] ) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('start_time'); ?>
								</div>
							</div>
						</div>
					</div>
					
					<div class="form-group <?php echo ($errors->first('end_time')?'has-error':''); ?>">
						<div class="mws-form-row " >
							{!! Html::decode( Form::label('end_time', trans("GameStart Time").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text("end_time",'', ['class' => 'form-control ', 'autocomplete'=>"off",'id'=>'end_time_game'] ) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('end_time'); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="mws-button-row">
				<input type="button" value="{{ trans('Save') }}" onclick="storeGameTime();" class="btn btn-danger">
				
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

