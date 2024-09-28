@extends('front.layouts.default')
@section('content')
<div class="wraper-inner space-home">
   <section class="mt-5">
      <div class="container">
         <div class="questions-box">
            <div class="questions-head text-center">
               <h3>Questions</h3>
               <p>Please click the correct answer from the given options</p>
            </div>
            <div class="user-name-blog">
               <div class="user-name-blog-L">
                  <figure><img src="{{WEBSITE_FRONT_IMG_URL}}steakimg1.png"></figure>
                  <figcaption>
                     <h3>Streek Name</h3>
                  </figcaption>
               </div>
               <div class="user-name-blog-R">
                  <figure><img src="{{WEBSITE_FRONT_IMG_URL}}que-user.png"></figure>
                  <figcaption>
                     <h3><a>@johnstone01</a></h3>
                  </figcaption>
               </div>
            </div>
            <div class="questions-answred">
               <p>Questions Answered: 07/10</p>
            </div>
            <div class="questions-body">
               <div class="questions-b-box">
                  <span class="questions-blog"><b>Q-1.</b> Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat</span>
                  <div class="answer-body">
                     <div class="answer-blog">
                        <label class="radio-design">
                           <input type="radio" checked="checked" name="radio">
                           <span class="checkmark"></span>
                           <div class="questions-blog-content question-flex">
                              <span>A</span>
                              <P>Option A Alternative</P>
                           </div>
                        </label>
                        <label class="radio-design locked-question yallow-locked">
                           <input type="radio" checked="checked" name="radio">
                           <span class="checkmark"></span>
                           <div class="questions-blog-content question-flex">
                              <span>A</span>
                              <P>Option A Alternative</P>
                           </div>
                        </label>
                     </div>
                     <div class="calander-box-main">
                        <div class="calander-box">
                           <figure><i class="ri-calendar-line"></i></figure>
                           <figcaption>
                              <h6>QUESTION RELEASE DATE & TIME</h6>
                              <p>01-11-2021 &amp; 11:00 AM</p>
                           </figcaption>
                        </div>
                        <div class="calander-box">
                           <figure><i class="ri-calendar-line"></i></figure>
                           <figcaption>
                              <h6>Game lock date & time</h6>
                              <p>01-11-2021 &amp; 11:00 AM</p>
                           </figcaption>
                           <a class="hours-btn small-hours"> <i class="far fa-clock"></i> 05d 10h 12m 05s</a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="questions-b-box">
                  <span class="questions-blog"><b>Q-1.</b> Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat</span>
                  <div class="answer-body">
                     <div class="answer-blog">
                        <label class="radio-design">
                           <input type="radio" checked="checked" name="radio">
                           <span class="checkmark"></span>
                           <div class="questions-blog-content question-flex">
                              <span>A</span>
                              <P>Option A Alternative</P>
                           </div>
                        </label>
                        <label class="radio-design locked-question pink-locked pink-checked">
                           <input type="radio" checked="checked" name="radio">
                           <span class="checkmark"></span>
                           <div class="questions-blog-content question-flex">
                              <span>A</span>
                              <P>Option A Alternative</P>
                           </div>
                        </label>
                     </div>
                     <div class="calander-box-main">
                        <div class="calander-box">
                           <figure><i class="ri-calendar-line"></i></figure>
                           <figcaption>
                              <h6>QUESTION RELEASE DATE & TIME</h6>
                              <p>01-11-2021 &amp; 11:00 AM</p>
                           </figcaption>
                        </div>
                        <div class="calander-box">
                           <figure><i class="ri-calendar-line"></i></figure>
                           <figcaption>
                              <h6>answer lock date & time</h6>
                              <p>01-11-2021 &amp; 11:00 AM</p>
                           </figcaption>
                           <a class="hours-btn small-hours"> <i class="far fa-clock"></i> 05d 10h 12m 05s</a>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="questions-b-box">
                  <span class="questions-blog"><b>Q-1.</b> Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat</span>
                  <div class="answer-body">
                     <div class="answer-blog">
                        <label class="radio-design yallow-checked">
                           <input type="radio" checked="checked" name="radio">
                           <span class="checkmark"></span>
                           <div class="questions-blog-content question-flex">
                              <span>A</span>
                              <P>Option A Alternative</P>
                           </div>
                        </label>
                        <label class="radio-design yallow-checked">
                           <input type="radio" checked="checked" name="radio">
                           <span class="checkmark"></span>
                           <div class="questions-blog-content question-flex">
                              <span>A</span>
                              <P>Option A Alternative</P>
                           </div>
                        </label>
                     </div>
                     <div class="calander-box-main">
                        <div class="calander-box">
                           <figure><i class="ri-calendar-line"></i></figure>
                           <figcaption>
                              <h6>QUESTION RELEASE DATE & TIME</h6>
                              <p>01-11-2021 &amp; 11:00 AM</p>
                           </figcaption>
                        </div>
                        <div class="calander-box">
                           <figure><i class="ri-calendar-line"></i></figure>
                           <figcaption>
                              <h6>answer lock date & time</h6>
                              <p>01-11-2021 &amp; 11:00 AM</p>
                           </figcaption>
                           <a class="hours-btn small-hours"> <i class="far fa-clock"></i> 05d 10h 12m 05s</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
@stop