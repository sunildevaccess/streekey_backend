@extends('front.layouts.default')
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <div class="wraper-inner space-home">
        <section class="mt-5">
            <div class="container">
                <div class="questions-box">
                    <div class="questions-head text-center">
                        <h3>Questions</h3>
                        <p>Please click the correct answer from the given options</p>
                    </div>
                    <div class="questions-answred">
                        <p>Questions Answered: {{ $TotalAnswerCount }}/{{ $TotalQuestionCount }}</p>
                    </div>
                    <div class="questions-body">
                        <?php $user_id = Auth::user()->id;
                        $i = 1;
                        ?>
                        @foreach ($streek_games as $key => $streek_game)
                            <?php $selectedAnswer = DB::table('answers')
                                ->where('game_id', $streek_game->id)
                                ->where('user_id', $user_id)
                                ->pluck('answer')
                                ->first();
                           
                            $streek_games[$key]->answer = $selectedAnswer;
                            
                            ?>
                            <div class="questions-b-box">
                                <span class="questions-blog"><b>Q-{{ $i }}.</b>{{ $streek_game->question }}
                                </span>
                                {{ Form::hidden('streek_id', $streek_id, ['id' => 'streek_id']) }}
                                {{ Form::hidden('user_id', $user_id, ['id' => 'user_id']) }}
                                {{-- {{ Form::hidden('game_id', $streek_game->id, ['id' => 'game_id']) }} --}}
                                <div class="answer-body">
                                    <div class="answer-blog">
                                        <label class="radio-design" 
                                        <?php
                                            if($streeksStatus != '2' ){
                                                echo 'style="cursor:default"';
                                            } 
                                        ?>
                                        >
                                        <input type="radio" value="option_one"{{ $streek_game->answer == 'option_one' ? 'checked' : '' }}
                                                name="radio_<?php echo $streek_game->id;
                                                 if($streeksStatus != '2' ){
                                                    echo 'disabled';
                                                    } 
                                                ?>" class='answer'
                                                <?php
                                                    if($streeksStatus != '2' ){
                                                        echo 'style="cursor:default"';
                                                    } 
                                                ?>   
                                                <?php 
                                                if($streeksStatus == '2'){
                                                    ?>
                                                onChange="goToFunation('{{ 'option_one' }}',{{ $streek_id }},{{ $user_id }},{{ $streek_game->id }})"
                                                <?php    
                                                }else{
                                                }
                                                ?>
                                                >
                                            <span class="checkmark"></span>
                                            <div class="questions-blog-content question-flex">
                                                <span>A</span>
                                                <P>{{ $streek_game->option_one }}</P>
                                            </div>
                                        </label>
                                        <label class="radio-design "
                                        <?php
                                            if($streeksStatus != '2' ){
                                                echo 'style="cursor:default"';
                                            } 
                                        ?>
                                            >
                                            <input type="radio" value="option_two"
                                                {{ $streek_game->answer == 'option_two' ? 'checked' : '' }}
                                                name="radio_<?php echo $streek_game->id; ?>" class='answer'
                                            <?php 
                                                if($streeksStatus == '2'){
                                                    ?>
                                                onChange="goToFunation('{{ 'option_two' }}',{{ $streek_id }},{{ $user_id }},{{ $streek_game->id }})"
                                                <?php    
                                                }else{
                                                }
                                                ?>
                                                >
                                            <span class="checkmark"></span>
                                            <div class="questions-blog-content question-flex">
                                                <span>B</span>
                                                <P>{{ $streek_game->option_two }}</P>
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
                                                <h6>answer lock date & time</h6>
                                                <p>{{ $streek_game->end_time }}</p>
                                            </figcaption>
                                            <a class="hours-btn small-hours"> <i class="far fa-clock"></i>
                                                <p id="days_{{ $streek_game->id }}" style="display: none;"></p>
                                                <span id="days_span_{{ $streek_game->id }}"
                                                    style="display: none;">d</span>&nbsp;
                                                <p id="hours_{{ $streek_game->id }}">00</p>
                                                <span>h</span>&nbsp;
                                                <p id="minutes_{{ $streek_game->id }}">00</p>
                                                <span>m</span>&nbsp;
                                                <p id="seconds_{{ $streek_game->id }}">00</p>
                                                <span>s</span> &nbsp;
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <script type="text/javascript">
                                setInterval(function() {
                                    let game_id = "{{ $streek_game->id }}";
                                    let CountDownDate = new Date("{{ $streek_game->end_time }}").getTime();

                                    let now = new Date().getTime();
                                    let distance = CountDownDate - now;
                                    let days = Math.floor(distance / (1000 * 60 * 60 * 24));
                                    let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                    let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                    let seconds = Math.floor((distance % (1000 * 60)) / 1000);
                                    if (days > 0) {
                                        document.getElementById("days_" + game_id).style.display = "block";
                                        document.getElementById("days_span_" + game_id).style.display = "block";
                                        document.getElementById("days_" + game_id).innerHTML = days;
                                    }
                                    document.getElementById("hours_" + game_id).innerHTML = hours;
                                    document.getElementById("minutes_" + game_id).innerHTML = minutes;
                                    document.getElementById("seconds_" + game_id).innerHTML = seconds;
                                }, 1000);
                            </script>
                            <?php $i++; ?>
                        @endforeach


                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        function goToFunation(answer, streek_id, user_id, streek_game_id) {
            var streek_id = streek_id;
            var answer = answer;
            var user_id = user_id;
            var game_id = streek_game_id;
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
                    // window.location.href = '{{ URL('upcoming-streeks-details') }}/' + streek_id;
                }
            })
        }
    </script>
@stop
