<?php

/**
 * User Controller
 */
namespace App\Http\Controllers\front;
use App\Http\Controllers\BaseController;
use Redirect;
use View;
use Input;
use Validator;
use Hash;
use Config;
use URL;
use Session;
use DB;
use Auth;
use File;
use Response;
use DateTime;
use App\Model\OtpVerification;
use App\Model\User;
use App\Model\OrdersDetail;
use App\Model\EmailAction;
use App\Model\EmailTemplate;
use App\Model\Address;
use App\Model\Cms;
use Request;


class UserLoginController extends BaseController {
	
/** 
* Function to redirect website on main page
*
* @param null
* 
* @return
*/
	public function home(){

		$testimonials = DB::table('testimonial')->where('is_deleted',0)->get(); 

		return  View::make('front.users.home',compact('testimonials'));
	}

	public function signupView(){
		$avatars = DB::table('avatars')->where('is_active',1)->where('is_deleted',0)->get()->toArray(); 
		return  View::make('front.users.signup',compact('avatars'));
	}

	public function signupSubmit(){ 
		
	
		Request::replace($this->arrayStripTags(Request::all()));
		$formData					=	Request::all();
	  	// echo '<pre>'; print_r($formData); die;
		 $response	=	array();
			if(!empty($formData)){
			Validator::extend('custom_password', function($attribute, $value, $parameters) {
				if(preg_match('/^(?=.*[a-z])(?=.*\d).{8,}$/', $value)) {
					return true;
				} else {
					return false;
				}
			});

			
				$validator = Validator::make(
					Request::all(),
					array(
						'first_name' 			=>'required|max:55',
						'last_name' 			=>'required|max:55',
						'username'				=> 'required|unique:users|max:55',
						'email' 				=> 'required|max:255|email|unique:users|regex:/(.+)@(.+)\.(.+)/i',
						'mobile_number' 		=> 'required|numeric|unique:users|digits_between:7,15',
						// 'image'					=> 	'required',
						'password'				=>	'required|min:8|custom_password',
						'confirm_password' 		=> 	'required|same:password',
						'checkbox' 				=>'required',
					),
					
				array(
					'first_name' 					=> trans('First name is required.'),
					'last_name' 					=> trans('Last name is required.'),
					'username' 						=> trans('username is required.'),
					'username.unique' 				=> trans('Username already exist!! Please enter a unique name once again.'),
					'email.required' 				=>  trans('The email is required.'),
					'email.email' 					=>  trans('The email must be valid.'),
					'email.unique'					=>  trans('The email must be unique.'),
					'mobile_number' 				=> trans('The mobile number is required.'),
					// 'image.required'				=> trans('The Image is required.'),
					"password.required"				=>	trans("Password field is required."),
					"password.min"					=>	trans("Password must have minimum of 8 characters."),
					"password.custom_password"		=>	"Password must have combination of numeric, alphabet and special characters.",
					"confirm_password.required"		=>	trans("Please enter confirm password."),
					"confirm_password.same"			=>	trans("Password and confirm password must match."),
					'checkbox.required'				=>  trans('The checkbox is required.'),
					
				)
			);
			
			if ($validator->fails()) {	
				$response	=	array(
					'success' 	=>	'1',
					'errors' 	=>	$validator->errors()
					); 
					return  Response::json($response); 
					die;
			}else {
				$userUniqueId = generateUniqueUserCode();
				$obj 					=  new User;
				$validateString			=  md5(time() . Request::get('email'));
				$obj->validate_string	=  $validateString;		
				$obj->first_name 		=  Request::get('first_name');
				$obj->last_name 		=  Request::get('last_name');	
				$first_name = Request::get("first_name");
				$last_name = Request::get("last_name");
				$fullname = $first_name. " " .$last_name;	
				$obj->fullname							=  $fullname;
				$obj->username 			=  Request::get('username');

				// create random user id for users 
				$obj->user_id 							=  $userUniqueId;
				
				$obj->mobile_number 	=  Request::get('mobile_number');
				$obj->email 			=  Request::get('email');
				$obj->password          =  Hash::make(Request::get('password'));
				$obj->is_accept			=  Request::get('checkbox');
				$obj->is_accept			=  Request::get('checkbox');
				$obj->amount			=  0.00; 
				$obj->is_active			=  1;
				$obj->user_role_id		=  CUSTOMER_ROLE_ID;
				$image = Request::get('image');
				$obj->image				= $image;


				$obj->last_login		=  $current_date = date('Y-m-d H:i:s');


				if(Request::hasFile('image')){
					$extension 	=	 Request::file('image')->getClientOriginalExtension();
					$fileName	=	time().'-streeks.'.$extension;
					
					$folderName     	= 	strtoupper(date('M'). date('Y'))."/";
					$folderPath			=	USER_IMAGE_ROOT_PATH.$folderName;
					if(!File::exists($folderPath)) {
						File::makeDirectory($folderPath, $mode = 0777,true);
					}
					if(Request::file('image')->move($folderPath, $fileName)){
						$obj->image	=	$folderName.$fileName;
					}
				}
				$obj->save();
				$userId					=  $obj->id;
				$email					=  $obj->email;
				if ($userId) {
					$referralCode = generateUniqueReferralCode($obj->first_name);

					DB::table('user_referral_codes')->insert([
						'user_id'       => $userId,
						'referral_code' => $referralCode,
						'is_expired' => 0,
						'created_at'    => now()
					]);
				}
				
				Session::put('email_for_otp', $email);

				
				$otp_number 		= 	mt_rand(1000, 9999);
				
				if(!empty($otp_number)){
					$record					=	OtpVerification::where('email',Request::get("email"))->first();
					if($record){
						$otp				=	OtpVerification::find($record->id);
					}else{
						$otp				=	new OtpVerification();
					}
					$otp->email		=	!empty($email) ? $email:'';
					$otp->otp				=	$otp_number;
					$otp->save();
				}

				//Send Verification Email
				$settingsEmail 						= 	Config::get('Site.email');
				
				$full_name          =   $obj->username;
				
				$email		        =	$obj->email;

				$settingsEmail 		= 	Config::get('Site.email');
				
				//$route_url      	=	FRONT_WEBSITE_URL.'login';
				//$click_link   	=   '<a href="'.$route_url.'" class="btn btn-primary signin-btn" >Click Here</a>';
				$emailActions	= 	EmailAction::where('action','=','user_otp_verification')->get()->toArray();
				
				$emailTemplates	= 	EmailTemplate::where('action','=','user_otp_verification')->get(array('name','subject','action','body'))->toArray();
				
				$cons 			= 	explode(',',$emailActions[0]['options']);
				$constants 		= 	array();
				foreach($cons as $key => $val){
					$constants[] = '{'.$val.'}';
				} 
				$subject 		= 	$emailTemplates[0]['subject']; 
				$rep_Array 			= 	array($full_name,$otp_number); 
				$messageBody	= 	str_replace($constants, $rep_Array, $emailTemplates[0]['body']); 
				//echo '<pre>'; print_r($messageBody); die;
				$mail			= 	$this->sendMail($email,$full_name,$subject,$messageBody,$settingsEmail);	



				// send new user registration info to admin on email 
				$emailActions2	= 	EmailAction::where('action','=','user_registration_info_to_admin')->get()->toArray();
				
				$emailTemplates2	= 	EmailTemplate::where('action','=','user_registration_info_to_admin')->get(array('name','subject','action','body'))->toArray();
				
				$adminEmail 		= 	Config::get('Site.admin_email');
				$cons1 			= 	explode(',',$emailActions2[0]['options']);
				$constants1 		= 	array();
				foreach($cons1 as $key1 => $val1){
					$constants1[] = '{'.$val1.'}';
				} 
				$subject1 		= 	$emailTemplates2[0]['subject']; 
				$rep_Array1			= 	array($full_name,$email); 
				$messageBody1	= 	str_replace($constants1, $rep_Array1, $emailTemplates2[0]['body']); 
				$this->sendMail($adminEmail, $full_name, $subject1, $messageBody1, $settingsEmail);


				Session::flash('success',trans("We have sent a verification code on your registered email please enter to verify. "));

				$response	=	array(
					'success' 	=>	'0',
					'errors' 	=>	$validator->errors()
					); 
					return  Response::json($response); 
					die;			
				}
		}else {
			$response["status"]			=	"error";
			$response["message"]		=	"Invalid Request.";
			$response["data"]			=	array();
		}
		return json_encode($response);
	}


