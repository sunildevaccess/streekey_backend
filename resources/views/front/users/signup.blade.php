@extends('front.layouts.default_before_login')
@section('content')
<div class="wraper-inner">
   <section class="accounts-page">
      <div class="accounts-page-box">
         <div class="accounts-page-box-left">
            <div class="common-bg-form signup-form">
               <div class="top-from-headning">
                  <h3>Sign up</h3>
               </div>
               
               <!-- {{ Form::open(['role' => 'form','url'=>'' ,'class' => 'form-box login-form','files' => true,"autocomplete"=>"off" ,'id'=>'signup_form','name'=>'signup_form','enctype'=>'multipart/form-data']) }} -->
              <!--  <form class="form-box login-form"> -->
                <form enctype="multipart/form-data" id="submit_form" class="form-box login-form" role="form" method="POST" action="">
                  @csrf
                  <div class="combine-group">
                     <div class="form-group">
<!--                         <input type="text" placeholder="First Name" class="form-control" />
 -->                        {{ Form::text('first_name','', ['class' => 'form-control','id'=>'','placeholder'=>"First Name"]) }}
                           <div class="error-message help-inline">
                              <?php echo $errors->first('first_name'); ?>
                           </div>
                     </div>
                     <div class="form-group">
<!--                         <input type="text" placeholder="Last Name" class="form-control" />
 -->                        {{ Form::text('last_name','', ['class' => 'form-control','id'=>'','placeholder'=>"Last Name"]) }}
                           <div class="error-message help-inline">
                              <?php echo $errors->first('last_name'); ?>
                           </div>
                     </div>
                  </div>
                  <div class="form-group">
<!--                      <input type="text" placeholder="Username" class="form-control" />
 -->                     {{ Form::text('username','', ['class' => 'form-control','id'=>'','placeholder'=>"Username", 'id'=>"UserName"]) }}
                            <div class="error-message help-inline">
                              <?php echo $errors->first('username'); ?>
                           </div>
                  </div>
                  <div class="combine-group">
                     <div class="form-group">
<!--                         <input type="text" placeholder="Emil ID" class="form-control" />
 -->                        {{ Form::text('email','', ['class' => 'form-control','id'=>'','placeholder'=>"Email"]) }}
                           <div class="error-message help-inline">
                              <?php echo $errors->first('email'); ?>
                           </div>
                     </div>
                     <div class="form-group">
<!--                         <input type="text" placeholder="Mobile Number" class="form-control" />
 -->                       
                           {{ Form::text('mobile_number','', ['class' => 'form-control','placeholder'=>"Mobile Number"]) }}
                           <div class="error-message help-inline">
                              <?php echo $errors->first('mobile_number'); ?>
                           </div>
                     </div>
                  </div>
                  
                  <div class="form-group">
                     <div class="btn-input-field">
                        {{ Form::text('','', ['class' => 'form-control','id'=>'imageVal','placeholder'=>"Select Avatar",'readonly'=>'readonly']) }}
                        {{ Form::hidden('image','', ['class' => 'form-control','id'=>'image','placeholder'=>"Select Avatar",'readonly'=>'readonly']) }}
                           <div class="error-message help-inline">
                              <?php echo $errors->first('image'); ?>
                           </div>
                        <a type="button" data-toggle="modal" data-target="#select-images" class="input-btn">Select</a>
                     </div>
                  </div>

                  <div class="combine-group">
                     <div class="form-group">
<!--                         <input type="password" placeholder="Password" class="form-control" />
 -->                        {{ Form::password('password', ['class' => 'form-control','placeholder'=>"Password"]) }}
                           <div class="error-message help-inline">
                              <?php echo $errors->first('password'); ?>
                           </div>
                     </div>
                     <div class="form-group">
