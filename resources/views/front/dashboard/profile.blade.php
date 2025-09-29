@extends('front.layouts.default')
@section('content')
 
<meta name="csrf-token" content="{{ csrf_token() }}" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<div class="wraper-inner">
   <section class="accounts-page">
      <div class="accounts-page-box">
         <div class="accounts-page-box-right profile-L">
            <span class="green-shape-top"><img src="{{WEBSITE_FRONT_IMG_URL}}shape-green.png"></span>
            <span class="green-shape-bottom"><img src="{{WEBSITE_FRONT_IMG_URL}}shape-green.png"></span>
            <span class="green-shape-left"><img src="{{WEBSITE_FRONT_IMG_URL}}green-circle-img.png"></span> 
            <div class="avatar-upload">
               <div class="avatar-edit">
                  <input type="file" id="imageUpload" accept=".png, .jpg, .jpeg">
                  <a type="button" data-toggle="modal" data-target="#select-images"><label for="imageUpload" class="upoad-icon"><i class="ri-edit-2-fill"></i>
                  </label></a>
               </div>
               <div class="avatar-preview">
                <?php $image = Auth::user()->image;
                if(empty($image)){
                  $image = AVATAR_IMAGE_URL.'default-avatar.png';
               }else{
                  $image = AVATAR_IMAGE_URL.$image; 
               }
                ?>  
                  <div id="imagePreview" style="background-image: url({{$image}});">
                  </div>
               </div>
            </div>
            <div class="avtar-title">
               <h3>{{$userData->first_name.' '.$userData->last_name  }}<small>{{$userData->username}}</small></h3>
            </div>
         </div>
         <div class="accounts-page-box-left profile-R">
            <div class="common-bg-form signup-form">
               <div class="top-from-headning">
                  <h3>Edit Information</h3>
               </div>
                {{ Form::open(['role' => 'form','method' => 'post','url' => 'update-profile','class' => 'form-box profile-form', 'files' => true,"autocomplete"=>"off" ,'id'=>'update_profile','name'=>'update_profile']) }}
                  <div class="combine-group">
                     <div class="form-group">
                        {{ Form::text('first_name',$userData->first_name ,['class' => 'form-control','placeholder'=>"First Name"]) }}
                        <div class="error-message help-inline">
                           <?php echo $errors->first('first_name'); ?>
                        </div>
                     </div>
                     <div class="form-group">
                        {{ Form::text('last_name',$userData->last_name ,['class' => 'form-control','placeholder'=>"Last Name"]) }}
                        <div class="error-message help-inline">
                           <?php echo $errors->first('last_name'); ?>
                        </div>
                     </div>
                  </div>
                  <div class="form-group">
                     {{ Form::text('username',$userData->username ,['class' => 'form-control','placeholder'=>"Username" ,'id'=>"UserName" ]) }}
                     <div class="error-message help-inline">
                        <?php echo $errors->first('username'); ?>
                     </div>
                  </div>
                  <div class="form-group">
                     <div class="btn-input-field">
                        <input type="text" placeholder="Email" class="form-control" value="{{$userData->email}}"  readonly/>
                        <a type="button" data-toggle="modal" onclick="changeEmailModel()" class="input-btn">Change</a>
                     </div>
                  </div>
                  <div class="form-group">
                     <div class="btn-input-field">
                        <input type="text" placeholder="Phone number" class="form-control" value="{{$userData->mobile_number}}" readonly/>
                        <a type="button" data-toggle="modal"  onclick="changeMobileModel()"  class="input-btn">Change</a>
                     </div>
                  </div>
                  <?php $login_type = Auth::user()->login_type;

                     ?>

                  @if( $login_type != 'social')
                  <div class="form-group">
                     <div class="btn-input-field"><input type="text" placeholder="Password" class="form-control"
                        value="**********"  readonly/>
                        <a class="input-btn" type="button" data-toggle="modal" onclick="changePasswordModel()" >Change</a>
                     </div>
                  </div>
                  @endif
                  <div class="btn-box text-left"><button  type="submit" class="btn common-btn green-btn full-btn yallow-btn hvr-sweep-to-right">Save</button></div>
                  {{ Form::close() }}
            </div>
         </div>
      </div>
   </section>