	public function verifySignupOtp(){
		$formData	=	Request::all();
		if(!empty(implode("", $formData['otp']))){ 
			$otp_number	=	implode("", $formData['otp']);
			$email 		= Session::get('email_for_otp');
			$checkDetails				=	OtpVerification::where('email',$email)->first();
			if(!empty($checkDetails)){
				$savedOtp	=	$checkDetails->otp;
			
				if($otp_number == $savedOtp){ 
					User::where('email', $email)->update(array('is_verified' => '1'));
					$userdetail = User::where(['email'=> $email, 'is_verified'=>1])->first();
					
					if (!empty($userdetail)){
						Auth::login($userdetail);
						Session::flash('flash_notice', 'You are now logged in!');
						return Redirect::intended('/home')->with('message','You are now logged in!');

					}
					$email = Session::forget('email_for_otp');
					
				}else{
					return Redirect::back()->with('error', trans('Invalid OTP '));
				}
			}else{
				return Redirect::back()->with('error', trans('Invalid OTP '));
			}
			
		}else{
			return Redirect::back()->with('error', trans('Please enter otp '));
		}
		
	}

	public function ResendEmailOtp(){
		
		$formData	=	Request::all(); 

	
		$response	=	array();
		if(!empty($formData)){ 
			$email	= 	!empty(Request::get("email")) ? Request::get("email") : '';
			$validator = Validator::make(
				Request::all(),
				array(
					"email" 	=> "required|email",
				)
			);
			if ($validator->fails()){
				$response	=	array(
					'success' 	=>	'1',
					'errors' 	=>	$validator->errors()
					); 
					return  Response::json($response); 
					die;
			}else{
				$otp_number 		= 	mt_rand(1000, 9999);
				if(!empty($otp_number)){
					$record					=	OtpVerification::where('email',$email)->first();
					if($record){
						$otp				=	OtpVerification::find($record->id);
					}else{
						$otp				=	new OtpVerification();
					}
					$otp->email				=	$email;
					$otp->otp				=	$otp_number;
					$otp->save();
					

					$name = User::where('email',$otp->email)->first();

					$full_name          =  	$name->username;
					$email		        =	$email;
					$settingsEmail 		= 	Config::get('Site.email');
					$emailActions		= 	EmailAction::where('action','=','user_otp_verification')->get()->toArray();
					$emailTemplates		= 	EmailTemplate::where('action','=','user_otp_verification')->get(array('name','subject','action','body'))->toArray();
					$cons 				= 	explode(',',$emailActions[0]['options']);
					$constants 			= 	array();
					foreach($cons as $key => $val){
						$constants[] 	= '{'.$val.'}';
					} 
					$subject 			= 	$emailTemplates[0]['subject']; 
					$rep_Array 			= 	array($full_name,$otp_number); 
					$messageBody		= 	str_replace($constants, $rep_Array, $emailTemplates[0]['body']); 
					$mail				= 	$this->sendMail($email,$full_name,$subject,$messageBody,$settingsEmail);


					Session::flash('success',trans("Otp resend successfully."));

					$response	=	array(
						'success' 	=>	'0',
						$response["message"]	=	"Otp resend successfully."
						); 
						return  Response::json($response); 
						die;
					//$response["otp"]		=	null;
				}else{

					$response["status"]		=	"error";
					$response["message"]	=	"Error in generating otp";
					$response["data"]		=	null;
				}

			}
		
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	public function loginview(){
		return  View::make('front.users.login');
	}

	public function Emailverification(){
		return View::make('front.users.verification');
	}


	public function forgetPassword(){
		return View::make('front.users.forget_password');
	}


	public function sendPassword(){

		Request::replace($this->arrayStripTags(Request::all()));
		$thisData				=	Request::all(); 
		Request::replace($this->arrayStripTags($thisData));
			$messages = array(
				'email.required' 		=> trans('The email field is required.'),
				'email.email' 			=> trans('The email must be a valid email address.'),
			);

			$validator = Validator::make(
				Request::all(),
				array(
					'email' 			=> 'required|email|regex:/(.+)@(.+)\.(.+)/i',
				),$messages
			);
		if ($validator->fails()){		
			return Redirect::back()
				->withErrors($validator)->withInput();
		}else{

			$email		=	Request::get('email');  

			$userDetail	=	User::where('email',$email)->where("user_role_id","=",CUSTOMER_ROLE_ID)->first();
			
			
			// echo '<pre>'; print_r($userDetail); die;
			if(!empty($userDetail)){


				if($userDetail->is_active == 1 ){
					$forgot_password_validate_string	= 	md5($userDetail->email.time().time());


					User::where('email',$email)->update(array('forgot_password_validate_string'=>$forgot_password_validate_string));


					
					$settingsEmail 		=  Config::get('Site.email');
					// $email 				=  $userDetail->email;
					$username			=  $userDetail->username;
					$full_name			=  $userDetail->first_name;  
					$route_url      	=  URL::to('reset_password/'.$forgot_password_validate_string);
					$varify_link   		=   $route_url;
					
					$emailActions		=	EmailAction::where('action','=','forgot_password')->get()->toArray();
					$emailTemplates		=	EmailTemplate::where('action','=','forgot_password')->get(array('name','subject','action','body'))->toArray();
					$cons = explode(',',$emailActions[0]['options']);
					$constants = array();
					
					foreach($cons as $key=>$val){
						$constants[] = '{'.$val.'}';
					}
					$subject 			=  $emailTemplates[0]['subject'];
					$rep_Array 			= array($email,$varify_link,$route_url); 
					$messageBody		=  str_replace($constants, $rep_Array, $emailTemplates[0]['body']);
					
					$this->sendMail($email,$full_name,$subject,$messageBody,$settingsEmail);
					Session::flash('flash_notice', trans('An email has been sent to your inbox. To reset your password please follow the steps mentioned in the email.')); 
					return Redirect::to('/');						
				}else{
					return Redirect::to('/forget-password')->with('error', trans('Your account has been temporarily disabled. Please contact administrator to unlock.'));
				}	
			}else{
				return Redirect::back()->with('error', trans('Your email is not registered with '.config::get("Site.title")."."));
			}		
		}
	}

	public function Login(){

		Request::replace($this->arrayStripTags(Request::all()));
		$thisData = Request::all();
		$validator = Validator::make(
						Request::all(),
						array(
							"email" => "required|max:255|regex:/(.+)@(.+)\.(.+)/i",
							"password" => "required",
						),array(
							"email.required" => trans("This field is required."),
							"password.required" => trans("The password field is required."),
						)
					);
		if ($validator->fails()) {
			return Redirect::back()->withErrors($validator)->withInput();
		}else{
			$email = Request::get("email");
			$role_id		=	array(CUSTOMER_ROLE_ID);
			$userdata	=	User::whereIn('user_role_id',$role_id)->where('email',Request::get('email'))->first();

			$remember_me  = !empty( Request::get('remember_token' ))? TRUE : FALSE;
							///	echo  '<pre>'; print_r($userdata); die;
			if(!empty($userdata)){
	
				if($userdata->is_active == 0){
					Session::flash('error', trans("Your account is inactive please contact to admin"));
					return Redirect::to('/');
				}else{
					if($userdata->is_verified == 0){
						$otp_number 		= 	mt_rand(1000, 9999);
						if(!empty($otp_number)){
							$record					=	OtpVerification::where('email',$userdata->email)->first();
							if($record){
								$otp				=	OtpVerification::find($record->id);
							}else{
								$otp				=	new OtpVerification();
							}
							$otp->email		=	!empty($userdata->email) ? $userdata->email:'';
							$otp->otp				=	$otp_number;
							$otp->save();


						}

						//Send Verification Email
						$settingsEmail 						= 	Config::get('Site.email');
						$full_name          =   $userdata->name;
						$email		        =	$userdata->email;

						$settingsEmail 		= 	Config::get('Site.email');
						//$route_url      	=	FRONT_WEBSITE_URL.'login';
						//$click_link   	=   '<a href="'.$route_url.'" class="btn btn-primary signin-btn" >Click Here</a>';
						$emailActions	= 	EmailAction::where('action','=','user_otp_verification')->get()->toArray();
						$emailTemplates	= 	EmailTemplate::where('action','=','user_otp_verification')->get(array('name','subject','action','body'))->toArray();
						$cons 			= 	explode(',',$emailActions[0]['options']);
						$constants 		= 	array();
						foreach($cons as $key => $val){
							$constants[] = '{'.$val.'}';
						} 
						$subject 		= 	$emailTemplates[0]['subject']; 
						$rep_Array 			= 	array($full_name,$otp_number); 
						$messageBody	= 	str_replace($constants, $rep_Array, $emailTemplates[0]['body']); 
						//echo '<pre>'; print_r($messageBody); die;
						$mail			= 	$this->sendMail($email,$full_name,$subject,$messageBody,$settingsEmail);	
						Session::put('email_for_otp', $email);
						Session::flash('success', trans("We have sent a verification code on your registered email please enter to verify."));

						return Redirect::to('/email-verification');
					}else{

				
						$userdetail = array(
							'email' 		=> Request::get('email'),
							'password' 		=> Request::get('password'),
							'is_active' 	=> 1,
							
						);
						if (Auth::attempt($userdetail)){

							$alreadyGenrated = DB::table('user_referral_codes')->where('user_id', $userdata->id)->first();
							// pr($alreadyGenrated); die;
									if(!$alreadyGenrated){
										$referralCode = generateUniqueReferralCode($userdata->first_name);
					
										DB::table('user_referral_codes')->insert([
											'user_id'       => $userdata->id,
											'referral_code' => $referralCode,
											'is_expired' => 0,
											'created_at'    => now()
										]);
									}

							Auth::login($userdata, $remember_me);
							User::where('email',$email)->update(array('last_login'=> new DateTime,'device_type'=>'website'));
							Session::flash('flash_notice', 'You are now logged in!');
							return Redirect::intended('/home')->with('message','You are now logged in!');
						}else{
							return Redirect::back()->with('error', trans('Email or Password is incorrect.'));
						}
						
					}
				}
	
			}else{
				return Redirect::to('')->with('error', trans('Your account is not registered with '.config::get("Site.title")."."));
			}
		}
	}

	public function resetPassword($validate_string=null){
		Request::replace($this->arrayStripTags(Request::all()));
		if($validate_string!="" && $validate_string!=null){
			
			$userDetail	=	User::where('is_active','1')->where('forgot_password_validate_string',$validate_string)->first();
			
			if(!empty($userDetail)){
				
				return View::make('front.users.reset_password' ,compact('validate_string'));
				
			}else{
				return Redirect::to('/')
						->with('error', trans('Sorry, you are using wrong link.'));
			}
			
		}else{
			return Redirect::to('/')->with('error', trans('Sorry, you are using wrong link.'));
		}
	}


    public function resetPasswordSave($validate_string=null){
		$thisData				=	Request::all(); 
		Request::replace($this->arrayStripTags($thisData));
		$newPassword		=	Request::get('new_password');
		$validate_string	=	Request::get('validate_string');
	
		$messages = array(
			'new_password.required' 				=> trans('The New Password field is required.'),
			'new_password_confirmation.required' 	=> trans('The confirm password field is required.'),
			'new_password.confirmed' 				=> trans('The confirm password must be match to new password.'),
			'new_password.min' 						=> trans('The password must be at least 8 characters.'),
			'new_password_confirmation.min' 		=> trans('The confirm password must be at least 8 characters.'),
			"new_password.custom_password"			=>	"Password must have combination of numeric, alphabet and special characters.",
			
		);
		
		Validator::extend('custom_password', function($attribute, $value, $parameters) {
			if(preg_match('/^(?=.*[a-z])(?=.*\d).{8,}$/', $value)) {
				return true;
			} else {
				return false;
			}
		});
		$validator = Validator::make(
			Request::all(),
			array(
				'new_password'			=> 'required|min:8|custom_password',
				'new_password_confirmation' => 'required|same:new_password', 

			),$messages
		);
		if ($validator->fails()){	
			return Redirect::to('reset_password/'.$validate_string)
				->withErrors($validator)->withInput();
		}else{

			$userInfo = User::where('forgot_password_validate_string',$validate_string)->first();
			

			//echo '<pre>'; print_r($userInfo); die;
			User::where('forgot_password_validate_string',$validate_string)
				->update(array(
						'password'							=>	Hash::make($newPassword),
						'forgot_password_validate_string'	=>	''
				));
			$settingsEmail 		= Config::get('Site.email');			
			$action				= "reset_password";
			
			$emailActions		=	EmailAction::where('action','=','reset_password')->get()->toArray();
			$emailTemplates		=	EmailTemplate::where('action','=','reset_password')->get(array('name','subject','action','body'))->toArray();
			$cons 				= 	explode(',',$emailActions[0]['options']);
			$constants 			= 	array();
			foreach($cons as $key=>$val){
				$constants[] = '{'.$val.'}';
			}
			
			$subject 			=  $emailTemplates[0]['subject'];
			$rep_Array 			= array($userInfo->first_name); 
			$messageBody		=  str_replace($constants, $rep_Array, $emailTemplates[0]['body']);
									 
			$this->sendMail($userInfo->email,$userInfo->first_name,$subject,$messageBody,$settingsEmail);
			Session::flash('flash_notice', trans('Thank you for resetting your password. Please login to access your account.')); 
			
			return Redirect::to('/');	
		}
	}// end resetPasswordSave()

	
	
	/**
	* Function for logout admin users
	*
	* @param null
	*
	* @return rerirect page. 
	*/ 
	public function logout(){
		User::where('id',Auth::user()->id)->update(array('device_token' => ''));
		Auth::logout();

		Session::flash('flash_notice', 'You are now logged out!');
		return Redirect::to('/')->with('message', 'You are now logged out!');
	}//endLogout()
	public function siteMap()
	{
			return response()->view('front.layouts.sitemap')->header('Content-Type', 'text/xml');
	}
	public function deletePolicy(){
		$data = Cms::where('slug','delete-policy')->first();
		return View::make('front.layouts.delete_policy',compact('data'));
	}
}// end UsersController class