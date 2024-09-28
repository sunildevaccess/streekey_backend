@extends('front.layouts.default')
@section('content')
    <div class="wraper-inner bg-grey space-home">
        <div class="my-streeks">
            <div class="inner-banner-main">
                <div class="inner-banner-img">
                    <figure><img src="{{ WEBSITE_FRONT_IMG_URL }}banner-img.png"></figure>
                </div>
                <div class="inner-banner-content">
                    <h4 class="banner-title">My Streeks</h4>
                    {{ Form::open(['method' => 'get', 'role' => 'form', 'route' => 'User.MyStreeks', 'class' => 'serch-box']) }}
                    {{ Form::hidden('display') }}

                    {{ Form::text('name', isset($searchVariable['name']) ? $searchVariable['name'] : '', ['class' => ' form-control','placeholder' => 'Search by streek']) }}
                    <button class="btn serch-btn"><i class="ri-search-line"></i></button>
                    {{ Form::close() }}
                </div>
            </div>
            <div class="container">
                <div class="row">
                    @if (!$myStreeks->isEmpty())
                        @foreach ($myStreeks as $streek)
                            <div class="col-md-6">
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
                                                    <h4 class="title-name-up">{{ $streek->name }}</h4>
                                                    <span class="user-registarion"><i
                                                            class="fas fa-users"></i>Participants:

                                                        {{ $streek->participants }}/{{ $streek->maximum_users }} |
                                                        Contest:
                                                        {{ $streek->number_of_contest }}</span>
                                                </div>
                                                <div class="upcoming-box-R-top-right">
                                                    <span
                                                        class="common-text-green">{{ streek_status[$streek->streeks_status] }}</span>
                                                </div>
                                            </div>
                                            <div class="upcoming-box-R-middle">
                                                <div class="calander-box">
                                                    <figure><i class="ri-calendar-line"></i></figure>
                                                    <figcaption>
                                                        <h6>Publish</h6>
                                                        <?php $newDateTime = date('d-m-Y & h:i A', strtotime($streek->publish_date_time)); ?>
                                                        <p>{{ $newDateTime }}</p>
                                                    </figcaption>
                                                </div>
                                                <div class="calander-box">
                                                    <figure><i class="ri-calendar-line"></i></figure>
                                                    <figcaption>
                                                        <h6>START/registration closed</h6>
                                                        <?php $newDateTime = date('d-m-Y & h:i A', strtotime($streek->live_date_time)); ?>
                                                        <p>{{ $newDateTime }}</p>
                                                    </figcaption>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="upcoming-footer"> <a
                                            href="{{ route('User.StreeksGame', "$streek->streek_id") }}" type="button"
                                            class="btn common-btn trans-btn small-btn hvr-sweep-to-right">Games</a>
                                        <a href='{{ route('User.MyStreeksDetails', "$streek->streek_id") }}'
                                            type="button"
                                            class="btn common-btn green-btn small-btn hvr-sweep-to-right">Streek Details</a>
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
