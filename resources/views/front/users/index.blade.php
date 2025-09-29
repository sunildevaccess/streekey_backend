@extends('front.layouts.default')
@section('content')
<div class="wraper-inner bg-grey space-home">
<div class="home-upcomin space-inner">
   <div class="container">
      <div class="row">
         @if (!$streeks->isEmpty())
         @foreach ($streeks as $streek)
         <div class="col-md-6" id="content_{{$streek->id}}" style="display: flex;">
            <div class="upcoming-box-main">
               <div class="upcoming-box">
                  <div class="upcoming-box-L">
                     @if(!empty($streek->image))
                       <figure><img src="{{ $streek->image }}"></figure>
                     @else
                       <figure><img src="{{WEBSITE_FRONT_IMG_URL}}logo.png"></figure>
                     @endif
                  </div> 
                  <div class="upcoming-box-R">
                     <div class="upcoming-box-R-top">
                        <div class="upcoming-box-R-top-left">
                           <small class="tag-no">#{{ $streek->id }}</small>
                           <h4 class="title-name-up">{{ $streek->name }}</h4>
                           <span class="price">${{ $streek->entry_fee }}</span>
                        </div>
                        <div class="upcoming-box-R-top-right">
                           <span class="user-registarion"><i class="fas fa-users"></i> Users
                           Registered: {{ $streek->participants }}
                           {{-- @foreach ($participants as $participant)
                           @if ($participant->streek_id == $streek->id)
                           {{$participant->total}}
                           @else
                           0
                           @endif			
                           @endforeach --}}
                           {{-- 10 --}}
                           </span>
                           <small class="paid-position">Paid Position:
                           {{ $streek->paid_position }}</small>
                        </div>
                     </div>
                     <div class="upcoming-box-R-middle">
                        <div class="calander-box">
                           <figure><i class="ri-calendar-line"></i></figure>
                           <figcaption>
                              <h6>Start date</h6>
                              <?php $newDateTime = date('d-m-Y & h:i A', strtotime($streek->publish_date_time)); ?>
                              <p>{{ $newDateTime }}</p>
                           </figcaption>
                        </div>
                        <div class="calander-box">
                           <figure><i class="ri-calendar-line"></i></figure>
                           <figcaption>
                              <h6>end date</h6>
                              <?php $newDateTime = date('d-m-Y & h:i A', strtotime($streek->live_date_time)); ?>
                              <p>{{ $newDateTime }}</p>
                              <input type="hidden" name="date"
                                 value="{{ $streek->live_date_time }}" class="date_value">
                           </figcaption>
                        </div>
                     </div>
                     <a href='{{ route('User.StreeksDetail', "$streek->id") }}'
                     class="hours-btn">
                     <i class="far fa-clock"></i>
                     <p id="days_{{ $streek->id }}" style="display: none;"></p>
                     <span id="days_span_{{ $streek->id }}"
                        style="display: none;">d</span>&nbsp;
                     <p id="hours_{{ $streek->id }}">00</p>
                     <span>h</span>&nbsp;
                     <p id="minutes_{{ $streek->id }}">00</p>
                     <span>m</span>&nbsp;
                     <p id="seconds_{{ $streek->id }}">00</p>
                     <span>s</span> &nbsp;
                     </a>
                  </div>
               </div>
            </div>
         </div>
         <script type="text/javascript">
         function changeTimezone(date, ianatz) {

            // suppose the date is 12:00 UTC
            var invdate = new Date(date.toLocaleString('en-US', {
            timeZone: ianatz
            }));

            // then invdate will be 07:00 in Toronto
            // and the diff is 5 hours
            var diff = date.getTime() - invdate.getTime();

            // so 12:00 in Toronto is 17:00 UTC
            return new Date(date.getTime() - diff); // needs to substract
         }
            setInterval(function() {
                let streeks_id = "{{ $streek->id }}";

                let timeParsed = "{{ $streek->live_date_time }}".replace(' ', 'T').split(/[^0-9]/);
                let CountDownDate = new Date(new Date (timeParsed[0],timeParsed[1]-1,timeParsed[2],timeParsed[3],timeParsed[4],timeParsed[5])).getTime();
                here = new Date();
                var now = changeTimezone(here, "America/Los_Angeles");
                let distance = CountDownDate - now;
                let days = Math.floor(distance / (1000 * 60 * 60 * 24));
                let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                let seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
                if(days<0 ){
                   // console.log(days);
                    document.getElementById("content_" + streeks_id).style.display = "none";
                  //   $.ajax({
                  //       url : '{{ URL('move-status-to-active') }}',
                  //       type: "get", 
                  //       success: function(response) {
                  //           location.reload();
                  //       },
                  //   });
                }
                if (days > 0) {
                    document.getElementById("days_" + streeks_id).style.display = "block";
                    document.getElementById("days_span_" + streeks_id).style.display = "block";
                    document.getElementById("days_" + streeks_id).innerHTML = days;
                }
                document.getElementById("hours_" + streeks_id).innerHTML = hours;
                document.getElementById("minutes_" + streeks_id).innerHTML = minutes;
                document.getElementById("seconds_" + streeks_id).innerHTML = seconds;
            }, 1000);
         </script>
         @endforeach
         @else
         <div class="no-data-box">
            <img src="{{ WEBSITE_FRONT_IMG_URL }}noData.svg">
            <h4 style="text-align: center"> {{ trans('Record not found.') }}</h4>
         </div>
         @endif
      </div>
   </div>
</div>
@stop