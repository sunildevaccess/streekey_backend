@extends('front.layouts.default')
@section('content')
    <div class="wraper-inner space-home bg-grey">
        <section class="active-partici space-inner">
            <div class="container">
                <h2 class="inner-title text-center">winners</h2>
                <div class="row">
                    @if (!$winners->isEmpty())
                        @foreach ($winners as $winner)
                            <div class="col-md-6">
                                <div class="participants-box" style="pointer-events: none;">
                                    <figure><img src="{{AVATAR_IMAGE_URL.$winner->image }}"></figure>
                                    <figcaption>
                                        <h3><a>{{ $winner->username }}(${{number_format($winner->won_amount,2)}})</a></h3>
                                    </figcaption>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <h4 style="text-align: center"> {{ trans('Record not found.') }}</h4>
                    @endif
                </div>
            </div>
        </section>
    </div>
@stop