<!--                         <input type="assword" placeholder="Confirm Password" class="form-control" />
 -->                        {{ Form::password('confirm_password', ['class' => 'form-control','placeholder'=>"Confirm Password"]) }}
                              <div class="error-message help-inline">
                              <?php echo $errors->first('confirm_password'); ?>
                           </div>
                     </div>
                  </div>
                  <div class="remember-box">
                     <label class="coustom-check-box">
                        <!-- <input type="checkbox" checked="checked" /> -->
                        {!! Form::checkbox('checkbox',1,true ) !!}
                        <div class="error-message help-inline">
                        <?php echo $errors->first('checkbox'); ?>
                       </div>
                        <span class="checkmark"></span>
                        <p>I Accept <a   href="{{route('User.TermsBeforeLogin')}}"  class="link-text">Terms And Conditions.</a></p>
                     </label>
                      
                  </div>
                  <div class="btn-box">
                     <button type="button" name="submit_button" onclick="signup_form_submit();"  id="submit_button" class="btn common-btn green-btn full-btn yallow-btn hvr-sweep-to-right">Submit</button>
                  </div>
                  <div class="not-reg bottom-text">
                     Already have an account? <a href="{{route('User.index')}}"><b>Login</b></a> or<a href="{{route('User.home')}}"><b>cancel</b></a>
                  </div>
               {{ Form::close() }} 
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script>

    
function signup_form_submit(){
      $("#loader_img").show();
      $('.help-inline').removeClass('error');
      $('.help-inline').html('');
      //$("#loader_img").show();
         $.ajax({
             url:'signup-submit',
             data:new FormData($("#submit_form")[0]),
             dataType:'json',
             async:false,
             type:'post',
             processData: false,
             contentType: false,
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
                     window.location.href = '{{ URL("/email-verification") }}';
               }
              // $("#loader_img").hide();
            }
         });
      }
  


// function signup_form_submit(){
   
//    $("#loader_img").show();
//    $('.help-inline').removeClass('error');
//    $('.help-inline').html('');
//    var formData = new FormData(this);
    
//    $.ajax({
//    url: '{{ URL("/signup-submit") }}',
//    type:'post',
//    data:formData,
//    cache:false,
//    contentType: false,
//    processData: false,
//    headers: {
//       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//    },
//    success: function(r){
      
//    error_array    =  JSON.stringify(r);
//    data        =  JSON.parse(error_array);
     
//    if(data['success'] == 1) {
//       $.each(data['errors'],function(index,html){
//          $("input[name = "+index+"]").next().addClass('error');
//          $("input[name = "+index+"]").next().html(html); 

//       });
      
//    }else{
//       //  $('#verify-email').modal('show');
//       //window.location.href = '{{ URL("/email-verification") }}';
//    }
//    $("#loader_img").hide();
//    }
//    });
//    }

   
   
</script>

{{-- <!-- Modal-select-images -->
<div class="modal fade common-modal" id="select-images" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true"><i class="ri-close-line"></i></span>
         </button>
         <div class="modal-head">
            <h5 class="modal-title">Select Avatars</h5>
         </div>
         <div class="modal-body">
            <ul class="select-img-list">
               <li>
                  <a>
                     <figure><img src="{{WEBSITE_FRONT_IMG_URL}}slelct-img.png"> <span class="select-img-check"><i class="ri-checkbox-circle-fill"></i></span></figure>
                  </a>
               </li>
               <li><a><img src="{{WEBSITE_FRONT_IMG_URL}}slelct-img.png"></a></li>
               <li><a><img src="{{WEBSITE_FRONT_IMG_URL}}slelct-img.png"></a></li>
               <li><a><img src="{{WEBSITE_FRONT_IMG_URL}}slelct-img.png"></a></li>
               <li><a><img src="{{WEBSITE_FRONT_IMG_URL}}slelct-img.png"></a></li>
               <li><a><img src="{{WEBSITE_FRONT_IMG_URL}}slelct-img.png"></a></li>
            </ul>
         </div>
         <div class="modal-footer-bottom footer-btn-center">
            <button type="button" class="btn common-btn green-btn hvr-sweep-to-right" data-dismiss="modal">Select Avatar</button>
         </div>
      </div>
   </div>
</div> --}}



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
                        <input type="radio" value="{{$avatar->image}}"  checked="checked" name="avatar">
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
<script>
// update profile
function update_profile_image_submit(){
	// $("#loader_img").show();
   var image = $('input[name=avatar]:checked', '#update_profile_image').val(); 
   parts = image.split("/"),
   last_part = parts[parts.length-1];
   $('#imageVal').val(last_part)
   $('#image').val(image);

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