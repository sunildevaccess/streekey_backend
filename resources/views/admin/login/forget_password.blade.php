
@extends('admin.layouts.login_layout')

@section('content')
<div class="log-w3">
	<div class="w3layouts-main">
		<h2>Forget Password</h2>
	{{ Form::open(['role' => 'form','url' => 'admin/send_password']) }} 

		{{ Form::email('email','' ,['class' => 'ggg','placeholder'=>'E-MAIL']) }}
		<div class="error-message help-inline">
			<?php echo $errors->first('email'); ?>
		</div>

																
			<button type="submit" class=" submit-btn



">Submit</button> 
			<a class="btn bg-olive btn-block"  href="{{ URL::to('/admin')}}">Cancel</a>
		
	{{ Form::close() }}
	</div>
</div>

@endsection