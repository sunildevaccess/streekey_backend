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
				<div class="questions-answred">
					<p>Questions Released: {{ $total_release_game }}/{{ $number_of_contest }}</p>
				</div>
				<div class="questions-body" >
					<?php 
						$user_id = Auth::user()->id;
						$i = 0;
					?>
					@if (!$streek_games->isEmpty())
						@foreach ($streek_games as $key => $streek_game) 
						<?php $i++; ?>
						
							<div class="questions-b-box set_{{ $streek_game->id }}">
								<span class="questions-blog"><b>Q-{{ $i }}.</b> {{ $streek_game->question }}
								@if(!empty($streek_game->hint))
								<span class="info-tag tool-tip-box con-tooltip top"><i class="ri-information-fill"></i>
								<div class="tooltip "><p>{{ $streek_game->hint }}</p></div></span>
								@endif
								</span>
								
								<div class="answer-body">
									<div  class="answer-blog " class="refreshQuestion">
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

										$default_cursor_1 = '';
										if($streek_game->status == 2 || $streek_game->status == 3) 
										{
											$default_cursor_1="cursor:default;";
										} 
										?>

										<label class="radio-design default_{{$streek_game->id}} {{$option_one_locked}}" style="{{$default_cursor_1}}" id="option_one_{{$streek_game->id}}" >
											<input type="radio" name="answer{{$streek_game->id}}" class="anwers" value="option_one" streek_id="{{$streek_id}}" game_id="{{$streek_game->id}}" @if($streek_game->user_answer == 'option_one') checked @endif @if($streek_game->status == 2 || $streek_game->status == 3) disabled @endif >
											<span class="checkmark"></span>
											<div class="questions-blog-content question-flex">
												<span>A</span>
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

										$default_cursor_2 = '';
										if($streek_game->status == 2 || $streek_game->status == 3) 
										{
											$default_cursor_2="cursor:default;";
										} 
										?>


										<label class="radio-design default_{{$streek_game->id}} 
										{{ $option_two_locked }}" style="{{$default_cursor_2}}" id="option_two_{{$streek_game->id}}">
											<input type="radio" name="answer{{$streek_game->id}}" value="option_two" class="anwers" streek_id="{{$streek_id}}" game_id="{{$streek_game->id}}" @if($streek_game->user_answer == 'option_two') checked @endif @if($streek_game->status == 2 || $streek_game->status == 3) disabled @endif>
											<span class="checkmark"></span>
											<div class="questions-blog-content question-flex">
												<span>B</span>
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
											<input type="hidden" class="endtime_get" end_time_input="{{$streek_game->end_time }}" all_game_id="{{$streek_game->id }}">
											@if($streek_game->status == 1)
											<a class="hours-btn small-hours" idd="{{$streek_game->id }}" end_time="{{$streek_game->end_time}}" id="time-out{{$streek_game->id }}"> 
												<i class="far fa-clock"></i> <p id="days_{{ $streek_game->id }}" style="display: none;"></p>
												<span id="days_span_{{ $streek_game->id }}"
													style="display: none;">d</span>&nbsp;
												<p id="hours_{{ $streek_game->id }}">00</p>
												<span>h</span>&nbsp;
												<p id="minutes_{{ $streek_game->id }}">00</p>
												<span>m</span>&nbsp;
												<p id="seconds_{{ $streek_game->id }}">00</p>
												<span>s</span> &nbsp;
											</a>
											@endif
										</div>
									</div>
								</div>
							</div>
							@endforeach
			
							
							<!-- <script>var i =parseInt("{{$i}}");</script> -->

							@if($knockout_status == 2)
								<p class="text-danger">You Have Been knocked Out. Please wait for final results.</p> 
							@endif
						@else
						<div class="no-data-box">
							<img src="{{ WEBSITE_FRONT_IMG_URL }}noData.svg">
							<h4 style="text-align: center"> {{ trans('Record not found.') }}</h4>
						</div>
						@endif
						<div class="game_append"></div>
						<div class="knockout_append"></div>

				</div>
			</div>
		</div>
	</section>
	<div style="text-align:center;" class="knocked-out"><b></b></div>
</div>
<script src="https://cdn.socket.io/4.5.0/socket.io.min.js" integrity="sha384-7EyYLQZgWBi67fBtVxw60/OWl1kjsfrPFcaU0pp0nAh+i8FD068QogUvg85Ewy1k" crossorigin="anonymous"></script> 
 
<script>
	var socket = io.connect("http://172.16.11.227:17326")
