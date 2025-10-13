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
                                <?php $image = $winner->image;
                                    if(empty($image)){
                                        $image = AVATAR_IMAGE_URL.'default-avatar.png';
                                    }else{
                                        $image = AVATAR_IMAGE_URL.$image; 
                                    }
                                ?> 
                                    <figure><img src="{{$image }}"></figure>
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