</div>
<!-- Modal-select-images -->
<div class="modal fade common-modal" id="select-images" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true"><i class="ri-close-line"></i></span>
         </button>
         <div class="modal-head">
            <h5 class="modal-title">Select Avatars</h5>
         </div>
         {{ Form::open(['role' => 'form','url' => '','class' => '', 'files' => true,"autocomplete"=>"off" ,'id'=>'update_profile_image','name'=>'update_profile_image']) }}
         <div class="modal-body">
             <ul class="select-img-list">
               @if(!empty($avatars))
                  @foreach($avatars as $avatar)
                  <li>
                     <label class="radio-checkdesign">
                        <input type="radio" value="{{$avatar->image}}"  checked="checked" name="image">
                        <span class="checkmark"></span>
                        <figure class="user-img-select">
                        <img src="{{AVATAR_IMAGE_URL.$avatar->image}}"> 
                        <figure>
                     </label>
                  </li>
                  @endforeach
               @endif
            </ul>
         </div>
         <div class="modal-footer-bottom footer-btn-center">
            <button type="button" onclick="update_profile_image_submit();" class="btn common-btn green-btn hvr-sweep-to-right"  data-dismiss="modal">Select Avatar</button>
         </div>
         {{ Form::close() }} 
      </div>
   </div>
</div>
<!-- mail-verfication -->
<div class="modal fade common-modal" id="mail-verfication" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true"><i class="ri-close-line"></i></span>
         </button>
         <div class="modal-head">
            <h5 class="modal-title">Mail Verification</h5>
         </div>
         <div class="modal-body">
            {{ Form::open(['role' => 'form','url' => '','class' => 'verify-email-otp', 'files' => true,"autocomplete"=>"off" ,'id'=>'verify_email_otp_form','name'=>'verify_email_otp_form']) }}
            {{ Form::hidden('hidden_email','', ['class' => 'form-control','id'=>'hidden-email']) }}
               <div class="form-group">
                  <div class="form-group">
                     {{ Form::text('email','', ['class' => 'form-control','id'=>'send-email-otp','placeholder'=>"Enter new email"]) }}
                    
                     <div class="error-message help-inline">
                        <?php echo $errors->first('email'); ?>
                     </div>
                  </div>
               </div>
               <div class="btn-box"><button  type="button" onclick="send_email_otp_form_submit();" class="btn common-btn green-btn big-btn m-auto yallow-btn hvr-sweep-to-right   emailotpbutton">Submit</button></div>
               <br>
           <div id="otp-field"  style="display:none;">
               <div class="verfiy-head "><label>Enter OTP</label>
                  {{-- <a class="verify-code green-text" type="button"  onclick="send_email_otp_form_submit();"><i class="ri-check-double-line green-text"></i>
                  Verify</a> --}}
               </div>
               <div id="otp" class="form-group verify-box">
                  <input class="form-control" type="text" name="otp[]" id="first" maxlength="1" />
                  <input class="form-control" type="text" name="otp[]" id="second" maxlength="1" />
                  <input class="form-control" type="text" name="otp[]" id="third" maxlength="1" />
                  <input class="form-control" type="text" name="otp[]" id="fourth" maxlength="1" />
               </div>
               <div class="emailotp error-message help-inline">
                 <p class="errorTxt" style="color:red"></p>
                  <?php echo $errors->first('otp'); ?>
               </div>
               <button  type="button" onclick="resend_email_otp();" class="resend-code green-text text-right">Resend OTP</button>
               {{-- <a class="resend-code green-text text-right">Resend OTP</a> --}}
               <div class="btn-box"><button type="button" onclick="verify_email_otp_form_submit();" class="btn common-btn green-btn big-btn m-auto yallow-btn hvr-sweep-to-right">Update</button></div>
            {{ Form::close() }}
            </div>
         </div>
      </div>
   </div>
