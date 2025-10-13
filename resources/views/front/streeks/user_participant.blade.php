@extends('front.layouts.default')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}" />
<div class="wraper-inner space-home">
	<section class="mt-5">
		<div class="container id" id="refreshQuestion" >
			<div class="questions-box">
				<div class="questions-head text-center">
					<h3>Questions</h3>
					<p>Please click the correct answer from the given options</p>
				</div>
				<div class="user-name-blog">
					<div class="user-name-blog-L">
						@if(!empty($streek->image))
							<figure><img src="{{$streek->image}}"></figure>
						@else
							<figure><img src="{{WEBSITE_FRONT_IMG_URL}}logo.png"></figure>
						@endif
						<figcaption>
							<h3>{{$streek->name}}</h3>
						</figcaption>
					</div>
					<div class="user-name-blog-R">
						@if(!empty($user->image))
							<figure><img src="{{AVATAR_IMAGE_URL.$user->image}}"></figure>
						@else
							<figure><img src="{{WEBSITE_URL}}avatar_images/default.png"></figure>
						@endif
						<figcaption>
							<h3><a>{{$user->fullname}}</a></h3>
						</figcaption>
					</div>
            	</div>
			<!-- {{$user_id}} -->
				<div class="questions-answred">
					<p>Questions Answered: {{ $TotalAnswerCount }}/{{ $TotalQuestionCount }}</p>
				</div>
				<div class="questions-body" >
					<?php 
						$i = 1;
						?>
					@if (!$streek_games->isEmpty())
						@foreach ($streek_games as  $streek_game)
							<div class="questions-b-box set_{{ $streek_game->id }}"> 
								<span class="questions-blog"><b>Q-{{ $i }}.</b> {{ $streek_game->question }}
								<i class="fas fa-info-circle fa-1x" title="{{ $streek_game->hint }}"></i>
								</span>
								<div class="answer-body">
									<div class="answer-blog " class="refreshQuestion">
									<?php 
										$option_one_locked = ''; 
										if($streek_game->status == 3 && $streek_game->user_answer != $streek_game->answer && $streek_game->user_answer == 'option_one')
										{
											$option_one_locked = 'locked-question pink-locked 3';
										}
										else if($streek_game->status == 2 && $streek_game->user_answer =='option_one' )
										{
											$option_one_locked = 'locked-question yallow-locked';
										}

										?>
										<label class="radio-design {{$option_one_locked}}" style="cursor:default;" id="option_one_{{$streek_game->id}}">
											<input type="radio" value="option_one" disabled @if($streek_game->status != 1 &&$streek_game->user_answer == 'option_one') checked @endif>
											<span class="checkmark"></span>
											<div class="questions-blog-content question-flex">
												<span>@if($streek_game->user_answer == 'option_one' && $streek_game->status == 3)<i class="fas fa-lock"></i> @else A @endif</span>
												<P>{{ $streek_game->option_one }}</P>
											</div>
											<div class="questions-blog-content lockBox question-flex">
												<div class="d-flex align-items-center">
													<span><i class="fas fa-lock"></i></span>
													<P>{{ $streek_game->option_one }}</P>
												</div>
											</div>
										</label>
										<?php 
										$option_two_locked = ''; 
										if($streek_game->status == 3 && $streek_game->user_answer != $streek_game->answer && $streek_game->user_answer == 'option_two')
										{
											$option_two_locked = 'locked-question pink-locked 3';
										}
										else if($streek_game->status == 2 && $streek_game->user_answer =='option_two' )
										{
											$option_two_locked = 'locked-question yallow-locked 2';
										}										

										
										?>

										<label class="radio-design {{$option_two_locked}}" style="cursor:default;" id="option_two_{{$streek_game->id}}">
											<input type="radio" value="option_two" disabled @if($streek_game->status != 1 &&$streek_game->user_answer == 'option_two') checked @endif>
											<span class="checkmark"></span>
											<div class="questions-blog-content question-flex">
												<span>@if($streek_game->user_answer == 'option_two' && $streek_game->status == 3)<i class="fas fa-lock"></i> @else B @endif</span>
												<P>{{ $streek_game->option_two }}</P>
											</div>
											<div class="questions-blog-content lockBox question-flex">
												<div class="d-flex align-items-center">
													<span><i class="fas fa-lock"></i></span>
													<P>{{ $streek_game->option_two }}</P>
												</div>
											</div>
										</label>
									</div>
									<div class="calander-box-main">
										<div class="calander-box">
											<figure><i class="ri-calendar-line"></i></figure>
											<figcaption>
												<h6>QUESTION RELEASE DATE & TIME</h6>
												<p>{{ $streek_game->start_time }}</p>
											</figcaption>
										</div>
										<div class="calander-box">
											<figure><i class="ri-calendar-line"></i></figure>
											<figcaption>
												<h6>Game lock date & time</h6>
												<p>{{ $streek_game->end_time }}</p>
											</figcaption>
											
											
										</div>
									</div>
								</div>
							</div>
							<?php $i++ ?>
							<script type="text/javascript">
								var status = "{{$streek_game->status}}";
								var user_answer = "{{$streek_game->user_answer}}";
									console.log(status);
									console.log(user_answer);

								if(status == 2){
									var my_{{ $streek_game->id }} =    setInterval(function() {
										$("#refreshQuestion").load(" #refreshQuestion");
									}, 1000);
								}
								
							</script>
						@endforeach
						@if($knockout_status == 2)
								<p class="normal">This user has been knocked out</p>
						@endif
					@else
						<div class="no-data-box">
							<img src="{{ WEBSITE_FRONT_IMG_URL }}noData.svg">
							<h4 style="text-align: center"> {{ trans('Record not found.') }}</h4>
						</div>
					@endif
						<div class="knockout_append"></div>
				</div>
			</div>
		</div>
	</section>
	<div style="text-align:center;" class="knocked-out"><b></b></div>
