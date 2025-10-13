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
						<?php $streek_detail = DB::table('streeks')->where('id',$streek_id)->first();?>
               <div class="user-name-blog-L">

			   	<figure>  
					@if(!empty($streek_detail->image))
                		<img src="{{STREEKS_IMAGE_URL.$streek_detail->image}}">
					@else
					<img src="{{WEBSITE_FRONT_IMG_URL}}logo.png">
					@endif
				</figure> 
                  <figcaption>
                     <h3>{{$streek_detail->name}}</h3>
                  </figcaption>
               </div>
               <div class="user-name-blog-R">

			   <?php $image = Auth::user()->image;
                if(empty($image)){
                  $image = AVATAR_IMAGE_URL.'default-avatar.png';
               }else{
                  $image = AVATAR_IMAGE_URL.$image; 
               }
                ?> 
                  <figure><img src="{{$image}}"></figure>
                  <figcaption>
                     <h3><a>{{Auth::user()->username}}</a></h3>
                  </figcaption>
               </div>
            </div>
				<div class="questions-answred">
					<p>Questions Answered: {{ $TotalAnswerCount }}/{{ $TotalQuestionCount }}</p>
				</div>
				<div class="questions-body" >
					<?php $user_id = Auth::user()->id;
						$i = 1;
						?>
					@if (!$streek_games->isEmpty())
					@foreach ($streek_games as  $streek_game)
					    
				
							<div class="questions-b-box set_{{ $streek_game->id }}">
								<span class="questions-blog"><b>Q-{{ $i }}.</b> {{ $streek_game->question }}
								<i class="fas fa-info-circle fa-1x" title="{{ $streek_game->hint }}"></i>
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

										?>
										<label class="radio-design {{ $option_one_locked }}"
											style="cursor:default;">
											<input type="radio" value="option_one" disabled @if($streek_game->user_answer == 'option_one') checked @endif >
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

										
										?>
										<label class="radio-design {{ $option_two_locked }}" style="cursor:default">
											<input type="radio" value="option_two" disabled @if($streek_game->user_answer == 'option_two') checked @endif>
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
										</div>
									</div>
								</div>
							</div>
							
							<?php $i++; ?>
				
					@endforeach
					<?php 
						
						// $knockout_stat = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('knockout_status')->first();


						// if($knockout_stat == 2){

						// 	echo '<p  class="normal" >You Have Been knocked Out please wait for final results</p>';
						// }
					

						?>
					@else
					<div class="no-data-box">
						<img src="{{ WEBSITE_FRONT_IMG_URL }}noData.svg">
						<h4 style="text-align: center"> {{ trans('Record not found.') }}</h4>
					</div>
					@endif
				</div>
			</div>
		</div>
	</section>
	<div style="text-align:center;" class="knocked-out"><b></b></div>
</div>


@stop
