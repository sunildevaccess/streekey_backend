@extends('front.layouts.default')
@section('content')
<div class="wraper-inner space-home">
   <section class="mt-5">
      <div class="container">
         <div class="streeks-details">
            <figure class="streeks-details-left"><img src="{{WEBSITE_FRONT_IMG_URL}}streeks-img-big.png"></figure>
            <figcaption class="streeks-details-right">
               <div  class="streeks-details-R-head">
                  <h2>Streeks Name</h2>
                  <a class="publish">Publish</a>
               </div>
               <small class="paid-position">Paid Position: 5</small>
               <span class="price-streeks">$20.00</span>
               <div class="calander-body">
                  <div class="calander-box">
                     <figure><i class="ri-calendar-line"></i></figure>
                     <figcaption>
                        <h6>PUBLISH</h6>
                        <p>01-11-2021 &amp; 11:00 AM</p>
                     </figcaption>
                  </div>
                  <div class="calander-box">
                     <figure><i class="ri-calendar-line"></i></figure>
                     <figcaption>
                        <h6>START/registration closed</h6>
                        <p>01-11-2021 &amp; 11:00 AM</p>
                     </figcaption>
                  </div>
               </div>
               <div class="mt-4 pt-2"> <a class="btn common-btn green-btn big-btn hvr-sweep-to-right">Enter the streek</a></div>
            </figcaption>
         </div>
         <div class="streeks-details-body mt-5">
            <h4 class="title-steek-details">About</h4>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
            <div class="particpation">
               <div class="particpation-left">
                  <h4 class="title-steek-details"> <i class="fas fa-users"></i>Participants <small>25/100</small></h4>
               </div>
               <div class="particpation-right"> <a class="view-participation">View Participants</a></div>
            </div>
            <div class="Total-cont">
               <h4 class="title-steek-details">Total Contest (Games)<small>05</small></h4>
            </div>
            <div class="payout">
               <h4 class="title-steek-details">Payout</h4>
               <ul>
                  <li>1st Prize: <b>$20.00</b></li>
                  <li>2st Prize: <b>$20.00</b></li>
                  <li>3st Prize: <b>$20.00</b></li>
                  <li>4st Prize: <b>$20.00</b></li>
                  <li>5st Prize: <b>$20.00</b></li>
               </ul>
            </div>
         </div>
      </div>
   </section>
</div>
@stop