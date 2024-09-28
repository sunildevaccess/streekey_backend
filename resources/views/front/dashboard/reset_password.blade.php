@extends('front.layouts.default')
@section('content')
<div class="wraper-inner">
   <section class="accounts-page">
      <div class="accounts-page-box">
         <div class="accounts-page-box-left">
            <div class="common-bg-form">
               <div class="top-from-headning">
                  <h3>Reset Password</h3>
                  <p>Lorem ipsum dolor sit amet, consectetuer
                     adipiscing elit.
                  </p>
               </div>
               <form class="form-box login-form">
                  <div class="form-group">
                     <input type="text" placeholder="New Password" class="form-control" />
                  </div>
                  <div class="form-group">
                     <input type="text" placeholder="Confirm Password" class="form-control" />
                  </div>
                  <div class="btn-box"><button class="btn common-btn green-btn full-btn yallow-btn hvr-sweep-to-right">Submit</button></div>
               </form>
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