</div>
<!--phone-verfication -->
<div class="modal fade common-modal" id="phone-verfication" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true"><i class="ri-close-line"></i></span>
         </button>
         <div class="modal-head">
            <h5 class="modal-title">Mobile Number Verification</h5>
         </div>
         <div class="modal-body">
            {{ Form::open(['role' => 'form','url' => '','class' => 'verify-mobile-otp', 'files' => true,"autocomplete"=>"off" ,'id'=>'verify_mobile_otp_form','name'=>'verify_mobile_otp_form']) }}
               {{ Form::hidden('hidden_mobile_number','', ['class' => 'form-control','id'=>'hidden-mobile-number']) }}
               <div class="form-group">
                 {{ Form::text('mobile_number','', ['class' => 'form-control','id'=>'send-mobile-otp','placeholder'=>"Enter new mobile number"]) }}
                    
                  <div class="error-message help-inline">
                     <?php echo $errors->first('mobile_number'); ?>
                  </div>
               </div>
               <div class="btn-box"><button  type="button" onclick="send_mobile_otp_form_submit();" class="btn common-btn green-btn big-btn m-auto yallow-btn hvr-sweep-to-right mobileotpbutton" >Sumit</button></div>
               <br>
               <div id="mobile-otp-field"  style="display:none;">
               <div class="verfiy-head "><label>Enter OTP</label>
                  {{-- <a class="verify-code green-text"><i class="ri-check-double-line green-text"></i>
                  Verify</a> --}}
               </div>
               <div class="form-group verify-box "  id="otp">
                  <input class="form-control" type="text" name="otp[]" id="first" maxlength="1" />
                  <input class="form-control" type="text" name="otp[]" id="second" maxlength="1" />
                  <input class="form-control" type="text" name="otp[]" id="third" maxlength="1" />
                  <input class="form-control" type="text" name="otp[]" id="fourth" maxlength="1" />
               </div>
               <div class="mobileotp error-message help-inline">
                  <p class="errorTxt" style="color:red"></p>
                   <?php echo $errors->first('otp'); ?>
                </div>
                <button  type="button" onclick="resend_mobile_otp();" class="resend-code green-text text-right">Resend OTP</button>
               {{-- <a class="resend-code green-text text-right">Resend OTP</a> --}}
               <div class="btn-box"><button  type="button"  onclick="verify_mobile_otp_form_submit();" class="btn common-btn green-btn big-btn m-auto yallow-btn hvr-sweep-to-right">Update</button></div>
               {{ Form::close() }}
         </div>
         </div>
      </div>
   </div>
</div>
<!--phone-verfication -->


<div class="modal fade common-modal" id="change-passowrd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true"><i class="ri-close-line"></i></span>
         </button>
         <div class="modal-head">
            <h5 class="modal-title">Change Password</h5>
         </div>
         <div class="modal-body">
            {{ Form::open(['role' => 'form','url' => '','class' => 'change-password', 'files' => true,"autocomplete"=>"off" ,'id'=>'change_password_form','name'=>'change_password_form']) }}
               <div class="form-group">
                  {{ Form::password('old_password', ['class' => 'form-control','placeholder'=>"Enter Old Password"]) }}
                  <div class="error-message help-inline">
                     <?php echo $errors->first('old_password'); ?>
                  </div>
               </div>
               <div class="form-group">
                  {{ Form::password('new_password', ['class' => 'form-control','placeholder'=>"Enter New Password"]) }}
                  <div class="error-message help-inline">
                     <?php echo $errors->first('new_password'); ?>
                  </div>
               </div>
               <div class="form-group">
                  {{ Form::password('confirm_password', ['class' => 'form-control','placeholder'=>"Confirm New Password"]) }}
                  <div class="error-message help-inline">
                     <?php echo $errors->first('confirm_password'); ?>
                  </div>
               </div>
               <div class="btn-box"><button  type="button" onclick="change_password_form_submit();" class="btn common-btn green-btn big-btn m-auto yallow-btn hvr-sweep-to-right">Submit</button></div>
            {{ Form::close() }}
         </div>
      </div>
   </div>
</div>



<script>
	function OTPInput() {
  const inputs = document.querySelectorAll('#otp > *[id]');
  for (let i = 0; i < inputs.length; i++) {
    inputs[i].addEventListener('keydown', function(event) {
      if (event.key === "Backspace") {
        inputs[i].value = '';
        if (i !== 0)
          inputs[i - 1].focus();
      } else {
        if (i === inputs.length - 1 && inputs[i].value !== '') {
          return true;
        } else if (event.keyCode > 47 && event.keyCode < 58) {
          inputs[i].value = event.key;
          if (i !== inputs.length - 1)
            inputs[i + 1].focus();
          event.preventDefault();
       } else if (event.keyCode > 95 && event.keyCode < 106) {
              inputs[i].value = event.key;
              if (i !== inputs.length - 1)
                inputs[i + 1].focus();
              event.preventDefault();
        } else if (event.keyCode > 64 && event.keyCode < 91) {
          inputs[i].value = String.fromCharCode(event.keyCode);
          if (i !== inputs.length - 1)
            inputs[i + 1].focus();
          event.preventDefault();
        }
      }
    });
  }
}
OTPInput();



