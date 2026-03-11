@extends('admin.layouts.default')
@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />

<section class="content-header">
    <h1>
        Add New {{ $sectionNameSingular }}
    </h1>
    <br>
    <ol class="breadcrumb">
        <li><a href="{{ route('dashboard')}}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
        <li><a href="{{ route($modelName.'.index')}}">{{ $sectionName }}</a></li>
        <li class="active">Add New {{ $sectionNameSingular }}</li>
    </ol>
</section>

<br>

<section class="content">
    <div class="box">
        <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    {{ Form::open(['role' => 'form','route' => "$modelName.save",'files' => true,'class' => 'mws-form']) }}
                    <div class="mws-panel-body no-padding tab-content">

                        {{-- Name --}}
                        <div class="form-group {{ $errors->first('name') ? 'has-error' : '' }}">
                            {!! Html::decode(Form::label('name', 'Name <span class="requireRed">*</span>', ['class' => 'mws-form-label'])) !!}
                            {{ Form::text('name', old('name'), ['class' => 'form-control']) }}
                            <div class="error-message help-inline">{{ $errors->first('name') }}</div>
                        </div>

                        {{-- Email --}}
                        <div class="form-group {{ $errors->first('email') ? 'has-error' : '' }}">
                            {!! Html::decode(Form::label('email', 'Email <span class="requireRed">*</span>', ['class' => 'mws-form-label'])) !!}
                            {{ Form::email('email', old('email'), ['class' => 'form-control']) }}
                            <div class="error-message help-inline">{{ $errors->first('email') }}</div>
                        </div>

                        {{-- Phone --}}
                        <div class="form-group {{ $errors->first('phone') ? 'has-error' : '' }}">
                            {!! Html::decode(Form::label('phone', 'Phone', ['class' => 'mws-form-label'])) !!}
                            {{ Form::text('phone', old('phone'), ['class' => 'form-control', 'maxlength' => '20']) }}
                            <div class="error-message help-inline">{{ $errors->first('phone') }}</div>
                        </div>

                        {{-- Commission Type --}}
                        <div class="form-group {{ $errors->first('commission_type') ? 'has-error' : '' }}">
                            {!! Html::decode(Form::label('commission_type', 'Commission Type <span class="requireRed">*</span>', ['class' => 'mws-form-label'])) !!}
                            {{ Form::select('commission_type', ['per_user' => 'Per User', 'percentage' => 'Percentage', 'fixed' => 'Fixed'], old('commission_type'), ['class' => 'form-control', 'placeholder' => 'Select Type']) }}
                            <div class="error-message help-inline">{{ $errors->first('commission_type') }}</div>
                        </div>

                        {{-- Commission Value --}}
                        <div class="form-group {{ $errors->first('commission_value') ? 'has-error' : '' }}">
                            {!! Html::decode(Form::label('commission_value', 'Commission Value <span class="requireRed">*</span>', ['class' => 'mws-form-label'])) !!}
                            {{ Form::number('commission_value', old('commission_value'), ['class' => 'form-control', 'step' => '0.01', 'min' => '0']) }}
                            <div class="error-message help-inline">{{ $errors->first('commission_value') }}</div>
                        </div>

 
                        {{-- User Coins --}}
                        <div class="form-group {{ $errors->first('coins_bonus') ? 'has-error' : '' }}">
                            {!! Html::decode(Form::label('coins_bonus', 'Coins Bouns (User will get.)<span class="requireRed">*</span>', ['class' => 'mws-form-label'])) !!}
                            {{ Form::number('coins_bonus', old('coins_bonus'), ['class' => 'form-control', 'step' => '0.01', 'min' => '0','placeholder'=>'In percent']) }}
                            <div class="error-message help-inline">{{ $errors->first('coins_bonus') }}</div>
                        </div>

                    
                        <div class="form-group {{ $errors->first('end_date') ? 'has-error' : '' }}">
                            {!! Html::decode( Form::label('end_date', trans("End Date").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
                            {{ Form::text('end_date','', ['class' => 'form-control']) }}
                            <div class="error-message help-inline">
                                <?php echo $errors->first('end_date'); ?>
                            </div>
						</div>
						
					</div>

                        {{-- Submit Buttons --}}
                        <div class="mws-button-row">
                            <input type="submit" value="Save" class="btn btn-danger">
                            <a href='{{ route("$modelName.add") }}' class="btn btn-primary">Reset</a>
                            <a href='{{ route("$modelName.index") }}' class="btn btn-info">Cancel</a>
                        </div>

                    </div>
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
    <script>
        $(function () {
            $('#end_date').datetimepicker({ format: 'YYYY-MM-DD',minDate:new Date() });
                $('#end_date').datetimepicker({
                    format: 'YYYY-MM-DD',
                    minDate:new Date(),
                    useCurrent: false 
            });
        });
    </script>
</section>

@stop