</div>

<script src="https://cdn.socket.io/4.5.0/socket.io.min.js" integrity="sha384-7EyYLQZgWBi67fBtVxw60/OWl1kjsfrPFcaU0pp0nAh+i8FD068QogUvg85Ewy1k" crossorigin="anonymous"></script> 
 
<script>
	var socket = io.connect("https://streekey.devtechnosys.tech:17150")

	socket.on("connect", () => {
		console.log(socket.id); // x8WIv7-mJelg7on_ALbx
	});
	
	socket.on('newgameDelete', function(game_id) {
		location.reload();
	});

	socket.on('newGameLocked', function(game_id) {
	var game_id = game_id;
	var user_id = "{{$user_id}}";
	var streek_id = "{{$streek_id}}";
	$.ajax({
		url: "{{ URL('/random-answer-select') }}",
		type: 'post',
		data: {
			'game_id': game_id,
			'streek_id': streek_id,
			'user_id': user_id,
		},
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		success: function(result) {
			$('#'+result.answer+'_'+game_id).addClass("locked-question yallow-locked");
		}
	})
});

socket.on('newAnswerRelease', function(game_id) {
	var user_id = "{{$user_id}}";
	var streek_id = "{{$streek_id}}";
	$.ajax({
		url: "{{ URL('/user-knockout') }}",
		type: 'post',
		data: {
			'game_id': game_id,
			'streek_id': streek_id,
			'user_id': user_id,
		},
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		success: function(result) {
			if(result.message == "user knockout"){
				$('#'+result.answer+'_'+game_id).removeClass("locked-question yallow-locked");
				$('#'+result.answer+'_'+game_id).addClass("locked-question pink-locked knockout");
				$(".knockout_append").html("<p class='normal'>This user has been knocked out</p>");

				location.reload();
			}else{
				console.log("else cond");
				$('#'+result.answer+'_'+game_id).addClass("locked-question green-locked");
				$('#'+result.answer+'_'+game_id).removeClass("yallow-locked");
			}
		}
	})

});
</script>
@stop
