@extends('admin.layouts.default')

@section('content')

<?php
	$userInfo	=	Auth::user();
	$full_name	=	(isset($userInfo->full_name)) ? $userInfo->full_name : '';
	$username	=	(isset($userInfo->username)) ? $userInfo->username : '';
	$email		=	(isset($userInfo->email)) ? $userInfo->email : '';
?>

<section class="content-header">
	<h1 class="text-center">Change Password
		<!-- <span class="pull-right">
			<a href="{{URL::to('admin/myaccount')}}" class="btn btn-danger"><i class=\"icon-refresh\"></i>Back</a>
		</span> -->
	</h1>
	
	<div class="clearfix"></div>
</section>
<section class="content">
    <div class="box">
	    <div class="box-body">
	{{ Form::open(['role' => 'form','url' => 'admin/changed-password','class' => 'mws-form','id'=>'change_password_form','files'=>'true']) }}
		<div class="row pad">
			<div class="col-md-6">
				<div class="form-group <?php echo (!empty($errors->first('old_password'))?"has-error":''); ?>">
					{!! Html::decode( Form::label('old_password', trans("Old Password").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
					<div class="mws-form-item">
						{{ Form::password('old_password',['class' => 'form-control','id'=>'old_password']) }}
						<!-- Toll tip div end here -->
						<div class="error-message help-inline">
							<?php echo $errors->first('old_password'); ?>
						</div>
					</div>
				</div>
				<div class="form-group <?php echo (!empty($errors->first('new_password'))?"has-error":''); ?>">
					{!! Html::decode( Form::label('new_password', trans("New Password").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
					
					<div class="mws-form-item">
						{{ Form::password('new_password', ['class' => 'form-control','id'=>'new_password']) }}
						<div class="error-message help-inline">
							<?php echo $errors->first('new_password'); ?>
						</div>
					</div>
				</div>
				<div class="form-group <?php echo (!empty($errors->first('confirm_password'))?"has-error":''); ?>">
					{!! Html::decode( Form::label('confirm_password', trans("Confirm Password").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label' ])) !!}
					
					<div class="mws-form-item">
						{{ Form::password('confirm_password', ['class' => 'form-control' ,'id'=>'confirm_password']) }}
						
						<div class="error-message help-inline">
							<?php echo $errors->first('confirm_password'); ?>
						</div>
					</div>
				</div>
				<div class="mws-button-row">
					<input type="submit" value="{{ trans('Save') }}" class="btn btn-danger">
					<a href="{{URL::to('admin/change-password')}}" class="btn btn-primary"><i class=\"icon-refresh\"></i> {{ trans('Reset')  }}</a>
				</div>	
			</div>
		</div>   	
	{{ Form::close() }}
	    </div>
	</div>
</section>

<script>

 $('#change_password_form').formValidation({
	message: 'This value is not valid',
        icon: {
           
        },
	fields: {
	    new_password: {
		validators: {
		    notEmpty: {
			message: 'The new password field is required.'
		    },

            regexp: {
                            regexp: "^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9]).{6,}$",
                            message: 'Password must must be at least 8  characters and have combination of numeric, alphabet and special characters.'
                        },
		    // stringLength : {
      //                   min: 8,
      //                   message: 'The new password must be at least 8 characters.'
      //               }
		}
	    },
	    confirm_password: {
                    validators: {
                        // notEmpty: {
                        //     message: 'The confirm password field is required.'
                        // },
                        identical: {
                            field: 'new_password',
                            message: 'The confirm password and new password must match.'
                        }
                    }
                },
           
	    
		old_password: {
                    validators: {
                        notEmpty: {
                            message: 'The old password field is required.'
                        }
                       
                    }
                },
	    
		}
    });
</script>
  <script>
  function initAutocomplete() { 
         var input = document.getElementById('geocomplete'); 
              var autocomplete = new google.maps.places.Autocomplete(input); 
              google.maps.event.addListener(autocomplete, 'place_changed', function(){ 
                var place = autocomplete.getPlace(); 
                })
      }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key= AIzaSyDjhndeMOfmKwTJ3n2D88_D5f7fkWDBWts&libraries=places&callback=initAutocomplete"
         async defer></script>    


         <style>

         	.help-block{
         		color: red !important;
         		font-size: 14px !important;
         	}
         </style>
<script>
// Wait for the DOM to be ready


</script>
@stop
