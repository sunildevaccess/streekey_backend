
@extends('admin.layouts.login_layout')

@section('content')
<div class="log-w3">
<div class="w3layouts-main">
	<h2>Reset Password</h2>
    {{ Form::open(['role' => 'form','url' => 'admin/save_password' ,'id'=>'change_password_form']) }}
		{{ Form::hidden('validate_string',$validate_string, []) }}

      <div class="form-group <?php echo (!empty($errors->first('new_password'))?"has-error":''); ?>">
          <div class="mws-form-item">
            {{ Form::password('new_password',['class' => 'ggg','placeholder'=>'New Password','id'=>'new_password']) }}
            <!-- Toll tip div end here -->
            <div class="error-message help-inline">
              <?php echo $errors->first('new_password'); ?>
            </div>
          </div>
        </div>
        <div class="form-group <?php echo (!empty($errors->first('new_password_confirmation'))?"has-error":''); ?>">
           <div class="mws-form-item">
            {{ Form::password('new_password_confirmation', ['class' => 'ggg','placeholder'=>'Confirm Password','id'=>'new_password_confirmation']) }}
            <div class="error-message help-inline">
              <?php echo $errors->first('new_password_confirmation'); ?>
            </div>
          </div>
        </div>

        <input type="submit" value="Submit" name="Submit">
        
  {{ Form::close() }}
</div>


</div>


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
      new_password_confirmation: {
                    validators: {
                        notEmpty: {
                            message: 'The confirm password field is required.'
                        },
                        identical: {
                            field: 'new_password',
                            message: 'The confirm password and new password must match.'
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