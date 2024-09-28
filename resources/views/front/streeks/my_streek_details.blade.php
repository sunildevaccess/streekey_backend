@extends('front.layouts.default')
@section('content')
    <div class="wraper-inner space-home">
        <section class="space-inner">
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
                            <a class="publish">Active</a>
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
                                    <p>01-11-2021 &amp; 11:00 AM</p>
                                </figcaption>
                            </div>
                        </div>

                    </figcaption>
                </div>
                <div class="streeks-details-body mt-5">
                    <h4 class="title-steek-details">About</h4>
                    {!! $streeksDetails->description !!}
                    <div class="particpation streeks-details-inner-head">
                        <div class="particpation-left ">
                            <h4 class="title-steek-details"> <i class="fas fa-users"></i>Participants
                                <small>{{ $streeksDetails->participants }}/{{ $streeksDetails->maximum_users }}</small>
                            </h4>
                        </div>
                        <div class="particpation-right"> <a
                                href='{{ route('User.ParticipantsMyStreeks', "$streeksDetails->id") }}'
                                class="view-participation">View Participants</a></div>
                    </div>
                    <div class="Total-cont ">
                        <h4 class="title-steek-details">Total Contest
                            (Games)<small>{{ $streeksDetails->number_of_contest }}</small></h4>
                    </div>
                    <div class="Active-part streeks-details-inner-head">
                        <h4 class="title-steek-details">Active Participants<small>{{ $streeksDetails->active_participants}}</small></h4>
                        <div class="particpation-right">
                             <a href='{{ route('User.ActiveParticipants', "$streeksDetails->id") }}' class="view-participation">View Active Participants</a>
                        </div> 
                    </div>
                    <div class="payout">
                        <h4 class="title-steek-details">Payout</h4>
                        <ul>
                            {{-- <li><a data-toggle="modal" data-target="#pay-out">1st Prize: <b>$20.00</b></a></li> --}}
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
                    <figure class="text-center mb-4"><img src="images/bill-pay-icon.png"></figure>
                    <div class="modal-text">
                        <p>Are you sure want to <b>pay $20.00</b></p>
                    </div>
                </div>
                <div class="modal-footer-bottom">
                    <button type="button" class="btn common-btn green-btn hvr-sweep-to-right"
                        data-dismiss="modal">Yes</button>
                    <button type="button" class="btn common-btn trans-btn hvr-sweep-to-right">No</button>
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
                    <figure class="text-center mb-4"><img src="images/check-congrats-img.png"></figure>
                    <div class="modal-text"> <b>Congratulations</b>
                        <span>The streek will starts on 01-11-2021
                            date.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
