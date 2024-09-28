@extends('front.layouts.default')
@section('content')
<div class="wraper-inner bg-grey space-home">
   <div class="Notification-box space-inner">
      <div class="container">
         <div class="inner-title text-center">Notifications</div>
         @if (!empty($todayNotifications))
         <div class="notifi-box-list">
            
               <div class="notifi-content-list">
               <h5 class="notifi-info">Today</h5>
               <ul class="notification-list">
                  @foreach ($todayNotifications as $notification )
                  <li>
                     <figure>
                         @if(!empty($notification->image))
                              <img src="{{STREEKS_IMAGE_URL.$notification->image}}">
                           @else
                              <img src="{{WEBSITE_IMG_URL}}cydefav.png">
                           @endif





                        <!-- <img src="{{STREEKS_IMAGE_URL.$notification->image}}"> -->
                     </figure>
                     <figcaption>
                        <div class="notify-head-R-inner">
                           <h4>{{$notification->title}}</h4>
                           <?php
                              $time = date("H:i",strtotime($notification->created_at));
                           ?>
                           <small>{{$time}}</small>
                        </div>
                  <p>{{$notification->message}}</p>
                     </figcaption>
                  </li>
                  @endforeach

               </ul>
            </div>
           
            
         </div>
         @endif
         
          @if (!empty($yesterdayNotifications))
         <div class="notifi-box-list">
            
               <div class="notifi-content-list">
               <h5 class="notifi-info">Yesterday</h5>
               <ul class="notification-list">
                  @foreach ($yesterdayNotifications as $notification )
                  <li>
                     <figure><img src="{{STREEKS_IMAGE_URL.$notification->image}}"></figure>
                     <figcaption>
                        <div class="notify-head-R-inner">
                           <h4>{{$notification->title}}</h4>
                           <?php
                              $time = date("H:i",strtotime($notification->created_at));
                           ?>
                           <small>{{$time}}</small>
                        </div>
                  <p>{{$notification->message}}</p>
                     </figcaption>
                  </li>
                  @endforeach

               </ul>
            </div>
           
            
         </div>
         @endif
          @if (!empty($MonthNotifications))
         <div class="notifi-box-list">
            
               <div class="notifi-content-list">
               <h5 class="notifi-info">Month</h5>
               <ul class="notification-list">
                  @foreach ($MonthNotifications as $notification )
                  <li>
                     <figure><img src="{{STREEKS_IMAGE_URL.$notification->image}}"></figure>
                     <figcaption>
                        <div class="notify-head-R-inner">
                           <h4>{{$notification->title}}</h4>
                           <?php
                              $time = date("H:i",strtotime($notification->created_at));
                           ?>
                           <small>{{$time}}</small>
                        </div>
                  <p>{{$notification->message}}</p>
                     </figcaption>
                  </li>
                  @endforeach

               </ul>
            </div>
           
            
         </div>
         @endif
                  

      </div>
   </div>
</div>
@stop