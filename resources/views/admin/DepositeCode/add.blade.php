@extends('admin.layouts.default')
@section('content')

    <section class="content-header">
        <h1>
            Add New {{ $sectionNameSingular }}
        </h1>
        <br>
        <ol class="breadcrumb">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i>Dashboard</a></li>
            <li><a href="{{ route('Deposite.list') }}">{{ $sectionName }}</a></li>
            <li class="active">Add New {{ $sectionNameSingular }}</li>
        </ol>
    </section>

    <br>

    <section class="content">
        <div class="box">
            <div class="box-body">
                <div class="row">
                    <div class="col-md-6">
                        {{ Form::open(['role' => 'form', 'route' => 'Deposite.save', 'files' => true, 'class' => 'mws-form']) }}
                        <div class="mws-panel-body no-padding tab-content">

                            {{-- Name --}}
                            <div class="form-group {{ $errors->first('name') ? 'has-error' : '' }}">
                                {!! Html::decode(Form::label('name', 'Name <span class="requireRed">*</span>', ['class' => 'mws-form-label'])) !!}
                                {{ Form::text('name', old('name'), ['class' => 'form-control']) }}
                                <div class="error-message help-inline">{{ $errors->first('name') }}</div>
                            </div>

                            {{-- Email --}}
                            {{-- Code --}}
                            <div class="form-group {{ $errors->first('code') ? 'has-error' : '' }}">
                                {!! Html::decode(Form::label('code', 'Code <span class="requireRed">*</span>', ['class' => 'mws-form-label'])) !!}

                                <div class="input-group">
                                    {{ Form::text('code', old('code'), ['class' => 'form-control', 'id' => 'promo_code']) }}
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-success" onclick="generateCode()">
                                            Generate
                                        </button>
                                    </span> 
                                </div>

                                <div class="error-message help-inline">{{ $errors->first('code') }}</div>
                            </div>

                            {{-- Commission Value --}}
                            <div class="form-group {{ $errors->first('bouns_percentage') ? 'has-error' : '' }}">
                                {!! Html::decode(
                                    Form::label('bouns_percentage', 'Bound Percentage <span class="requireRed">*</span>', [
                                        'class' => 'mws-form-label',
                                    ]),
                                ) !!}
                                {{ Form::number('bouns_percentage', old('bouns_percentage'), ['class' => 'form-control']) }}
                                <div class="error-message help-inline">{{ $errors->first('bouns_percentage') }}</div>
                            </div>

                            <div class="form-group {{ $errors->first('end_date') ? 'has-error' : '' }}">
                                {!! Html::decode( Form::label('end_date', trans("End Date").'<span class="requireRed"> * </span>', ['class' => 'mws-form-label'])) !!}
                                {{ Form::text('end_date','', ['class' => 'form-control']) }}
                                <div class="error-message help-inline">
                                    <?php echo $errors->first('end_date'); ?>
                                </div>
                            </div>

                            

                            <div class="form-group <?php echo $errors->first('description') ? 'has-error' : ''; ?>">
                                {!! Html::decode(
                                    Form::label('description', trans('Description') . '<span class="requireRed"> *  </span>', [
                                        'class' => 'mws-form-label',
                                    ]),
                                ) !!}
                                <div class="mws-form-item">
                                    {{ Form::textarea('description', '', ['class' => 'form-control textarea_resize', 'id' => 'description', 'rows' => 3, 'cols' => 3]) }}
                                    <span class="error-message descriptionTypeError help-inline">
                                        <?php echo $errors->first('description') ? $errors->first('description') : ''; ?>
                                    </span>
                                </div>
                                <script>
                                    var description =
                                        CKEDITOR.replace('description', {
                                            extraAllowedContent: 'div',
                                            height: 300
                                        });
                                </script> 
                            </div>
                            {{-- Submit Buttons --}}
                            <div class="mws-button-row">
                                <input type="submit" value="Save" class="btn btn-danger">
                                <a href='{{ route('Deposite.add') }}' class="btn btn-primary">Reset</a>
                                <a href='{{ route('Deposite.list') }}' class="btn btn-info">Cancel</a>
                            </div>

                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function generateCode() {
            const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            let randomLetters = '';

            // Generate 4 random letters
            for (let i = 0; i < 4; i++) {
                randomLetters += letters.charAt(
                    Math.floor(Math.random() * letters.length)
                );
            }

            // Generate 3-digit random number
            const randomNumber = Math.floor(100 + Math.random() * 900);

            const code = randomLetters + randomNumber;

            document.getElementById('promo_code').value = code;
        }
    </script>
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

@stop
