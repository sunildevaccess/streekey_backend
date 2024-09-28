@extends('front.layouts.default_before_login')
@section('content')
<div class="wraper-inner">
   <section class="accounts-page">
      <div class="accounts-page-box">
         <div class="accounts-page-box-left">
            <div class="common-bg-form">
               <div class="top-from-headning">
                  <h3>Login into account</h3>
                  <p>Log in with one of the following options.</p>
               </div>
                {{ Form::open(['role' => 'form','url' =>  route("login.submit"),'class'=>'form-box login-form','files' => true,"autocomplete"=>"off"]) }}
               <!-- <form class="form-box login-form"> -->
                  <div class="form-group">
                     {{ Form::text('email','', ['class' => 'form-control','id'=>'email','placeholder'=>"Email"]) }}
                     <div class="error-message help-inline">
                          <?php echo $errors->first('email'); ?>
                      </div>
<!--                      <input type="text" placeholder="Username or email address*" class="form-control" />
 -->                  </div>
                  <div class="form-group">
                     <!-- <input type="password" placeholder="Password *" class="form-control" /> -->
                     {{ Form::password('password', ['class' => 'form-control','id'=>'password','placeholder'=>"Password"]) }}
                      <div class="error-message help-inline">
                          <?php echo $errors->first('password'); ?>
                      </div>
                  </div>
                  <div class="remember-box">
                     <label class="coustom-check-box">
                        <input type="checkbox" checked="checked" />
                        <span class="checkmark"></span>
                        <p>Remember me</p>
                     </label>
                     <a href="{{url('/')}}/forget-password" class="forget-password">Forgot Password?</a>
                  </div>
                  <div class="btn-box">
                     <button type="submit" class="btn common-btn green-btn full-btn yallow-btn hvr-sweep-to-right">Login</button>
                  </div>
                  <div class="or-sign">
                     <div class="or-sign-title"><span>OR Sign In With</span></div>
                     <div class="title-ancor">
                        <a><img src="{{WEBSITE_FRONT_IMG_URL}}apple-btn.svg"></a>
                         <a href="{{url('/google')}}"><img src="{{WEBSITE_FRONT_IMG_URL}}login-app.svg"></a>
                     </div>
                  </div>
                  <div class="not-reg bottom-text">
                     Don't have an account? <a href="{{route('User.signup')}}"><b>Sign up</b></a> or<a href="{{route('User.home')}}"><b>cancel</b></a>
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