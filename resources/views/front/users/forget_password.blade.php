@extends('front.layouts.default_before_login')
@section('content')
<div class="wraper-inner">
   <section class="accounts-page">
      <div class="accounts-page-box">
         <div class="accounts-page-box-left">
            <div class="common-bg-form">
               <div class="top-from-headning">
                  <h3>Forgot Password</h3>
                  <p>Please enter your Email address to receive a
                     four-digit verification code.
                  </p>
               </div>
               {{ Form::open(['role' => 'form','url' =>  'send_password','class' => 'form-box login-form', 'files' => true,"autocomplete"=>"off"]) }}
               <!-- <form class="form-box login-form"> -->
                  <div class="form-group">
                      {{ Form::text('email','', ['class' => 'form-control','id'=>'email','placeholder'=>"Email address"]) }}
                     <!-- <input type="text" placeholder=" Email address *" class="form-control" /> -->
                     <div class="error-message help-inline">
                          <?php echo $errors->first('email'); ?>
                      </div>
                  </div>
                  <div class="btn-box">
                     <button type="submit" class="btn common-btn green-btn full-btn yallow-btn hvr-sweep-to-right">Next</button>
                  </div>
                  <div class="not-reg bottom-text back-login">
                     <a href="{{route('User.index')}}">
                     <i class="ri-arrow-left-line"></i> &nbsp; Back to login
                     </a>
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
@stop