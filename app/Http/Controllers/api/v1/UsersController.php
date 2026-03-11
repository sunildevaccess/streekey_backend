<?php

/**
 * Apis Controller
 */
namespace App\Http\Controllers\api\v1;
use App\Http\Controllers\BaseController;
use App\Model\User;
use App\Model\EmailAction;
use App\Model\EmailTemplate;
use App\Model\NewsLettersubscriber;
use App\Model\Contact;
use App\Model\Slider;
use App\Model\OtpVerification;
use App\Model\Category;
use App\Model\Properties;
use App\Model\Block;
use App\Model\DeviceToken;
use App\Model\Testimonial;
use App\Model\TestimonialDescription;
use App\Model\RandomBanners;
use App\Model\ResumeRequests;
use App\Model\ImageIssue;
use App\Model\Avatar;
use DateTime;
use App,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,mongoDate,Redirect,Request,Response,Session,URL,View,Validator,Carbon;
use Intervention\Image\Facades\Image as Image;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Http\Controllers\Controller;
use App\Model\AdminHousingAmount;

class UsersController extends BaseController {

	/**
	* Function use for register a user
	*
	* @param null
	*
	* @return response
	*/
	public function Signup(){ 
		$formData	=	Request::all();
		\Log::info("signup form data", $formData);
		$response	=	array();
		if(!empty($formData)){
			//if(Request::get('user_role_id') == CUSTOMER_ROLE_ID){
			$mobile_number				=	!empty(Request::get("mobile_number")) ? Request::get("mobile_number") : '';
			$mobile_number				= 	!empty(Request::get("mobile_number")) ? preg_replace("/[^0-9]/", "", $mobile_number) : '';
				Validator::extend("custom_password", function($attribute, $value, $parameters) {
					if (preg_match("#[0-9]#", $value) && preg_match("#[a-zA-Z]#", $value)) {
						return true;
					} else {
						return false;
					} 
				}); 
				Validator::extend("min_phone_field", function($attribute, $value, $parameters) {
					if(strlen(strlen($parameters[0]) == 10)) {
						return true;
					} else {                                  
						return false; 
					}
				}); 
				 
				$validator = Validator::make(
					Request::all(),
					array(
						//'mobile_number' 					=> 	 "required|numeric|unique:users,mobile_number|min_phone_field:$mobile_number",
						
						"first_name"						=>	 "required",
						"last_name"							=>	 "required",
						'username'							=> 	 'required|max:100|unique:users',
						"email" 							=>	 "required|email|unique:users",
						'mobile_number' 					=>   'required|numeric|unique:users',
						"password"							=>	 "required|min:8|custom_password",
						"confirm_password"					=>	 "required|same:password",
						//"image"						=>	 "required",
					),
					array(
						"password.custom_password"			=>	trans("Password must have be a combination of numeric and alphabets."),
						"password.required"					=>	trans("The password field is required"),
						"confirm_password.required"			=>	trans("The confirm password field is required"),
						"confirm_password.same"				=>	trans("Password and confirm password must match."),
						"password.min"						=>	trans("Password must have minimum of 8 characters."),
						"email.required"					=>	trans("The email field is required"),
						"email.unique"						=>	trans("This email already exist."),
						"mobile_number.unique"						=>	trans("This mobile number already exist."),
						//"iagree.required"					=>	trans("Please accept tems of use."),
						"mobile_number.min_phone_field"			=>	trans("Mobile number must be 10 digits"),
					)
				);
			
			
			
			if ($validator->fails()){
			$val = array_column(json_decode(json_encode($validator->errors()),true),0);
				$response["status"]			=	"error"; 
			//	$response["message"]		=	$validator->errors();
				$response["message"]		=	$val;
				$response["data"]			=	null;
				
			}else{
				$userUniqueId = generateUniqueUserCode();
					$obj 		=  new User;
					$validateString							=  md5(time() . Request::get("email"));
					$obj->user_role_id						=  2;
					$obj->first_name						=  Request::get("first_name");
					$first_name = Request::get("first_name");
					$last_name = Request::get("last_name");
					$fullname = $first_name. " " .$last_name;
					$obj->fullname							=  $fullname;
					$obj->last_name							=  Request::get("last_name");
					$obj->mobile_number						=  Request::get("mobile_number");
					$obj->username							=  Request::get("username");

					// create random user id for users 
					$obj->user_id 							=  $userUniqueId;
					$obj->email								=  Request::get("email");
					$obj->password	 						=  Hash::make(Request::get('password'));
					$obj->is_active							=  1;
					$obj->is_verified						=  0;
					$obj->validate_string					=  $validateString; 
					$obj->forgot_password_validate_string	=  "";
					$obj->is_deleted						=  0;
					$obj->remember_token					=  "";
					$obj->device_token						=  !empty(Request::get('device_token')) ? Request::get('device_token') : '';
					$obj->device_id							=  !empty(Request::get('device_id')) ? Request::get('device_id') : '';
					$obj->device_type						=  !empty(Request::get('device_type')) ? Request::get('device_type') : '';
					$obj->image								=  Request::get('image');
					$obj->amount							=  0.00; 
					if(Request::hasFile('image')){
						$extension 	=	 Request::file('image')->getClientOriginalExtension(); 
						$fileName	=	time().'-image.'.$extension;
						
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
					$userId							=	$obj->id;
					$email							=	$obj->email;

					if ($userId) {
						$referralCode = generateUniqueReferralCode($obj->first_name);
	
						DB::table('user_referral_codes')->insert([
							'user_id'       => $userId,
							'referral_code' => $referralCode,
							'is_expired' => 0,
							'created_at'    => now()
						]);
					}
	
					$usedReferralCode = Request::get('referral_code');
	
					if (!empty($usedReferralCode)) {
						$referrer = DB::table('user_referral_codes')
							->where('referral_code', strtoupper($usedReferralCode))
							->where('is_expired', 0)
							->first();
	
						// if (!$referrer) {
						// 	$response["status"]					=	"error";
						// 	$response["message"]				=	"Invalid referral code.";
						// 	$response["data"]					=	array();
						// }
						if ($referrer && $referrer->user_id != $userId) {
							DB::table('user_referrals')->insert([
								'referral_code' => strtoupper($usedReferralCode),
								'referrer_user_id' => $referrer->user_id,
								'referred_user_id' => $userId,
								'created_at' => now()
							]);
						}
					}
					if(!$userId) {
						
						$response["status"]					=	"error";
						$response["message"]				=	"Something went wrong.";
						$response["data"]					=	array();
					}else{
						$otp_number 		= 	mt_rand(1000, 9999);
						if(!empty($otp_number)){
							$record					=	OtpVerification::where('email',Request::get("email"))->first();
							if($record){
								$otp				=	OtpVerification::find($record->id);
							}else{
								$otp				=	new OtpVerification();
							}
							$otp->email				=	!empty(Request::get('email')) ? Request::get('email') : '';
							$otp->otp				=	$otp_number;
							$otp->save();
						}

						$full_name          =  	$obj->first_name;
						$email		        =	$obj->email;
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
						$rep_Array1			= 	array($obj->username,$email); 
						$messageBody1	= 	str_replace($constants1, $rep_Array1, $emailTemplates2[0]['body']); 
						$this->sendMail($adminEmail, $obj->username, $subject1, $messageBody1, $settingsEmail);


                        $user_details						=	DB::table('users')->where('id',$userId)->first();
						$otp_number							=	DB::table('otp_verifications')->where('email',Request::get("email"))->pluck('otp')->first();
						$response["otp"]					=	$otp_number;
						$response["status"]					=	"success";
						$response["message"]				=	"An otp will be sent to your email ,please enter to verify";
						$response["data"]					=	$user_details;
					}
				}
			
		}else {
			$response["status"]			=	"error";
			$response["message"]		=	"Invalid Request.";
			$response["data"]			=	array();
		} 
		return json_encode($response);
	}
	/**
	* Function use for to login user
	*
	* @param null
	*
	* @return response
	*/
	public function Login(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){

			$checkDeleteUser = User::where('email', $formData['email'])->first();

			if($checkDeleteUser && $checkDeleteUser->is_deleted == 1){
				$response["status"]		=	"error";
				$response["message"]	=	"This email is linked to a deleted account. Please use the account recovery option to restore your account.";
				$response["data"]		=	$checkDeleteUser;
				return json_encode($response);
			}


			$mobile_number				=	!empty(Request::get("mobile_number")) ? Request::get("mobile_number") : '';
			$mobile_number				= 	!empty(Request::get("mobile_number")) ? preg_replace("/[^0-9]/", "", $mobile_number) : '';
			Validator::extend("min_phone_field", function($attribute, $value, $parameters) {
				if(strlen(strlen($parameters[0]) == 10)) {
					return true;
				} else {                                  
					return false;
				}
			}); 
			
			$validator = Validator::make(
				Request::all(),
				array(
					'email' 		=> 'required',
					"password"		=>  "required",
				),array(
					"email.required"	=>  trans("This field is required."),
				)
			);
			if($validator->fails()){
				$response["status"]			=	"error"; 
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			}else{ 
				$email				=	Request::get("email");
				$userData			=	DB::table("users")
										->where("email",$email)
										->where("is_deleted",0)
										->first(); 
						//echo '<pre>'; print_r($userData); die;				
				if(!empty($userData)){
					if($userData->is_verified == 1){
				
					$email = $userData->email;
					
					$userData		=	json_decode(json_encode($userData,true),true);
					if($userData["is_active"] == 0) {
						$response["status"]			=	"inactive";
						$response["message"]		=	"Your account is inactive please contact to admin.";
						$response["data"]			=	array();
					}else{ 
						if(Hash::check(Request::get("password"), $userData['password'])) {	
						
							$userDetails	=	DB::table("users")
												->where("email",$email)
												->where("is_deleted",0)
												->where("is_verified",1)
												->first();
							if($userDetails->image != "" && File::exists(USER_IMAGE_ROOT_PATH.$userDetails->image)){
								$userDetails->image = USER_IMAGE_URL.$userDetails->image;
							}
						 //echo "<pre>";print_r($user);die;	
						
							if(!empty($userDetails)){
								if($userDetails->user_role_id != SUPER_ADMIN_ROLE_ID){
									$alreadyGenrated = DB::table('user_referral_codes')->where('user_id', $userDetails->id)->first();
									if(!$alreadyGenrated){
										$referralCode = generateUniqueReferralCode($userDetails->first_name);
					
										DB::table('user_referral_codes')->insert([
											'user_id'       => $userDetails->id,
											'referral_code' => $referralCode,
											'is_expired' => 0,
											'created_at'    => now()
										]);
									}
									$device_token							=  !empty(Request::get('device_token')) ? Request::get('device_token') : '';
									$device_id							=  !empty(Request::get('device_id')) ? Request::get('device_id') : '';
									$device_type						=  !empty(Request::get('device_type')) ? Request::get('device_type') : '';
									DB::table('users')->where('id',$userDetails->id)->update(array('device_id'=>$device_id,'device_type'=>$device_type,'device_token'=>$device_token,'last_login'=> date('Y-m-d H:i:s')));
									$response["status"]		=	"success";
									$response["message"]	=	"You are now logged in!";
									$response["data"]		=	$userDetails;
									$response["is_verified"]			=	1;
									
								}else{
									$response["status"]		=	"error";
									$response["message"]	=	"Unauthorized.";
									$response["data"]		=	array();
								}
							}else{
								$response["status"]		=	"error";
								$response["message"]	=	"Username or Password is incorrect.";
								$response["data"]		=	array();
							}
						}else{
							$response["status"]		=	"error";
							$response["message"]	=	"Password is incorrect.";
							$response["data"]		=	array();
						}
					}
					}else{
					$otp_number 		= 	mt_rand(1000, 9999);
					if(!empty($otp_number)){
						$record					=	OtpVerification::where('email',$userData->email)->first();
						if($record){
							$otp				=	OtpVerification::find($record->id);
						}else{
							$otp				=	new OtpVerification();
						}
						$otp->email		=	!empty($userData->email) ? $userData->email:'';
						$otp->otp				=	$otp_number;
						$otp->save();


					}

					//Send Verification Email
					$settingsEmail 						= 	Config::get('Site.email');
					$full_name          =   $userData->fullname;
					$email		        =	$userData->email;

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

					$response["status"]			=	"success";
					$response["message"]		=	"Your account is not verified yet,we have send an otp to your email please enter to verify.";
					$response["is_verified"]			=	0;
					$response["data"]			=	array();
					}

				}else{
					$response["status"]			=	"error";
					$response["message"]		=	"Your account is not registered with ".ucfirst(Config::get("Site.title"));
					$response["data"]			=	array();
				}


			}
		}else {
			$response["status"]			=	"error";
			$response["message"]		=	"Invalid Request.";
			$response["data"]			=	array();
		}
		return json_encode($response);
	}