// change password

function change_password_form_submit(){
	$("#loader_img").show();
	$('.help-inline').removeClass('error');
	$('.help-inline').html('');
	var dataString = $("#change_password_form").serialize();
   $.ajax({
      url: '{{ URL("/changed-password") }}',
      type:'post',
      data: dataString,
      headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(r){
      error_array 	= 	JSON.stringify(r);
      data			=	JSON.parse(error_array);
      if(data['success'] == 0) {
         $.each(data['errors'],function(index,html){
            $("input[name = "+index+"]").next().addClass('error');
            $("input[name = "+index+"]").next().html(html);
            });
         $("#loader_img").hide();
      }else{
         $('#change-passowrd').modal('hide');
         toastr.success('password changed successfully.');
      }
         $("#loader_img").hide();
      }
   });
}

function send_email_otp_form_submit(){ 
	var email = $('input:text[name=email]').val();
   $('#hidden-email').val(email);
   $("#send-email-otp").val();
   $("#loader_img").show();
   $('.help-inline').removeClass('error');
   $('.help-inline').html('');

   $.ajax({
      url: '{{ URL("send-email-otp") }}',
      type:'post',
      data:{email:email
      },
      dataType:'json',
      headers: {
               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
      success: function(r){
      error_array 	= 	JSON.stringify(r);
      data			=	JSON.parse(error_array);

      if(data['success'] == 0) {
         $.each(data['errors'],function(index,html){
            $("input[name = "+index+"]").next().addClass('error');
            $("input[name = "+index+"]").next().html(html);
         });
         $("#loader_img").hide();
      }else{
         $("#send-email-otp").attr('disabled','disabled');
         $(".emailotpbutton").attr("disabled", true);
         $("#otp-field").css({'display':'block'});

         toastr.success('An otp will be sent to your email,Please enter to update.');
      }
         $("#loader_img").hide();
      }
   });
}
function resend_email_otp(){ 
	$("#loader_img").show();
   $('.help-inline').removeClass('error');
   $('.help-inline').html('');
   var email = $('input:text[name=email]').val();
   $.ajax({
      url: '{{ URL("send-email-otp") }}',
      type:'post',
      data:{email:email
      },
      dataType:'json',
      headers: {
               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
      success: function(r){
      error_array 	= 	JSON.stringify(r);
      data			=	JSON.parse(error_array);

      if(data['success'] == 0) {
         $.each(data['errors'],function(index,html){
            $("input[name = "+index+"]").next().addClass('error');
            $("input[name = "+index+"]").next().html(html);
         });
         $("#loader_img").hide();
      }else{
         // $("#send-email-otp").attr('disabled','disabled');
         // $(".emailotpbutton").attr("disabled", true);
         

         toastr.success('Resend otp successfully,Please enter to update.');
      }
         $("#loader_img").hide();
      }
   });
}


function verify_email_otp_form_submit(){ 
	$("#loader_img").show();
	$('.help-inline').removeClass('error');
	$('.help-inline').html('');
	var dataString = $("#verify_email_otp_form").serialize();
   // var email = $("#send-email-otp").val();

   $.ajax({
      url: '{{ URL("/verify-email-otp") }}',
      type:'post',
      data: dataString,
       dataType: "json",
      headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(r){
      error_array 	= 	JSON.stringify(r);
      data			=	JSON.parse(error_array);
       // console.log(data);
       if(data['status'] == 'error') {
         $(".emailotp").html(data['message']);
         $("#loader_img").hide();
      }else{
         $('#mail-verfication').modal('hide');
         location.reload()
      }
         $("#loader_img").hide();
      }
   });
}

// update profile
function update_profile_image_submit(){
	$("#loader_img").show();
	$('.help-inline').removeClass('error');
	$('.help-inline').html('');
	var dataString = $("#update_profile_image").serialize();
   $.ajax({
      url: '{{ URL("/update-user-image") }}',
      type:'post',
      data: dataString,
      headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(r){
      error_array 	= 	JSON.stringify(r);
      data			=	JSON.parse(error_array);
      if(data['success'] == 0) {
         $('#select-images').modal('hide');
         toastr.success('Something went wrong.');
         $("#loader_img").hide();
      }else{
         $('#select-images').modal('hide');
           location.reload()
      }
         $("#loader_img").hide();
      }
   });
}

function send_mobile_otp_form_submit(){ 
	var mobile_number = $('input:text[name=mobile_number]').val();
   $('#hidden-mobile-number').val(mobile_number);
   $("#send-mobile-otp").val();
   $("#loader_img").show();
   $('.help-inline').removeClass('error');
   $('.help-inline').html('');

   $.ajax({
      url: '{{ URL("send-mobile-otp") }}',
      type:'post',
      data:{mobile_number:mobile_number
      },
      dataType:'json',
      headers: {
               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
      success: function(r){
      error_array 	= 	JSON.stringify(r);
      data			=	JSON.parse(error_array);

      if(data['success'] == 0) {
         $.each(data['errors'],function(index,html){
            $("input[name = "+index+"]").next().addClass('error');
            $("input[name = "+index+"]").next().html(html);
         });
         $("#loader_img").hide();
      }else{
         $("#send-mobile-otp").attr('disabled','disabled');
         $(".mobileotpbutton").attr("disabled", true);
         $("#mobile-otp-field").css({'display':'block'});

         toastr.success('An otp  will be sent to your mobile number,Please enter to update.');
      }
         $("#loader_img").hide();
      }
   });
}
function verify_mobile_otp_form_submit(){ 
	$("#loader_img").show();
	$('.help-inline').removeClass('error');
	$('.help-inline').html('');
	var dataString = $("#verify_mobile_otp_form").serialize();
   // var email = $("#send-email-otp").val();

   $.ajax({
      url: '{{ URL("/verify-mobile-otp") }}',
      type:'post',
      data: dataString,
       dataType: "json",
      headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(r){
      error_array 	= 	JSON.stringify(r);
      data			=	JSON.parse(error_array);
       // console.log(data);
       if(data['status'] == 'error') {
         $(".mobileotp").html(data['message']);
         $("#loader_img").hide();
      }else{
         $('#phone-verfication').modal('hide');
         location.reload()
      }
         $("#loader_img").hide();
      }
   });
}

function resend_mobile_otp(){ 
	$("#loader_img").show();
   $('.help-inline').removeClass('error');
   $('.help-inline').html('');
   var mobile_number = $('input:text[name=mobile_number]').val();
   $.ajax({
      url: '{{ URL("send-mobile-otp") }}',
      type:'post',
      data:{mobile_number:mobile_number
      },
      dataType:'json',
      headers: {
               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
      success: function(r){
      error_array 	= 	JSON.stringify(r);
      data			=	JSON.parse(error_array);

      if(data['success'] == 0) {
         $.each(data['errors'],function(index,html){
            $("input[name = "+index+"]").next().addClass('error');
            $("input[name = "+index+"]").next().html(html);
         });
         $("#loader_img").hide();
      }else{
         // $("#send-email-otp").attr('disabled','disabled');
         // $(".emailotpbutton").attr("disabled", true);
         toastr.success('Resend otp '+ data['otp']+' successfully,Please enter to update.');
      }
         $("#loader_img").hide();
      }
   });
}


function changePasswordModel() {
   $("#change_password_form").trigger("reset" );
   $('#change-passowrd').modal('show');
  
}
function changeEmailModel() {
   $("#verify_email_otp_form").trigger("reset" );
   $('#mail-verfication').modal('show');
  
}
function changeMobileModel() {
   $("#verify_mobile_otp_form").trigger("reset" );
   $('#phone-verfication').modal('show');
  
}

$("input#UserName").on({
  keydown: function(e) {
    if (e.which === 32)
      return false;
  },
  change: function() {
    this.value = this.value.replace(/\s/g, "");
  }
});
</script>
@stop