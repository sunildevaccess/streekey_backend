<?php
/**
 * Apis Controller
 */
namespace App\Http\Controllers\api\v1;
use App\Http\Controllers\BaseController;
use App\Model\User;
use App\Model\Contact;
use App\Model\PaymentRequest;
use App\Model\Streeks;
use App\Model\Games;
use App\Model\Answers;
use App\Model\StreekGames;
use App\Model\EmailAction;
use App\Model\EmailTemplate;
use App\Model\NewsLettersubscriber;
use App\Model\Address;
use App\Model\StreekParticipant;
use App,Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,mongoDate,Redirect,Request,Response,Session,URL,View,Validator,Carbon;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class StreeksController extends BaseController {
    
    public function AllStreeks(){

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
				$joind_streeks = DB::table('streek_participant')->where('user_id',$user_id)->pluck('streek_id');
				//dd($joind_streeks);	
				$streeks	=	DB::table("streeks")->whereNotIn('id', $joind_streeks)->where('status',2)->orderBy('id', 'DESC')->get();
			
				foreach($streeks as $streek_details){
					if($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH.$streek_details->image)){
						$streek_details->image = STREEKS_IMAGE_URL.$streek_details->image;
					}else{
						$streek_details->image = WEBSITE_FRONT_IMG_URL.'logo.png';

					}	
		           $streek_details->participants= DB::table('streek_participant')->where('streek_id',$streek_details->id)->count();


				   $game_ids =  DB::table('streeks_games')->where('streek_id',$streek_details->id)->pluck('game_id')->toArray();

				  // echo '<pre>'; print_r($game_ids); die;
				   $streek_details->games = DB::table('games')->whereIn('id',$game_ids)->where('games.status','>',0)->orderBy('end_time', 'Asc')->get();

				   $streek_details->streeks_payout = DB::table('streeks_payout')->where('streek_id',$streek_details->id)->get();

				}

				if($streeks){
					$response["status"]			=	"success"; 
					$response["message"]		=	"Streeks details found successfully";
					$response["data"]			=	$streeks;  
				}else{
					$response["status"]			=	"error"; 
					$response["message"]		=	"Plsease try after some time";
					$response["data"]			=	array(); 
				}	



			}

		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"invalid request";
			$response["data"]		=	array();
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
	public function streekDetails(){

		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){ 
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 			=> "required",
					"user_id"				=> "required"
				),array(
					"streek_id.required" 	=>	trans("The streek id is required."), 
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
				$streek_id	=  Request::get('streek_id');

				$streek_details					=	Streeks::where('id',$streek_id)->first();

				// echo strip_tags($streek_details->description); die;	

				
				if(!empty($streek_details)){ 
						
					if($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH.$streek_details->image)){
						$streek_details->image = STREEKS_IMAGE_URL.$streek_details->image;
					}	
					

					$streek_details->participants= DB::table('streek_participant')->where('streek_id',$streek_details->id)->count();
					$game_ids =  DB::table('streeks_games')->where('streek_id',$streek_details->id)->pluck('game_id')->toArray();
			
					$streek_details->games = DB::table('games')->whereIn('id',$game_ids)->where('games.status','>',0)->orderBy('end_time', 'Asc')->get();
					$streek_details->streeks_payout = DB::table('streeks_payout')->where('streek_id',$streek_details->id)->get();
					$streek_details->totalGames = DB::table('streeks_games')->where('streek_id',$streek_details->id)->count();

					// $streek_details->created_at = date(Config::get('Reading.date_format'), strtotime($streek_details->created_at));
					// $streek_details->updated_at = date(Config::get('Reading.date_format'), strtotime($streek_details->updated_at));

					$streek_details->active_participants = $active_participants	=	  DB::table('streek_participant')->where('streek_id',$streek_id)->where('knockout_status',0)->count('user_id');
			
		




					$is_joined  = DB::table('streek_participant')
													->where('streek_id',$streek_id)
													->where('user_id',$user_id)
													->first();
					if(!empty($is_joined)){
						$streek_details->is_joined  = 1;
					}else{
						$streek_details->is_joined  = 0;
					}
					

					$response["status"]		=	"success";
					$response["message"]	=	"Streek Details Found successfully";
					$response["data"]		=	$streek_details;
					$response["data"]['description'] = strip_tags($streek_details->description);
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


		/**
	* Function use for to get user details
	*
	* @param null
	*
	* @return response
	*/
	public function streekGames(){

		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){ 
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 			=> "required",
					"user_id"				=> "required"
				),array(
					"streek_id.required" 	=>	trans("The streek id is required."), 
					"user_id.required" 		=>	trans("The user id is required."), 
				)
			);	

			if ($validator->fails()){
				$val = array_column(json_decode(json_encode($validator->errors()),true),0);
				$response["status"]			=	"error"; 
				$response["message"]		=	$val;
				$response["data"]			=	null;
			}else{
				$streek_id = Request::get('streek_id');
				$user_id = Request::get('user_id');

				$knockout_status = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('knockout_status')->first();
				if($knockout_status == 2){
					$game_ids = Answers::where('streek_id', $streek_id)->where('user_id',$user_id)->pluck('game_id')->toArray();
				}else{
					$game_ids  =	StreekGames::where('streek_id',Request::get('streek_id'))->pluck('game_id')->toArray();
				}

				
				if(!empty($game_ids)){ 
					$streek_games = Games::whereIn('id',$game_ids)->where('status','>',0)->orderBy('end_time', 'Asc')->get();

					foreach($streek_games as &$game){
						$selectedAnswer = DB::table('answers')
						->where('streek_id',Request::get('streek_id'))
						->where('game_id', $game->id)
						->where('user_id', Request::get('user_id'))
						->pluck('answer')
						->first();


						if(!empty($selectedAnswer)){
							$game->user_answer = 	$selectedAnswer;
						}else{
							$game->user_answer = 	'';
						}
						
											
					}
					$game_answered_count  = DB::table('answers')
											->where('streek_id',Request::get('streek_id'))
											->where('user_id', Request::get('user_id'))
											->count('id');
					if(!empty($game_answered_count)){
						$game_answered_count = 	$game_answered_count;
					}else{
						$game_answered_count = 	0;
					}
						
					$response["status"]		=	"success";
					$response["message"]	=	"Streek Games Found successfully";
					$response["data"]		=	$streek_games;
					$response["game_answered_count"]		=	$game_answered_count;
					$response["totel_game_count"]		=	count($streek_games);

					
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

	/**
	* Function use for to get user details
	*
	* @param null
	*
	* @return response
	*/
	public function streekParticipant(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){ 
			$streek_id	=  Request::get('streek_id');
			if(!empty($streek_id)){ 
				$user_ids	=	  DB::table('streek_participant')->where('streek_id',$streek_id)->pluck('user_id');
				$streek_status	=	  DB::table('streeks')->where('id',$streek_id)->pluck('status')->first();
				$active_participant_ids	=	  DB::table('streek_participant')->where('streek_id',$streek_id)->where('knockout_status',0)->pluck('user_id');
				$active_participant = User::whereIn('id',$active_participant_ids)->get()->toArray();

				$streek_games = StreekGames::join("games","streeks_games.game_id","games.id")->where('streeks_games.streek_id',$streek_id)->where(function($query) {
					$query->where('games.status',2)
								->orWhere('games.status',3);
				})->count();

				if(!empty($user_ids)){ 
					// $streek_Users = User::whereIn('id',$user_ids)->get()->toArray();
					$streek_Users = DB::table('streek_participant')->join('streeks', 'streek_participant.streek_id', "=", 'streeks.id')->join('users', 'streek_participant.user_id', "=", 'users.id')->where('streek_id', $streek_id)->where('streeks.status', ">=", 2)->where('users.is_active', 1)->get();
					$response["status"]		=	"success";
					$response["message"]	=	"Streek Users Found successfully";
					$response["data"]		=	$streek_Users;
					$response["streek_status"]	=	$streek_games;
					$response["count"]		=	count($user_ids);
					$response["active_participant"]		=	$active_participant;
					$response["active_participant_count"]		=	count($active_participant_ids);
				}else{
					$response["status"]		=	"error";
					$response["message"]	=	"Details not found";
					$response["data"]		=	array();
				}
			}else{
				$response["status"]		=	"error";
				$response["message"]	=	"Streek id is required.";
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
	* Function use for to get user details
	*
	* @param null
	*
	* @return response
	*/
	public function streekActiveParticipant(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){ 
			$streek_id	=  Request::get('streek_id');
			if(!empty($streek_id)){ 
				$user_ids	=	  DB::table('streek_participant')->where('streek_id',$streek_id)->where('knockout_status',0)->pluck('user_id');

			//	print_r(count($user_ids)); die;
				if(!empty($user_ids)){ 
					$streek_Users = User::whereIn('id',$user_ids)->get()->toArray();
					$response["status"]		=	"success";
					$response["message"]	=	"Active Participant Found successfully";
					$response["data"]		=	$streek_Users;
					$response["count"]		=	count($user_ids);

				}else{
					$response["status"]		=	"error";
					$response["message"]	=	"Details not found";
					$response["data"]		=	array();
				}
			}else{
				$response["status"]		=	"error";
				$response["message"]	=	"Streek id is required.";
				$response["data"]		=	array();
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"invalid request";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	public function joinStreek(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){
			$streek_id	= 	Request::get('streek_id');
			$user_id	= 	Request::get('user_id');
			$streek_amount		= 	Request::get('amount');
			$user_amount  = User::where('id',$user_id)->pluck('amount')->first();
			$maximum_users  = Streeks::where('id',$streek_id)->pluck('maximum_users')->first();
		    $totel_joined_user  = StreekParticipant::where('streek_id','=', $streek_id)->pluck('user_id');

			if(count($totel_joined_user)<$maximum_users){

			
				$checkExist = StreekParticipant::where('user_id',$user_id)->where('streek_id','=', $streek_id)->first();

				if(!empty($checkExist)){
					$response["status"]			=	"error"; 
					$response["message"]		=	"You have already join this streek";
					$response["data"]			=	null;
				}else{
					if($user_amount >= $streek_amount){
						$RemainingBalance = $user_amount-$streek_amount;
						$updateTotalAmount = User::where('id',$user_id)->update(['amount'=> $RemainingBalance]);	
					
	
						$validator = Validator::make(
							Request::all(),
							array(
								"streek_id" 			=> "required",
								"user_id"				=> "required"
							),array(
								"streek_id.required" 	=>	trans("The streek id is required."), 
								"user_id.required" 		=>	trans("The user id is required."), 
							)
						);	
	
						if ($validator->fails()){
							$val = array_column(json_decode(json_encode($validator->errors()),true),0);
							$response["status"]			=	"error"; 
							$response["message"]		=	$val;
							$response["data"]			=	null;
						}else{
							$obj 		=  new StreekParticipant;
							$obj->streek_id	=  Request::get('streek_id');
							$obj->user_id	=  Request::get('user_id');
							$obj->amount	=  $streek_amount;
							$obj->status	=  1;


							if($obj->save()){
								//send notification

							    // $streeks = DB::table('streeks')->where('id',Request::get('streek_id'))->first();
							 	// $image =$streeks->image;
							 	// $noti_message  =	'Streek Joind successfully '.$streeks->name.' this streek.';
							 	// $user_token = DB::table('users')->where('id',$user_id)->select('device_id','device_type','device_token')->first();
								// $data = array('title'=>'Joined Streek','message'=>$noti_message,"image"=>$image,'merchant'=>'yes');
							
								// if($user_token->device_token != '' && $user_token->device_type != ''){
									
								//  $this->send_push_notification($user_token->device_token,$user_token->device_type,$data);

								//  DB::table('notifications')->insert(["user_id"=>$user_id,'is_send'=>1,"created_at"=>date("Y-m-d H:i:s"),"updated_at"=>date("Y-m-d H:i:s"),'image'=>$image,'title'=>$data['title'],'message'=>$noti_message]);
								// }


								$date = date('Y/m/d H:i:s');
									DB::table('transactions')->insert(
										array(
											'streek_id'     =>   $streek_id, 
											'user_id'     =>   $user_id, 
											'amount'   =>   $streek_amount,
											'status'   =>   'done',
											'reason'   =>  'Join Streek',
											'type'   =>  'Withdrawal',
											'transaction_id'   =>   !empty(Request::input('transaction_id'))?Request::input('transaction_id'):'',
											'created_at'   =>   $date,
												'updated_at'   =>   $date,
										)
								);



								$response["status"]		=	"success";
								$response["message"]	=	"Join streek successfully.";
								$response["data"]		=	array();
							}else{
								$response["status"]		=	"error";
								$response["message"]	=	"Something went wrong. Please try again.";
								$response["data"]		=	array();
							}
						}
	
					}else {
						$response["status"]			=	"error";
						$response["message"]		=	"You Don't have sufficient amount to join this streek.";
						$response["data"]			=	array();
					} 
	
				}
			}else{
				$response["status"]			=	"error";
				$response["message"]		=	"Maximum user limit reached for this streek.";
				$response["data"]			=	array();
			}
			
		}else {
			$response["status"]			=	"error";
			$response["message"]		=	"Invalid Request.";
			$response["data"]			=	array();
		} 
		return json_encode($response);
	}

	public function upcomingStreeks(){
		$formData	=	Request::all();
		$response	=	array();
		$validator = Validator::make(
			$formData,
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
			$user_id	= 	Request::get('user_id');
		
			$streeks = DB::table("streeks")->where('streeks.status',2)
					->join('streek_participant','streek_participant.streek_id',"=",'streeks.id')
					->select('*','streeks.status as streeks_status')
					->where('streek_participant.status',1)
					->where('streek_participant.user_id',$user_id)
					->orderBy('streeks.id', 'DESC')
					->get()->toArray();

		
			foreach($streeks as $streek_details){

				$streek_details->participants= DB::table('streek_participant')->where('streek_id',$streek_details->streek_id)->count();

				if($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH.$streek_details->image)){
					$streek_details->image = STREEKS_IMAGE_URL.$streek_details->image;
				}else{
					$streek_details->image = WEBSITE_FRONT_IMG_URL.'logo.png';
				}	
			}
			if($streeks){
				$response["status"]			=	"success"; 
				$response["message"]		=	"Streeks details found successfully";
				$response["data"]			=	$streeks;  
			}else{
				$response["status"]		=	"error";
				$response["message"]	=	"Details not found";
				$response["data"]		=	array();
			}
		}
		return json_encode($response);
	}
	
	public function myStreeks(){
		$formData	=	Request::all();
		$response	=	array();

		if(!empty($formData)){
			$user_id	= 	Request::get('user_id');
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

				$streeks = DB::table('streek_participant')
				->join('streeks','streek_participant.streek_id',"=",'streeks.id')
				->where('streek_participant.user_id',$user_id)
				->where('streeks.status',3)
				->orderBy('streeks.id', 'DESC')->get()->toArray();
				

				foreach($streeks as $key=>  $streek_details){
					if($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH.$streek_details->image)){
						$streek_details->image = STREEKS_IMAGE_URL.$streek_details->image;
					}else{
						$streek_details->image = WEBSITE_FRONT_IMG_URL.'logo.png';
					}	
					
					$streeks[$key]->participants= DB::table('streek_participant')->where('streek_id',$streek_details->id)->count();
					
				}
				if(!empty($streeks)){
					$response["status"]			=	"success"; 
					$response["message"]		=	"Streeks details found successfully";
					$response["data"]			=	$streeks;  
				}else{
					$response["status"]		=	"error";
					$response["message"]	=	"Details not found";
					$response["data"]		=	array();
				}
			}

		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request";
			$response["data"]		=   array();
		}

		return json_encode($response);
	}
	public function recentStreeks(){
		$formData	=	Request::all();
		$response	=	array();

		if(!empty($formData)){
			$user_id	= 	Request::get('user_id');
			$validator 	= Validator::make(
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
				$streeks = DB::table('streek_participant')
				->join('streeks','streek_participant.streek_id',"=",'streeks.id')
				->where('streek_participant.user_id',$user_id)
				->where('streeks.status',6)
				->orderBy('streeks.id', 'DESC')->get()->toArray();
				foreach($streeks as $streek_details){
					if($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH.$streek_details->image)){
						$streek_details->image = STREEKS_IMAGE_URL.$streek_details->image;
					}	
				}
				if(!empty($streeks)){
					$response["status"]			=	"success"; 
					$response["message"]		=	"Streeks details found successfully";
					$response["data"]			=	$streeks;  
				}else{
					$response["status"]		=	"error";
					$response["message"]	=	"Details not found";
					$response["data"]		=	array();
				}
			}

		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request";
			$response["data"]		=   array();
		}

		return json_encode($response);
	}

	public function leaveStreeks(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){
			$streek_id	= 	Request::get('streek_id');
			$user_id	= 	Request::get('user_id');
			$amount	= 	Request::get('amount');

			$result = StreekParticipant::where('user_id',$user_id)->where('streek_id',$streek_id)->delete();
			$UserAmount = User::where('id',$user_id)->pluck('amount')->first();//161
		
			$RemainingBalance = $UserAmount+$amount;
			$Leavetransactions = DB::table('transactions')->where('streek_id',$streek_id)->where('user_id',$user_id)->delete();
			// $LeaveAnswers = DB::table('answers')->where('streek_id', $streek_id)->where('user_id', $user_id)->delete();
			$updateTotalAmount = User::where('id',$user_id)->update(['amount'=> $RemainingBalance]);
			if($result ){
				$response["status"]			=	"success";
				$response["message"]		=	"Streeks leaved successfully.";
				$response["data"]			=	array();
			}else{
				$response["status"]			=	"error";
				$response["message"]		=	"Details not found.";
				$response["data"]			=	array();
			}
		}else {
			$response["status"]			=	"error";
			$response["message"]		=	"Invalid Request.";
			$response["data"]			=	array();
		} 
		return json_encode($response);
	}
	
	public function wonStreeks(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){
			$user_id	= 	Request::get('user_id');

			if(!empty($user_id)){
				
				$wonStreeks = DB::table('streek_participant')
							->leftjoin('streeks','streek_participant.streek_id',"=",'streeks.id')
							->where('streek_participant.user_id',$user_id)
							->where('streek_participant.status',3)
							->orderBy('streeks.id', 'DESC')
							->get()
							->toArray();


				foreach($wonStreeks as &$streek_details){
					if($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH.$streek_details->image)){
						$streek_details->image = STREEKS_IMAGE_URL.$streek_details->image;						
					}else{
						$streek_details->image = WEBSITE_FRONT_IMG_URL.'logo.png';
					}	
					$streek_details->joined_user = StreekParticipant::where('streek_id',$streek_details->id)->count('id');
				}
				$response["status"]			=	"success";
				$response["message"]		=	"Won streeks found successfully.";
				$response["data"]			=	$wonStreeks;
			}else{
				$response["status"]			=	"error";
				$response["message"]		=	"Details not found.";
				$response["data"]			=	array();
			}

			
		}else {
			$response["status"]			=	"error";
			$response["message"]		=	"Invalid Request.";
			$response["data"]			=	array();
		} 
		return json_encode($response);
	}
	public function lostStreeks(){
		$formData	=	Request::all();
		$response	=	array();

		if(!empty($formData)){
			$user_id	= 	Request::get('user_id');

			if(!empty($user_id)){
				$lostStreeks = DB::table('streek_participant')
							->leftjoin('streeks','streek_participant.streek_id',"=",'streeks.id')
							->where('streek_participant.user_id',$user_id)
							->where('streek_participant.status',2)
							->orderBy('streeks.id', 'DESC')
							->get()
							->toArray();
				foreach($lostStreeks as &$streek_details){
					if($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH.$streek_details->image)){
						$streek_details->image = STREEKS_IMAGE_URL.$streek_details->image;
					}else{
						$streek_details->image = WEBSITE_FRONT_IMG_URL.'logo.png';
					}
					$streek_details->joined_user = StreekParticipant::where('streek_id',$streek_details->id)->count('id');
				}
				$response["status"]			=	"success";
				$response["message"]		=	"Lost streeks found successfully.";
				$response["data"]			=	$lostStreeks;
			}else{
				$response["status"]			=	"error";
				$response["message"]		=	"Details not found.";
				$response["data"]			=	array();
			}

		}else {
			$response["status"]			=	"error";
			$response["message"]		=	"Invalid Request.";
			$response["data"]			=	array();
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
	public function selectAnswer(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 	=> "required",
					"game_id" 		=> "required",
					"user_id" 		=> "required",
					"answer" 		=> "required",
					
				),array(
					"answer.required"		=>	trans("The answer is required."), 
				)
			);
			if ($validator->fails()){
				$response["status"]			=	"error"; 
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			}else{

				$checkExist = Answers::where('streek_id',Request::get('streek_id'))->where('game_id',Request::get('game_id'))->where('user_id',Request::get('user_id'))->first();

				if(empty($checkExist)){
					$obj					 = 	new Answers();
					$obj->streek_id		     =	Request::get('streek_id');
					$obj->game_id		     =	Request::get('game_id');
					$obj->user_id		 	 =	Request::get('user_id');
					$obj->answer		 	 =	Request::get('answer');
					
					$obj->save();
				}else{
					Answers::where('streek_id',Request::get('streek_id'))->where('game_id',Request::get('game_id'))->where('user_id',Request::get('user_id'))->update(['answer'=>Request::get('answer')]);
				}

				$response["status"]			=	"success"; 
				$response["message"]		=	"You have answerd successfully";
				$response["data"]			=	array();  
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}
	public function validAnswer(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 	=> "required",
					"game_id" 		=> "required",
					"user_id" 		=> "required",
					),array(
					"game_id.required"		=>	trans("The game id is required."), 
				)
			);
			if ($validator->fails()){
				$response["status"]	 =	"error"; 
				$response["message"] =	$validator->errors();
				$response["data"]	 =	null;
			}else{

				$game = Games::where('id',Request::get('game_id'))->first();
				
				$selectedAnswer = DB::table('answers')
								->where('streek_id',Request::get('streek_id'))
                                ->where('game_id',Request::get('game_id'))
                                ->where('user_id', Request::get('user_id'))
                                ->pluck('answer')
                                ->first();
							
				$game->user_answer = 	$selectedAnswer;
				
				$response["status"]	 =	"success"; 
				$response["message"] =	"Game data Found successfully";
				$response["data"]	 =	$game;  
			}
		}else{
			$response["status"]	 =	"error";
			$response["message"] =	"Invalid Request.";
			$response["data"]	 =	array();
		}
		return json_encode($response);
	}




	public function send_push_notification($deviceToken = "",$device_type = "",$data = array()){
	//echo '<pre>'; print_r($data); die;
	$serverKey			=	Config::get("Site.web_notification_server_key");
	$notification = array(
		'title' => $data['title'] , 
		'body' => $data['message'], 
		'sound' => 'default', 
		'badge' => '1',
	///	'image'	=> $data['image'],
	//	'notification_type'=> $notification_type,
		'mutable-content' => 1,
		'category'=> 'rich-apns',
		'image-url' => $data['image']
	);
	$arrayToSend = array('to' => $deviceToken, 'notification' => $notification,'priority'=>'high');
	$json = json_encode($arrayToSend);
	$headers = array();
	$headers[] = 'Content-Type: application/json';
	$headers[] = 'Authorization: key='. $serverKey;
	
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL,"https://fcm.googleapis.com/fcm/send");
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST,"POST");
	curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
	curl_setopt($ch, CURLOPT_HTTPHEADER,$headers);
	$response = curl_exec($ch);
	// if ($response === FALSE){
	// 	die('FCM Send Error: ' . curl_error($ch));
	// }
	curl_close($ch);
}