	/**
	* Function use for to get user details
	*
	* @param null
	*
	* @return response
	*/
	public function Avatars(){

		$response	=	array();
		$avatar_details					=	Avatar::where('is_active',1)->where('is_deleted',0)->get();
		
		// foreach($avatar_details as &$avatar){
		// 	if($avatar->image != "" && File::exists(AVATAR_IMAGE_ROOT_PATH.$avatar->image)){
		// 		$avatar->image = AVATAR_IMAGE_URL.$avatar->image;
		// 	}
		// }
		
		if(!empty($avatar_details)){ 
			$response["status"]		=	"success";
			$response["message"]	=	"Avatar Details Found successfully";
			$response["data"]		=	$avatar_details;
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Details not found";
			$response["data"]		=	array();
		}
	
		
		return json_encode($response);
	}

		/**
	* Function use for to send  otp
	*
	* @param null
	*
	* @return response
	*/

	public function SendOtp(){
		$formData	=	Request::all(); 
		$response	=	array();
		if(!empty($formData)){ 
			$mobile_number	= 	!empty(Request::get("mobile_number")) ? Request::get("mobile_number") : '';
			$name	= 	!empty(Request::get("name")) ? Request::get("name") : '';
			$validator = Validator::make(
				Request::all(),
				array(
					"mobile_number" 	=> "required",
					//"name" 				=> "required"
				)
			);
			if ($validator->fails()){
				$response["status"]			=	"error"; 
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			}else{
				$otp_number 		= 	mt_rand(1000, 9999);
				if(!empty($otp_number)){
					$record					=	OtpVerification::where('mobile_number',$mobile_number)->first();
					if($record){
						$otp				=	OtpVerification::find($record->id);
					}else{
						$otp				=	new OtpVerification();
					}
					$otp->mobile_number		=	$mobile_number;
					$otp->otp				=	$otp_number;
					$otp->save();
					
					// if(!empty($mobile_number)){
					// 	$name = $name;
						
					// 	if(Request::get("type") == 'forgetpassword'){
					// 		$message		=	"Hello $name\nPlease enter this otp :$otp_number to reset your password.";
					// 	}else{
					// 		$message		=	"Hello $name\nPlease enter this otp :$otp_number to verify your account.";
					// 	}
					// 	$messgae		= $this->sendSMS($message,$mobile_number);
					// }
					$response["otp"]		=	$otp_number;
					$response["status"]		=	"success";
					$response["message"]	=	"OTP sent successfully";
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
	/**
	* Function use for to send email otp
	*
	* @param null
	*
	* @return response
	*/
	public function SendEmailOtp(){
		$formData	=	Request::all(); 
		$response	=	array();
		if(!empty($formData)){ 
			$email	= 	!empty(Request::get("email")) ? Request::get("email") : '';
			$name	= 	!empty(Request::get("name")) ? Request::get("name") : '';
			$validator = Validator::make(
				Request::all(),
				array(
					"type" 				=> "required",
					"email" 	=> "required|email",
				//	"name" 				=> "required"
				)
			);
			if ($validator->fails()){
				$response["status"]			=	"error"; 
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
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
					

					$full_name          =  	$name;
					$email		        =	$email;
					$settingsEmail 		= 	Config::get('Site.email');

					if(Request::get("type") == 'forgetpassword'){
						$emailActions		= 	EmailAction::where('action','=','forget_password_otp')->get()->toArray();
						$emailTemplates		= 	EmailTemplate::where('action','=','forget_password_otp')->get(array('name','subject','action','body'))->toArray();
						
					}else if(Request::get("type") == 'signup'){
						$emailActions		= 	EmailAction::where('action','=','user_otp_verification')->get()->toArray();
						$emailTemplates		= 	EmailTemplate::where('action','=','user_otp_verification')->get(array('name','subject','action','body'))->toArray();
					}
					$cons 				= 	explode(',',$emailActions[0]['options']);
					$constants 			= 	array();
					foreach($cons as $key => $val){
						$constants[] 	= '{'.$val.'}';
					} 
					$subject 			= 	$emailTemplates[0]['subject']; 
					$rep_Array 			= 	array($full_name,$otp_number); 
					$messageBody		= 	str_replace($constants, $rep_Array, $emailTemplates[0]['body']); 
					$mail				= 	$this->sendMail($email,$full_name,$subject,$messageBody,$settingsEmail);

					
					// if(!empty($mobile_number)){
					// 	$name = $name;
						
					// 	if(Request::get("type") == 'forgetpassword'){
					// 		$message		=	"Hello $name\nPlease enter this otp :$otp_number to reset your password.";
					// 	}else{
					// 		$message		=	"Hello $name\nPlease enter this otp :$otp_number to verify your account.";
					// 	}
					// 	$messgae		= $this->sendSMS($message,$mobile_number);
					// }
					$response["otp"]		=	$otp_number;
					$response["status"]		=	"success";
					$response["message"]	=	"OTP sent successfully";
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

	/**
	* Function use for to verify email 0tp 
	*
	* @param null
	*
	* @return response
	*/
	public function verifyOtp(){
		$formData	=	Request::all(); 
		$response	=	array();
		if(!empty($formData)){ 
			$mobile_number	= 	!empty(Request::get("mobile_number")) ? Request::get("mobile_number") : '';
			$otp_number		=	Request::get('otp');
			
			$validator = Validator::make(
				Request::all(),
				array(
					"mobile_number" 	=> "required",
					"otp"				=> "required"
				),array(
					"mobile_number.required" 	=>	trans("The mobile number is required."), 
					"otp.required" 		=>	trans("The otp is required."), 
				)
			);
			if ($validator->fails()){
				$val = array_column(json_decode(json_encode($validator->errors()),true),0);
				$response["status"]			=	"error"; 
			//	$response["message"]		=	$validator->errors();
				$response["message"]		=	$val;
				$response["data"]			=	null;
			}else{
				$checkDetails				=	OtpVerification::where('mobile_number',$mobile_number)->first();

				if(!empty($checkDetails)){
					$savedOtp	=	$checkDetails->otp;
					if($otp_number == $savedOtp){ 
						$response["status"]		=	"success";
						$response["message"]	=	"Otp varification successful.";
						$response["data"]		=	1;
						
					}else{
						$response["status"]		=	"error";
						$response["message"]	=	"Invalid OTP";
						$response["data"]		=	array();
					}
				}else{
					$response["status"]		=	"error";
					$response["message"]	=	"Invalid OTP";
					$response["data"]		=	array();
				}
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}
	/**
	* Function use for to verify email 0tp 
	*
	* @param null
	*
	* @return response
	*/
	public function verifyEmailOtp(){
		$formData	=	Request::all(); 
		$response	=	array();
		if(!empty($formData)){ 
			$email	= 	!empty(Request::get("email")) ? Request::get("email") : '';
			$otp_number		=	Request::get('otp');
			
			$validator = Validator::make(
				Request::all(),
				array(
					"type" 				=> "required",
					"email" 	=> "required|email",
					"otp"				=> "required"
				),array(
					"email.required" 	=>	trans("The email is required."), 
					"otp.required" 		=>	trans("The otp is required."), 
				)
			);
			if ($validator->fails()){
				$val = array_column(json_decode(json_encode($validator->errors()),true),0);
				$response["status"]			=	"error"; 
			//	$response["message"]		=	$validator->errors();
				$response["message"]		=	$val;
				$response["data"]			=	null;
			}else{
				$checkDetails				=	OtpVerification::where('email',$email)->first();

				
				if(!empty($checkDetails)){
					$savedOtp	=	$checkDetails->otp;
				

					if($otp_number == $savedOtp){ 
						

						if(Request::get("type") == 'forgetpassword'){
							$response["status"]		=	"success";
							$response["message"]	=	"Otp varification successful.";
							$response["data"]		=	1;
						}else if(Request::get("type") == 'signup'){
							User::where('email', $email)->update(array('is_verified' => '1'));
							$user				=	User::where('email',$email)->first();
							$response["status"]		=	"success";
							$response["message"]	=	"Your account has been successfully registered.";
							$response["data"]		=	$user;
						}
					}else{
						$response["status"]		=	"error";
						$response["message"]	=	"Invalid OTP";
						$response["data"]		=	array();
					}
				}else{
					$response["status"]		=	"error";
					$response["message"]	=	"Invalid OTP";
					$response["data"]		=	array();
				}
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}
	/**
	* Function use for to socail login user
	*
	* @param null
	*
	* @return response
	*/
	
	public function socialLogin(){

		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){
			$validator = Validator::make(
				Request::all(),
				array(
					"social_id" 			=>  "required",
					"type"					=>  "required",
					// "device_id"			=>  "required",
					// "device_type"		=>  "required",
				),array(
					"social_id.required"	=>  trans("social id is required."),
					//"password.required" => 	trans("The password field is required."),
				)
			);
			if($validator->fails()){
				$response["status"]			=	"error"; 
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			}else{ 
				$social_id			=	Request::get("social_id");
				$userData			=	DB::table("users")
										->where("user_role_id","!=",SUPER_ADMIN_ROLE_ID)
										->where("social_id",$social_id)
										->where("is_deleted",0)
										->first(); 
					

				if(!empty($userData)){
					$date = date('Y-m-d H:i:s');
					User::where('social_id',$userData->social_id)->update(array('device_type'=>'app','device_id'=>Request::get('device_id'),'device_token'=>Request::get('device_token')));
					$response["status"]		=	"success";
					$response["message"]	=	"You are now logged in!";
					$response["data"]		=	$userData;

				}else{

					$check_user_email_exist = User::where('email',Request::get('email') )->first();

					if(!empty($check_user_email_exist)){

						User::where('email',Request::get('email'))->update(array('social_id'=> Request::get('social_id'),'is_verified'=>'1'));
						$userData			=	DB::table("users")
												->where("id",$check_user_email_exist->id)
												->where("is_deleted",0)
												->first(); 
					}else{

						//echo '456'; die;
						$obj 		=  new User;
						$validateString							=  md5(time() . Request::get("social_id"));
						$obj->user_role_id						=  CUSTOMER_ROLE_ID;
						$obj->first_name						=  !empty(Request::get('name')) ? Request::get('name') : '';
						$obj->username							=  !empty(Request::get('name')) ? Request::get('name') : '';
						$obj->fullname							=  !empty(Request::get('name')) ? Request::get('name') : '';
						$obj->mobile_number						=  !empty(Request::get('mobile_number')) ? Request::get('mobile_number') : '';
						$obj->email								=  !empty(Request::get('email')) ? Request::get('email') : '';
						$obj->social_id							=  !empty(Request::get('social_id')) ? Request::get('social_id') : '';
						$obj->login_type						=  'social';
						$obj->is_active							=  1;
						$obj->is_verified						=  1;
						$obj->validate_string					=  $validateString;
						$obj->forgot_password_validate_string	=  "";
						$obj->is_deleted						=  0;
						$obj->remember_token					=  "";
						$obj->device_id							=  !empty(Request::get('device_id')) ? Request::get('device_id') : '';
						$obj->device_type						=  !empty(Request::get('device_type')) ? Request::get('device_type') : '';
						$obj->device_token						=  !empty(Request::get('device_token')) ? Request::get('device_token') : '';
						if(Request::get("type") == 'google'){
							$obj->social_account_type							=  'google';
						}else{
							$obj->social_account_type							=  'apple';
						}
						$obj->save();

						// $userData = array(
						// 	"social_id" 		=> $obj->social_id,
						// 	"login_type" 		=> $obj->login_type,
						// ); 

						// if (! $token = auth('api')->attempt($userData)) {
						// 	return response()->json(['error' => ''], 401);
						// }
												// echo '<pre>'; print_r($user); die;
						$userData			=	DB::table("users")
												->where("id",$obj->id)
												->where("is_deleted",0)
												->first(); 
					}
					if(!empty($userData)){
						$response["status"]		=	"success";
						$response["message"]	=	"You are now logged in!";
						$response["data"]		=	$userData;
					}else{
						$response["status"]		=	"error";
						$response["message"]	=	"Something went wrong";
						$response["data"]		=	array();
					}				
				
				}
			}
		}else {
			$response["status"]			=	"error";
			$response["message"]		=	"Invalid Request.";
			$response["data"]			=	array();
		}
		return json_encode($response);
	}
	/**
	* Function use for Change Password
	*
	* @param null
	*
	* @return response
	*/
	public function ChangePassword(){
		
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){ 
		 
				Validator::extend('custom_password', function($attribute, $value, $parameters) {
					if (preg_match('#[0-9]#', $value) && preg_match('#[a-zA-Z]#', $value) && preg_match('#[\W]#', $value)) {
						return true;
					} else {
						return false;
					}
				});
				$validator = Validator::make(
					Request::all(),
					array(
						'user_id' 				=> 	 'required',
						'new_password'			=> 	 'required|min:8|custom_password',
						'confirm_password'  	=> 	 'required|same:new_password',
						'old_password'	  		=> 	 'required', 
					),
					array(
						'new_password.custom_password'	=>	trans("Password must have be a combination of numeric, alphabet and special characters.")
					)
				);
				if ($validator->fails()){
					$response["status"]			=	"error"; 
					$response["message"]		=	$validator->errors();
					$response["data"]			=	null;
				}else{
					$user_id 			= Request::get('user_id');
					$currentUser = User::where('id',$user_id)->first();
					$old_password 			= Request::get('old_password');

					if (Hash::check($old_password , $currentUser->password)) {

						$password 					= Request::get('new_password');
						$currentUser->password 		= Hash::make($password);
						if($currentUser->save()){
							$response["status"]		=	"success";
							$response["message"]	=	"Password changed successfully.";
							$response["data"]		=	array();
						}else{
							$response["status"]		=	"error";
							$response["message"]	=	"Something went wrong. Please try again.";
							$response["data"]		=	array();
						}
					}else {
						$response["status"]		=	"error";
						$response["message"]	=	"Your old password is incorrect.";
						$response["data"]		=	array();
					}
				}
			
		}else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		} 
		return json_encode($response);
 	}
	/**
	* Function use for forget password
	*
	* @param null
	*
	* @return response
	*/
	public function ForgetPassword(){ 
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){
			$validator 	=	Validator::make(
								Request::all(),
								array(
									//'mobile_number' 	=> 'required|numeric|digits_between:7,15',
									'email' 			=> 'required',
								),
								array(
									'email.required' 	=> trans('The email field is required.'),
								)
							);
			if ($validator->fails()){
				$response["status"]			=	"error"; 
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			}else{
				$email		=	Request::get('email');   
				$userDetail	=	DB::table("users")
								->where(function ($query) use ($email) {
									//$query->orWhere("mobile_number",$email);
									$query->orWhere("email",$email);
								})
								->where("is_deleted",0)
								->where("is_verified",1)
								->select('is_active','email','first_name','mobile_number','is_verified')
								->first();
				if(!empty($userDetail)){
					if($userDetail->is_active == 1){
						if($userDetail->is_verified == 1){
							$otp_number 		= 	mt_rand(1000, 9999);
							if(!empty($otp_number)){
								$record					=	OtpVerification::where('email',Request::get("email"))->first();
								if($record){
									$otp				=	OtpVerification::find($record->id);
								}else{
									$otp				=	new OtpVerification();
								}
								$otp->email		=	Request::get("email");
								$otp->otp				=	$otp_number;
								$otp->save();
							}

							$full_name          =  	!empty($userDetail->first_name) ? $userDetail->first_name:'';
							$email		        =	Request::get("email");
							$settingsEmail 		= 	Config::get('Site.email');
							$emailActions		= 	EmailAction::where('action','=','forget_password_otp')->get()->toArray();
							$emailTemplates		= 	EmailTemplate::where('action','=','forget_password_otp')->get(array('name','subject','action','body'))->toArray();
							$cons 				= 	explode(',',$emailActions[0]['options']);
							$constants 			= 	array();
							foreach($cons as $key => $val){
								$constants[] 	= '{'.$val.'}';
							} 
							$subject 			= 	$emailTemplates[0]['subject']; 
							$rep_Array 			= 	array($full_name,$otp_number); 
							$messageBody		= 	str_replace($constants, $rep_Array, $emailTemplates[0]['body']); 
							$mail				= 	$this->sendMail($email,$full_name,$subject,$messageBody,$settingsEmail);

							$otp_number							=	DB::table('otp_verifications')->where('email',Request::get("email"))->pluck('otp')->first();
							$response["otp"]					=	$otp_number;
							$response["status"]					=	"success";
							$response["message"]				=	"An otp will be sent to your email,please enter to update password";
							$response["data"]					=	$userDetail;
						}else{
							$response["status"]			=	"error";
							$response["message"]		=	"We have sent an otp to your email,Please verify your email";
							$response["data"]			=	array();
						}
					}else{
						$response["status"]			=	"error";
						$response["message"]		=	"Your account has been temporarily disabled. Please contact administrator to unlock.";
						$response["data"]			=	array();
					}
				}else{
					$response["status"]		=	"error"; 
					$response["message"]		=	"Your email is not registered with ".ucfirst(Config::get("Site.title"));
					$response["data"]			=	array();
				}
			}
		}else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}
	 /**
	* Function use for  ResetPassword
	*
	* @param null
	*
	* @return response
	*/
	public function ResetPassword(){ 
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){
			Validator::extend('custom_password', function($attribute, $value, $parameters) {
				if (preg_match('#[0-9]#', $value) && preg_match('#[a-zA-Z]#', $value)) {
					return true;
				} else {
					return false;
				}
			});
			$validator 		=	Validator::make(
									Request::all(),
									array(
										'email'			=>	'required',
										'password'			=>	'required|min:8',
										'confirm_password' 	=> 	'required|same:password', 
									),
									array(
										"password.required"				=>	trans("New password field is required."),
										"password.min"					=>	trans("Password must have minimum of 8 characters."),
										"password.custom_password"		=>	trans("Password must have be a combination of numeric and alphabets."),
										"confirm_password.required"		=>	trans("Please enter confirm password."),
										"confirm_password.same"			=>	trans("Password and confirm password must match."),
									)
								);
			if ($validator->fails()){
				$response["status"]			=	"error"; 
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
				//$response["error"]			=	$this->change_error_msg_layout_api($validator->errors()->getMessages());
			}else{
				$email	  =	Request::get('email');
				$userInfo = 	DB::table("users")
								->where(function ($query) use ($email) {
									//$query->orWhere("mobile_number",$email);
									$query->orWhere("email",$email);
								})
								->where('is_deleted',0)
								->where("user_role_id","!=",SUPER_ADMIN_ROLE_ID)
								->first(); 
										 
				if(!empty($userInfo)){
					$changepassword = User::where('email',$email)->update(array('password' =>Hash::make(Request::get('password')),'forgot_password_validate_string'=>''));

					if($changepassword){
						$response["status"]			=	"success"; 
						$response["message"]		=	"Password has been reset successfully";
						$response["data"]			=	array();
					}else{
						$response["status"]			=	"error"; 
						$response["message"]		=	"Somthing went wrong.";
						$response["data"]			=	array();
					}
					 
					
					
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
				}else{
					$response["status"]			=	"error"; 
					$response["message"]		=	"Invalid request";
					$response["data"]			=	array();
				} 
			}
		}else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}
	/** 
	* Function use to get site settings
	*
	* @param null
	* 
	* @return response
	*/
	
	public function getSettings(){
		$settingsDetails	 	=   DB::table('settings')->whereIn('key',array('Site.title','Site.email','Site.android_app_url','Site.iphone_app_url','Site.address','Site.contact_number','Site.google_api_key','Social.facebook','Social.google','Social.instagram'))
									->select('title','key','value')
									->get()
									->toArray();  
		$result			 =		 array(); 
		if(empty($settingsDetails)){
			$response["status"]				=	"error";
			$response["message"]			=	"No record found";
			$response["data"]				=	array();
		}else{
			$result = array();
			foreach($settingsDetails as $settingsDetail){
				$settingsKey  = explode(".",$settingsDetail->key);
				$result[$settingsKey[0]][$settingsDetail->key]	=	$settingsDetail->value;
			}
			$response["status"]				=	"success";
			$response["message"]			=	"Settings found successfully";
			$response["data"]				=	$result;
		}
		return json_encode($response);
	}
	/**
	* Function use for to get user details
	*
	* @param null
	*
	* @return response
	*/
	public function userDetail(){

		$formData	=	Request::all();
		// pr($formData); die;
		$response	=	array();
		if(!empty($formData)){ 
			$user_id	=  Request::get('user_id'); 
			
		///	dd($currentUser);
			if(!empty($user_id)){ 

				$user_details					=	User::with('getReferralCode')->where('id',$user_id)->first();
				$notifications	=	DB::table("notifications")->where("user_id",$user_id)->where('is_read',0)->count();				
				$user_details->notificationCount = $notifications;

				///var/www/streekey.com/public_html/public/avatar_images/default-avatar.png
				
				if(!empty($user_details->image) && file_exists(USER_IMAGE_ROOT_PATH.$user_details->image)){

					$user_details->image = USER_IMAGE_URL.$user_details->image;
				
				}elseif(!empty($user_details->image) && file_exists(AVATAR_IMAGE_ROOT_PATH.$user_details->image)){
				
					$user_details->image = AVATAR_IMAGE_URL.$user_details->image;
				
				}else{
				
					$user_details->image = AVATAR_IMAGE_URL.'default-avatar.png';
				
				}
				
				// pr($user_details); die;
				if(!empty($user_details)){ 
					$response["status"]		=	"success";
					$response["message"]	=	"User Details Found successfully";
					$response["data"]		=	$user_details;
					$response["data"]['referral_description'] = Config::get("Reading.referral_code_message") ." " .Config::get("Reading.referral_code_percent") ." Bouns.";
 				}else{
					$response["status"]		=	"error";
					$response["message"]	=	"Details not found";
					$response["data"]		=	array();
				}
		
			}else{
				$response["status"]		=	"error";
				$response["message"]	=	"Please login your account first";
				$response["data"]		=	array();
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"invalid request";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}
	/**
	* Function use for to update user name
	*
	* @param null
	*
	* @return response
	*/
	public function updateFullName(){
		
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){ 
			$user_id	=  Request::get('user_id');
		//	$currentUser = User::where('id',$user_id)->first();
			if(!empty($user_id)){ 
				
				$validator = Validator::make(
					Request::all(),
					array(
						'image' 				=> 	 'required',
					)
				);
				if ($validator->fails()){
					$response["status"]			=	"error"; 
					$response["message"]		=	$validator->errors();
					$response["data"]			=	null;
				}else{

					if(Request::hasFile('image')){
						$extension 	=	 Request::file('image')->getClientOriginalExtension();
						$fileName	=	time().'-user.'.$extension;
						
						$folderName     	= 	strtoupper(date('M'). date('Y'))."/";
						$folderPath			=	USER_IMAGE_ROOT_PATH.$folderName;
						if(!File::exists($folderPath)) {
							File::makeDirectory($folderPath, $mode = 0777,true);
						}
						if(Request::file('image')->move($folderPath, $fileName)){
							$image	=	$folderName.$fileName;
							$updateimage =   User::where('id', $user_id)->update(array('image' => $image));
						}
					}


					$updateName =   User::where('id', $user_id)->update(array('name' => Request::get("name")));
					$response["status"]		=	"success";
					$response["message"]	=	"Details updated successfully.";
					$response["data"]		=	array();
				
				}
			}else {
				$response["status"]		=	"error";
				$response["message"]	=	"Please login first.";
				$response["data"]		=	array();
			} 
		}else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		} 
		return json_encode($response);
 	}

	 	/**
	* Function use for to update user name
	*
	* @param null
	*
	* @return response
	*/
	public function updateProfile(){
		
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){ 
			$user_id	=  Request::get('user_id');
			$type	=  Request::get('type');
		//	$currentUser = User::where('id',$user_id)->first();
			if(!empty($user_id)){ 
			if($type == 'image'){
				$validator = Validator::make(
					Request::all(),
					array(
						'image' 				=> 	 'required',
					)
				);
			}else{
				$validator = Validator::make(
					Request::all(),
					array(
						'first_name' 				=> 	 'required',
						'last_name' 				=> 	 'required',
						'username' 				=> 	 "nullable|unique:users,username,$user_id|max:255",
					)
				);
			}
				if ($validator->fails()){
					$val = array_column(json_decode(json_encode($validator->errors()),true),0);
					$response["status"]			=	"error"; 
				//	$response["message"]		=	$validator->errors();
					$response["message"]		=	$val;
					$response["data"]			=	null;
				}else{
					if($type != 'image'){
						$first_name = Request::get("first_name");
						$last_name = Request::get("last_name");
						$fullname = $first_name. " " .$last_name;


						$updateName =   User::where('id', $user_id)->update(['first_name' => Request::get("first_name"),'last_name' => Request::get("last_name"),'username' => Request::get("username"),'fullname' => $fullname]);

					}else{
						$url = Request::get("image");
						$segments = explode('/', $url);
						// Get the last two segments
						$newImage = array_slice($segments, -2);
						$image = implode("/",$newImage);
						$updateimage =   User::where('id', $user_id)->update(array('image' => $image));
					}

					$response["status"]		=	"success";
					$response["message"]	=	"Details updated successfully.";
					$response["data"]		=	array();
				
				}
			}else {
				$response["status"]		=	"error";
				$response["message"]	=	"Please login first.";
				$response["data"]		=	array();
			} 
		}else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		} 
		return json_encode($response);
 	}
    /**
	* Function use for to edit email
	*
	* @param null
	*
	* @return response
	*/
	public function editEmail(){
		$formData	=	Request::all(); 
		$user_id	=  Request::get('user_id');
			$currentUser = User::where('id',$user_id)->first();

		//print_r(	$currentUser ); die;
		$response	=	array();
		if(!empty($formData)){ 
			if(!empty($currentUser)){ 
				$email	= 	!empty(Request::get("email")) ? Request::get("email") : '';
			
				
				$validator = Validator::make(
					Request::all(),
					array(
						"email" 						=> "required",
					)
				);
				if ($validator->fails()){
					$response["status"]			=	"error"; 
					$response["message"]		=	$validator->errors();
					$response["data"]			=	null;
				}else{
				
					if(!empty($email)){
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
						}

						$full_name          =  	$currentUser->name;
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

						$response["status"]					=	"success";
						$response["message"]				=	"An otp will be sent to your email,please enter to update";
						$response["data"]					=	$currentUser;
					}else{
						$response["status"]		=	"error";
						$response["message"]	=	"User NOt Found";
						$response["data"]		=	array();
					}
				}
			}else{
				$response["status"]		=	"error";
				$response["message"]	=	"Please login your account first.";
				$response["data"]		=	array();
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	/**
	* Function use for to update email
	*
	* @param null
	*
	* @return response
	*/
	public function updateEmail(){

		$formData	=	Request::all(); 
		$response	=	array();
		if(!empty($formData)){ 
			$user_id	=  Request::get('user_id');
			//$currentUser = User::where('id',$user_id)->first();
			if(!empty($user_id)){ 

				$email	= 	!empty(Request::get("email")) ? Request::get("email") : '';
				$otp_number		=	Request::get('otp');
				
				$validator = Validator::make(
					Request::all(),
					array(
						"email" 						=> "required",
						"otp"							=> "required",
					),array(
						"email.required" 					=>	trans("The email is required."), 
						"otp.required" 					=>	trans("The otp is required."), 
					)
				);
				if ($validator->fails()){
					$response["status"]			=	"error"; 
					$response["message"]		=	$validator->errors();
					$response["data"]			=	null;
				}else{
					$checkDetails				=	OtpVerification::where('email',Request::get("email"))->first();

					
					if(!empty($checkDetails)){
						$savedOtp	=	$checkDetails->otp;
						if($otp_number == $savedOtp){ 

							User::where('id', $user_id)->update(array('email' => Request::get("email")));

							$response["status"]		=	"success";
							$response["message"]	=	"Your email has been updated successfully.";
							$response["data"]		=	1;
						}else{
							$response["status"]		=	"error";
							$response["message"]	=	"Invalid OTP";
							$response["data"]		=	array();
						}
					}else{
						$response["status"]		=	"error";
						$response["message"]	=	"Invalid OTP";
						$response["data"]		=	array();
					}
				}
			}else{
				$response["status"]		=	"error";
				$response["message"]	=	"Please login your account first.";
				$response["data"]		=	array();
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	    /**
	* Function use for to edit email
	*
	* @param null
	*
	* @return response
	*/
	public function editMobileNumber(){
		$formData	=	Request::all(); 
		$user_id	=  Request::get('user_id');
			$currentUser = User::where('id',$user_id)->first();

		//print_r(	$currentUser ); die;
		$response	=	array();
		if(!empty($formData)){ 
			if(!empty($currentUser)){ 
				$mobile_number	= 	!empty(Request::get("mobile_number")) ? Request::get("mobile_number") : '';
			
				
				$validator = Validator::make(
					Request::all(),
					array(
						"mobile_number" 						=> "required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|unique:users,mobile_number,$user_id",
					)
				);
				if ($validator->fails()){
					$response["status"]			=	"error"; 
					$response["message"]		=	$validator->errors();
					$response["data"]			=	null;
				}else{
				
					if(!empty($mobile_number)){
						$otp_number 		= 	mt_rand(1000, 9999);
						if(!empty($otp_number)){
							$record					=	OtpVerification::where('mobile_number',$mobile_number)->first();
							if($record){
								$otp				=	OtpVerification::find($record->id);
							}else{
								$otp				=	new OtpVerification();
							}
							$otp->mobile_number		=	$mobile_number;
							$otp->otp				=	$otp_number;
							$otp->save();
						}
						
						// $message				= 	"Hello\ nPlease enter this $otp_number otp to verify your email.";
						// $sendOtpSms				= 	$this->sendSMS($message,$mobile_number);
						$response["otp"]		=	$otp_number;
						$response["status"]					=	"success";
						$response["message"]				=	"An otp will be sent to your mobile number,please enter to update";
						$response["data"]					=	$currentUser;
					}else{
						$response["status"]		=	"error";
						$response["message"]	=	"User NOt Found";
						$response["data"]		=	array();
					}
				}
			}else{
				$response["status"]		=	"error";
				$response["message"]	=	"Please login your account first.";
				$response["data"]		=	array();
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	/**
	* Function use for to update email
	*
	* @param null
	*
	* @return response
	*/
	public function updateMobileNumber(){

		$formData	=	Request::all(); 
		$response	=	array();
		if(!empty($formData)){ 
			$user_id	=  Request::get('user_id');
			//$currentUser = User::where('id',$user_id)->first();
			if(!empty($user_id)){ 

				$mobile_number	= 	!empty(Request::get("mobile_number")) ? Request::get("mobile_number") : '';
				$otp_number		=	Request::get('otp');
				
				$validator = Validator::make(
					Request::all(),
					array(
						"mobile_number" 						=> "required",
						"otp"							=> "required",
					),array(
						"mobile_number.required" 					=>	trans("The email is required."), 
						"otp.required" 					=>	trans("The otp is required."), 
					)
				);
				if ($validator->fails()){
					$response["status"]			=	"error"; 
					$response["message"]		=	$validator->errors();
					$response["data"]			=	null;
				}else{
					$checkDetails				=	OtpVerification::where('mobile_number',Request::get("mobile_number"))->first();

					
					if(!empty($checkDetails)){
						$savedOtp	=	$checkDetails->otp;
						if($otp_number == $savedOtp){ 

							User::where('id', $user_id)->update(array('mobile_number' => Request::get("mobile_number")));

							$response["status"]		=	"success";
							$response["message"]	=	"Your mobile number has been updated successfully.";
							$response["data"]		=	1;
						}else{
							$response["status"]		=	"error";
							$response["message"]	=	"Invalid OTP";
							$response["data"]		=	array();
						}
					}else{
						$response["status"]		=	"error";
						$response["message"]	=	"Invalid OTP";
						$response["data"]		=	array();
					}
				}
			}else{
				$response["status"]		=	"error";
				$response["message"]	=	"Please login your account first.";
				$response["data"]		=	array();
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}


	/** 
	* Function to submit subscriber form
	*
	* @param null
	* 
	* @return response
	*/
	public function ContactUs(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){
			$validator = Validator::make(
				Request::all(),
				array(
					"name" 					=> "required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/",
					"subject" 				=> "required",
					"mobile_number" 		=> "required|numeric",
					"message" 				=> "required",
					"email" 				=> "required|email",
				),array(
					"email.required"		=>	trans("The email is required."), 
				)
			);
			if ($validator->fails()){
				$response["status"]			=	"error"; 
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			}else{
				$obj					 = 	new Contact();
				$obj->name		 =	Request::get('name');
				$obj->email				 =	Request::get('email');
				$obj->mobile_number		 =	Request::get('mobile_number');
				$obj->subject		 	 =	Request::get('subject');
				$obj->message		 	 =	Request::get('message');
				$obj->created_at		 =	date('Y-m-d H:i:s');
				$obj->updated_at		 =	date('Y-m-d H:i:s');
				$obj->save();
				//send email to site admin with user information,to inform that user wants to contact
				$emailActions		=  EmailAction::where('action','=','contact_us')->get()->toArray();
				$emailTemplates		=  EmailTemplate::where('action','=','contact_us')->get()->toArray();
				$cons 				=  explode(',',$emailActions[0]['options']);
				$constants 			=  array();
				foreach($cons as $key=>$val){
					$constants[] = '{'.$val.'}';
				}
				$name				=	Request::get('name');
				$email				=	Request::get('email');
				$message			=	nl2br(Request::get('message')); 
				$subject 			=  $emailTemplates[0]['subject'];
				$rep_Array 			=  array($name,$email,$message); 
				$messageBody		=  str_replace($constants, $rep_Array, $emailTemplates[0]['body']);
				$settingsEmail 		= 	Config::get('Site.email'); 
				$this->sendMail(Config::get("Site.email"),'Admin',$subject,$messageBody,$settingsEmail,$files = false);
				
				$response["status"]			=	"success"; 
				$response["message"]		=	"Message has been sent successfully";
				$response["data"]			=	array();  
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

    public function logout(){
		$response	=	array();
		// echo Request::get('user_id'); die;
		// \Log::info("logout user id", Request::get('user_id')); 
		User::where('id', Request::get('user_id'))->update(array('device_token' => ''));
		Auth::logout();
		$response["status"]		=	"success";
		$response["message"]	=	"You are now logged out!";
		$response["data"]		=	array();
			
		return json_encode($response);
	}

	/**
	* Function use for to edit email 
	*
	* @param null
	*
	* @return response
	*/
	public function checkUserExist(){
		$formData	  =	Request::all(); 
		$email	      = Request::get('email');
		$currentUser  = User::where('email',$email)->first();
		$response	=	array();

		if(!empty($currentUser)){ 
			$response["status"]		=	"Success";
			$response["message"]	=	"user found.";
			$response["data"]		=	1;
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"user not found.";
			$response["data"]		=	0;
		}
		return json_encode($response);
	}


	public function delete(){
		$user_id	      = Request::get('user_id'); 

		$currentUser = User::where('id',$user_id)->first();

		if($currentUser->amount > 0){
			return response()->json([
				"status"  => "error",
				"message" => "This account cannot be deleted because the user has an active balance.Please ensure the remaining balance is withdrawn or adjusted before deleting the account.",
				"data"    => 0
			]);	
		}
		// echo $user_id; die;
		$activeStreekExists = DB::table('streek_participant as sp')
        ->join('streeks as s', 's.id', '=', 'sp.streek_id')
        ->where('sp.user_id', $user_id)
        ->whereIn('s.status', [2, 3, 4])
        ->exists();

		if ($activeStreekExists) {
			return response()->json([
				"status"  => "error",
				"message" => "You cannot delete your account because you are part of an active streek.",
				"data"    => 0
			]);
		}
		
		if($currentUser){
			// Backup wallet amount before modifying the user
			$walletAmount = $currentUser->amount ?? 0;
			$userBalanceCoin = $currentUser->coins_balance ?? 0;

			$currentUser->is_deleted = 1;
			$currentUser->is_active = 0;
			

			if($userBalanceCoin > 0){
				$obj = new AdminHousingAmount;
				$obj->user_id = $user_id;
				// $obj->amount = $currentUser->amount;
				$obj->admin_holding_coins = $currentUser->coins_balance;
				$obj->reason = "Delete Account";
				$obj->save();
	
				DB::table('transactions')->insert([
					'user_id'        => $user_id,
					'admin_id'       => 1,
					'coins'         => $currentUser->coins_balance,
					'status'         => 'done',
					'reason'         => 'User Deleted Account',
					'type'           => 'Deleted Account',
					'created_at'     => now(),
					'updated_at'     => now(),
				]);

				// DB::table('transactions')->insert([
				// 	'user_id'     => 1, // admin user id
				// 	'related_user_id' => $user_id, // VERY IMPORTANT (who gave coins)
				// 	'coins'       => $currentUser->coins_balance,
				// 	'type'        => 'Credit',
				// 	'status'      => 'done',
				// 	'reason'      => 'Coins received from ' . $currentUser->username . ' (Account Deletion)',
				// 	'created_at'  => now(),
				// 	'updated_at'  => now(),
				// ]);
			}



			User::where('id',$user_id)->update(['amount' => 0,'coins_balance' => 0]);
			if($currentUser->save()){

				if ($walletAmount > 0 || $userBalanceCoin > 0) {
					$adminEmail 		= 	Config::get("Site.admin_email");
					$subject = "User Deletion with Wallet Balance";
					$adminMessageBody = "
							Hello Admin, 
							The following user attempted to delete their account but still has $" . $walletAmount . " amount and " . $userBalanceCoin . " coins left in their wallet.

							Name: {$currentUser->fullname}
							User Name: {$currentUser->username}
							Email: {$currentUser->email}
							User ID: {$currentUser->user_id}

							Please take the necessary action.

							Thank you.
							";

					// Send email
					Mail::raw($adminMessageBody, function ($message) use ($adminEmail, $subject) {
						$message->to($adminEmail)
							->subject($subject);
					});
				}

				$response["status"]		=	"Success";
				$response["message"]	=	"user delete successfully.";
				$response["data"]		=	1;
			}else{
				$response["status"]		=	"error";
				$response["message"]	=	"something went wrong.";
				$response["data"]		=	0;
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"user not found.";
			$response["data"]		=	0;
		}
		return json_encode($response);
	}



	public function validateUserName(){
		$username	      = Request::get('username');

		$validator = Validator::make(
			Request::all(),
			array(
				'username'							=> 'max:100|unique:users',
			),
			array(
				'username.unique' => trans('This user name is already taken.')
			)
		);
	
	
		
		if ($validator->fails()){
			$val = array_column(json_decode(json_encode($validator->errors()),true),0);
			$response["status"]			=	"error"; 
		//	$response["message"]		=	$validator->errors();
			$response["message"]		=	$val;
			$response["data"]			=	null;
			
		}else{
			$response["status"]		=	"Success";
			$response["message"]	=	"Success.";
			$response["data"]		=	[];
		}
		return json_encode($response);

	}




	public function validateUserEmailPhone() {

		$type = Request::get('type');
		$email = Request::get('email');
		$mobile_number = !empty(Request::get("mobile_number")) 
			? preg_replace("/[^0-9]/", "", Request::get("mobile_number")) 
			: '';
	
		// Check deleted account
		if ($email) {
			$userDetail = User::where('email', $email)->first();
	
			if ($userDetail && $userDetail->is_deleted == 1) {
				return response()->json([
					'status' => 'error',
					'message' => [
						'This email is linked to a deleted account. Please use the account recovery option to restore your account.'
					],
					'data' => $userDetail
				]);
			}
		}
	
		$rules = [];
		$messages = [];
	
		if ($type == 'email') {
	
			$rules['email'] = 'required|email:rfc,dns|max:100|unique:users,email';
	
			$messages['email.required'] = 'Email is required.';
			$messages['email.email'] = 'Please enter a valid email address.';
			$messages['email.unique'] = 'This email is already registered.';
	
		} elseif ($type == 'mobile') {
	
			$rules['mobile_number'] = 'required|numeric|digits_between:8,10|unique:users,mobile_number';
	
			$messages['mobile_number.required'] = 'Mobile number is required.';
			$messages['mobile_number.numeric'] = 'Please enter a valid mobile number.';
			$messages['mobile_number.digits_between'] = 'Mobile number must be between 8 to 10 digits.';
			$messages['mobile_number.unique'] = 'This mobile number is already registered.';
	
		} else {
	
			return response()->json([
				'status' => 'error',
				'message' => ['Invalid validation type provided.'],
				'data' => null
			]);
		}
	
		$validator = Validator::make(Request::all(), $rules, $messages);
	
		if ($validator->fails()) {
			$val = array_column(json_decode(json_encode($validator->errors()), true), 0);
	
			return response()->json([
				'status' => 'error',
				'message' => $val,
				'data' => null
			]);
		}
	
		return response()->json([
			'status' => 'Success',
			'message' => 'Validation successful.',
			'data' => []
		]);
	}


	public function referralCodeRequest()
	{
		$formData = Request::all();
		$userExist = User::where('id', $formData['user_id'])->first();
		$response = array();

		if ($userExist == null) {
			$validator = Validator::make(
				$formData,
				[
					'user_id' => 'required|integer|exists:users,id',
					'type'    => 'required|string',
				]
			);

			if ($validator->fails()) {
				return response()->json([
					'status'  => 'error',
					'message' => $validator->errors(),
					'data'    => null,
				], 422);
			}

			$referralRequest = new ReferralRequestByUsers();
			$referralRequest->user_id = $formData['user_id'];
			$referralRequest->type    = $formData['type'];
			$referralRequest->save();

			$data = ReferralRequestByUsers::find($referralRequest->id);

			return response()->json([
				'status'  => 'success',
				'message' => 'Request sent to Admin.',
				'data'    => $data,
			], 200);
		} else {
			return response()->json([
				'status'  => 'error',
				'message' => 'User Not Found.',
				'data'    => [],
			], 200);
		}
	}


	public function restoreEmail()
	{
		$formData = Request::all();

		// 1️⃣ Validate first
		$validator = Validator::make(
			$formData,
			[
				'email' => 'required|email'
			],
			[
				'email.required' => trans('Please enter email address.'),
				'email.email'    => trans('Please enter valid email.')
			]
		);

		if ($validator->fails()) {
			return response()->json([
				"status"  => "error",
				"message" => $validator->errors()->first(),
				"data"    => null
			]);
		}

		// 2️⃣ Check deleted user exists
		$userDetails = User::where('email', $formData['email'])
							->where('is_deleted', 1)
							->first();

		if (!$userDetails) {
			return response()->json([
				"status"  => "error",
				"message" => "User not found or account is not deleted.",
				"data"    => null
			]);
		}

		// 3️⃣ Generate OTP
		$otp_number = mt_rand(1000, 9999);

		// 4️⃣ Save / Update OTP
		$otp = OtpVerification::updateOrCreate(
			['email' => $formData['email']],
			[
				'otp'        => $otp_number,
			]
		);

		$full_name = $userDetails->fullname;
		$email     = $formData['email'];

		// 5️⃣ Get Email Template
		$emailAction = EmailAction::where('action', 'account_recovery_code')->first();
		$emailTemplate = EmailTemplate::where('action', 'account_recovery_code')
							->select('subject', 'body')
							->first();

		if (!$emailTemplate) {
			return response()->json([
				"status"  => "error",
				"message" => "Email template not found.",
				"data"    => null
			]);
		}

		// Replace constants
		$constants = explode(',', $emailAction->options);
		$replaceConstants = [];
		foreach ($constants as $val) {
			$replaceConstants[] = '{' . $val . '}';
		}

		$subject = $emailTemplate->subject;
		$messageBody = str_replace(
			$replaceConstants,
			[$full_name, $otp_number],
			$emailTemplate->body
		);


		// 6️⃣ Send Mail
		$settingsEmail = Config::get('Site.email');
		// $settingsEmail = 'abhigyan.pratap@devtechnosys.info';
		$this->sendMail($email, $full_name, $subject, $messageBody, $settingsEmail);

		return response()->json([
			"status"  => "success",
			"message" => "OTP has been sent to your registered email.",
			"data"    => null
		]);
	}



	public function verifyRestoreAccountOtp(){
		// echo 1; die;
		$formData	=	Request::all(); 
		$response	=	array();
		\Log::info("signup form data", $formData);
		if(!empty($formData)){ 
			$email	= 	!empty(Request::get("email")) ? Request::get("email") : '';
			$otp_number		=	Request::get('otp');
			
			$validator = Validator::make(
				Request::all(),
				array(
					"email" 	=> "required|email",
					"otp"				=> "required"
				),array(
					"email.required" 	=>	trans("The email is required."), 
					"otp.required" 		=>	trans("The otp is required."), 
				)
			);
			if ($validator->fails()){
				$val = array_column(json_decode(json_encode($validator->errors()),true),0);
				$response["status"]			=	"error"; 
			//	$response["message"]		=	$validator->errors();
				$response["message"]		=	$val;
				$response["data"]			=	null;
			}else{
				$checkDetails				=	OtpVerification::where('email',$email)->first();

				
				if(!empty($checkDetails)){
					$savedOtp	=	$checkDetails->otp;
				

					if($otp_number == $savedOtp){ 
						User::where('email', $email)->update(array('is_deleted' => 0, 'is_active' => 1));
						$user				=	User::where('email',$email)->first();
						$response["status"]		=	"success";
						$response["message"]	=	"Your account has been successfully restored.";
						$response["data"]		=	$user;

					}else{
						$response["status"]		=	"error";
						$response["message"]	=	"Invalid OTP";
						$response["data"]		=	array();
					}
				}else{
					$response["status"]		=	"error";
					$response["message"]	=	"Invalid OTP";
					$response["data"]		=	array();
				}
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

}// end ApisController class
