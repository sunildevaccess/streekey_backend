@extends('admin.layouts.default')
@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<section class="content-header">
	<h1>
		{{ $model->name }} Streek Games 
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		<li><a href="{{ route($modelName . '.index') }}">{{ $sectionName }}</a></li>
		<li class="active">Active Streek Games</li>
	</ol>
</section>
<br>

<section class="content">
    <div class="box">
		<div class="box-body">
			<div class="box-header with-border">
            <h3 class="box-title">Question List</h3>
				<div class="col-md-6">
					
				</div>
			</div> 
			<div class="row">
				<div class="col-md-12 col-sm-6">
					<div id="info1"></div>
                    <div class="table-responsive table-res-common">
					<table class="table table-striped table-responsive">
						<thead>
							<tr>
								<th>{{ trans("Sr.") }}</th>
								{{-- 
								<th>{{ trans("Game") }}</th>
								--}}
								<th>{{ trans("Question") }}</th>
								<th>{{ trans("Option A") }}</th>
								<th>{{ trans("Option B") }}</th>
								<th>{{ trans("Answer") }}</th>
								<th>{{ trans("Released answer") }}</th>
								<th>{{ trans("Game Released Date & Time") }}</th>
								<th>{{ trans("Game Start Date & Time") }}</th>
								<th>{{ trans("Status") }}</th>
								<th>{{ trans("Action") }}</th>
							</tr>
						</thead>
						<tbody id="powerwidgets">
							<?php  $number  =  1;  ?> 
							@if(!empty($GamesDetails))
							@foreach($GamesDetails as $GamesDetail)
							<tr class="items-inner">
								<td>{{$number++}}</td>
								{{-- 
								<td data-th='Email'>{{ substr($GamesDetail->name,0,50) }}</td>
								--}}
								<td data-th='Email'>{{ $GamesDetail->question}}</td>
								<td>{{$GamesDetail->option_one}}</td>
								<td>{{$GamesDetail->option_two}}</td>
								@if(empty($GamesDetail->answer))
								<td></td>
								@elseif($GamesDetail->answer == 'option_one')
								<td>{{'Option A'}}</td>
								@else
								<td>{{'Option B'}}</td>
								@endif
								@if(!empty($GamesDetail->answer))
								<td>{{'Yes'}}</td>
								@else
								<td>{{'No'}}</td>
								@endif
								<td>{{$GamesDetail->start_time}}</td>
								<td>{{$GamesDetail->end_time}}</td>
								<?php $current_time =  strtotime("now");
									$game_end_time =  strtotime($GamesDetail->end_time);
									?>
								<td data-th='' style="font-weight: bolder;color:black;">
									{{ Game_status[$GamesDetail->status] }}        
								</td>
								<?php
								$disable = $model->status != 3 ? "disabled" : "";
								// echo $disable; die;
								?>
								<td> 
									@if($GamesDetail->status == 2 && $model->status == 3) 
									<button onclick="answerRelease({{ $GamesDetail->id }}, '{{ $GamesDetail->option_one }}', '{{ $GamesDetail->option_two }}')" class="btn btn-success" title="Release Answer"><span class="fa fa-ban"></span></button>
									@endif
								</td> 
							</tr>
							@endforeach
							@endif
					</table>
                    	</div>
				</div>
			</div>
		</div>
	</div>
</section>

<div id="AnswerRelease" class="modal fade" role="dialog">
		<div class="modal-dialog">
			<!-- Modal content-->
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title"><b>Release Answer</h4>
				</div>
				<div class="modal-body">
					<div class="box-body">
						{{ Form::open(['role' => 'form','url' => '','class' => 'mws-form','id'=>'releaseAnswerForm','files' => true,"autocomplete"=>"off"]) }}
						<div class="row">
							<div class="col-md-12">
								<div class="form-group <?php echo ($errors->first('answer')?'has-error':''); ?>">
									{{ Form::hidden('game_id','',  ['class' => 'form-control','id'=>'gameid']) }}
									{{ Form::hidden('streek_id', $model->id,  ['class' => 'form-control','id'=>'streek_id']) }}
									<div class="mws-form-row">
										{!! Html::decode( Form::label('answer', trans("Release Answer").'<span class="requireRed"> </span>', ['class' => 'mws-form-label'])) !!}
										<br>
										<label class="radio-inline">
										<input type="radio"  id="option_one" name="answer" value="option_one" onchange="answerSelect()" {{ ($model->answer=="option_one")? "checked" : "" }} > <b id="option_one_label"></b></label>
										<label class="radio-inline">
										<input type="radio" id="option_two" name="answer" value="option_two" onchange="answerSelect()" {{ ($model->answer=="option_two")? "checked" : "" }} ><b id="option_two_label"></b></b></label>
									</div>
									<div id="answer_val"></div>
								</div>
							</div>
						</div>
						<div class="mws-button-row">
							<input type="button" value="{{ trans('Save') }}" onclick="storeReleaseAnswer();" class="btn btn-danger" id="answer_submit"> 
							<div class="loader" style="display:none;"><img src="<?php echo WEBSITE_IMG_URL.'loderimage.gif';?>"></div>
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

    <script src="https://cdn.socket.io/4.5.0/socket.io.min.js" integrity="sha384-7EyYLQZgWBi67fBtVxw60/OWl1kjsfrPFcaU0pp0nAh+i8FD068QogUvg85Ewy1k" crossorigin="anonymous"></script> 
    <script>
        var socket = io.connect("https://streekey.devtechnosys.tech:17150")


        socket.on("connect", () => {
            console.log(socket.id); // x8WIv7-mJelg7on_ALbx
        });
        function answerRelease(game_id,option_one,option_two){
            $('#gameid').val(game_id);
            $("#option_one_label").text(option_one);
            $("#option_two_label").text(option_two);
            $("#AnswerRelease").modal('show');
        }

        function answerSelect(){
            $("#answer_val").hide();
        }
        function storeReleaseAnswer() {
            $(".error").hide();
            var hasError = false;
            var answer = $("input[name='answer']:checked").val();
            if(answer == undefined) {
                $("#answer_val").html('<span class="error" style="color:red;">Please select answer.</span>');
                hasError = true;
            } else {
                swal({
                    title: "Are you sure?",
                    text: "Are you sure you want to release the answer?",
                    icon: "warning",
                    buttons: {
                        cancel: {
                            text: "No",
                            value: false,
                            visible: true,
                            className: "btn btn-danger",  // Red button for No
                            closeModal: true,
                        },
                        confirm: {
                            text: "Yes",
                            value: true,
                            visible: true,
                            className: "btn btn-success",  // Green button for Yes
                            closeModal: true,
                        }
                    },
                    dangerMode: true,
                }).then(function(isConfirmed){
                    if(isConfirmed) {
                        $('#answer_submit').prop('disabled', true);
                        $(".loader").css("display", "block");
                        var dataString = $("#releaseAnswerForm").serialize();
                        $.ajax({
                            url: '{{ url("admin/games/release-answer") }}',
                            type:'post',
                            data: dataString,
                            headers: { 
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(r){
                                error_array = JSON.stringify(r);
                                data = JSON.parse(error_array);
                                if(data['status'] == 'error') {
                                    toastr.success('Invalid Request.');
                                } else {
                                    socket.emit("answerRelease", data['message']);
                                    location.reload();
                                    $('#AnswerRelease').modal('hide');
                                    toastr.success('Answer has been Released successfully');
                                }
                            }
                        });
                    } else {
                        $('#AnswerRelease').modal('hide');
                    }
                });
            }
            if(hasError == true) { return false; }
        }
    </script>

@stop