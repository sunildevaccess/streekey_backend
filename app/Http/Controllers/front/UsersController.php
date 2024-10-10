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
use App;
use DB;
use Session;
use Auth;
use Response;
use Config;
use Request;
use App\Model\User;
use App\Model\Contact;
use App\Model\EmailAction;
use App\Model\EmailTemplate;
use App\Model\Language;
use App\Model\Category;
use App\Model\CategoryDescription;
use App\Model\DropDown;
use App\Model\OtpVerification;
use App\Model\Cms;
use App\Model\TeamMember;

class UsersController extends BaseController {
	
/** 
* Function to redirect website on main page
*
* @param null
* 
* @return
*/
	public function dashboard(){
		 //echo '<pre>'; print_r($sliderImage); die;
		return  View::make('front.users.index');
	}


	
	public function contact(){
		// $lang				=	App::getLocale();
		
		// $cmsPagesDetail	=	DB::select( DB::raw("SELECT * FROM cms_page_descriptions WHERE foreign_key = (select id from cms_pages WHERE cms_pages.slug = 'contact-us') AND language_id = (select id from languages WHERE languages.lang_code = '$lang')"));

		// //echo '<pre>'; print_r($cmsPagesDetail); die;

		// if(empty($cmsPagesDetail)){
		// 	return Redirect::to('/');
		// }
		// $contectUs	=	array();
		
		// foreach($cmsPagesDetail as $cms){
		// 	$key	=	$cms->source_col_name;
		// 	$value	=	$cms->source_col_description;
		// 	$contectUs[$cms->source_col_name]	=	$cms->source_col_description;
		// }
		
		//echo '<pre>'; print_r($contectUs); die;
        return View::make('front.users.contact');
	}

		/** 
	* Function to submit subscriber form
	*
	* @param null
	* 
	* @return response
	*/
		public function aboutUs(){  
		
        // $lang				=	App::getLocale();
		// $cmsPagesDetail	=	DB::select( DB::raw("SELECT * FROM cms_page_descriptions WHERE foreign_key = (select id from cms_pages WHERE cms_pages.slug = 'payment-policy') AND language_id = (select id from languages WHERE languages.lang_code = '$lang')"));
		// if(empty($cmsPagesDetail)){
		// 	return Redirect::to('/');
		// }
		// $paymentPolicy	=	array();
		
		// foreach($cmsPagesDetail as $cms){
		// 	$key	=	$cms->source_col_name;
		// 	$value	=	$cms->source_col_description;
		// 	$paymentPolicy[$cms->source_col_name]	=	$cms->source_col_description;
		// }
		
		//echo '<pre>'; print_r($terms); die;
		$about_us		=	$this->cmsPages('about-us');
		$aboutUsBanner2	=	$this->cmsPages('about-banner2');
		$our_mission	=	$this->cmsPages('our-mission');
		$our_team 		= 	$this->cmsPages('our-team');
		$team_members	= 	TeamMember::where('is_active',1)->get();
        return View::make('front.dashboard.about_us',compact('about_us','aboutUsBanner2','our_mission','our_team','team_members'));
	}
	public function activeParticipants(){

		return View::make('front.dashboard.active_participants'); 
	}

	public function contactUs(){
		$contact_us		=	$this->cmsPages('contact-us');
		$contact_info		=	$this->cmsPages('contact-info');
		 return View::make('front.dashboard.contact_us',compact('contact_us','contact_info'));
	}

