@extends('front.layouts.default')
@section('content')
    <div class="wraper-inner bg-grey space-home">
        <div class="">
            <div class="header-tabs header-tabs-space">
                <div class="container">
                    <h2 class="inner-title text-center">Recent History</h2>
                    <div class="tabs-comm">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="tab-1" data-toggle="tab" href="#tab1" role="tab"
                                    aria-controls="home" aria-selected="true">Won Streeks</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-2" data-toggle="tab" href="#tab2" role="tab"
                                    aria-controls="profile" aria-selected="false">Lost Streeks</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="tab-content mt-5 pt-4" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab-1">
                        <div class="row">
                            @if (!$wonStreeks->isEmpty())

                                @foreach ($wonStreeks as $wonStreek)
                                    <div class="col-md-6">
                                        <div class="upcoming-box-main">
                                            <div class="upcoming-box">
                                                <div class="upcoming-box-L">
                                                    @if(!empty($wonStreek->image))
                                                    <figure><img src="{{ STREEKS_IMAGE_URL . $wonStreek->image }}">
                                                    </figure>
                                                    @else
                                                    <figure><img src="{{WEBSITE_FRONT_IMG_URL}}logo.png"></figure>
                                                    @endif
                                                </div>
                                                <div class="upcoming-box-R">
                                                    <div class="upcoming-box-R-top">
                                                        <div class="upcoming-box-R-top-left">
                                                            <h4 class="title-name-up">{{ $wonStreek->name }}</h4>
                                                            <small class="paid-position">Paid Position:
                                                                {{ $wonStreek->paid_position }}</small>
                                                        </div>
                                                        <div class="upcoming-box-R-top-right">
                                                            <span
                                                                class="price small-price">${{ $wonStreek->entry_fee }}</span>
                                                            <small class="paid-position grey-bg-position">Rank:
                                                                @if(!empty($wonStreek->rank))
                                                                    {{ $wonStreek->rank }}
                                                                
                                                                @else
                                                                 0
                                                                @endif
                                                                </small>
                                                        </div>
                                                    </div>
                                                    <div class="upcoming-box-R-middle">
                                                        <span class="user-registarion">Won Amount: <b
                                                                class="green-text">${{ number_format($wonStreek->won_amount,2) }}</b> | Users Registered:
                                                            {{ $wonStreek->participants }}/{{ $wonStreek->maximum_users }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="upcoming-calender">
                                                <div class="calander-box">
                                                    <figure><i class="ri-calendar-line"></i></figure>
                                                    <figcaption>
                                                        <h6>PUBLISH date & time</h6>
                                                        <?php $newDateTime = date('d-m-Y & h:i A', strtotime($wonStreek->publish_date_time)); ?>
                                                        <p>{{ $newDateTime }}</p>
                                                    </figcaption>
                                                </div>

                              <!--                   <div class="calander-box">
                              <figure><i class="ri-calendar-line"></i></figure>
                              <figcaption>
                                 <h6>PUBLISH</h6>
                                 <p>01-11-2021 & 11:00 AM</p>
                              </figcaption>
                           </div> -->
                                                <div class="calander-box">
                                                    <figure><i class="ri-calendar-line"></i></figure>
                                                    <figcaption>
                                                        <h6>END date & time</h6>
                                                         <?php $newDateTime = date('d-m-Y & h:i A', strtotime($wonStreek->end_date_time)); ?>
                                                        <p>{{ $newDateTime }}</p>
                                                    </figcaption>
                                                </div>
                                            </div>
                                <div class="upcoming-footer"> <a href="{{ route('User.wonMyGames', "$wonStreek->streek_id") }}"
                                    type="button"
                                    class="btn common-btn trans-btn small-btn hvr-sweep-to-right">Games
                                </a>
                                    <a href='{{ route('User.WonStreeks', "$wonStreek->streek_id") }}'
                                        type="button"
                                        class="btn common-btn green-btn small-btn hvr-sweep-to-right">View
                                        Details
                                    </a>
                                </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                               <div class="no-data-box">
                                 <img src="{{ WEBSITE_FRONT_IMG_URL }}noData.svg">
                                 <h4 style="text-align: center"> {{ trans('Record not found.') }}</h4>
                               </div> 

                            @endif
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab-2">

                        <div class="row">
                            @if (!$lostStreeks->isEmpty())
                                @foreach ($lostStreeks as $lostStreek)
                                    <div class="col-md-6">
                                        <div class="upcoming-box-main">
                                            <div class="upcoming-box">
                                                <div class="upcoming-box-L">
                                                    @if(!empty($lostStreek->image))
                                                    <figure><img src="{{ STREEKS_IMAGE_URL . $lostStreek->image }}">
                                                    </figure>
                                                    @else
                                                    <figure><img src="{{WEBSITE_FRONT_IMG_URL}}logo.png"></figure>
                                                    @endif
                                                </div>
                                                <div class="upcoming-box-R">
                                                    <div class="upcoming-box-R-top">
                                                        <div class="upcoming-box-R-top-left">
                                                            <h4 class="title-name-up">{{ $lostStreek->name }}</h4>
                                                            <small class="paid-position">Paid Position: {{ $lostStreek->paid_position }}</small>
                                                        </div>
                                                        <div class="upcoming-box-R-top-right">
                                                            <span
                                                                class="price small-price">${{ $lostStreek->entry_fee }}</span>
                                                            <small class="paid-position grey-bg-position">Lost
                                                                    {{-- @if(!empty($lostStreek->rank))

                                                                        {{ $lostStreek->rank }}/ {{ $lostStreek->participants }}
                                                                    @else
                                                                    {{ $lostStreek->participants }}/ {{ $lostStreek->participants }}
                                                                    @endif --}}
                                                                    
                                                            </small>
                                                        </div>

                                                        
                                                    </div>
                                                    <div class="upcoming-box-R-middle">
                                                        <span class="user-registarion"><i class="fas fa-users"></i> Users
                                                            Registered: {{ $lostStreek->participants }}/{{ $lostStreek->maximum_users }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="upcoming-calender">
                                                <div class="calander-box">
                                                    <figure><i class="ri-calendar-line"></i></figure>
                                                    <figcaption>
                                                        <h6>PUBLISH date & time</h6>
                                                        <?php $newDateTime = date('d-m-Y & h:i A', strtotime($lostStreek->publish_date_time)); ?>
                                                        <p>{{ $newDateTime }}</p>
                                                    </figcaption>
                                                </div>
                                                <!-- <div class="calander-box">
                                                    <figure><i class="ri-calendar-line"></i></figure>
                                                    <figcaption>
                                                        <h6>END date & time</h6>
                                                        <p>01-11-2021 & 11:00 AM</p>
                                                    </figcaption>
                                                </div> -->
                                                <div class="calander-box">
                                                    <figure><i class="ri-calendar-line"></i></figure>
                                                    <figcaption>
                                                        <h6>END date & time</h6>
                                                         <?php $newDateTime = date('d-m-Y & h:i A', strtotime($lostStreek->end_date_time)); ?>
                                                        <p>{{ $newDateTime }}</p>
                                                    </figcaption>
                                                </div>
                                            </div>
                                            <div class="upcoming-footer"> <a href="{{ route('User.lostMyGames', "$lostStreek->streek_id") }}"
                                                    type="button"
                                                    class="btn common-btn trans-btn small-btn hvr-sweep-to-right">Games</a>
                                                <a href='{{ route('User.LostStreeks', "$lostStreek->streek_id") }}'
                                                    type="button"
                                                    class="btn common-btn green-btn small-btn hvr-sweep-to-right">View
                                                    Details </a>
                                            </div>
                                        </div>
                                    </div>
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
            </div>
        </div>
    </div>
    </div>
@stop
