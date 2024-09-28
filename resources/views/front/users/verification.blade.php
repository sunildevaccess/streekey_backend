@extends('front.layouts.default_before_login')
@section('content')
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>

 
<meta name="csrf-token" content="{{ csrf_token() }}" />
<div class="wraper-inner">
   <section class="accounts-page">
      <div class="accounts-page-box">
         <div class="accounts-page-box-left">
            <div class="common-bg-form">
               <div class="top-from-headning">
                  <h3>Email verification</h3>
                  <?php $email =  Session::get('email_for_otp'); 
                     

                     ?>
                  <p>Please enter the 4-digit OTP sent on your
                     email id <?php echo $email?> <!-- ********@xyz.com . -->
                  </p>
               </div>
              {{ Form::open(['role' => 'form','url' => 'verify-signup-otp','class' => 'form-box login-form', 'files' => true,"autocomplete"=>"off" ,'id'=>'verify_signup_otp_form','name'=>'verify_signup_otp_form']) }}
                  <div class="form-group verify-box " id="otp">
                     <input type="text" maxlength="1" name="otp[]"   id="first"    placeholder="" class="form-control" oninput="this.value=this.value.replace(/[^0-9]/g,'');"/>
                     <input type="text" maxlength="1" name="otp[]"  id="second"   placeholder="" class="form-control" oninput="this.value=this.value.replace(/[^0-9]/g,'');"/>
                     <input type="text" maxlength="1" name="otp[]"  id="third"   placeholder="" class="form-control" oninput="this.value=this.value.replace(/[^0-9]/g,'');"/>
                     <input type="text" maxlength="1" name="otp[]"   id="fourth"   placeholder="" class="form-control" oninput="this.value=this.value.replace(/[^0-9]/g,'');"/>
                  </div>
                  <div class="otp error-message help-inline">
                     <?php echo $errors->first('otp'); ?>
                  </div>
                  <div class="btn-box">
                   <!--   <button type="button" onclick="verify_signup_otp();" class="btn common-btn green-btn full-btn yallow-btn hvr-sweep-to-right">Verify</button> -->
                       <button type="submit" class="btn common-btn green-btn full-btn yallow-btn hvr-sweep-to-right">Verify</button>
                  </div>
               {{ Form::close() }} 
               <div class="not-reg bottom-text">

                  <a>Didn’t receive the code? <b> <button class="resendotp" id="resend-otp" value="{{$email}}">Resend OTP </button></b></a>
               </div>
            </div>
         </div>
         <div class="accounts-page-box-right">
            <figure><img src="{{WEBSITE_FRONT_IMG_URL}}login-logo.svg" /></figure>
            <div class="account-content">
               <h3>Welcome to Streekey</h3>
               <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
            </div>
         </div>
      </div>
   </section>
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
    </script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script type="text/javascript">
   // function verify_signup_otp(){
   
   //     // $("#loader_img").show();
   //     $('.help-inline').removeClass('error');
   //     $('.help-inline').html('');
   //     var dataString = $("#verify_signup_otp_form").serialize();
       
   //     $.ajax({
   //         url: '{{ URL("/verify-signup-otp") }}',
   //         type:'post',
   //         data: dataString,
   //        dataType:'json',
   //         headers: {
   //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
   //             },
   //         success: function(r){
   //                  if(r.status == 'error') {
   //                     $(".otp").text(r.message);
   //                 }else{
        
   //                      window.location.href = '{{ URL("/") }}';
   //                 }
   //                 //$("#loader_img").hide();
   //             }
           
   //     });
       
   // }
</script>

   
<script>
$(document).ready(function(){
      $("#resend-otp").click(function(){
         var email = $(this).val();
         
         $("#loader_img").show();
          $('.help-inline').removeClass('error');
          $('.help-inline').html('');

       $.ajax({
           url: '{{ URL("resend-signup-otp") }}',
           type:'post',
           data: 
           {
            email:email

           },
          dataType:'json',
           headers: {
                   'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
               },
           success: function(r){

             $("#loader_img").hide();
             location.reload()
         }
           
       });


      });

});



</script>
@stop


{{-- 
<html  
    xmlns="http://www.w3.org/1999/xhtml">  
    <head>  
        <title>JavaScript to automatically move from one field to another field</title>  
        <script type="text/javascript">  
            function movetoNext(current, nextFieldID) {  
               if (current.value.length >= current.maxLength) {  
               document.getElementById(nextFieldID).focus();  
               }  
            }  
</script>  
    </head>  
    <body>  
        <b>Enter your Text:</b>  
        <input type="text" id="first" size="1" onkeyup="movetoNext(this, 'second')" maxlength="1" />  
        <input type="text" id="second" size="1" onkeyup="movetoNext(this, 'third')" maxlength="1" />  
        <input type="text" id="third" size="1" onkeyup="movetoNext(this, 'fourth')" maxlength="1" />  
        <input type="text" id="fourth" size="1" maxlength="1" />  
    </body>  
</html>   --}}