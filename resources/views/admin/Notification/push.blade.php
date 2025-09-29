@extends('admin.layouts.default')
@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
<link href="{{ URL::asset('MultiSelect/jquery.multiselect.css') }}"   rel="stylesheet">
<script src="{{ URL::asset('MultiSelect/jquery.multiselect.js') }}"></script>

<!-- CKeditor ends-->
<!-- CKeditor ends-->
<section class="content-header">
	<h1>
		Add New Notification
	</h1>
	<br>
	<ol class="breadcrumb">
		<li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
		{{-- <li><a href="{{ route($modelName.'.index')}}"></a></li> --}}
		<li class="active">Add New Notification</li>
	</ol>
</section>
<br>
<section class="content">
	<div class="box">
		<div class="box-body">
			<div class="row">
				<div class="col-md-6">
					{{ Form::open(['role' => 'form','url' => 'admin/add-notification','class' => 'mws-form']) }}
					<div class="mws-panel-body no-padding tab-content">

						<!-- <div class="form-group <?php echo ($errors->first('streeks')?'has-error':''); ?>" >
							<div class="mws-form-row ">
								{!! Html::decode( Form::label('streeks', trans("Select Streek").'<span class=""></span>',['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item"> -->
									<!-- {{ Form::select("streek_users[]",$streek_users,'', ['class' => 'form-control selectpicker','id'=>'streek_users','multiple' ,'data-live-search'=>"true"]) }} -->
									<!-- <select class="form-control" name="streeks" id='streeks'>
										@foreach($allStreeks as $streeks)
											<option value="{{$streeks['id']}}" class="dynamic_value">{{$streeks['name']}}</option>
										@endforeach
									</select>
									<div class="error-message help-inline">
										<?php echo $errors->first('streek_users'); ?>
									</div>
								</div>
							</div>
					   </div> -->
						
						<div class="form-group <?php echo ($errors->first('streek_users')?'has-error':''); ?>" >
							<div class="mws-form-row ">
								{!! Html::decode( Form::label('streek_users', trans("Select Users").'<span class="requireRed"></span>',['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									<!-- {{ Form::select("streek_users[]",$streek_users,'', ['class' => 'form-control selectpicker','id'=>'streek_users','multiple' ,'data-live-search'=>"true"]) }} -->
									<select class="form-control" name="streek_users[]" multiple id='streek_users'>
										@foreach($streek_users as $streek_user)
											<option value="{{$streek_user['id']}}" class="dynamic_value">{{$streek_user['username']}}</option>
										@endforeach

									</select>
									<div class="error-message help-inline">
										<?php echo $errors->first('streek_users'); ?>
									</div>
								</div>
							</div>
					   </div>
						<div class="form-group <?php echo ($errors->first('Subject')?'has-error':''); ?>">
						<div class="mws-form-row">
						{!! Html::decode( Form::label('subject', trans("Subject").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
							<div class="mws-form-item">
								{{ Form::text('subject','', ['class' => 'form-control small','maxlength' => '120']) }}
								<div class="error-message help-inline">
									<?php echo $errors->first('subject'); ?>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group <?php echo ($errors->first('message')?'has-error':''); ?>">
							<div class="mws-form-row">
							{!! Html::decode( Form::label('message', trans("Message").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
								<div class="mws-form-item">
									{{ Form::textarea('message','', ['class' => 'form-control small','maxlength' => '300']) }}
									<div class="error-message help-inline">
										<?php echo $errors->first('message'); ?>
									</div>
								</div>
							</div>
					    </div>
						<div class="mws-button-row">
							<input type="submit" value="{{ trans('Send') }}" class="btn btn-danger">
							<a href="{{URL::to('admin/send-notification')}}" class="btn btn-primary"><i class=\"icon-refresh\"></i> {{ trans('Reset')  }}</a>
							<a href="{{URL::to('admin/send-notification')}}" class="btn btn-info"><i class=\"icon-refresh\"></i> {{ trans('Cancel')  }}</a>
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

	// $('.colorpicker').colorpicker();

$(document).ready(function () {
    // Function to fetch users for selected streek
    function fetchStreekUsers(streekId) {
        $.ajax({
            url: 'get-streek-users/' + streekId,
            type: 'GET',
            success: function (data) {
                let $usersDropdown = $('#streek_users');
                $usersDropdown.empty();

                if (data.length === 0) {
                    $usersDropdown.append('<option disabled>No users found</option>');
                } else {
                    $.each(data, function (key, user) {
                        $usersDropdown.append('<option value="' + user.id + '">' + user.username + '</option>');
                    });
                }

                // Refresh selectpicker if you are using bootstrap-select
                if ($usersDropdown.hasClass('selectpicker')) {
                    $usersDropdown.selectpicker('refresh');
                }
            }
        });
    }

    // On change of streek → fetch users dynamically
    $('#streeks').on('change', function () {
        let streekId = $(this).val();
        if (streekId) {
            fetchStreekUsers(streekId);
        } else {
            // If no streek selected, show all users (reload page or fallback)
            location.reload(); // reload to get original $streek_users from controller
        }
    });
});

</script>
@stop