public function streekWiners(){
	$formData	=	Request::all();
	$response	=	array();
	if(!empty($formData)){
		$validator = Validator::make(
			Request::all(),
			array(
				"streek_id" 	=> "required",
				),array(
				"streek_id.required"		=>	trans("The streek id is required."), 
			)
		);
		if ($validator->fails()){
			$response["status"]			=	"error"; 
			$response["message"]		=	$validator->errors();
			$response["data"]			=	null;
		}else{

			$user_ids = DB::table('streek_participant')
						->where('streek_id',Request::get('streek_id'))
						->where('status',3)
						->orderBy('streek_participant.rank', 'DESC')
						->pluck('user_id')->toArray();
			
			$won_users = DB::table('users')
							//->leftJoin('streek_participant', 'streek_participant.user_id', '=', 'users.id')
							->whereIn('users.id',$user_ids)
							->get();

			foreach($won_users as &$user){

				$user->streek_participant  = DB::table('streek_participant')
									->where('streek_participant.user_id',$user->id)
									->where('streek_id',Request::get('streek_id'))->first();
			}
						
			$response["status"]			=	"success"; 
			$response["message"]		=	" data Found successfully";
			$response["data"]			=	$won_users;  
		}
	}else{
		$response["status"]		=	"error";
		$response["message"]	=	"Invalid Request.";
		$response["data"]		=	array();
	}
	return json_encode($response);

}

