@extends('admin.layouts.default')
@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <section class="content-header">
        <h1>
            View Cancelled {{ $sectionNameSingular }}
        </h1> 
        <br>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
            <li><a href="{{ route($modelName . '.cancel') }}">Cancelled {{ $sectionName }}</a></li>
            <li class="active">View Cancelled {{ $sectionNameSingular }}</li>
        </ol>
    </section>
    <br>
    <section class="content">
        <div class="box">
            <div class="box-body">
                <div class="box-header with-border">
                    <h3 class="box-title">Cancelled {{ $sectionNameSingular }} Info</h3>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-6">
                        <div id="info1"></div>

                        <table class="table table-striped table-responsive">
                            <tbody>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Id : </th>
                                    <td data-th='Name' class="txtFntSze">
                                        {{ isset($model->id) ? $model->id : '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Name : </th>
                                    <td data-th='Name' class="txtFntSze">
                                        {{ isset($model->name) ? $model->name : '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Entry Fee : </th>
                                    <td data-th='entry fee' class="txtFntSze"> ${{ $model->entry_fee }}</td>
                                </tr>
                                <tr>
                                    <td width="30%" class="text-right txtFntSze">Entry Coins : </td>
                                    <td data-th='Entry Coins' class="txtFntSze"><i class="fa fa-coins"></i>
                                        {{ $model->entry_coins }}</td>
                                </tr>
                                <!-- <tr>
            <th width="30%" class="text-right txtFntSze">Entry Coins <i class="fas fa-dollar-sign"></i> : </th>
            <td data-th='entry fee' class="txtFntSze">{{ $model->entry_coins }}</td>
           </tr> -->
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Minimum Users : </th>
                                    <td data-th='Minimum users' class="txtFntSze"> {{ $model->minimum_users }}</td>
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Maximum Users : </th>
                                    <td data-th='Maxmimum users' class="txtFntSze">{{ $model->maximum_users }}</td>
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Publish Date : </th>
                                    <td data-th='publish date' class="txtFntSze">
                                        {{ $model->publish_date_time }}
                                    </td>
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Live date : </th>
                                    <td data-th='live date' class="txtFntSze">{{ $model->live_date_time }}</td>
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Position Paid : </th>
                                    <td data-th='paid position' class="txtFntSze"> {{ $model->paid_position }}</td>
                                </tr>
                                {{-- 
							<tr>
								<table>
									@foreach ($paid_position as $position)
									<th width="30%" class="text-right txtFntSze">{{ $model->position }}</th>
									<td data-th='paid position' class="txtFntSze"> {{ $model->amount }}</td>
									@endforeach
								</table>
							</tr>
							--}}
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Number of Games : </th>
                                    <td data-th='paid position' class="txtFntSze">{{ $GamesCount }}</td>
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Number Of Contest : </th>
                                    <td data-th='number of content' class="txtFntSze">
                                        {{ $model->number_of_contest }}
                                    </td>
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Description : </th>
                                    <td data-th='number of content' class="txtFntSze"> {!! $model->description !!} </td>
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Icon</th>
                                    <td data-th='Icon' class="txtFntSze">
                                        @if (!empty($model->image))
                                            <img height="50" width="50" src="{{ $model->image }}" />
                                        @else
                                            <img height="50" width="50" src="{{ WEBSITE_FRONT_IMG_URL }}logo.png" />
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Registered On : </th>
                                    <td data-th='register on' class="txtFntSze">
                                        {{ date(Config::get('Reading.date_format'), strtotime($model->created_at)) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th width="30%" class="text-right txtFntSze">Status : </th>
                                    <td style="font-weight: bolder;color:black;" data-th='Status' class="txtFntSze">
                                        <b> {{ streek_status[$model->status] }}</b>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="box">
            <div class="box-body">
                <div class="box-header with-border">
                    <h3 class="box-title">Payouts</h3>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-6">
                        <div id="info1"></div>
                        <table class="table table-striped table-responsive">
                            <thead>
                                <tr>
                                    <th width="5%">{{ trans('Position.') }}</th>
                                    <th width="5%">{{ trans('Amount') }}</th>
                                </tr>
                            </thead>
                            <tbody id="powerwidgets">
                                <?php $number = 1; ?>
                                @if (!empty($paid_position))
                                    @foreach ($paid_position as $position)
                                        <tr class="items-inner">
                                            <td>{{ $position->position }}</td>
                                            <td>${{ $position->amount }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="box">
            <div class="box-body">
                <div class="box-header with-border">
                    <h3 class="box-title">Question List</h3>
                    <div class="col-md-6">

                    </div>
                    <div class="col-md-6">
                        <button type="submit" name="submit" class="btn btn-success pull-right release_selected_games"
                            title="Release Selected Games" id="release_selected_games"> Release Selected Games </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-6">
                        <div id="info1"></div>
                        <div class="table-responsive table-res-common">
                            <table class="table table-striped table-responsive">
                                <thead>
                                    <tr>
                                        <th width=:15%;> <input type="checkbox" id="checkAll" class='check_box_all'>All
                                        </th>
                                        <th>{{ trans('Sr.') }}</th>
                                        {{-- 
								<th>{{ trans("Game") }}</th>
								--}}
                                        <th>{{ trans('Question') }}</th>
                                        <th>{{ trans('Option A') }}</th>
                                        <th>{{ trans('Option B') }}</th>
                                        <th>{{ trans('Answer') }}</th>
                                        <th>{{ trans('Released answer') }}</th>
                                        <th>{{ trans('Game Released Date & Time') }}</th>
                                        <th>{{ trans('Game Start Date & Time') }}</th>
                                        <th>{{ trans('Status') }}</th>
                                        <th>{{ trans('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="powerwidgets">
                                    <?php $number = 1; ?>
                                    @if (!empty($GamesDetails))
                                        @foreach ($GamesDetails as $GamesDetail)
                                            <tr class="items-inner">
                                                @if ($GamesDetail->status == 0)
                                                    <td><input type="checkbox" name="game_ids[]"
                                                            value="{{ $GamesDetail->id }}"></td>
                                                @else
                                                    <td></td>
                                                @endif
                                                <td>{{ $number++ }}</td>
                                                {{-- 
								<td data-th='Email'>{{ substr($GamesDetail->name,0,50) }}</td>
								--}}
                                                <td data-th='Email'>{{ $GamesDetail->question }}</td>
                                                <td>{{ $GamesDetail->option_one }}</td>
                                                <td>{{ $GamesDetail->option_two }}</td>
                                                @if (empty($GamesDetail->answer))
                                                    <td></td>
                                                @elseif($GamesDetail->answer == 'option_one')
                                                    <td>{{ 'Option A' }}</td>
                                                @else
                                                    <td>{{ 'Option B' }}</td>
                                                @endif
                                                @if (!empty($GamesDetail->answer))
                                                    <td>{{ 'Yes' }}</td>
                                                @else
                                                    <td>{{ 'No' }}</td>
                                                @endif
                                                <td>{{ $GamesDetail->start_time }}</td>
                                                <td>{{ $GamesDetail->end_time }}</td>
                                                <?php $current_time = strtotime('now');
                                                $game_end_time = strtotime($GamesDetail->end_time);
                                                ?>
                                                <td data-th='' style="font-weight: bolder;color:black;">
                                                    {{ Game_status[$GamesDetail->status] }}
                                                </td>
                                                <?php
                                                $disable = $model->status != 3 ? 'disabled' : '';
                                                // echo $disable; die;
                                                ?>
                                                <td>
                                                    @if ($GamesDetail->status == 0)
                                                        <a title="Click To Release Game" idd="{{ $GamesDetail->id }}"
                                                            data-confirm = 'Are you sure?'
                                                            class="btn btn-success btn-small status_any_item_game_start"
                                                            style="{{ $disable ? 'pointer-events: none; opacity: 0.5; cursor: not-allowed;' : '' }}"
                                                            onclick="{{ $disable ? 'return false;' : '' }}"><span
                                                                class="fa fa-check"></span>
                                                        </a>
                                                        
                                                    @endif
                                                    @if ($GamesDetail->status == 1)
                                                        <button id="editGameTime"
                                                            onclick="editgametime({{ $GamesDetail->id }},'{{ $GamesDetail->start_time }}','{{ $GamesDetail->end_time }}')"
                                                            class="btn btn-info" title="Edit Time"><span
                                                                class="fa fa-edit"> </span></button>
                                                        <a title="Click To Activate Game"
                                                            href='{{ route('Games.status', [$GamesDetail->id, 2]) }}'
                                                            idd="{{ $GamesDetail->id }}" data-confirm = 'Are you sure?'
                                                            class="btn btn-danger btn-small status_any_item"><span
                                                                class="fa fa-check"></span>
                                                        </a>

                                                        </a>
                                                    @endif
                                                    @if ($GamesDetail->status == 2 && $model->status == 3)
                                                        <button
                                                            onclick="answerRelease({{ $GamesDetail->id }}, '{{ $GamesDetail->option_one }}', '{{ $GamesDetail->option_two }}')"
                                                            class="btn btn-success" title="Release Answer"><span
                                                                class="fa fa-ban"></span></button>
                                                    @endif
													<a title="Click To Remove" game_id="{{ $GamesDetail->id }}"
														streek_id="{{ $model->id }}"
														class="btn btn-Danger btn-small publish_game_remove"><i
															class="fa fa-times-circle"
															style="font-size:32px;color:red"></i>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box">
            <div class="box-body">
                <div class="box-header with-border">
                    <h3 class="box-title">User's List</h3>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-6 table-responsive table-res-common">
                        <div id="info1"></div>
                        <table class="table table-striped table-responsive">
                            <thead>
                                <tr>
                                    <th width="5%">{{ trans('Sr.') }}</th>
                                    <!-- <th width="5%">{{ trans('Rank') }}</th> -->
                                    <th width="15%">{{ trans('Username') }}</th>
                                    <!-- <th width="15%">{{ trans('user Id') }}</th> -->
                                    <th width="15%">{{ trans('email') }}</th>
                                    <th width="15%">{{ trans('Status') }}</th>
                                    <th width="15%">{{ trans('Won Amount') }}</th>
                                </tr>
                            </thead>
                            <tbody id="powerwidgets">
                                <?php $number = 1; ?>
                                @if (!empty($streek_participants))
                                    @foreach ($streek_participants as $UserDetail)
                                        <tr class="items-inner">
                                            <td>{{ $number++ }}</td>
                                            <!-- <td>{{ $UserDetail->rank }}</td> -->
                                            <td>{{ $UserDetail->username }}</td>
                                            <!-- <td>{{ $UserDetail->id }}</td> -->
                                            <td>{{ $UserDetail->email }}</td>
                                            <td>{{ streek_participant[$UserDetail->status] }}</td>
                                            <?php $formattedAmount = floor($UserDetail->won_amount * 100) / 100; ?>
                                            <td>${{ number_format($formattedAmount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal edit game-->
        <div id="editGamemodel" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><b>Edit Time</h4>
                    </div>
                    <div class="modal-body">
                        <div class="box-body">
                            {{ Form::open(['role' => 'form', 'url' => '', 'class' => 'mws-form', 'id' => 'editGameform', 'files' => true, 'autocomplete' => 'off']) }}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group <?php echo $errors->first('start_time') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row ">
                                            {{ Form::hidden('game_id', '', ['class' => 'form-control', 'id' => 'game_id']) }}
                                            {{ Form::hidden('status', 1, ['class' => 'form-control', 'id' => 'status']) }}
                                            {!! Html::decode(
                                                Form::label('start_time', trans('Game Released Date & Time') . '<span class="requireRed"></span>', [
                                                    'class' => 'mws-form-label',
                                                ]),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('start_time', '', ['class' => 'form-control ', 'autocomplete' => 'off', 'id' => 'start_time_game', 'required' => 'required', 'readonly' => 'true']) }}
                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('start_time'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group <?php echo $errors->first('end_time') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row ">
                                            {!! Html::decode(
                                                Form::label('end_time', trans('Game Start Date & Time') . '<span class="requireRed"></span>', [
                                                    'class' => 'mws-form-label',
                                                ]),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('end_time', '', ['class' => 'form-control ', 'autocomplete' => 'off', 'id' => 'end_time_game', 'required' => 'required']) }}
                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('end_time'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mws-button-row">
                                <input type="button" value="{{ trans('Save') }}" onclick="storeGameTime();"
                                    class="btn btn-danger">
                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <div id="AnswerRelease" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><b>Release Answer</h4>
                    </div>
                    <div class="modal-body">
                        <div class="box-body">
                            {{ Form::open(['role' => 'form', 'url' => '', 'class' => 'mws-form', 'id' => 'releaseAnswerForm', 'files' => true, 'autocomplete' => 'off']) }}
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group <?php echo $errors->first('answer') ? 'has-error' : ''; ?>">
                                        {{ Form::hidden('game_id', '', ['class' => 'form-control', 'id' => 'gameid']) }}
                                        {{ Form::hidden('streek_id', $model->id, ['class' => 'form-control', 'id' => 'streek_id']) }}
                                        <div class="mws-form-row">
                                            {!! Html::decode(
                                                Form::label('answer', trans('Release Answer') . '<span class="requireRed"> </span>', ['class' => 'mws-form-label']),
                                            ) !!}
                                            <br>
                                            <label class="radio-inline">
                                                <input type="radio" id="option_one" name="answer" value="option_one"
                                                    onchange="answerSelect()"
                                                    {{ $model->answer == 'option_one' ? 'checked' : '' }}> <b
                                                    id="option_one_label"></b></label>
                                            <label class="radio-inline">
                                                <input type="radio" id="option_two" name="answer" value="option_two"
                                                    onchange="answerSelect()"
                                                    {{ $model->answer == 'option_two' ? 'checked' : '' }}><b
                                                    id="option_two_label"></b></label>
                                        </div>
                                        <div id="answer_val"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="mws-button-row">
                                <input type="button" value="{{ trans('Save') }}" onclick="storeReleaseAnswer();"
                                    class="btn btn-danger" id="answer_submit">
                                <div class="loader" style="display:none;"><img src="<?php echo WEBSITE_IMG_URL . 'loderimage.gif'; ?>"></div>
                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal add game -->
        <div id="addGamemodel" class="modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><b>Add Game</h4>
                    </div>
                    <div class="modal-body">
                        <div class="box-body">
                            {{ Form::open(['role' => 'form', 'url' => '', 'class' => 'mws-form', 'id' => 'addGameform', 'files' => true, 'autocomplete' => 'off']) }}
                            <div class="row">
                                <div class="col-md-12">

                                    <div class="form-group <?php echo $errors->first('question') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row">
                                            {!! Html::decode(
                                                Form::label('question', trans('Question') . '<span class="requireRed"> * </span>', ['class' => 'mws-form-label']),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::textarea('question', '', ['class' => 'form-control textarea_resize', 'id' => 'question', 'rows' => 5, 'cols' => 2]) }}

                                                <!-- {{ Form::text('question', '', ['class' => 'form-control small', 'maxlength' => '500']) }} -->
                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('question'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group <?php echo $errors->first('option_one') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row">
                                            {!! Html::decode(
                                                Form::label('option_one', trans('Option A') . '<span class="requireRed"> * </span>', ['class' => 'mws-form-label']),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('option_one', '', ['class' => 'form-control small']) }}
                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('option_one'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group <?php echo $errors->first('option_two') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row">
                                            {!! Html::decode(
                                                Form::label('option_two', trans('Option B') . '<span class="requireRed"> * </span>', ['class' => 'mws-form-label']),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('option_two', '', ['class' => 'form-control small']) }}
                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('option_two'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="fields_append"></div>

                                    <div class="form-group <?php echo $errors->first('start_time') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row ">
                                            {!! Html::decode(
                                                Form::label('start_time', trans('Game Released Time') . '<span class="requireRed"></span>', [
                                                    'class' => 'mws-form-label',
                                                ]),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('start_time', '', ['class' => 'form-control ', 'autocomplete' => 'off', 'id' => 'start_time']) }}
                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('start_time'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group <?php echo $errors->first('end_time') ? 'has-error' : ''; ?>">
                                        <div class="mws-form-row ">
                                            {!! Html::decode(
                                                Form::label('end_time', trans('Game Start Time') . '<span class="requireRed"></span>', [
                                                    'class' => 'mws-form-label',
                                                ]),
                                            ) !!}
                                            <div class="mws-form-item">
                                                {{ Form::text('end_time', '', ['class' => 'form-control ', 'autocomplete' => 'off', 'id' => 'end_time']) }}
                                                <div class="error-message help-inline">
                                                    <?php echo $errors->first('end_time'); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group <?php echo $errors->first('hint') ? 'has-error' : ''; ?>">
                                        {!! Html::decode(
                                            Form::label('hint', trans('Hint') . '<span class="requireRed">  </span>', ['class' => 'mws-form-label']),
                                        ) !!}
                                        <div class="mws-form-item">
                                            {{ Form::textarea('hint', '', ['class' => 'form-control textarea_resize', 'id' => 'hint', 'rows' => 2, 'cols' => 2]) }}
                                            <span class="error-message help-inline">
                                                <?php echo $errors->first('hint'); ?>
                                            </span>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="mws-button-row">
                                <input type="button" value="{{ trans('Save') }}" onclick="storeGame();"
                                    class="btn btn-danger">

                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <script src="https://cdn.socket.io/4.5.0/socket.io.min.js"
        integrity="sha384-7EyYLQZgWBi67fBtVxw60/OWl1kjsfrPFcaU0pp0nAh+i8FD068QogUvg85Ewy1k" crossorigin="anonymous">
    </script>

    {{-- <script src="https://code.jquery.com/jquery-1.11.1.js"></script> --}}
    <script>
        var socket = io.connect("https://streekey.devtechnosys.tech:17150")


        socket.on("connect", () => {
            console.log(socket.id); // x8WIv7-mJelg7on_ALbx
        });
        $(function() {
            $('#start_time_game').datetimepicker({
                format: 'YYYY-MM-DD HH:mm:ss',
            });
            $('#end_time_game').datetimepicker({
                format: 'YYYY-MM-DD HH:mm:ss',
                useCurrent: false
            });
            $("#start_time_game").on("dp.change", function(e) {
                $('#end_time_game').data("DateTimePicker").minDate(e.date);
            });
            $("#end_time_game").on("dp.change", function(e) {
                $('#start_time_game').data("DateTimePicker").maxDate(e.date);
            });
        });


        function editgametime(game_id, start_time, end_time) {
            $('#game_id').val(game_id);
            $('#start_time_game').val(start_time);
            $('#end_time_game').val(end_time);

            $("#editGamemodel").modal('show');
        }

        function storeGameTime() {
            var dataString = $("#editGameform").serialize();
            $.ajax({
                url: '{{ url('admin/games/change-time-on-view') }}',
                type: 'post',
                data: dataString,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(r) {
                    error_array = JSON.stringify(r);
                    data = JSON.parse(error_array);
                    if (data['status'] == 'error') {
                        toastr.success('Invalid Request.');
                    } else {

                        game_id = JSON.parse(r);
                        socket.emit("timeEdit", game_id['status']);
                        location.reload();
                        $('#editGamemodel').modal('hide');
                        toastr.success('Time has been changed successfully');
                    }
                }
            });
        }



        function answerRelease(game_id, option_one, option_two) {
            $('#gameid').val(game_id);
            $("#option_one_label").text(option_one);
            $("#option_two_label").text(option_two);
            $("#AnswerRelease").modal('show');
        }

        function answerSelect() {
            $("#answer_val").hide();
        }

        function storeReleaseAnswer() {
            $(".error").hide();
            var hasError = false;
            var answer = $("input[name='answer']:checked").val();
            if (answer == undefined) {
                $("#answer_val").html('<span class="error" style="color:red;">Please select answer.</span>');
                hasError = true;
            } else {
                swal({
                    title: "Are you sure?",
                    text: "Are you sure you want to release the answer?",
                    icon: "warning",
                    buttons: {
                        cancel: {
                            text: "No",
                            value: false,
                            visible: true,
                            className: "btn btn-danger", // Red button for No
                            closeModal: true,
                        },
                        confirm: {
                            text: "Yes",
                            value: true,
                            visible: true,
                            className: "btn btn-success", // Green button for Yes
                            closeModal: true,
                        }
                    },
                    dangerMode: true,
                }).then(function(isConfirmed) {
                    if (isConfirmed) {
                        $('#answer_submit').prop('disabled', true);
                        $(".loader").css("display", "block");
                        var dataString = $("#releaseAnswerForm").serialize();
                        $.ajax({
                            url: '{{ url('admin/games/release-answer') }}',
                            type: 'post',
                            data: dataString,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(r) {
                                error_array = JSON.stringify(r);
                                data = JSON.parse(error_array);
                                if (data['status'] == 'error') {
                                    toastr.success('Invalid Request.');
                                } else {
                                    socket.emit("answerRelease", data['message']);
                                    location.reload();
                                    $('#AnswerRelease').modal('hide');
                                    toastr.success('Answer has been Released successfully');
                                }
                            }
                        });
                    } else {
                        $('#AnswerRelease').modal('hide');
                    }
                });
            }
            if (hasError == true) {
                return false;
            }
        }



        $(function() {
            $(document).on('click', '.delete_any_item', function(e) {
                e.stopImmediatePropagation();
                url = $(this).attr('href');
                bootbox.confirm("Are you sure want to delete this ?",
                    function(result) {
                        if (result) {
                            window.location.replace(url);
                        }
                    });
                e.preventDefault();
            });

            /**
             * Function to change status
             *
             * @param null
             *
             * @return void
             */
            $(document).on('click', '.status_any_item', function(e) {
                e.stopImmediatePropagation();
                url = $(this).attr('href');
                var game_id = $(this).attr('idd');
                bootbox.confirm("Are you sure want to Activate this game ?",
                    function(result) {
                        if (result) {
                            socket.emit("gameLocked", game_id);
                            window.location.replace(url);
                        }
                    });
                e.preventDefault();
            });

            $(document).on('click', '.status_any_item_game_start', function(e) {
                e.stopImmediatePropagation();
                url = $(this).attr('href');
                var game_id = $(this).attr('idd');

                bootbox.confirm("Are you sure want to release this game?",
                    function(result) {
                        if (result) {
                            $.ajax({
                                url: "{{ url('admin/games/gameReleased') }}",
                                type: 'get',
                                data: {
                                    'game_id': game_id,
                                    'status': 1
                                },
                                success: function(result) {
                                    socket.emit("releaseGame", game_id);
                                    window.location.reload();
                                    toastr.success('Game has been Released successfully');

                                }
                            });
                        }
                    });
                e.preventDefault();
            });
        });


        $("#checkAll").click(function() {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });
        $(document).ready(function() {
            var $submit = $("#release_selected_games").hide(),
                $cbs = $('input[name="game_ids[]"]').click(function() {
                    $submit.toggle($cbs.is(":checked"));
                });

        });
        $(document).ready(function() {
            var $submit = $("#release_selected_games").hide(),
                $cbs = $('.check_box_all').click(function() {
                    $submit.toggle($cbs.is(":checked"));
                });

        });

        $(document).ready(function() {
            $("#release_selected_games").click(function() {
                var test = new Array();
                $("input[name='game_ids[]']:checked").each(function() {
                    test.push($(this).val());
                });
            });
        });



        $(document).on('click', '.release_selected_games', function(e) {
            e.stopImmediatePropagation();
            url = $(this).attr('href');
            bootbox.confirm("Are you sure want to release all these game ?",
                function(result) {
                    if (result) {
                        var test = new Array();
                        $("input[name='game_ids[]']:checked").each(function() {
                            test.push($(this).val());
                        });
                        $.ajax({
                            url: '{{ url('admin/games/release-multiple-game') }}',
                            type: 'post',
                            data: {
                                "_token": "{{ csrf_token() }}",
                                "data": test,
                                'streek_id': "{{ $model->id }}"
                            },
                            success: function(r) {

                                error_array = JSON.stringify(r);
                                data = JSON.parse(error_array);
                                if (data['success'] == '1') {
                                    toastr.success('Invalid Request.');
                                } else {
                                    $("input[name='game_ids[]']:checked").each(function() {
                                        socket.emit("releaseGame", $(this).val());
                                    });
                                    toastr.success('Games has been Activated successfully');
                                    window.setTimeout(function() {
                                        location.reload();
                                    }, 1000);
                                }
                            }
                        });
                    }
                });
            e.preventDefault();
        });


        function storeGame() {
            $('.help-inline').removeClass('error');
            $('.help-inline').html('');
            var dataString = $("#addGameform").serialize();
            $.ajax({
                url: '{{ url('admin/games/store-new-game') }}',
                type: 'post',
                data: dataString,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(r) {
                    error_array = JSON.stringify(r);
                    data = JSON.parse(error_array);
                    if (data['success'] == 1) {
                        $.each(data['errors'], function(index, html) {

                            $('textarea#' + index).next().html(html);
                            $("input[name = " + index + "]").next().addClass('error');
                            $("input[name = " + index + "]").next().html(html);

                        });
                    } else {
                        myArr = JSON.parse(r);
                        if (myArr['status'] == "delete") {
                            socket.emit("gameDelete", 1);

                        }
                        // $('.selectpicker').append('<option value="'+myArr.game_id+'">'+myArr.game_name+'</option>');

                        //  $('.selectpicker').selectpicker("refresh");
                        // $("#refresh").load(location.href+" #refresh>*","");

                        // $('.selectpicker').selectpicker('refresh');
                        // $("#addGameform").trigger("reset" );
                        //  $('#addGamemodel').modal('hide');
                        location.reload();
                        // toastr.success('Game has been added successfully');

                    }
                }
            });

        }

        $(function() {
            $('#start_time').datetimepicker({
                format: 'YYYY-MM-DD HH:mm:ss',
                minDate: new Date(),

            });
            $('#end_time').datetimepicker({
                format: 'YYYY-MM-DD HH:mm:ss',
                minDate: new Date(),
                useCurrent: false
            });


            $("#start_time").on("dp.change", function(e) {
                $('#end_time').data("DateTimePicker").minDate(e.date);
            });
            $("#end_time").on("dp.change", function(e) {
                $('#start_time').data("DateTimePicker").maxDate(e.date);
            });
        });
        // $('body').on('click', '.publish_game_remove', function() {
        //     game_id = $(this).attr("game_id");
        //     streek_id = $(this).attr("streek_id");

        //     $('#addGamemodel').modal('show');

        //     $('.fields_append').html('<input type="hidden" value="' + game_id +
        //         '" name="game_id" > <input type="hidden" value="' + streek_id + '" name="streek_id" >');

        // })



        $('body').on('click', '.publish_game_remove', function() {

            let game_id = $(this).attr("game_id");
            let streek_id = $(this).attr("streek_id");

            Swal.fire({
                title: 'Are you sure?',
                text: "This game will be removed from the streak and all related data will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {

                    $.ajax({
                        url: "{{ route('admin.streek.game.remove') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            game_id: game_id,
                            streek_id: streek_id
                        },
                        success: function(response) {

                            Swal.fire({
                                icon: 'success',
                                title: 'Removed!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload(); // OR remove row dynamically
                            });
                        },
                        error: function() {
                            Swal.fire(
                                'Error!',
                                'Something went wrong while removing the game.',
                                'error'
                            );
                        }
                    });
                }
            });
        });
    </script>
@stop
