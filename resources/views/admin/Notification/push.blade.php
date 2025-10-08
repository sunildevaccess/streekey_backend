@extends('admin.layouts.default')
@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />

    <!-- CKeditor ends-->
    <section class="content-header">
        <h1>
            Add New Notification
        </h1>
        <br>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
            <li class="active">Add New Notification</li>
        </ol>
    </section>
    <br>
    <section class="content">
        <div class="box">
            <div class="box-body">
                <div class="row">
                    <div class="col-md-6">
                        {{ Form::open(['role' => 'form', 'url' => 'admin/add-notification', 'class' => 'mws-form']) }}
                        <div class="form-group <?php echo $errors->first('streeks') ? 'has-error' : ''; ?>">
                            <div class="mws-form-row">
                                {!! Html::decode(
                                    Form::label('streeks', trans('Select Streek') . '<span class=""></span>', ['class' => 'mws-form-label']),
                                ) !!}
                                <div class="mws-form-item">
                                    <select class="form-control selectpicker" name="streeks" id="streeks"
                                        data-live-search="true">
                                        <option value="">-- Select a Streek --</option>
                                        @foreach ($allStreeks as $streeks)
                                            <option value="{{ $streeks['id'] }}" class="dynamic_value">
                                                {{ $streeks['name'] }}</option>
                                        @endforeach
                                    </select>
                                    <div class="error-message help-inline">
                                        <?php echo $errors->first('streeks'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group <?php echo $errors->first('streek_users') ? 'has-error' : ''; ?>">
                            <div class="mws-form-row">
                                {!! Html::decode(
                                    Form::label('streek_users', trans('Select Users') . '<span class=""></span>', [
                                        'class' => 'mws-form-label',
                                    ]),
                                ) !!}
                                <div class="mws-form-item">
                                    <select class="form-control" name="streek_users[]" multiple id="streek_users"
                                        data-live-search="true">
                                        @foreach ($streek_users as $streek_user)
                                            <option value="{{ $streek_user['id'] }}" class="dynamic_value">
                                                {{ $streek_user['username'] }}</option>
                                        @endforeach
                                    </select>
                                    <div class="error-message help-inline">
                                        <?php echo $errors->first('streek_users'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group <?php echo $errors->first('subject') ? 'has-error' : ''; ?>">
                            <div class="mws-form-row">
                                {!! Html::decode(
                                    Form::label('subject', trans('Subject') . '<span class="requireRed"> * </span>', ['class' => 'mws-form-label']),
                                ) !!}
                                <div class="mws-form-item">
                                    {{ Form::text('subject', '', ['class' => 'form-control small', 'maxlength' => '120']) }}
                                    <div class="error-message help-inline">
                                        <?php echo $errors->first('subject'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group <?php echo $errors->first('message') ? 'has-error' : ''; ?>">
                            <div class="mws-form-row">
                                {!! Html::decode(
                                    Form::label('message', trans('Message') . '<span class="requireRed"> * </span>', ['class' => 'mws-form-label']),
                                ) !!}
                                <div class="mws-form-item">
                                    {{ Form::textarea('message', '', ['class' => 'form-control small', 'maxlength' => '300']) }}
                                    <div class="error-message help-inline">
                                        <?php echo $errors->first('message'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mws-button-row">
                            <input type="submit" value="{{ trans('Send') }}" class="btn btn-danger">
                            <a href="{{ URL::to('admin/send-notification') }}" class="btn btn-primary"><i
                                    class="icon-refresh"></i> {{ trans('Reset') }}</a>
                            <a href="{{ URL::to('admin/send-notification') }}" class="btn btn-info"><i
                                    class="icon-refresh"></i> {{ trans('Cancel') }}</a>
                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>
        .textarea_resize {
            resize: vertical;
        }
    </style>
    <script>
        $(document).ready(function() {
            // Initialize selectpicker
            $('.selectpicker').selectpicker();

            // Store the original users list for fallback
            let originalUsers = <?php echo json_encode($streek_users->toArray()); ?>;

            // Function to populate users dropdown
            function populateUsers(users) {
                let $usersDropdown = $('#streek_users');

                // Clear existing options completely
                $usersDropdown.empty();

                if (users.length === 0) {
                    // If no users, show alert and populate with original users
                    alert('No users found for this streek');
                    $.each(originalUsers, function(key, user) {
                        $usersDropdown.append('<option value="' + user.id + '" class="dynamic_value">' +
                            user.username + '</option>');
                    });
                } else {
                    // Populate with new users
                    $('#ms-list-1').hide();

                    // Add "Select All" option
                    // $usersDropdown.append('<option value="all" class="dynamic_value">Select All</option>');

                    $.each(users, function(key, user) {
                        $usersDropdown.append('<option value="' + user.id + '" class="dynamic_value">' +
                            user.username + '</option>');
                    });
                }

            }

            // Refresh selectpicker to update the UI
            $usersDropdown.selectpicker('refresh');
        }

        // Function to fetch users for selected streek
        function fetchStreekUsers(streekId) {
            $.ajax({
                url: 'get-streek-users/' + streekId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    // Populate users dropdown, fallback to original users if data is empty
                    populateUsers(data.length ? data : []);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching users:', error);
                    // On error, populate with original users
                    populateUsers(originalUsers);
                    alert('Error fetching users. Showing default users.');
                }
            });
        }

        // On change of streek dropdown
        $('#streeks').on('change', function() {
            let streekId = $(this).val();
            if (streekId) {
                fetchStreekUsers(streekId);
            } else {
                // If no streek selected, restore original users
                populateUsers(originalUsers);
            }
        });
        });
    </script>
@stop