$('body').on('click','.anwers',function(){
	var answer = $(this).val();
	var streek_id = $(this).attr("streek_id");
	var user_id ="{{$user_id}}";
	var game_id = $(this).attr("game_id");
	$.ajax({
		url: '{{ URL('/save-streek-answer') }}',
		type: 'post',
		data: {
			'streek_id': streek_id,
			'answer': answer,
			'user_id': user_id,
			'game_id': game_id,
		},
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		success: function(result) {
		result =JSON.parse(result);
			if (result.status == 'success'){
				$(".set_"+game_id).load(" .set_"+game_id);
			}
		}
	})
})


$(document).ready(function(){
	function changeTimezone(date, ianatz) {

		// suppose the date is 12:00 UTC
		var invdate = new Date(date.toLocaleString('en-US', {
		timeZone: ianatz
		}));

		// then invdate will be 07:00 in Toronto
		// and the diff is 5 hours
		var diff = date.getTime() - invdate.getTime();

		// so 12:00 in Toronto is 17:00 UTC
		return new Date(date.getTime() - diff); // needs to substract

	}
    $(".small-hours").each(function(){
		var gameid = $(this).attr("idd");
		var endtime = $(this).attr("end_time");
		setInterval(function() {
			let game_id = gameid;
			let CountDownDate = new Date(endtime).getTime();
			
			here = new Date();
            var now = changeTimezone(here, "America/Los_Angeles");
			let distance = CountDownDate - now;
			let days 	= Math.floor(distance / (1000 * 60 * 60 * 24));
			let hours 	= Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
			let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
			let seconds = Math.floor((distance % (1000 * 60)) / 1000);			
			if(days<0 ){
				document.getElementById("time-out" + game_id).style.display = "none";
			}					
			if (days > 0) {
				document.getElementById("days_" + game_id).style.display = "block";
				document.getElementById("days_span_" + game_id).style.display = "block";
				document.getElementById("days_" + game_id).innerHTML = days;				
			}
								
			if (isNaN(CountDownDate)) {
				document.getElementById("hours_" + game_id).style.display = "None";
				document.getElementById("minutes_" + game_id).style.display = "None";
				document.getElementById("seconds_" + game_id).style.display = "None";
			}else {
				document.getElementById("hours_" + game_id).innerHTML = hours;
				document.getElementById("minutes_" + game_id).innerHTML = minutes;
				document.getElementById("seconds_" + game_id).innerHTML = seconds;
			}
		}, 1000);
    });


	$(".endtime_get").each(function(){
		var game_id = $(this).attr("all_game_id");
		var endtime = $(this).attr("end_time_input");
		var user_id = "{{$user_id}}";
		var streek_id = "{{$streek_id}}";
		setInterval(function() {

			let CountDownDate = new Date(endtime).getTime();
			// let now 	= new Date().getTime();
		
			here = new Date();
            var now = changeTimezone(here, "America/Los_Angeles");
			if(CountDownDate < now){
				console.log('game id',game_id)
				console.log("end time1",CountDownDate);
				console.log("cureent time1", now);
				$.ajax({
					url: "{{ URL('/all-random-answers') }}",
					type: 'get',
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
						$('input[name=answer'+game_id+']').attr("disabled",true);
						$('.default_'+game_id).css('cursor', 'default');
						$("#time-out"+game_id).css('display', 'none');
					}
				})
			}
		},30000);
	});
})

