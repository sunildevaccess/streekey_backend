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

use Socialite;
use Exception;

class GoogleLoginController extends BaseController {
	
	public function redirectToGoogle(){
       
        return Socialite::driver('google')->redirect();
    }

  public function handdleGoogleCallBack(){
        try {
      
              $user = Socialite::driver('google')->user();
              // $user =   Socialite::driver('google')->stateless()->user();

              $finduser = User::where('social_id', $user->id)->first();
       
              if($finduser){
       
                  Auth::login($finduser);
                  User::where('social_id',$user->id)->update(array('last_login'=> new DateTime,'device_type'=>'website'));
                  Session::flash('flash_notice', 'You are now logged in!');
                  return Redirect::intended('/home')->with('message','You are now logged in!');
       
              }else{

                  $check_user_email_exist = User::where('email', $user->email)->first();

                  if(!empty($check_user_email_exist)){

                    User::where('email',$user->email)->update(array('social_id'=> $user->id,'is_verified'=>'1'));
                    Auth::login($check_user_email_exist);
                  }else{
                    $newUser = new User;
                    $newUser->login_type = 'social';
                    $newUser->username = $user->name;
                    $newUser->fullname = $user->name;
                    $newUser->email = $user->email;
                    $newUser->social_id = $user->id;
                    $newUser->first_name = $user->name;
                    $newUser->mobile_number = '';
                    $newUser->is_verified = 1;
                    $newUser->user_role_id = CUSTOMER_ROLE_ID;
                    $newUser->image = $user->avatar;
                    $newUser->save();

                    Auth::login($newUser);
                  }
                
      
                  
                  User::where('social_id',$user->id)->update(array('last_login'=> new DateTime ,'device_type'=>'website'));
                  Session::flash('flash_notice', 'You are now logged in!');
                  return Redirect::intended('/home')->with('message','You are now logged in!');
              }
      
          } catch (Exception $e) {
              return redirect('');
          }

      
    }


}




// class GoogleLoginController extends Controller
// {
//     public function redirectToGoogle(){
       
//         return Socialite::driver('google')->redirect();
//     }
//     public function handdleGoogleCallBack(){
//        $user =   Socialite::driver('google')->stateless()->user();
//         // $user = Socialite::driver('google')->user();
//         //  echo "<pre>";
//         // print_r($user); die();
       
//         $finduser = User::where('google_id', $user->id)->first();
        
//         // echo "<pre>";
//         // print_r($user); die();
//         if(!empty($finduser)){
//                      Auth::login($finduser);
    
//                 return redirect('/home');
     
//         }else{

//                 $newUser = new User;
//                 $newUser->name = $user->name;
//                 $newUser->email = $user->email;
//                 $newUser->google_id = $user->id;
//                 $newUser->password =  encrypt('123456dummy');
//                 $newUser->save();

//                 Auth::login($user);
     
//                 return redirect('/home');
//         }
//     }
//     public function redirectToApple(){
       
//         return Socialite::driver('apple')->redirect();
//     }
// }