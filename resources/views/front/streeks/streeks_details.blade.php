@extends('front.layouts.default')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

<div class="wraper-inner space-home">
   <section class="mt-5">
      <div class="container">
         <div class="streeks-details">
            <figure class="streeks-details-left">
               @if(!empty($streeksDetails->image))
                  <img src="{{ $streeksDetails->image }}">
               @else
                  <img src="{{WEBSITE_FRONT_IMG_URL}}logo.png">
               @endif
            </figure>
            <figcaption class="streeks-details-right">
               <div class="streeks-details-R-head">
                  <h2>{{ $streeksDetails->name }}</h2>
                  <?php $userStreekStatus = DB::table('streek_participant')->where('streek_id',$streeksDetails->id)->where('user_id',Auth::user()->id)->where('status',1)->first();
                     if(isset($userStreekStatus->status) && $userStreekStatus->status==1){
                         echo '<a class="publish">Published</a>';
                     }else{
                     ?>
                  
                  <a class="publish">{{ streek_status[$streeksDetails->status] }}</a>
                  <?php        
                     }
                     ?>
               </div>
               <small class="paid-position">Paid Position: {{ $streeksDetails->paid_position }}</small>
               <span class="price-streeks">${{ $streeksDetails->entry_fee }}</span>
               <div class="calander-body">
                  <div class="calander-box">
                     <figure><i class="ri-calendar-line"></i></figure>
                     <figcaption>
                        <h6>PUBLISH</h6>
                        <?php $newDateTime = date('d-m-Y & h:i A', strtotime($streeksDetails->publish_date_time)); ?>
                        <p>{{ $newDateTime }}</p>
                     </figcaption>
                  </div>
                  <div class="calander-box">
                     <figure><i class="ri-calendar-line"></i></figure>
                     <figcaption>
                        <h6>START/registration closed</h6>
                        <?php $newDateTime = date('d-m-Y & h:i A', strtotime($streeksDetails->live_date_time)); ?>
                        <p>{{ $newDateTime }}</p>
                     </figcaption>
                  </div>
               </div>
               @if(isset($userStreekStatus->status) && $userStreekStatus->status == 1)
               <div class=" steek-details-btb mt-4 pt-2">
                  <a href="{{ route('User.StreeksGame', "$streeksDetails->id") }}"  type="button"
                     class="btn common-btn green-btn small-btn trans-btn big-btn hvr-sweep-to-right mr-5"
                     >Games</a>
                  <button class="btn common-btn small-btn green-btn big-btn hvr-sweep-to-right"
                     data-toggle="modal" data-target="#Leave-Streek">Leave
                  Streek</button>
               </div>
               {{-- 
               <div class="mt-4 pt-2"> <button
                  class="btn common-btn green-btn big-btn hvr-sweep-to-right enterstreek"
                  value="{{ $streeksDetails->id }}">Enter the streek</button></div>
               --}}
               @else
               {{-- data-toggle="modal" data-target="#pay-out" --}}
                  @if($streeksDetails->status != 5)
                     <div class="mt-4 pt-2"> <a class="btn common-btn green-btn big-btn hvr-sweep-to-right"
                     onclick="CheckMaxUser({{ $streeksDetails->id }})" >Enter the streek</a></div>
                   @endif
               @endif
            </figcaption>
         </div>
         <div class="streeks-details-body mt-5">
            <h4 class="title-steek-details">About</h4>
            {!! $streeksDetails->description !!}
            <!-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
               <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p> -->
            <div class="particpation">
               <div class="particpation-left">
                  <h4 class="title-steek-details"> <i class="fas fa-users"></i>Participants <small>
                     {{ $streeksDetails->participants }}
                     {{-- @php  $yy=0;  @endphp
                     @foreach ($participants as $participant)
                     @if ($participant->streek_id == $streeksDetails->id)
                     {{$participant->total}}
                     @php  $yy+=1; @endphp
                     @endif
                     @endforeach
                     @if ($yy == 0){{0}}@endif/ --}}/
                     {{ $streeksDetails->maximum_users }}
                     </small>
                  </h4>
               </div>
               <div class="particpation-right">
                  <a href='{{ route('User.Participants', "$streeksDetails->id") }}'
                  class="view-participation">View Participants</a>
               </div>
            </div>
            <div class="Total-cont">
               <h4 class="title-steek-details">Total Contest
                  (Games)<small>{{ $streeksDetails->number_of_contest }}</small>
               </h4>
            </div>
            <div class="payout">
               <h4 class="title-steek-details">Payout</h4>
               <ul>
                  @foreach ($streeksDetails->streeks_payout as $streeks_payout)
                  <?php 
                     $position = '';
                     
                     if($streeks_payout->position == 1){
                         $position = 'st';
                     }elseif($streeks_payout->position == 2){
                             $position = 'nd';
                      }elseif($streeks_payout->position == 3){
                         $position = 'rd';
                     }else{
                          $position = 'th';
                     }
                     
                     ?>
                  <li>{{ $streeks_payout->position }}{{$position}} Prize: <b>${{ $streeks_payout->amount }}</b>
                  </li>
                  @endforeach
               </ul>
            </div>
         </div>
      </div>
   </section>
