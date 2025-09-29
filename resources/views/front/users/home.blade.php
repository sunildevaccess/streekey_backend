@extends('front.layouts.default_landing_page')
@section('content')
<div class="wraper-inner">
   <div class="main-banner">
      <div class="banner-main-box">
         <div class="banner-top">
            <div class="container">
               <div class="banner-top-inner">
                  <div class="banner-top-L">
                     <h1>Pay Your Bills with your Fantasy Sports Skills!</h1>
                     <p>We'll match your first deposit up to $100!</p>
                     <a class="banner-btn" href="{{route('User.signup')}}">Get Streekey</a>
                  </div>
                  <div class="banner-top-R">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/banner-mob001.png"></figure>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="download-app win-streeks">
         <div class="container">
            <div class="row">
               <div class="col-6 download-app-L text-center">
                  <img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/mobile-hand.png">
               </div>
               <div class="col-6 download-app-R">
                  <div class="common-heading text-left">
                     <h2 class="text-white">Win A Streek Every Week!</h2>
                     <p>Streekey is the first of its kind fantasy game that takes the simplicity of binary questions and combines it with must see sporting events to deliver fans the ultimate
                        fantasy experience. 
                     </p>
                     <p>Anyone can play but only a skilled sports fan can get Streekey.</p>
                     <div class="get-streekey-btn">
                        <a href="javascript:;" class="banner-btn">Get Streekey</a> 	
                     </div>
                  </div>
                  <div class="play-btn-app mt-5">
                     <a href="" class="me-3"><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/google-play-btn.png"></a>
                     <a href=""><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/app-store-btn.png"></a>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="leader-bored comm-space">
         <div class="container">
            <div class="common-heading text-center">
               <h1 class="up-heaading pb-3">The Leader in Multi Day Fantasy Sports</h1>
               <h3 class="text-white">How Is Multi Day Fantasy Sports Better <br> Than DFS And Season Long?</h3>
            </div>
            <div class="leader-chart-box scroll-leader-chart">
               <div class="scroll-leader-chart-box">
                  <div class="leader-box-head">
                     <div class="leader-list-title">
                        <h3>Description</h3>
                     </div>
                     <div class="leader-list-title">
                        <h3>Streekey</h3>
                     </div>
                     <div class="leader-list-title">
                        <h3>DFS</h3>
                     </div>
                     <div class="leader-list-title">
                        <h3>Season Long</h3>
                     </div>
                  </div>
                  <div class="leader-B-content">
                     <div class="leader-B-content-inner">
                        <div class="leader-B-list">
                           <span>No Penalty for player injuries or game cancellations</span>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-check">
                           <i class="ri-check-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                  </div>
                  <div class="leader-B-content">
                     <div class="leader-B-content-inner">
                        <div class="leader-B-list">
                           <span>Higher % of the field wins</span>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-check">
                           <i class="ri-check-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                  </div>
                  <div class="leader-B-content">
                     <div class="leader-B-content-inner">
                        <div class="leader-B-list">
                           <span>Bonuses for Top Leaderboard Finishers</span>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-check">
                           <i class="ri-check-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                  </div>
                  <div class="leader-B-content">
                     <div class="leader-B-content-inner">
                        <div class="leader-B-list">
                           <span>Streak questions are based on “Must See” games and players</span>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-check">
                           <i class="ri-check-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                  </div>
                  <div class="leader-B-content">
                     <div class="leader-B-content-inner">
                        <div class="leader-B-list">
                           <span>Get More Sweat for your Bucks</span>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-check">
                           <i class="ri-check-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                  </div>
                  <div class="leader-B-content">
                     <div class="leader-B-content-inner">
                        <div class="leader-B-list">
                           <span>Warm Up Questions makes it easy to join any streek</span>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-check">
                           <i class="ri-check-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                  </div>
                  <div class="leader-B-content">
                     <div class="leader-B-content-inner">
                        <div class="leader-B-list">
                           <span>Free Second chance to win with every paid entry</span>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-check">
                           <i class="ri-check-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                     <div class="leader-B-content-inner">
                        <div class="leader-B-close">
                           <i class="ri-close-line"></i>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="how-to-play comm-space" id="howtoplay">
         <div class="container">
            <div class="row how-to-play-content mt-5">
               <div class="col-6 how-to-play-R">
                  <h2 class="text-white">How To Play?</h2>
                  <h3>Quickly enter a streek any time</h3>
                  <p>Once you join a streek you will be able to view the warmup questions. Once you answer the
                     warmups, the game starts to heat up! Questions will get more difficult and require some
                     research and knowledge of sports in order to get them correct. Make your picks wisely
                     because one wrong answer will get you eliminated from the streek. Whoever gets on the
                     hottest streek will end up on top every week. Let's get Streekey!
                  </p>
               </div>
               <div class="col-6 how-to-play-L">
                  {{-- 
                  <div class="wrapper-video">
                     <img id="video-cover" src="https://i.ytimg.com/vi/d7lCZ0rpH3o/maxresdefault.jpg"
                        alt="Video title">
                     <iframe id="player" width="560" height="506"
                        src="https://www.youtube.com/embed/d7lCZ0rpH3o" frameborder="0"
                        allow="autoplay; encrypted-media" allowfullscreen></iframe>
                     <button id="play" class="play-btn">
                     <img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/play-icon.svg">
                     </button>
                  </div>
                  --}}
                  <div class="video-box">
                     <!-- <video width="560" height="506" controls>
                        <source src="{{asset('public/front/StreekeyHowToPlayVideo.mov')}}" type="video/mp4">
                     </video> -->
                  </div>
               </div>
            </div>
            <div class="row how-play-steps ">
               <div class="col-4">
                  <div class="ow-play-steps-content">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/device1.png"></figure>
                     <figcaption>
                        <h4>Join Streek</h4>
                        <p>Choose from single sports or multi-sport (MiX) streeks. You can play as many
                           streeks as you want as long as registration is open.
                        </p>
                     </figcaption>
                  </div>
               </div>
               <div class="col-4">
                  <div class="ow-play-steps-content">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/device2.png"></figure>
                     <figcaption>
                        <h4>Make your picks</h4>
                        <p>Read the questions, do your research, and select the answer you feel will be the
                           correct outcome.
                        </p>
                     </figcaption>
                  </div>
               </div>
               <div class="col-4">
                  <div class="ow-play-steps-content">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/device3.png"></figure>
                     <figcaption>
                        <h4>Sweat the game</h4>
                        <p>Feel the excitement of watching the games while playing Streekey at the same
                           time. Get the most consecutive correct picks and win the streek!
                        </p>
                     </figcaption>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="streeks-exp comm-space">
         <div class="container">
            <div class="common-heading text-center">
               <h2 class="text-white">The Streekey Experience</h2>
               <p>Immerse Yourself In the Action with features that make watching sports more exciting?</p>
            </div>
            <div class="row streeks-exp-list">
               <div class="col-4">
                <div class="streeks-exp-box"> 	
                  <div class="streeks-exp-box-head">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/icon1.png"></figure>
                  </div>
                  <figcaption>
                   <h4>Real Time Alerts</h4>
                  <p>Get notified when there is a game cancellation, when you get in the money, and when
                     streeks are released. 
                  </p>
                  </figcaption>
                 </div> 
               </div>

               <div class="col-4">
               	 <div class="streeks-exp-box">
                  <div class="streeks-exp-box-head">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/icon2.png"></figure>
                  </div>
                  <figcaption>
                   <h4>Stats</h4>
                   <p>Check out your opponent's stats and see how you rank against the competition. </p>
                  </figcaption>
                 </div> 
               </div>

               <div class="col-4">
                <div class="streeks-exp-box">	
                  <div class="streeks-exp-box-head">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/icon3.png"></figure>
                  </div>
                  <figcaption>
                   <h4>Bonuses</h4>
                   <p>Many different way to win prizes such as Perfects, Fatalities, referrals, and first deposit. </p>
                  </figcaption> 
                </div> 
               </div>
               
               <div class="col-4">
                <div class="streeks-exp-box">	
                  <div class="streeks-exp-box-head">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/icon4.png"></figure>
                  </div>
                  <figcaption>
                   <h4>2nd Chance</h4>
                   <p>Free opportunity to win real prizes with every streek entry. </p>
                  </figcaption> 
                </div>  
               </div>

               <div class="col-4">
                <div class="streeks-exp-box">	
                  <div class="streeks-exp-box-head">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/icon5.png"></figure>
                  </div>
                  <figcaption>
                   <h4>Streekey Board</h4>
                   <p>Get your name on top and win more prizes and bragging rights. </p>
                  </figcaption>  
                </div>  
               </div>

               <div class="col-4">
               	<div class="streeks-exp-box">
                  <div class="streeks-exp-box-head">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/icon6.png"></figure>
                  </div>
                  <figcaption>
                   <h4>Game Hints</h4>
                   <p>Key information regarding the question will be available for some games. </p>
                  </figcaption> 
                </div>  
               </div>

               <div class="col-4">
                <div class="streeks-exp-box">	
                  <div class="streeks-exp-box-head">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/icon7.png"></figure>
                  </div>
                  <figcaption>
                   <h4>Free Streaks to play</h4>
                   <p>Practice your streek game and become a pro in no time. </p>
                  </figcaption>
                </div>  
               </div>
               
               <div class="col-4">
                <div class="streeks-exp-box">	
                  <div class="streeks-exp-box-head">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/icon8.png"></figure>
                  </div>
                  <figcaption>
                   <h4>Refer a Friend</h4>
                   <p>Refer anyone to Streekey and earn three free streek entries. </p>
                  </figcaption> 
                </div>  
               </div>

               <div class="col-4">
                <div class="streeks-exp-box">	
                  <div class="streeks-exp-box-head">
                     <figure><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/icon9.png"></figure>
                  </div>
                  <figcaption>
                   <h4>Rewards</h4>
                   <p>Collect Keys which you can use to get into streaks and trade for merchandise. </p>
                  </figcaption> 
                </div>  
               </div>
            </div>
         </div>
      </div>

      <div class="out-players">
         <div class="container">
            @if(!empty($testimonials))
