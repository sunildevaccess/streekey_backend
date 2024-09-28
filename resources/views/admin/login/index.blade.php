
@extends('admin.layouts.login_layout')

@section('content')

<div class="log-w3">
	<div class="w3layouts-main">
	<figure><img  src="{{WEBSITE_IMG_URL}}cydelogowhite.png" /></figure>
		<h2>Sign In</h2>
	{{ Form::open(['role' => 'form','url' => 'admin/login']) }} 

		<input type="email" class="ggg" placeholder="E-MAIL" name="email"/>


		<div class="error-message help-inline">
		<?php echo $errors->first('email'); ?>
		</div>

		<input type="password" class="ggg" placeholder="PASSWORD" name="password" />
		<div class="error-message help-inline">
		<?php echo $errors->first('password'); ?>
		</div>
	
				<!-- <span><input type="checkbox" name= "remember_token" @if(isset($_COOKIE['email']))) checked @endif id="remember_token"> Remember Me</span> -->


		

				<h6>	<a href="{{ URL::to('admin/forget_password')}}">Forgot password?</a></h6>
					<div class="clearfix"></div>
			<input type="submit" value="Sign In" name="login">
			
	{{ Form::close() }}
	</div>
</div>


 
@stop