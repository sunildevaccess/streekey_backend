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
                <h2 class="text-white">Terms & Policy
                </h2>
            </div>
            <div class="artboard-main">
                <span class="shape-9"><img src="{{ WEBSITE_MARKETING_PAGE_IMG_URL }}images/shape-arrow-2.png"></span>
                <span class="shape-10"><img src="{{ WEBSITE_MARKETING_PAGE_IMG_URL }}images/shape-3.png"></span>
                <span class="shape-11"><img src="{{ WEBSITE_MARKETING_PAGE_IMG_URL }}images/shape-3.png"></span>
                <div class="container">
                    <div class="artboard-main-head mb-5">
                        <div class="artboard-main-head-L">
                            <h4>{!! $streekey_policy->title !!}</h4>
                            {!! $streekey_policy->description !!}
                        </div>
                        <div class="artboard-main-head-R">
                            <figure>
                                <span class="shape-7"><img
                                        src="{{ WEBSITE_MARKETING_PAGE_IMG_URL }}images/shape-small-img-1.png"></span>
                                <span class="shape-8"><img
                                        src="{{ WEBSITE_MARKETING_PAGE_IMG_URL }}images/shape-small-img-1.png"></span>
                                {{-- <img src="{{ WEBSITE_MARKETING_PAGE_IMG_URL }}images/policy.jpg"> --}}
                                <img  src="{{ CMS_IMAGE_URL . $streekey_policy->image }}">

                            </figure>
                        </div>
                    </div>
                    <div class="artboard-main-content">
                        {!! $policy->description !!}

                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
