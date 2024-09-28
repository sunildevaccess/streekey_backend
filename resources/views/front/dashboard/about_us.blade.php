@extends('front.layouts.default')
@section('content')
<div class="wraper-inner">
   <!--banner-section-->
  <div class="common-heading text-center mb-5">
          <h2 >
          </h2>
       </div>

   <!--banner-section-->
   <section class="inner-body">
      <div class="container">
         <div class="about-top inner-page-sub-title">
            <h2 >About Us
            </h2>
         
            <!-- <p>
               It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of
               letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for
               'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose.
            </p> -->
            <figure class="inner-page-img"><img src="{{CMS_IMAGE_URL.$aboutUsBanner2->image}}" /></figure>
            <div class="common-heading text-center mb-5">
           
            </div>
            <h2>{{$aboutUsBanner2->name}}</h2>
            {!!$aboutUsBanner2->description !!}
         </div>
         {{-- <div class="our-mission row">
            <div class="our-mission-left col-md-6">
               <h4 class="inner-page-sub-title">{{$our_mission->title}}</h4>
               {!!$our_mission->description !!}
               <!-- <p>
                  It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of
                  letters, as opposed to using ‘Content here, content here’, making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text,
               </p>
               <p>
                  and a search for ‘lorem ipsum’ will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose.It is a long established fact that a
                  reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed.
               </p> -->
            </div>
            <div class="our-mission-right col-md-6">
               <figure class="inner-page-img"><img src="{{CMS_IMAGE_URL.$our_mission->image}}" /></figure>
            </div>
         </div> --}}
         <div class="our-team">
            <div class="inner-comm-heading text-center">
               <h4 class="inner-page-sub-title">{{$our_team->title}}</h4>
               {!!$our_team->description !!}
               <!-- <p>
                  It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of
                  letters, as opposed
               </p> -->
            </div>
            <div class="row our-team-inner">
                @foreach($team_members as $team_member)  
               <div class="col-md-3">
                            
                  <div class="out-team-inner">
                     <figure><img src="{{$team_member->image}}" /></figure>
                     <figcaption>
                        <h4>{{$team_member->name}}</h4>
                        <p>{{$team_member->designation}}</p>
                     </figcaption>
                  </div>

               </div>
               @endforeach
              <!--  <div class="col-md-3">
                  <div class="out-team-inner">
                     <figure><img src="{{WEBSITE_FRONT_IMG_URL}}team-1.png" /></figure>
                     <figcaption>
                        <h4>Dhananjay Preet</h4>
                        <p>Business Development</p>
                     </figcaption>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="out-team-inner">
                     <figure><img src="{{WEBSITE_FRONT_IMG_URL}}team-1.png" /></figure>
                     <figcaption>
                        <h4>Shaurya Preet</h4>
                        <p>Product Head</p>
                     </figcaption>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="out-team-inner">
                     <figure><img src="{{WEBSITE_FRONT_IMG_URL}}team-1.png" /></figure>
                     <figcaption>
                        <h4>Rahul Gilkrist</h4>
                        <p>Co-Founder & CTO</p>
                     </figcaption>
                  </div>
               </div> -->
            </div>
         </div>
      </div>
   </section>
</div>
@stop