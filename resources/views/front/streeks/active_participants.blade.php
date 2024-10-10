@extends('front.layouts.default')
@section('content')

    <div class="wraper-inner space-home bg-grey">
        <section class="active-partici space-inner">
            <div class="container">
                <h2 class="inner-title text-center">Participants</h2>
                <div class="row">
                    @if (!$participants->isEmpty())
                        @foreach ($participants as $participant)
                            <div class="col-md-6">
                                <div class="participants-box">
                                    <figure>
                                        @if(!empty($participant->image))
                                            <img src="{{AVATAR_IMAGE_URL.$participant->image }}">
                                        @else
                                            <img src="{{ WEBSITE_IMG_URL }}no_img.png">
                                        @endif
                                    </figure>
                                    
                                    <figcaption>
                                        <h3>
                                        @if($streek_games !=0)
                                        
                                            @if($participant->status ==3 && isset($participant->streek_id) && !empty($participant->streek_id))
                                                <a href='{{ route('User.ParticipantsView', ["$participant->streek_id", "$participant->user_id"]) }}'>{{ $participant->username }}</a>
                                            @else
                                                {{ $participant->username }}
                                            @endif
                                        @else
                                        {{ $participant->username }}
                                        @endif
                                        </h3>
                                    </figcaption>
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
        </section>
    </div>
@stop
