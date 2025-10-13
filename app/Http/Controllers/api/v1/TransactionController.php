<?php
/**
 * Apis Controller
 */
namespace App\Http\Controllers\api\v1;
use App\Http\Controllers\BaseController;
use App\Model\User;
use App\Model\Contact;
use App\Model\Streeks;
use App\Model\Games;
use App\Model\Answers;
use App\Model\StreekGames;
use App\Model\EmailAction;
use App\Model\EmailTemplate;
use App\Model\NewsLettersubscriber;
use App\Model\Address;
use App\Model\Payment;
use App\Model\PaymentRequest;
use App\Model\StreekParticipant;
use App,Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,mongoDate,Redirect,Request,Response,Session,URL,View,Validator,Carbon;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class TransactionController extends BaseController {

    public function TransactionHistory(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){ 
			$validator = Validator::make(
				Request::all(),
				array(
					"user_id"				=> "required"
				),array(
					"user_id.required" 		=>	trans("The user id is required."), 
				)
			);	

			if ($validator->fails()){
			$val = array_column(json_decode(json_encode($validator->errors()),true),0);
			$response["status"]			=	"error"; 
			$response["message"]		=	$val;
			$response["data"]			=	null;
			}else{
				$user_id	=  Request::get('user_id');
				$transactions_details					=	DB::table('transactions')->where('user_id',$user_id)->orderBy('id', 'DESC')->get();
				if(!empty($transactions_details)){ 
					$response["status"]		=	"success";
					$response["message"]	=	"Transaction History Found successfully";
					$response["data"]		=	$transactions_details;
				}else{
					$response["status"]		=	"error";
					$response["message"]	=	"Details not found";
					$response["data"]		=	array();
				}
			
		}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"invalid request";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}
	public function withdrawPayment(Request $request){
	
		$formdata = Request::all();
		if(!empty($formdata['amount']) && !empty($formdata['user_id'])){
			$user_id = $formdata['user_id']; 
			$user = User::where('id',$user_id)->first();
			if ($formdata['amount'] < $user->amount){
				$responce = array();
				
				$obj 		= new PaymentRequest;
				$obj->user_id							=  $user->id;
				$obj->email								=  $user->email;
				$obj->requested_amount					=  $formdata['amount'];
				$obj->status							=  1;
 
				if($obj->save()){
					$adminEmail 		= 	Config::get('Site.admin_email');
					$subject = "New Withdraw Request";
					$adminMessageBody = "
					Hello Admin, 
					There is a new withdraw request from {$user->fullname} ({$user->email}).
					Requested Amount: {$formdata['amount']}.

					
					Thank you. 
					";
					// Send email
					Mail::raw($adminMessageBody, function ($message) use ($adminEmail, $subject) {
						$message->to($adminEmail)
							->subject($subject);
					});
					$response["status"]		=	"success";
					$response["message"]	=	"Amount request send to admin successfully";
					$response["data"]		=	$obj;
				} 
			}else{ 
				$response["status"]		=	"error";
				$response["message"]	=	"You don't have enough balance";
				$response["data"]		=	array();
			} 
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}
}// end ApisController class