public function selectRendomAnswer(){
	$formData	=	Request::all();
	$response	=	array();
	if(!empty($formData)){
		$validator = Validator::make(
			Request::all(),
			array(
				"streek_id" 	=> "required",
				// "game_id" 		=> "required",
				"user_id" 		=> "required",
				// "counter" 		=> "required",
				),array(
				"game_id.required"		=>	trans("The game id is required."), 
			)
		);
		if ($validator->fails()){
			$response["status"]			=	"error"; 
			$response["message"]		=	$validator->errors();
			$response["data"]			=	null;
		}else{
			$counter = Request::get('counter');
			$user_id = Request::get('user_id');
			$game_id = Request::get('game_id');
			$streek_id = Request::get('streek_id');
			$answer = '';
			if(empty($game_id)){
				$game_ids = StreekGames::where('streek_id', $streek_id)->pluck('game_id')->toArray();
				if (!empty($game_ids)) {
					$streek_games = Games::whereIn('id',$game_ids)->where('status',2)->orderBy('end_time', 'Asc')->get();
					$streek_status = Games::whereIn('id',$game_ids)->where('status',3)->pluck('status')->first();

					foreach ($streek_games as $key => $game) {
						$selectedAnswer = DB::table('answers')->where('streek_id', $streek_id)->where('game_id', $game->id)->where('user_id', $user_id)->pluck('answer')->first();
						if(empty($selectedAnswer) && $game->status == 2 && empty($streek_status)){
							$option_one = Answers::where('game_id',$game->id)->where('streek_id',$streek_id)->where('answer','option_one')->count();
		
							$option_two = Answers::where('game_id',$game->id)->where('streek_id',$streek_id)->where('answer','option_two')->count();
		
		
								if($option_one > $option_two){
									$answer = 'option_one';
								}elseif($option_one < $option_two){
									$answer = 'option_two';
								}else{
									if($game->id % 2 == 0){
										$answer = 'option_one';
									}else{
										$answer = 'option_two';
									}
								}
		
						   $answers = new Answers();
						   $answers->streek_id = $streek_id;
						   $answers->game_id = $game->id;
						   $answers->user_id = $user_id;
						   $answers->answer = $answer;
						   $answers->created_at = date('Y-m-d H:i:s');
						   $answers->updated_at = date('Y-m-d H:i:s');
						   $insert = $answers->save();  
		
						}
					}
				}


			}else{
				$check_user_answer = DB::table('answers')->where('streek_id',$streek_id)->where('user_id',$user_id)->where('game_id',$game_id)->pluck('id')->first();
				if(empty($check_user_answer)){

					$option_one = Answers::where('game_id',$game_id)->where('streek_id',$streek_id)->where('answer','option_one')->count();
		
					$option_two = Answers::where('game_id',$game_id)->where('streek_id',$streek_id)->where('answer','option_two')->count();
	
	
					if($option_one > $option_two){
						$answer = 'option_one';
					}elseif($option_one < $option_two){
						$answer = 'option_two';
					}else{
						if($counter % 2 == 0){
							$answer = 'option_one';
						}else{
							$answer = 'option_two';
						}
					}
					$current_date_time = date('Y-m-d H:i:s');
					
					// DB::table('answers')->insert(['streek_id' => $streek_id, 'user_id' => $user_id,'game_id' => $game_id,'answer' => $answer,"created_at"=>$current_date_time,"updated_at"=>$current_date_time]);
					$obj					 = 	new Answers();
					$obj->streek_id		     =	$streek_id;
					$obj->game_id		     =	$game_id;
					$obj->user_id		 	 =	$user_id;
					$obj->answer		 	 =	$answer;
					$obj->created_at		 = $current_date_time;
					$obj->updated_at		 = $current_date_time;
					$obj->save();
					$answer =          $obj->id;
				 
				}
			}
			
	
			$response["status"]			=	"success"; 
			$response["message"]		=	"rendom answer selected successfully";
			$response["data"]			=	array();  
		}
	}else{
		$response["status"]		=	"error";
		$response["message"]	=	"Invalid Request.";
		$response["data"]		=	array();
	}
	return json_encode($response);

}