	public function profile(){
		$userData = User::find((Auth::user()->id));
		$avatars = DB::table('avatars')->where('is_active',1)->where('is_deleted',0)->get()->toArray(); 


	//echo '<pre>'; print_r($avatar); die;
		 return View::make('front.dashboard.profile',compact('userData','avatars'));
	}
	public function contactusSubmit(){

		$formData	=	Request::all();

		$response	=	array();
		if(!empty($formData)){
			$validator = Validator::make(
				Request::all(),
				array(
					"first_name" 					=> "required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/",
					"last_name" 					=> "required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/",
					"email" 						=> "required|email|regex:/(.+)@(.+)\.(.+)/i",
					"subject" 						=> "required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/",
					"message" 						=> "required",
					
					
				),array(
					"first_name.required"		=>	trans("The first name is required."),
					"last_name.required"		=>	trans("The last name is required."), 
					"email.required"		=>	trans("The email is required."), 
					"subject.required"		=>	trans("The subject is required."), 
					"message.required"		=>	trans("The message is required."),  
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
				$obj					 = 	new Contact();
				$obj->name		 		=	Request::get('first_name').' '. Request::get('last_name') ;
				$obj->email				 =	Request::get('email');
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
				
				$name				=	Request::get('first_name').' '. Request::get('last_name') ;
				$email				=	Request::get('email');
				$message			=	nl2br(Request::get('message')); 
				$subject 			=  $emailTemplates[0]['subject'];
				$rep_Array 			=  array($name,$email,$message); 
				$messageBody		=  str_replace($constants, $rep_Array, $emailTemplates[0]['body']);
				$settingsEmail 		= 	Config::get('Site.email'); 
				$this->sendMail(Config::get("Site.email"),'Admin',$subject,$messageBody,$settingsEmail,$files = false);
				$response["success"]			=	"2"; 
				$response["status"]			=	"success"; 
				$response["message"]		=	"Message has been sent successfully";
				$response["data"]			=	array();  
				
				Session::flash('success',trans("Message has been sent successfully. "));
				return  Response::json($response); 
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	public function privacyPolicy(){

		
		$policy		=	$this->cmsPages('privacy-policy');
		return View::make('front.dashboard.privacy_policy',compact('policy'));
	}


	public function faqs(){

		
		$faqs = DB::table('faqs')->where('is_active',1)->get(); 

	// echo '<pre>'; 	print_r($faqs); die;
		return View::make('front.users.faq',compact('faqs'));
	}


	public function rules(){
        $rules		=	  $this->cmsPages('rules-scoring');
		return View::make('front.users.rules',compact('rules'));
	}



	public function termsAndConditions(){
		$terms		=	  $this->cmsPages('terms-and-conditions');
		return View::make('front.dashboard.terms_and_conditions',compact('terms'));
	}

	
	public function TermsBeforeLogin(){
		$terms		=	$this->cmsPages('terms-and-conditions');
		return View::make('front.dashboard.terms_and_conditions_before_login',compact('terms'));
	}
	

	public function help(){
		$help		=	$this->cmsPages('help');
		return View::make('front.dashboard.help',compact('help'));
	}




	
	public function terms(){
		
       	$terms		=	$this->cmsPages('terms-and-conditions');
		
		  //echo '<pre>'; print_r($terms); die;

        return View::make('front.users.terms',compact('terms'));
	}


	
	public function policy(){  
		
		// $policy		=	$this->cmsPages('privacy-policy');

        return View::make('front.users.policy',compact('policy'));
	}

	public function HowItWorks(){  
		
	// 	$howitworks = DB::table('how_it_works')->get()->toArray();

	// 	$cmspages =  DB::table('cms_pages')->where('slug','how-it-works')->first();
		
	// //echo '<pre>'; print_r($cmspages); die;

        return View::make('front.users.howitworks',compact('howitworks','cmspages'));
	}

	public function register(){
		$cartDetails	=	Session::get("shopping_cart");
		return View::make('front.users.checkout_register', compact('cartDetails'));
	}

	public function updateUserImage(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){ 
			$user 					= Auth::user(); 
			$image 				= Request::get('image');

			//echo '<pre>'; print_r(AVATAR_IMAGE_URL.$image); die;
			$user->image				= $image;
			if($user->save()){
				$response["success"]			=	"1"; 
				$response["status"]			=	"success"; 
				$response["message"]		=	"profile image has been updated successfully.";
				$response["data"]			=	array();  
					
				Session::flash('success',trans("profile image has been updated successfully."));
				return  Response::json($response); 
			}
		}else{
			$response["success"]			=	"0"; 
			$response["status"]		=	"error";
			$response["message"]	=	"Something went wrong.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

		 
	/**
	* Function use for edit profile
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
				if(preg_match('/^(?=.*[a-z])(?=.*\d).{8,}$/', $value)) {
					return true;
				} else {
					return false;
				}
			});
			$validator = Validator::make(
				Request::all(),
				array(
					'new_password'			=> 	 'required|min:8|custom_password',
					'confirm_password'  	=> 	 'required|same:new_password',
					'old_password'	  		=> 	 'required', 
				),
				array(
					'new_password.custom_password'	=>	trans("Password must have combination of numeric, alphabet and special characters.")
				)
			);
			if ($validator->fails()){
				$response	=	array(
					'success' 	=>	'0',
					'errors' 	=>	$validator->errors()
					); 
					return  Response::json($response); 
					die;
			}else{
				$user 				= User::find(Auth::user()->id);
				$old_password 		= Request::get('old_password'); 
				$password 			= Request::get('new_password');
				$confirm_password 	= Request::get('confirm_password');
				if(Hash::check($old_password, $user->password)){
					$user->password = Hash::make($password);
					if($user->save()){
						
						$response	=	array(
							'success' 	=>	'1',
							'errors' 	=>	$validator->errors(),
							'message' 	=>	'Password changed successfully.'
							); 
							return  Response::json($response); 
							die;	
							
					}else{
						Session::flash('error',trans("Something went wrong. Please try again."));
						$response	=	array(
							'success' 	=>	'1',
							'errors' 	=>	$validator->errors()
							); 
					}
				}else {
					$response	=	array(
						'success' 	=>	'0',
						'errors' 	=>	["old_password"=>"Your old password is incorrect."]
						); 
				}
			}
		}
		return Response::json($response);
 	}

	public function updateProfile(){
		$thisData				=	Request::all(); 
		$user_id = Auth::user()->id;
		//print_r($thisData); die;
		Request::replace($this->arrayStripTags($thisData));
		$ValidationRule = array(
			'first_name' 				=> 	 'required|max:255',
			'last_name' 				=> 	 'required|max:255',
			'username' 				=> 	 "required|unique:users,username,$user_id|max:255",
        );
        $validator 				= 	Validator::make(Request::all(), $ValidationRule);
		if ($validator->fails()){	
			return Redirect::back()
				->withErrors($validator)->withInput();
		}else{
			$user 				= 	User::find(Auth::user()->id);
			$user->username	 	= 	Request::get('username');
			$user->first_name			= Request::get('first_name');
			$user->last_name			= Request::get('last_name');

			if($user->save()) {
				return Redirect::back()
					->with('success', 'Profile updated successfully.');
			}
		}
	}// end myaccountUpdate()

	    /**
	* Function use for to edit email
	*
	* @param null
	*
	* @return response
	*/
	public function editEmail(){

		$formData	=	Request::all();
		
		$currentUser = Auth::user();
		$response	=	array();
		if(!empty($formData)){ 
			$email	= 	!empty(Request::get("email")) ? Request::get("email") : '';
			$validator = Validator::make(
				Request::all(),
				array(
					"email" 						=> "required|email|regex:/(.+)@(.+)\.(.+)/i",
				)
			);
			if ($validator->fails()){
				$response	=	array(
					'success' 	=>	'0',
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
				}

				$full_name          =  	$currentUser->fullname;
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

				$response["success"]					=	"1";
				$response["message"]				=	"An otp will be sent to your email,please enter to update";
				return  Response::json($response); 
				die;
			
			}
		}else{
			$response	=	array(
				'success' 	=>	'0',
				'errors' 	=>	"Invalid Request."
				); 
				return  Response::json($response); 
				die;
		}
		return json_encode($response);
	}
	public function updateEmail(){
		$formData	=	Request::all(); 
		$user_id = Auth::user()->id;
		$response	=	array();
		if(!empty(implode("", $formData['otp']))){ 
			$otp_number	=	implode("", $formData['otp']);
			$formData['otp'] = $otp_number;
			$validator = Validator::make(
				$formData,
				array(
					"otp"				=> "required",
				),array(
					"otp.required" 		=>	trans("The otp is required."), 
				)
			);
			if ($validator->fails()){
				$response	=	array(
					'success' 	=>	'error',
					'errors' 	=>	$validator->errors()
					); 
					return  Response::json($response); 
					die;
			}else{
				$email	= 	!empty(Request::get("hidden_email")) ? Request::get("hidden_email") : '';
				$checkDetails				=	OtpVerification::where('email',$email)->first();
				if(!empty($checkDetails)){
					$savedOtp	=	$checkDetails->otp;
					if($otp_number == $savedOtp){ 
						User::where('id', $user_id)->update(array('email' => $email));

						$response["status"]			=	"success"; 
						$response["message"]		=	"Your email has been updated successfully.";
						Session::flash('success',trans("Your email has been updated successfully."));
						return  Response::json($response); 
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
			$response["message"]	=	"Please enter otp";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}
	public function editMobileNumber(){

		$formData	=	Request::all();
		$user_id = Auth::user()->id;
		$currentUser = Auth::user();
		$response	=	array();
		if(!empty($formData)){ 
			$mobile_number	= 	!empty(Request::get("mobile_number")) ? Request::get("mobile_number") : '';
			$validator = Validator::make(
				Request::all(),
				array(
					'mobile_number' 			=> "required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|unique:users,mobile_number,$user_id"
				)
			);
			if ($validator->fails()){
				$response	=	array(
					'success' 	=>	'0',
					'errors' 	=>	$validator->errors()
					); 
					return  Response::json($response); 
					die;
			}else{
				$otp_number 		= 	mt_rand(1000, 9999);
				if(!empty($otp_number)){
					$record					=	OtpVerification::where('mobile_number',$mobile_number)->first();
					if($record){
						$otp				=	OtpVerification::find($record->id);
					}else{
						$otp				=	new OtpVerification();
					}
					$otp->mobile_number				=	$mobile_number;
					$otp->otp				=	$otp_number;
					$otp->save();
				}

					// $message				= 	"Hello\nPlease enter otp $otp_number  to verify your mobile number.";
					// $sendOtpSms				= 	$this->sendSMS($message,$mobile_number);
				$response["success"]					=	"1";
				$response["message"]				=	"An otp will be sent to your mobile number,please enter to update";
				return  Response::json($response); 
				die;
			
			}
		}else{
			$response	=	array(
				'success' 	=>	'0',
				'errors' 	=>	"Invalid Request."
				); 
				return  Response::json($response); 
				die;
		}
		return json_encode($response);
	}
	public function updateMobileNumber(){
		$formData	=	Request::all(); 
		$user_id = Auth::user()->id;
		$response	=	array();
		if(!empty(implode("", $formData['otp']))){ 
			$otp_number	=	implode("", $formData['otp']);
			$formData['otp'] = $otp_number;
			$validator = Validator::make(
				$formData,
				array(
					"otp"				=> "required",
				),array(
					"otp.required" 		=>	trans("The otp is required."), 
				)
			);
			if ($validator->fails()){
				$response	=	array(
					'success' 	=>	'error',
					'errors' 	=>	$validator->errors()
					); 
					return  Response::json($response); 
					die;
			}else{
				$mobile_number	= 	!empty(Request::get("hidden_mobile_number")) ? Request::get("hidden_mobile_number") : '';
				$checkDetails				=	OtpVerification::where('mobile_number',$mobile_number)->first();
				if(!empty($checkDetails)){
					$savedOtp	=	$checkDetails->otp;
					if($otp_number == $savedOtp){ 
						User::where('id', $user_id)->update(array('mobile_number' => $mobile_number));

						$response["status"]			=	"success"; 
						$response["message"]		=	"Your mobile number has been updated successfully.";
						Session::flash('success',trans("Your mobile number has been updated successfully."));
						return  Response::json($response); 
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
			$response["message"]	=	"Please enter otp";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

}// end UsersController class
