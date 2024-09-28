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
                            <span class="price small-price">${{ $streeksDetails->entry_fee }}</span>
                        </div>
                        <div class="tags-box"><small class="paid-position">Paid Position:
                                {{ $streeksDetails->paid_position }}</small>
                            <small class="paid-position grey-bg-position">Rank:

                                @if(!empty($streeksDetails['participantsData']->rank))
                                    {{ $streeksDetails['participantsData']->rank }}
                                @else
                                 0
                                @endif
                            </small>
                        </div>
                        <span class="user-registarion mt-3">Winning Amount: <b class="green-text">${{ number_format($streeksDetails['participantsData']->won_amount,2) }}</b> | Users
                            Registered:
                            {{ $streeksDetails->participants }}/{{ $streeksDetails->maximum_users }}</span>
                        <div class="calander-body mt-4">
                            <div class="calander-box">
                                <figure><i class="ri-calendar-line"></i></figure>
                                <figcaption>
                                    <h6>Start date</h6>
                                    <?php $newDateTime = date('d-m-Y & h:i A', strtotime($streeksDetails->publish_date_time)); ?>
                                    <p>{{ $newDateTime }}</p>
                                </figcaption>
                            </div>
                            <div class="calander-box">
                                <figure><i class="ri-calendar-line"></i></figure>
                                <figcaption>
                                    <h6>end date</h6>
                                    <?php $newDateTime = date('d-m-Y & h:i A', strtotime($streeksDetails->end_date_time)); ?>
                                    <p>{{ $newDateTime }}</p>
                                </figcaption>
                            </div>
                        </div>
                        <div class="calander-body mt-4">
                            <div class="calander-box">
                                <figure><i class="ri-calendar-line"></i></figure>
                                <figcaption>
                                    <h6>publish</h6>
                                    <?php $newDateTime = date('d-m-Y & h:i A', strtotime($streeksDetails->live_date_time)); ?>
                                    <p>{{ $newDateTime }}</p>
                                </figcaption>
                            </div>
                        </div>

                    </figcaption>
                </div>
                <div class="streeks-details-body mt-5">
                    <h4 class="title-steek-details">About</h4>
                    {!! $streeksDetails->description !!}
                    <div class="payout">
                        <h4 class="title-steek-details">Payout</h4>
                        <ul class="payout-list">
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
                    <ul class="list-box-botton">
                        <li>
                            <a href="{{ route('User.wonMyGames', "$streeksDetails->id") }}">
                                <figure><img src="{{ WEBSITE_FRONT_IMG_URL }}games-icon.png"></figure>
                                <figcaption>
                                    <h4>Games</h4>
                                </figcaption>
                            </a>
                        </li>
                        <li>
                            <a href='{{ route('User.ParticipantsWonStreeks', "$streeksDetails->id") }}'>
                                <figure><img src="{{ WEBSITE_FRONT_IMG_URL }}games-icon-2.png"></figure>
                                <figcaption>
                                    <h4>Participants</h4>
                                </figcaption>
                            </a>
                        </li>
                        <li>
                            <a href='{{ route('User.WinnerStreeks', "$streeksDetails->id") }}'>
                                <figure><img src="{{ WEBSITE_FRONT_IMG_URL }}games-icon-3.png"></figure>
                                <figcaption>
                                    <h4>Winners</h4>
                                </figcaption>
                            </a>
                        </li>
                    </ul>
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