socket.on("connect", () => {
    console.log(socket.id); // x8WIv7-mJelg7on_ALbx
  });
  socket.on('newTimeEdit', function(game_id) {
	location.reload();
	// $("#refreshQuestion").load(" #refreshQuestion");

});
socket.on('newgameDelete', function(game_id) {
	// $("#refreshQuestion").load(" #refreshQuestion");
	location.reload();

});

  socket.on('newReleaseGame1', function(game_id) {
	var user = "{{$user_id}}";
	var streek = "{{$streek_id}}";
	if(game_id){
		// $(".small-hours").load(".small-hours");
		$.ajax({
		url: "{{ URL('/get-streek-game') }}",
		type: 'get',
		data: {
			'game_id': game_id,
			'user_id': user,
			'streek_id': streek,

		},
		success: function(result) {

			setInterval(function() {
				let CountDownDate = new Date(result.end_time).getTime();
				here = new Date();
				var now = changeTimezone(here, "America/Los_Angeles");
				// let now 	= new Date().getTime();
				let distance = CountDownDate - now;
				let days 	= Math.floor(distance / (1000 * 60 * 60 * 24));
				let hours 	= Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
				let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
				let seconds = Math.floor((distance % (1000 * 60)) / 1000);			
				if(days<0 ){
					document.getElementById("time-out"+game_id).style.display = "none";
				}		
				if (days > 0) {
					document.getElementById("days_" + game_id).style.display = "block";
					document.getElementById("days_span_" + game_id).style.display = "block";
					document.getElementById("days_" + game_id).innerHTML = days;				
				}
									
				if (isNaN(CountDownDate)) {
					document.getElementById("hours_" + game_id).style.display = "None";
					document.getElementById("minutes_" + game_id).style.display = "None";
					document.getElementById("seconds_" + game_id).style.display = "None";
				}else {
					document.getElementById("hours_" + game_id).innerHTML = hours;
					document.getElementById("minutes_" + game_id).innerHTML = minutes;
					document.getElementById("seconds_" + game_id).innerHTML = seconds;
				}
			}, 1000);

				setInterval(function() {

					let CountDownDate = new Date(result.end_time).getTime();
					here = new Date();
					var now = changeTimezone(here, "America/Los_Angeles");
				
					if(CountDownDate < now){
						$.ajax({
							url: "{{ URL('/all-random-answers') }}",
							type: 'get',
							data: {
								'game_id': game_id,
								'streek_id': streek,
								'user_id': user,
							},
							headers: {
								'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							},
							success: function(data) {
								$('#'+data.answer+'_'+game_id).addClass("locked-question yallow-locked");
								$('input[name=answer'+game_id+']').attr("disabled",true);
								$('.default_'+game_id).css('cursor', 'default');
								$("#time-out"+game_id).css('display', 'none');
							}
						})
					}
				},30000);
			
  
		$("#refreshQuestion").load(" #refreshQuestion");

		}
	});
}

});

socket.on('newReleaseGame', function(game_id) {
	var i =parseInt("{{$i}}");	
	var user = "{{$user_id}}";
	var streek = "{{$streek_id}}";
	var total_count = "{{ $total_release_game }}";
	
	if(total_count == 0){
		var que_release_count = i+1;
	}else if(i > 0){
		var que_release_count = i+1;
	}else{
		var que_release_count = parseInt(total_count)+1;
	}

	$.ajax({
		url: "{{ URL('/get-streek-game') }}",
		type: 'get',
		data: {
			'game_id': game_id,
			'user_id': user,
			'streek_id': streek,

		},
		success: function(result) {
			 i= i+1; 
			if(result !="knockoutUser"){
			   let msg ='<div class="questions-b-box set_'+result.id+'">';
               msg+='<span class="questions-blog"><b>Q-'+i+'.</b> '+result.question+'';
			   msg+='<i class="fas fa-info-circle fa-1x" title="'+result.hint+'"></i>';
               msg+='</span>';
               msg+='<div class="answer-body">';
               msg+='<div class="answer-blog" class="refreshQuestion">';
               msg+='<label class="radio-design default_'+result.id+'" style="" id="option_one_'+result.id+'">';
               msg+='<input type="radio" value="option_one" name="answer'+result.id+'" class="anwers" streek_id="{{$streek_id}}" game_id="'+result.id+'">';
			   msg+='<span class="checkmark"></span>';
               msg+='<div class="questions-blog-content question-flex">';
               msg+='<span>1</span><P>'+result.option_one+'</P>';
               msg+='</div>';
               msg+='<div class="questions-blog-content lockBox question-flex">';
               msg+='<div class="d-flex align-items-center">';
               msg+='<span><i class="fas fa-lock"></i></span>';
               msg+='<P>'+result.option_one+'</P>';
			   msg+='</div></div></label>';
               msg+='<label class="radio-design default_'+result.id+'" style="" id="option_two_'+result.id+'">';
               msg+='<input type="radio" name="answer'+result.id+'" value="option_two" class="anwers" streek_id="{{$streek_id}}" game_id="'+result.id+'">';
               msg+='<span class="checkmark"></span>';
               msg+='<div class="questions-blog-content question-flex">';
               msg+='<span>2</span><P>'+result.option_two+'</P>';
               msg+='</div>';
               msg+='<div class="questions-blog-content lockBox question-flex">';
               msg+='<div class="d-flex align-items-center">';
               msg+='<span><i class="fas fa-lock"></i></span>';
               msg+='<P>'+result.option_two+'</P>';
               msg+='</div></div></label></div>';
               msg+='<div class="calander-box-main"><div class="calander-box"><figure><i class="ri-calendar-line"></i></figure><figcaption><h6>QUESTION RELEASE DATE & TIME</h6><p>'+result.start_time+'</p></figcaption></div>';
			   msg+='<div class="calander-box"><figure><i class="ri-calendar-line"></i></figure><figcaption><h6>Game lock date & time</h6><p>'+result.end_time+'</p></figcaption>';
			   msg+='<input type="hidden" class="endtime_get" end_time_input="'+result.end_time+'" all_game_id="'+result.id+'">';
               msg+='<a class="hours-btn small-hours" idd="'+result.id+'" end_time="'+result.end_time+'" id="time-out'+result.id+'"> <i class="far fa-clock"></i> <p id="days_'+result.id+'" style="display: none;"></p>';		   
			   msg+='<span id="days_span_'+result.id+'" style="display: none;">d</span>&nbsp;';
               msg+='<p id="hours_'+result.id+'">00</p> <span>h</span>&nbsp;';
               msg+='<p id="minutes_'+result.id+'">00</p><span>m</span>&nbsp;';
               msg+='<p id="seconds_'+result.id+'">00</p><span>s</span> &nbsp;</a>';
               msg+='</div></div></div></div>';
				
   		       $( ".game_append" ).append( msg );
			   $( ".questions-answred" ).html('<p>Questions Released: '+ que_release_count +'/{{ $number_of_contest }}</p>');

			   $(".no-data-box").hide();
			   setTime();
			   randomShow();
			}
		}
	});
});

function setTime(){
	$(".small-hours").each(function(){
		var gameid = $(this).attr("idd");
		console.log(gameid);
		var endtime = $(this).attr("end_time");
		console.log(endtime);

		setInterval(function() {
			let game_id = gameid;
			let CountDownDate = new Date(endtime).getTime();
			
			here = new Date();
            var now = changeTimezone(here, "America/Los_Angeles");
			let distance = CountDownDate - now;
			let days 	= Math.floor(distance / (1000 * 60 * 60 * 24));
			let hours 	= Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
			let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
			let seconds = Math.floor((distance % (1000 * 60)) / 1000);			
			if(days<0 ){
				document.getElementById("time-out"+game_id).style.display = "none";
			}		
			if (days > 0) {
				document.getElementById("days_" + game_id).style.display = "block";
				document.getElementById("days_span_" + game_id).style.display = "block";
				document.getElementById("days_" + game_id).innerHTML = days;				
			}
								
			if (isNaN(CountDownDate)) {
				document.getElementById("hours_" + game_id).style.display = "None";
				document.getElementById("minutes_" + game_id).style.display = "None";
				document.getElementById("seconds_" + game_id).style.display = "None";
			}else {
				document.getElementById("hours_" + game_id).innerHTML = hours;
				document.getElementById("minutes_" + game_id).innerHTML = minutes;
				document.getElementById("seconds_" + game_id).innerHTML = seconds;
			}
		}, 1000);
    });
}
function randomShow(){
	$(".endtime_get").each(function(){
		var game_id = $(this).attr("all_game_id");
		var endtime = $(this).attr("end_time_input");
		var user_id = "{{$user_id}}";
		var streek_id = "{{$streek_id}}";
		setInterval(function() {

			let CountDownDate = new Date(endtime).getTime();
			// let now 	= new Date().getTime();
		
			here = new Date();
            var now = changeTimezone(here, "America/Los_Angeles");
			if(CountDownDate < now){
				$.ajax({
					url: "{{ URL('/all-random-answers') }}",
					type: 'get',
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
						$('input[name=answer'+game_id+']').attr("disabled",true);
						$('.default_'+game_id).css('cursor', 'default');
						$("#time-out"+game_id).css('display', 'none');
					}
				})
			}
		},30000);
	});
}
socket.on('newGameLocked', function(game_id) {
	var game_id = game_id;
	var user_id = "{{$user_id}}";
	var streek_id = "{{$streek_id}}";
	$.ajax({
		url: "{{ URL('/random-answer-select') }}",
		type: 'get',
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
			$('input[name=answer'+game_id+']').attr("disabled",true);
			$('.default_'+game_id).css('cursor', 'default');
			$("#time-out"+game_id).css('display', 'none');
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

				$('input[name=answer'+game_id+']').attr("disabled",true);
				$('.default_'+game_id).css('cursor', 'default');
				$("#time-out"+game_id).css('display', 'none');

				$(".knockout_append").html("<p>You Have Been knocked Out please wait for final results</p>");

				location.reload();
			}else{
				console.log("else condition");
				$('#'+result.answer+'_'+game_id).addClass("locked-question green-locked");
				$('#'+result.answer+'_'+game_id).removeClass("yallow-locked");

				$('input[name=answer'+game_id+']').attr("disabled",true);
				$('.default_'+game_id).css('cursor', 'default');
				$("#time-out"+game_id).css('display', 'none');
			}
		}
	})

});

</script>

@stop