<!--             <div class="common-heading text-center">
               <h2 class="text-white">What Our <span class="text-green">Players </span> Are Saying
               </h2>
            </div>
            <div class="slider-box mt-4">
               <div class="owl-carousel owl-theme slider-owl">
                  @foreach($testimonials as $testimonial)
                  <div class="item">
                     <div class="slider-box-content">
                        <div class="item-head">
                           <figure><img src="{{TEAM_MEMBERS_IMAGE_URL.$testimonial->image}} "></figure>
                           <h4>{{$testimonial->name}}</h4>
                        </div>
                        <p>
                           {!!$testimonial->description!!}
                        </p>
                     </div>
                  </div>
                  @endforeach
               </div>
            </div> -->
            @endif
            <div class="row rating-mob-img-box">
               <div class="col-6 download-app-R">
                  <div class="common-heading text-left">
                     <h2 class="text-white">Download The Streekey App</h2>
                     <div class="rating-logo-box">
                        <span class="Streekey-small-logo"><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/logo2.png"></span>
                        <div class="rating-log-R">
                           <h5>Streekey</h5>
                           
                          <div class="rating-text-box">
                           <ul class="rating-list">
                              <li><i class="ri-star-fill"></i></li>
                              <li><i class="ri-star-fill"></i></li>
                              <li><i class="ri-star-fill"></i></li>
                              <li><i class="ri-star-fill"></i></li>
                              <li><i class="ri-star-fill"></i></li>
                           </ul>
                           <small>4.9 app store rating</small>
                          </div>
                        </div>
                     </div>
                  </div>
                  <div class="play-btn-app mt-4">
                     <a href="" class="me-3"><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/google-play-btn.png"></a>
                     <a href=""><img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/app-store-btn.png"></a>
                  </div>
               </div>

               <div class="col-6 download-app-L text-center">
                  <img src="{{WEBSITE_MARKETING_PAGE_IMG_URL}}/images/app-download.png">
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@stop
