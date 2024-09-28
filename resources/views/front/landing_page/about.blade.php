@extends('front.layouts.default_landing_page')
@section('content')
    <style type="text/css">
        .green-btn {
            background: #0da22c;
        }

    </style>
    <div class="wraper-inner">
        <div class="main-banner inner-top-space faq-page">
            <div class="common-heading text-center mb-5">
                <h2 class="text-white">About Us
                </h2>
            </div>
            <div class="artboard-main">
                <span class="shape-9"><img src="{{ WEBSITE_MARKETING_PAGE_IMG_URL }}images/shape-arrow-2.png"></span>
                <span class="shape-10"><img src="{{ WEBSITE_MARKETING_PAGE_IMG_URL }}images/shape-3.png"></span>
                <span class="shape-11"><img src="{{ WEBSITE_MARKETING_PAGE_IMG_URL }}images/shape-3.png"></span>
                <div class="container">
                    <div class="top-about-banner">
                        <figure class="inner-page-img">
                            <span class="shape-7"><img
                                    src="{{ WEBSITE_MARKETING_PAGE_IMG_URL }}images/shape-small-img-1.png"></span>

                            <img class="banner-top-img" src="{{ CMS_IMAGE_URL . $aboutUsBanner2->image }}">
                        </figure>
                        <div class="artboard-main-content text-center">
                            <h4>{{ $aboutUsBanner2->name }}</h4>
                            <p>{!! $aboutUsBanner2->description !!}</p>
                        </div>
                    </div>
                    <div class="out-team comm-space mb-4">
                        <div class="container">
                            <div class="common-heading text-center mb-4 pb-1">
                                <h2>{{ $our_team->title }}</h2>
                                <p> {!! $our_team->description !!}</p>
                            </div>
                            <div class="row">
                                @foreach ($team_members as $team_member)
                                    <div class="col-3">
                                        <div class="our-team-content">
                                            <figure>
                                                <img src="{{$team_member->image}}">
                                                <span class="title-img-log"> {{$team_member->name}}</span>
                                            </figure>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
