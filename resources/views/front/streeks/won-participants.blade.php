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
                                <div class="participants-box" >
                                    <?php $image = $participant->image;
                                        if(empty($image)){
                                            $image = AVATAR_IMAGE_URL.'default-avatar.png';
                                        }else{
                                            $image = AVATAR_IMAGE_URL.$image; 
                                        }
                                    ?>
                                    <figure><img src="{{$image }}"></figure>
                                    <figcaption>
                                        <h3>
                                            @if($streek_games !=0)
                                                <a href='{{ route('User.ParticipantsView', ["$participant->streek_id", "$participant->user_id"]) }}'> {{ $participant->username }}  (${{number_format($participant->won_amount,2)}})</a>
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