</div>
<!-- Modal-pay-out -->
<div class="modal fade common-modal" id="pay-out" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
   aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true"><i class="ri-close-line"></i></span>
         </button>
         <div class="modal-body">
            <figure class="text-center mb-4"><img src="{{ WEBSITE_FRONT_IMG_URL }}bill-pay-icon.png"></figure>
            <div class="modal-text">
               <p>Are you sure you want to <b>pay ${{ $streeksDetails->entry_fee }}?</b></p>
            </div>
         </div>
         <div class="modal-footer-bottom">
            <?php   $current_amount = Auth::user()->amount;?>
            <button type="button" class="btn common-btn green-btn hvr-sweep-to-right enterstreek"
               data-dismiss="modal"  onclick="PayAmount({{ $streeksDetails->entry_fee }},{{ $streeksDetails->id }},{{ $current_amount }})">Yes</button>
            <button type="button" class="btn common-btn trans-btn hvr-sweep-to-right close-popup">No</button>
         </div>
      </div>
   </div>
</div>
<!-- Modal congratulations-->
<div class="modal fade common-modal" id="congratulations-box" tabindex="-1" role="dialog"
   aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true"><i class="ri-close-line"></i></span>
         </button>
         <div class="modal-body">
            <figure class="text-center mb-4"><img src="{{ WEBSITE_FRONT_IMG_URL }}check-congrats-img.png">
            </figure>
            <div class="modal-text"> <b>Congratulations</b>
               <span>The streek will starts on  {{$streeksDetails->live_date_time}}.</span>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- Modal-upcoming-streek-details-->
<div class="modal fade common-modal" id="Leave-Streek" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
   aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true"><i class="ri-close-line"></i></span>
         </button>
         <div class="modal-body">
            <figure class="text-center mb-4"><img src="{{ WEBSITE_FRONT_IMG_URL }}leave-streak-img.png"></figure>
            <div class="modal-text">
               <p>Are you sure want to<br>leave the streek?</p>
            </div>
         </div>
         <div class="modal-footer-bottom">
            <button type="button" class="btn common-btn green-btn hvr-sweep-to-right leavestreek" onclick="LeaveAmount({{ $streeksDetails->entry_fee }},{{ $streeksDetails->id }})"
               value="{{ $streeksDetails->id }}"   data-dismiss="modal">Yes</button>
            <button type="button" class="btn common-btn trans-btn hvr-sweep-to-right close-popup">No</button>
         </div>
      </div>
   </div>
</div>
<script>
   $(".close-popup").click(function() {
      $("#pay-out").modal('hide');
       //location.reload();
   
   })

function CheckMaxUser(streek_id){
   var streek_id = streek_id;
   $.ajax({
      url: '{{ URL('/check-max-user') }}',
      type: 'post',
      data: {
         'id': streek_id,
      },
      headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(result) {
      const myArr = JSON.parse(result);
      //   console.log(myArr.status);
         if(myArr.status==1){
            $('#pay-out').modal('show');
         }else{
            location.reload()
         }
      }
   })  
}

   function PayAmount(Amount, streek_id,current_amount) {
      var Amount = Amount;
       var streek_id = streek_id;
      
       $.ajax({
           url: '{{ URL('/join-streek') }}',
           type: 'post',
           data: {
               'id': streek_id,
               'amount':Amount,
           },
           headers: {
               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
           success: function(result){
            const myArr = JSON.parse(result);

               if(myArr.status == 0) {
                     location.reload()

               }else{
                 
                  $("#congratulations-box").modal('show'); 
                  window.setTimeout(function() {
                     window.location.href = '{{ URL('streeks-details') }}/' + streek_id;
                  }, 3000);
               }
           }
       })
       
   }

   // setTimeout(function() { $("#congratulations-box").hide(); }, 10000)
</script>
<script>
   $(".close-popup").click(function() {
      $("#Leave-Streek").modal('hide');
     //  location.reload();
   })
   // $(".leavestreek").click(function() {
   //     var streek_id = $(this).val();
   //     $.ajax({
   //         url: '{{ URL('/leave-streek') }}',
   //         type: 'post',
   //         data: {
   //             'id': streek_id
   //         },
   //         headers: {
   //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
   //         },
   //         success: function(result) {
   //             window.location.href = '{{ URL('home') }}'
   //         }
   //     })
   // });
   
   function LeaveAmount(Amount, streek_id) {
       
       var Amount = Amount;
       var streek_id = streek_id;
       $.ajax({
           url: '{{ URL('/leave-streek') }}',
           type: 'post',
           data: {
               'id': streek_id,
               'amount':Amount,
           },
           headers: {
               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
           success: function(result) {
               const myArr = JSON.parse(result);
               if(myArr.status==1){
                  window.location.href = '{{ URL('home') }}'
               }else{
                  toastr.error('Something went wrong.');
               }
           }
       })
   }
</script>
@stop
