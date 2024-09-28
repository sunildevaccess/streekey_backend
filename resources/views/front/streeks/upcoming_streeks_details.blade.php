@extends('front.layouts.default')
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
                            <a class="publish">{{ streek_status[$streeksDetails->status] }}</a>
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
                        <div class=" steek-details-btb mt-4 pt-2">
                            <a href="{{ route('User.StreeksGame', "$streeksDetails->id") }}" type="button"
                                class="btn common-btn green-btn small-btn trans-btn big-btn hvr-sweep-to-right mr-5"
                                >Games</a>

                            <button class="btn common-btn small-btn green-btn big-btn hvr-sweep-to-right"
                                data-toggle="modal" data-target="#Leave-Streek">Leave
                                Streek</button>
                            {{-- <button class="btn common-btn small-btn green-btn big-btn hvr-sweep-to-right leavestreek"
                                value="{{ $streeksDetails->id }}" data-toggle="modal" data-target="#Leave-Streek">Leave
                                Streek</button> --}}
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
                        <div class="particpation-right"> <a class="view-participation"
                                href='{{ route('User.Participants', "$streeksDetails->id") }}'>View Participants</a>
                        </div>
                    </div>
                    <div class="Total-cont ">
                        <h4 class="title-steek-details">Total Contest
                            (Games)<small>{{ $streeksDetails->number_of_contest }}</small></h4>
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
                        <p>Are you sure want to <b>pay ${{ $streeksDetails->entry_fee }}</b></p>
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
            $("#Leave-Streek").hide();
            location.reload();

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
                           }
                }
            })
        }
    </script>
@stop
