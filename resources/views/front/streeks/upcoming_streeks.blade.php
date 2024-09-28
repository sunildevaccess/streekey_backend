@extends('front.layouts.default')
@section('content')
    <div class="wraper-inner bg-grey space-home">
        <div class="my-streeks">
            <div class="inner-banner-main">
                <div class="inner-banner-img">
                    <figure><img src="{{ WEBSITE_FRONT_IMG_URL }}upcoming-streeks.png"></figure>
                </div>
                <div class="inner-banner-content">
                    <h4 class="banner-title">Upcoming Streeks</h4>
                    {{ Form::open(['method' => 'get', 'role' => 'form', 'route' => 'User.UpcomingStreeks', 'class' => 'serch-box']) }}
                    {{ Form::hidden('display') }}

                    {{ Form::text('name', isset($searchVariable['name']) ? $searchVariable['name'] : '', ['class' => ' form-control','placeholder' => 'Search by streek']) }}
                    <button class="btn serch-btn"><i class="ri-search-line"></i></button>
                    {{ Form::close() }}

                </div>
            </div>
            <div class="container">
                <div class="row">
                    @if (!$upcomingStreeks->isEmpty())
                        @foreach ($upcomingStreeks as $upcomingStreek)
                            <div class="col-md-6">
                                <div class="upcoming-box-main">
                                    <div class="upcoming-box">
                                        <div class="upcoming-box-L">
                                            @if(!empty($upcomingStreek->image))
                                                <figure><img src="{{ $upcomingStreek->image }}"></figure>
                                            @else
                                                <figure><img src="{{WEBSITE_FRONT_IMG_URL}}logo.png"></figure>
                                            @endif
                                        </div>
                                        <div class="upcoming-box-R">
                                            <div class="upcoming-box-R-top">
                                                <div class="upcoming-box-R-top-left">
                                                    <h4 class="title-name-up">{{ $upcomingStreek->name }}</h4>
                                                    <span class="user-registarion"><i
                                                            class="fas fa-users"></i>Participants:
                                                        {{ $upcomingStreek->participants }}/{{ $upcomingStreek->maximum_users }}
                                                        | Contest: {{ $upcomingStreek->number_of_contest }}</span>
                                                </div>
                                                <div class="upcoming-box-R-top-right">
                                                    <span
                                                        class="common-text-green">{{ streek_status[$upcomingStreek->streeks_status] }}</span>
                                                </div>
                                            </div>
                                            <div class="upcoming-box-R-middle">
                                                <div class="calander-box">
                                                    <figure><i class="ri-calendar-line"></i></figure>
                                                    <figcaption>
                                                        <h6>Publish</h6>
                                                        <?php $newDateTime = date('d-m-Y & h:i A', strtotime($upcomingStreek->publish_date_time)); ?>
                                                        <p>{{ $newDateTime }}</p>
                                                    </figcaption>
                                                </div>
                                                <div class="calander-box">
                                                    <figure><i class="ri-calendar-line"></i></figure>
                                                    <figcaption>
                                                        <h6>START/registration closed</h6>
                                                        <?php $newDateTime = date('d-m-Y & h:i A', strtotime($upcomingStreek->live_date_time)); ?>
                                                        <p>{{ $newDateTime }}</p>
                                                    </figcaption>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="upcoming-footer"> <a
                                            href="{{ route('User.StreeksGame', "$upcomingStreek->streek_id") }}"
                                            type="button"
                                            class="btn common-btn trans-btn small-btn hvr-sweep-to-right">Games</a>
                                        <a href='{{ route('User.UpcomingStreeksDetails', "$upcomingStreek->streek_id") }}'
                                            type="button"
                                            class="btn common-btn green-btn small-btn hvr-sweep-to-right">Streek Details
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
        </div>
    </div>
@stop