public function withdrawPayment(){
	$formdata	=	Request::all();
	if(!empty($formdata)){
		$user_id = $formdata['user_id'];
		$old_amount = DB::table("users")->where('id',$user_id)->pluck('amount')->first();
		if ($formdata['amount'] < $old_amount){
			$responce = array();
			
			$obj 						= new PaymentRequest;
			$obj->user_id				=  $formdata['user_id'];
			$obj->requested_amount		=  $formdata['amount'];
			$obj->status				=  'requested';
			$obj->save();
			$reqId =          $obj->id;



			$payoutDetail		=	DB::table('payment_requests')
									->where('id',$reqId)
									->where('status','requested')
									->first();
									
			if(!empty($payoutDetail)){
				$merchantDetails=	DB::table('users')
									->where('id',$payoutDetail->user_id)
									->where('is_deleted',0)
									->first();
				if(!empty($merchantDetails)){
					$clientId  			=   env('PAYPAL_SANDBOX_API_CLIENT_ID');
					$secret     		=   env('PAYPAL_SANDBOX_API_CLIENT_SECRET');
					$paypalUrl   		=   'https://api-m.paypal.com';

					//echo '<pre>';print_r($merchantDetails->email); die; 
					$receiverEmailId 	=	$merchantDetails->email; 
					$paymentAmount 		= 	$payoutDetail->requested_amount;
					/* INITIALIZE CURL */
					$ch 				= 	curl_init();
					$uniqueId 			= 	time().'_'.uniqid();
					$time = time();
					//--- Prepare sender batch header
					$sender_batch_header["sender_batch_id"] = $time;
					$sender_batch_header["email_subject"]   = "Payout Received";
					$sender_batch_header["email_message"]   = "You have received a payout, Thank you for using our services";



					$data['items'][0]['recipient_type']	= 	"EMAIL";
					
					$data['items'][0]['amount']			= 	[ "value"=> $paymentAmount, "currency"=> "USD"];
					$data['items'][0]['note']			= 	"Thanks for your patronage!";
					$data['items'][0]['sender_item_id']	= 	"item_".$uniqueId;
					$data['items'][0]['receiver']		= 	$receiverEmailId;
					// $data['items'][0]['alternate_notification_method']['phone']= ["country_code"=>"1","national_number"=> $merchantDetails->phone_number];
					$data['items'][0]['notification_language']= "en-US";
					$data["sender_batch_header"] = $sender_batch_header;

					
					$accessToken	=	$this->generatePaypalAccessToken($clientId,$secret,$paypalUrl);
		
					$url 			= 	$paypalUrl."/v1/payments/payouts";
					$header			=	["Content-Type: application/json","Authorization: Bearer ".$accessToken];
					/* SETUP CURL URL */ 
					$ch = curl_init();
					curl_setopt( $ch,CURLOPT_URL, $url);
					curl_setopt( $ch,CURLOPT_POST, true );
					curl_setopt( $ch,CURLOPT_HTTPHEADER, $header);
					curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
					curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
					curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode($data));
					$result = curl_exec($ch);
					// echo '<pre>';print_r(json_decode($result['batch_header']['batch_status'])); die; 
					
					$status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
					curl_close($ch);
					//echo '<pre>';print_r($result); die; 
					$jsresult = array('result'=>$result,'status_code' => $status_code); 

				$date = date('Y/m/d H:i:s');
					DB::table('transactions')->insert(
						array(
							   'user_id'     =>   $formdata['user_id'], 
							   'amount'   =>   $formdata['amount'],
							   'status'   =>   'released',
							   'reason'   =>  'Withdrawal',
							   'transaction_id'   =>   !empty(Request::input('transaction_id'))?Request::input('transaction_id'):'',
							   'created_at'   =>   $date,
								'updated_at'   =>   $date,
						)
				   );
							
					// DB::table("payout_response")->insert(['event_id'=>$event_id,'type'=>$type,'invoice_number'=>$invoice_number,'unique_id'=>$uniqueId,'user_id'=>$user_id,'studio_id'=>$studio_id,'status_code'=>$status_code,'response'=>$result,'created_at'=>date("Y-m-d H:i:s"),'updated_at'=>date("Y-m-d H:i:s")]);
					// print_r($result);die;
					// return "success";
					DB::table("payment_requests")->where('id',$reqId)->update(['status'=>'released','email'=>$merchantDetails->email]);	
					$old_amount = DB::table("users")->where('id',$user_id)->pluck('amount')->first();
					$newAmount = $old_amount - $formdata['amount'];
					DB::table("users")->where('id',$user_id)->update(['amount'=>$newAmount]);	
					
					$date = date('Y/m/d H:i:s');
					DB::table('transactions')->insert(
						array(
							   'user_id'     =>   $user_id, 
							   'amount'   =>   $formdata['amount'],
							   'status'   =>   'released',
							   'reason'   =>  'Withdrawal To Account',
							   'type'   =>  'Withdraw',
							   'transaction_id'   =>   !empty(Request::input('transaction_id'))?Request::input('transaction_id'):'',
							   'created_at'   =>   $date,
								'updated_at'   =>   $date,
						)
				   );
					$response["status"]		=	'success';
					$response["message"]	=	"Amount successfully transfered to your paypal acount";

				}else{
					$response["status"]		=	'error';
					$response["message"]	=	"Something went wrong";
				} 
			}else{ 
				$response["status"]		=	'error';
				$response["message"]	=	"Something went wrong";
			} 
		}else{
			$response["status"]		=	'error';
			$response["message"]	=	"You don't have enough balance";
		}
	
	}else{
		$response["status"]		=	"error";
		$response["message"]	=	"Invalid Request.";
		$response["data"]		=	array();
	}
	return json_encode($response);
	}





	public function knockout(){
		$formData	=	Request::all();
		$response	=	array();
		if(!empty($formData)){
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 	=> "required",
					"game_id" 		=> "required",
					"user_id" 		=> "required",
					),array(
					"game_id.required"		=>	trans("The game id is required."), 
				)
			);
			if ($validator->fails()){
				$response["status"]			=	"error"; 
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			}else{
				$current_time  = date('Y-m-d H:i:s');
				$user_id = Request::get('user_id');
				$game_id 	= Request::get('game_id');
							

				$game_ids 	= explode(",",$game_id['0']);
				//echo '<pre>'; print_r($knockout_game_ids); die;
				//		$game_ids 	= $game_id;
				
				$streek_id 		= Request::get('streek_id');
				$knockout_status = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->update((['knockout_status' => 1,'knockout_time' => $current_time]));

				$knockout_game_ids = DB::table('answers')->where('streek_id', $streek_id)->where('user_id', $user_id)->whereNotIn('game_id',$game_ids)->pluck('game_id')->toArray();
			
				$deleteAnswers  = Answers::whereIn('game_id', $knockout_game_ids)->delete();
		

				$users = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->update((['knockout_status' => 2,'knockout_time' => $current_time]));


				$checkAlreadyKnockout 	= DB::table('knockouts')->where('streek_id',$streek_id)->where('user_id',$user_id)->first();
				
				if(empty($checkAlreadyKnockout)){
					$knockout_status = DB::table('knockouts')->insert(['streek_id' => $streek_id,'user_id' => $user_id,'knockout_status' => 1,'knockout_time' => $current_time, "created_at" => date("Y-m-d H:i:s") , "updated_at" => date("Y-m-d H:i:s")]);
				}						
	

				$response["status"]			=	"success"; 
				$response["message"]		=	"knockout successfully";
				$response["data"]			=	array();  
			}
		}else{
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	
	}
	
	// public function checkMajyorityPick(){

		
	// 	$formData	=	Request::all();
	// 	$response	=	array();
	// 	if(!empty($formData)){
	// 		$validator = Validator::make(
	// 			Request::all(),
	// 			array(
	// 				"streek_id" 	=> "required",
	// 				"game_id" 		=> "required",
	// 				"user_id" 		=> "required",
					
	// 				),array(
	// 				"game_id.required"		=>	trans("The game id is required."), 
	// 			)
	// 		);
	// 		if ($validator->fails()){
	// 			$response["status"]			=	"error"; 
	// 			$response["message"]		=	$validator->errors();
	// 			$response["data"]			=	null;
	// 		}else{
	// 			$counter = Request::get('counter');
	// 			$user_id = Request::get('user_id');
	// 			$game_id = Request::get('game_id');
	// 			$streek_id = Request::get('streek_id');
	// 			$answer = '';

	// 			$check_user_answer = DB::table('answers')->where('streek_id',$streek_id)->where('user_id',$user_id)->where('game_id',$game_id)->pluck('id')->first();
	// 			if(empty($check_user_answer)){
						
	// 				$option_two_count = DB::table('answers')->where('streek_id',$streek_id)->where('game_id',$game_id)->where('answer','option_two')->count();
	// 				$option_one_count = DB::table('answers')->where('streek_id',$streek_id)->where('game_id',$game_id)->where('answer','option_one')->count();


	// 				echo '<pre>'; print_r($check_user_answer); die;
	// 				if($option_two_count>=   $option_one_count){
					
	// 						if($counter % 2 == 0){
	// 							$answer = 'option_one';
	// 						}else{
	// 							$answer =  'option_two';
	// 						}
	// 					$current_date_time = date('Y-m-d H:i:s');
		
	// 					DB::table('answers')->insert(['streek_id' => $streek_id, 'user_id' => $user_id,'game_id' => $game_id,'answer' => $answer,"created_at"=>$current_date_time,"updated_at"=>$current_date_time]);
	// 				}
					
	// 				$response["status"]			=	"success"; 
	// 				$response["message"]		=	"rendom answer selected successfully";
	// 				$response["data"]			=	array();  
	// 		}
	// 	}else{
	// 		$response["status"]		=	"error";
	// 		$response["message"]	=	"Invalid Request.";
	// 		$response["data"]		=	array();
	// 	}
	// 	return json_encode($response);
	// }

	public function highestAmount(){
		$updateTotalAmount = 			User::OrderBy('amount','desc')
										->offset(3)
										->limit(1)
										->pluck('amount')->first();


		if($updateTotalAmount ){
			$response["status"]			=	"success";
			$response["message"]		=	"Details found.";
			$response["data"]			=	$updateTotalAmount;
		}else{
			$response["status"]			=	"error";
			$response["message"]		=	"Details not found.";
			$response["data"]			=	array();
		}
		return json_encode($response);
	}

}// end ApisController class

