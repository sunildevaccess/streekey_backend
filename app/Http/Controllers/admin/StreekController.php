<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\BaseController;
use App\Model\Streeks;
use App\Model\Games;
use App\Model\StreekGames;
use App\Model\EmailAction;
use App\Model\StreekParticipant;
use App\Model\User;
use App\Model\StreekPayout;
use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,Redirect,Request,Response,Session,URL,View,Validator;

/**
* AvatarController Controller
*
* Add your methods in the class below
*
*/
class StreekController extends BaseController {



	public $model		=	'Streeks';
	public $sectionName	=	'Streeks';
	public $sectionNameSingular	=	'Streeks';
	
	public function __construct() {
		parent::__construct();
		View::share('modelName',$this->model);
		View::share('sectionName',$this->sectionName);
		View::share('sectionNameSingular',$this->sectionNameSingular);
	}
	 
	/**
	* Function for display all Users 
	*
	* @param null
	*
	* @return view page. 
	*/
	public function index(){ 
		$DB					=	Streeks::query();

		$searchVariable		=	array(); 
		$inputGet			=	Request::all();
		if ((Request::all())) { 
			$searchData			=	Request::all();
			unset($searchData['display']);
			unset($searchData['_token']);

			if(isset($searchData['order'])){
				unset($searchData['order']);
			}
			if(isset($searchData['sortBy'])){
				unset($searchData['sortBy']);
			}
			if(isset($searchData['page'])){
				unset($searchData['page']);
			}

			if((!empty($searchData['date_from'])) && (!empty($searchData['date_to']))){
				$dateS = $searchData['date_from'];
				$dateE = $searchData['date_to'];
				$DB->whereBetween('streeks.live_date_time', [$dateS." 00:00:00", $dateE." 23:59:59"]); 											
			}elseif(!empty($searchData['date_from'])){
				$dateS = $searchData['date_from'];
				$DB->where('streeks.live_date_time','>=' ,[$dateS." 00:00:00"]); 
			}elseif(!empty($searchData['date_to'])){
				$dateE = $searchData['date_to'];
				$DB->where('streeks.live_date_time','<=' ,[$dateE." 00:00:00"]); 						
			}

			if((!empty($searchData['publish_date_from'])) && (!empty($searchData['publish_date_to']))){
				$dateSs = $searchData['publish_date_from'];
				$dateEe = $searchData['publish_date_to'];
				$DB->whereBetween('streeks.publish_date_time', [$dateSs." 00:00:00", $dateEe." 23:59:59"]); 											
			}elseif(!empty($searchData['publish_date_from'])){
				$dateSs = $searchData['publish_date_from'];
				$DB->where('streeks.publish_date_time','>=' ,[$dateSs." 00:00:00"]); 
			}elseif(!empty($searchData['publish_date_to'])){
				$dateEe = $searchData['publish_date_to'];
				$DB->where('streeks.publish_date_time','<=' ,[$dateEe." 00:00:00"]); 						
			}

			foreach($searchData as $fieldName => $fieldValue){
				if($fieldValue != ""){
					if($fieldName == "name"){
						$DB->where("streeks.name",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "admin_cut"){
						$DB->where("streeks.admin_cut",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "status"){
						$DB->where("streeks.status",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "entry_fee"){
						$DB->where("streeks.entry_fee",'like','%'.$fieldValue.'%');
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		// $DB->where("is_deleted",0);
		$sortBy = (Request::get('sortBy')) ? Request::get('sortBy') : 'created_at';
	 	$order  = (Request::get('order')) ? Request::get('order')   : 'DESC';
		if(isset($inputGet['paging']) && !empty($inputGet['paging'])){
			$results = $DB->orderBy($sortBy, $order)->paginate($inputGet['paging']);
		}else{
			$results = $DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
		}
		$complete_string		=	Request::query();
		unset($complete_string["sortBy"]); 
		unset($complete_string["order"]);
		$query_string			=	http_build_query($complete_string);
		$results->appends(Request::all())->render();
		//	echo '<pre>'; print_r($formData); die;
		return  View::make("admin.$this->model.index",compact('results','searchVariable','sortBy','order','query_string'));
	}// end index()

	
	/**
	* Function for add new customer
	*
	* @param null
	*
	* @return view page. 
	*/
	public function add(){  
		
		$streeks_game_ids = StreekGames::pluck('game_id');
		$streek_games = Games::where('is_deleted',0)->where('is_active',1)->where('status',1)->whereNotIn('id',$streeks_game_ids)->pluck('name','id')->toArray();
		return  View::make("admin.$this->model.add",compact('streek_games'));
	}// end add()
	
/**
* Function for save new customer
*
* @param null
*
* @return redirect page. 
*/
	function save(){
		Request::replace($this->arrayStripTags(Request::all()));
		$formData						=	Request::all();
		if(!empty($formData)){
			$validator 					=	Validator::make(
				Request::all(),
				array(
					'name' 				=> 'required',
					'entry_fee' 		=> 'required|numeric|regex:/^\s*(?=.*[0-9])\d*(?:\.\d{1,2})?\s*$/',
					'minimum_users' 	=> 'required|numeric',
					'maximum_users' 	=> 'required|numeric|gt:0|max:9999',
				//	'paid_position' 	=> 'required|numeric',
					// 'admin_cut' 		=> 'required',
					'live_date_time' 	=> 'required',
					'publish_date_time' => 'required', 
					'number_of_contest' => 'required|numeric|gt:0',
					// 'image' 			=> 'required|mimes:jpeg,jpg,png,gif',
				),
				array(
					
					"live_date_time.required"		=>	trans("The live date and time field is required."),
					"publish_date_time.required"		=>	trans("The publish date and time field is required."),
				)
			);

			if(Request::hasFile('image')){
				$imageValidation  =	Validator::make(
					Request::all(),
					array(
						'image' => 'mimes:jpeg,jpg,png,gif'
					)
				);
				if($imageValidation->fails()){
					return Redirect::back()->withErrors($imageValidation)->withInput();
				}
			}

			if ($validator->fails()){
				return Redirect::back()->withErrors($validator)->withInput();
			}else{ 

				$obj 					= new Streeks;
				$title						= Request::get('name');
				$obj->slug				= $this->getSlug($title,"name","Streeks");
				$obj->name   		    = Request::get('name');
				$obj->entry_fee   		= Request::get('entry_fee');
	     		$obj->minimum_users   	= Request::get('minimum_users');
				$obj->maximum_users   	= Request::get('maximum_users');
				$obj->paid_position   	= count($formData['data']);
				$obj->admin_cut   		= Request::get('admin_cut');
				$obj->publish_date_time = Request::get('publish_date_time');
				$obj->live_date_time 	= Request::get('live_date_time');  
				$obj->number_of_contest = Request::get('number_of_contest');
				$obj->description   	= Request::get('description'); 
				$obj->status							=  1;
				if(Request::hasFile('image')){
					$extension 	=	 Request::file('image')->getClientOriginalExtension();
					$fileName	=	time().'-streeks.'.$extension;
					
					$folderName     	= 	strtoupper(date('M'). date('Y'))."/";
					$folderPath			=	STREEKS_IMAGE_ROOT_PATH.$folderName;
					if(!File::exists($folderPath)) {
						File::makeDirectory($folderPath, $mode = 0777,true);
					}
					if(Request::file('image')->move($folderPath, $fileName)){
						$obj->image	=	$folderName.$fileName;
					}
				}
				$obj->save();
				$streek_id					=	$obj->id;
				if($streek_id){
					if(isset($formData['streek_games']) && !empty($formData['streek_games'])) {
						//StreekGames::where('streek_id',$streek_id)->delete();
						foreach($formData['streek_games'] as $game_id) {
							$obj 				= new StreekGames;
							$obj->streek_id		= $streek_id;
							$obj->game_id		= $game_id;
							$obj->save();
						}
					}
				}
				if($streek_id){
					if(isset($formData['data']) && !empty($formData['data'])) {
						foreach($formData['data'] as $form_documents) {
							$obj 					= new StreekPayout;
							$obj->streek_id		= $streek_id;
							if(isset($form_documents['position']) && !empty($form_documents['position'])){
								$position	=	$form_documents["position"];
									$obj->position		=	$position;
							}
							if(isset($form_documents['amount'])  && !empty($form_documents['amount'])){
								$obj->amount			= $form_documents['amount'];
								
							}
							$obj->save();
						}
					}
				}
				Session::flash('success',trans($this->sectionNameSingular." has been added successfully"));
				return Redirect::route($this->model.".index");
			}
		}
	}//end save()
	
	/**
	* Function for update status
	*
	* @param $modelId as id of customer 
	* @param $status as status of customer 
	*
	* @return redirect page. 
	*/	
	public function changeStatus($streek_id = 0, $status = 0){

	
		$streekdata =   DB::table('streeks')->where('id',$streek_id)->first();

		//echo '<pre>'; print_r($streekdata->image); die;
		$date = date('Y/m/d H:i:s');
		if($status==2){
			// echo "2"; die;
			//change status to publish

			Streeks::where('id', $streek_id)->update(array('status' => $status,'publish_date_time'=>$date));

			$streek_users_tokens = User::where('is_deleted',0)->where('is_active',1)
									->where('is_verified',1)->where('device_token','!=',null)
									->pluck('device_token'); 

			$image 			=	$streekdata->image;
			$noti_message  	=	$streekdata->name.' Streek has been published and is ready to join. Please login in now and join this New Streek.';
			$data 			= 	array('title'=>'Streek Publish',
									'body'=>$noti_message,
									"image"=>$image,
									'merchant'=>'yes');

			$this->send_push_notification($streek_users_tokens,'web',$data);
			$save_notification_history = User::whereIn('device_token',$streek_users_tokens)->pluck('id');

			foreach($save_notification_history  as $user_id){
				$this->send_notification_History($user_id,$data,$streek_id="",$Game_id ="",$noti_message,$image);
			}
		}elseif($status==3){
			// echo "3"; die;
		//change status to active



			$till_joined_user  = StreekParticipant::where('streek_id',$streek_id)->count('id');
			$minimum_users 		=    $streekdata->minimum_users;   
			$streeks_payout = DB::table('streeks_payout')->where('streek_id', $streek_id)->count('id');     
			          
			//dd($streeks_payout);
			if($till_joined_user>=$minimum_users  && $till_joined_user >= $streeks_payout){
				Streeks::where('id', $streek_id)->update(array('status' => $status,'live_date_time'=>$date));

				$joined_user  = StreekParticipant::where('streek_id',$streek_id)->pluck('user_id');

				
				$streek_users_tokens = User::where('is_deleted',0)
										->where('is_active',1)->where('is_verified',1)
										->where('device_token','!=',null)->whereIn('id',$joined_user)
										->pluck('device_token');
										
				$image 			=	$streekdata->image;
				$noti_message  	=	$streekdata->name.' Streek has just started. Wishing you Good Luck the rest of the way!';
				$data 			= 	array('title'=>'Streek has been started',
										'body'=>$noti_message,
										"image"=>$image,
										'merchant'=>'yes');

										

				$pushnotification = $this->send_push_notification($streek_users_tokens,'web',$data);

				

				foreach($joined_user  as $user_id){
					$this->send_notification_History($user_id,$data,$streek_id="",$Game_id ="", $noti_message,$image);
				}
				
			}else{
				Session::flash('error', trans("You can’t make this Streek live as we do not have the minimum required number of participants or paid positions are greater then minimum users.")); 
				return Redirect::back();
			}
			

			
		}elseif($status==5){
			$streek_participant =  	DB::table('streek_participant')->where('streek_id',$streek_id)->pluck('amount','user_id')->toArray();
			$cancel 			= 	DB::table('streek_participant')->where('streek_id', $streek_id)->update(array('status' => 4));
			
			Streeks::where('id', $streek_id)->update(array('status' => $status));
			if(!empty($streek_participant)){
				foreach($streek_participant as $user_id=>$amount){
					// print_r($user_id);die;
					$old_amount =  DB::table('users')->where('id', $user_id)->pluck('amount')->first();
					$streek_participant =  DB::table('users')->where('id', $user_id)->update(array('amount' => $amount+$old_amount));



					$streek_users_tokens = User::where('is_deleted',0)
											->where('is_active',1)->where('is_verified',1)
											->where('device_token','!=',null)
											->where('id',$user_id)
											->pluck('device_token');

					$image		 	=	$streekdata->image;
					$noti_message  	=	$streekdata->name.' Streek has been cancelled and your entry fee has been refunded.  Please sign in and look for another Streek to join.  Thank you!';
					$data 			= 	array('title'=>'Streek has been cancelled','body'=>$noti_message,"image"=>$image,'merchant'=>'yes');
					$this->send_push_notification($streek_users_tokens,'web',$data);
					
					$save_notification_history = User::whereIn('device_token',$streek_users_tokens)->pluck('id');
					// echo '<pre>'; print_r($save_notification_history); die;
					foreach($save_notification_history  as $user_id){
						$this->send_notification_History($user_id,$data,$streek_id="",$Game_id ="", $noti_message,$image);
					}
				}
			}
		
			


		}elseif($status==4){
			$date = date("Y-m-d h:i:s");
			Streeks::where('id', $streek_id)->update(['status' => 4, 'end_date_time' => $date]);

			$joined_user = StreekParticipant::where('streek_id', $streek_id)->pluck('user_id');

			$streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
									->where('is_verified', 1)
									->where('device_token', '!=', null)
									->whereIn('id',$joined_user)->pluck('device_token');
			$image = $streekdata->image;
			$noti_message =$streekdata->name .' Streek has now Ended. All Payouts will be processed soon!  Please login and sign up for another Streek to play!';

			$data = array(
				'title' => 'Streek has been Ended.',
				'body' => $noti_message,
				"image" => $image,
				'merchant' => 'yes'
			);
			$this->send_push_notification($streek_users_tokens, 'web', $data);

			foreach ($joined_user as $user_id){
				$this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
			}



		}else{
			Streeks::where('id', $streek_id)->update(array('status' => $status));
		}
		$statusMessage	=	trans("Streek status changed successfully.");
		Session::flash('flash_notice',  $statusMessage);
		return Redirect::back();
	}// end changeStatus()

	/**
	* Function for display page for edit customer
	*
	* @param $modelId id  of customer
	*
	* @return view page. 
	*/
	public function edit($streek_id = 0){
		
		$model					=	Streeks::findorFail($streek_id);

		if(empty($model)) {
			return Redirect::back();
		}
		$attribute =  DB::table('streeks_payout')->where('streek_id',$streek_id)->get();

		
		$streeks_game_ids = StreekGames::where('streek_id',$streek_id)->pluck('game_id');
		$streek_games = Games::whereIn('id',$streeks_game_ids)->orderBy('end_time', 'Asc')->get();
		
		$alreadyAddedGame = StreekGames::pluck('game_id');
		$allgames = Games::where('status',0)->whereNotIn('id',$alreadyAddedGame)->orderBy('end_time', 'Asc')->get();
		
		// $selectGames = Games::whereIn('id',$games)->get();
		return  View::make("admin.$this->model.edit",compact('model','allgames','attribute','streek_games'));
	} // end edit()

	function update($modelId){
		$model					=	Streeks::findorFail($modelId);
		if(empty($model)) {
			return Redirect::back();
		}
		Request::replace($this->arrayStripTags(Request::all()));
		$formData						=	Request::all();
		///	echo '<pre>'; print_r($formData); die;
		if(!empty($formData)){
			$validator 					=	Validator::make(
				Request::all(),
				array(
					'name' 				=> 'required',
				//	'entry_fee' 		=> 'required|numeric|regex:/^\s*(?=.*[0-9])\d*(?:\.\d{1,2})?\s*$/',
					'minimum_users' 	=> 'required|numeric',
				//	'paid_position' 	=> 'required|numeric',
					'maximum_users' 	=> 'required|numeric|gt:0|max:9999',
					// 'admin_cut' 		=> 'required',
					'live_date_time'    => 'required',
					'publish_date_time' => 'required',
				//	'number_of_contest' => 'numeric|gt:0',
					'image' 			=> 'nullable|mimes:jpeg,jpg,png,gif',
				),
				array(
					
					"live_date_time.required"		=>	trans("The live date and time field is required."),
					"publish_date_time.required"		=>	trans("The publish date and time field is required."),
				)
			);
			if ($validator->fails()){
				return Redirect::back()->withErrors($validator)->withInput();
			}else{ 
				$obj = $model;
				$obj->name 								= Request::get('name');
				//$obj->entry_fee	 					= Request::get('entry_fee');
				$obj->paid_position   					= count($formData['data']);
				$obj->minimum_users	 					= Request::get('minimum_users');
				$obj->maximum_users	 					= Request::get('maximum_users');
				$obj->admin_cut	 						= Request::get('admin_cut');
				$obj->live_date_time	 				= Request::get('live_date_time');
				$obj->publish_date_time	 				= Request::get('publish_date_time');
			//	$obj->number_of_contest	 				= Request::get('number_of_contest');
				$obj->description   					= Request::get('description');

				if(Request::hasFile('image')){
					$extension 	=	 Request::file('image')->getClientOriginalExtension();
					$fileName	=	time().'-streeks.'.$extension;
					$folderName     	= 	strtoupper(date('M'). date('Y'))."/";
					$folderPath			=	STREEKS_IMAGE_ROOT_PATH.$folderName;
					if(!File::exists($folderPath)) {
						File::makeDirectory($folderPath, $mode = 0777,true);
					}
					if(Request::file('image')->move($folderPath, $fileName)){
						$obj->image	=	$folderName.$fileName;
					}
				}
				$obj->save();
				$streek_id					=	$obj->id;


				if($streek_id){
					if(isset($formData['streek_games']) && !empty($formData['streek_games'])) {
						
						//send notifcation to Replaced game
						//  $formGame = $formData['streek_games'];	
						//  $games = StreekGames::where('streek_id',$streek_id)->pluck('game_id')->toArray();
						//  $result=array_diff($games,$formGame);
						// if(!empty($result)){
						// 	$games = Games::where('id',$result)->first();
						// 	$userId = StreekParticipant::where('streek_id',$streek_id)->pluck('user_id');
						// 	$streek_users_tokens = User::where('is_deleted',0)->where('is_active',1)->where('is_verified',1)->where('device_token','!=',null)
						// 	->whereIn('id',$userId)
						// 	->pluck('device_token','id');

						// 	$image = '';
						// 	$noti_message  =	'This'.$games->name. ' game is replaced.';
						// 	$data = array('title'=>'Game Replaced','body'=>$noti_message,"image"=>$image,'merchant'=>'yes');
						// 	foreach($streek_users_tokens  as $user_id => $token){
						// 		$this->send_push_notification($token,'web',$data);
						// 		DB::table('notifications')->insert(
						// 			array(
						// 				'user_id'	 => $user_id,
						// 				'title'	 	 => $data['title'],
						// 				'message'	 =>	$noti_message,
						// 				'is_send'	=> 1,
						// 				'created_at' => date("Y-m-d H:i:s"),
						// 				'updated_at' => date("Y-m-d H:i:s"),
						// 			)
						// 		);
						// 	}
						// }
						//End send notifcation to Replaced game
                        // StreekGames::where('streek_id',$streek_id)->delete();
						// foreach($formData['streek_games'] as $game_id) {
						// 	$obj 				= new StreekGames;
						// 	$obj->streek_id		= $streek_id;
						// 	$obj->game_id		= $game_id;
						// 	$obj->save();
						// }
					}
				}
				if($streek_id){
					if(isset($formData['data']) && !empty($formData['data'])) {
						StreekPayout::where('streek_id',$streek_id)->delete();
						foreach($formData['data'] as $form_documents) {
							$obj 					= new StreekPayout;
							$obj->streek_id		= $streek_id;
							if(isset($form_documents['position']) && !empty($form_documents['position'])){
								$position	=	$form_documents["position"];
									$obj->position		=	$position;
							}
							if(isset($form_documents['amount'])  && !empty($form_documents['amount'])){
								$obj->amount			= $form_documents['amount'];
							}
							$obj->save();
						}
					}
				}
				if(!$streek_id){
					Session::flash('error', trans("Something went wrong.")); 
					return Redirect::back()->withInput();
				}
				Session::flash('success',trans($this->sectionNameSingular." has been updated successfully"));
				return Redirect::route($this->model.".index");
			}
		}
	}// end update()
	 
	/**
	* Function for update Currency  status
	*
	* @param $modelId as id of Currency 
	* @param $modelStatus as status of Currency 
	*
	* @return redirect page. 
	*/	
	public function delete($userId = 0){
		$userDetails	=	Streeks::find($userId); 
		if(empty($userDetails)) {
			return Redirect::route($this->model.".index");
		}
		if($userId){
			$data = Streeks::where('id',$userId)->first();
			$data->delete();
			Session::flash('flash_notice',trans($this->sectionNameSingular." has been removed successfully")); 
		}
		return Redirect::back();
	}// end delete()
	
	public function view($modelId = 0){
		$model	=	Streeks::where('id',"$modelId")->select('streeks.*')->first(); 
		if(empty($model)) {
			return Redirect::route($this->model.".index");
		}
		
		$Games = StreekGames::where('streek_id',$modelId)->pluck('game_id');
		
		if(!empty($Games)){
			$GamesDetails = Games::whereIn('id',$Games)->orderBy('end_time', 'Asc')->get();
		}else{
			$GamesDetails = array();
		}
		$GamesCount =StreekGames::where('streek_id',$modelId)->count('game_id');
		//dd($modelId);
		$paid_position =  DB::table('streeks_payout')->where('streek_id',$modelId)->get();
		$streek_participants = DB::table('streek_participant')
								->join('users','streek_participant.user_id',"=",'users.id')
								->where('streek_participant.streek_id',$modelId)
								->get();
		
		// $streek_participants = DB::table('streek_participant')
		// 			->join('users','streek_participant.streek_id',"=",'users.id')
		// 			->where('streek_participant.streek_id',$modelId)
		// 			->get();


		return  View::make("admin.$this->model.view",compact('model','GamesDetails','GamesCount','streek_participants','paid_position'));
	} // end view()
	
	public function moveStatus(){

		$streeksstatus = Streeks::where('status',1)->get();
		foreach($streeksstatus as $streeks){
			$id = $streeks->id;
			$publishDateTime = strtotime($streeks->publish_date_time);
			
			$current_date = strtotime(date('Y-m-d H:i:s'));
			  
			if($current_date  > $publishDateTime) {
				$streekupdate = Streeks::where('id',$streeks->id)->update(['status'=> 2]);
			}	
		}
		
	}

	public function moveStatusToActive(){
		$streeksstatus = Streeks::where('status',2)->get();
		foreach($streeksstatus as $streeks){


			$live_date_time = strtotime($streeks->live_date_time);
			$current_date = strtotime(date('Y-m-d H:i:s'));

			if($current_date  > $live_date_time) {
				$minimum_users = $streeks->minimum_users;
				$joined_user  = StreekParticipant::where('streek_id',$streeks->id)->count('id');

				if($minimum_users>$joined_user ){
					$status = 5;
				}else{
					$status = 3;
				}
				$streekupdate = Streeks::where('id',$streeks->id)->update(['status'=> $status]);
			}	
		}
		
	}
	/**
	 * Function for update ImageSlider page status
	 *
	 * @param $Id as id of ImageSlider page
	 * @param $Status as status of ImageSlider page
	 *
	 * @return redirect page. 
	 */


	public function addMorePayout(){
		$offset = $_POST['offset'];
		return  View::make("admin.$this->model.addMoreDetails", compact('offset' ,'offset'));
	} // end updateProjectStatus()

	public function deleteMorePayout(){
		$id = $_POST['id'];
		$output = 0;
		if($id){		
			$projectDetailModel					=	StreekPayout::where('id', '=', $id)->delete();
			$output = 1;
			//Session::flash('flash_notice',trans("Detail removed successfully")); 
		}
		echo $output;
		die;
		
	} // end updateProjectStatus()

	public function AddGame($game_id = 0,$streek_id=0){

		$obj 				= new StreekGames;
		$obj->streek_id		= $streek_id;
		$obj->game_id		= $game_id;
		$obj->save();


		if(!$obj->save()){
			Session::flash('error', trans("Something went wrong.")); 
			return Redirect::back();
		}else{
			Session::flash('success',trans("Game has been added successfully"));
			return Redirect::back();
		}
		
	}
	public function RemoveGame($game_id = 0,$streek_id=0){
		
		$deleteGame = StreekGames::where('streek_id',$streek_id)->where('game_id',$game_id);
		if($deleteGame){

			$game_name = Games::where('id',$game_id)->select('question')->first();
		
			$streeks_user =     DB::table('streeks_games')
			->join('streek_participant', 'streeks_games.streek_id', "=", 'streek_participant.streek_id')
			->where('streeks_games.game_id', $game_id)->pluck('streek_participant.user_id');
			
			$streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
							->where('is_verified', 1)
							->where('device_token', '!=', null)
							->whereIn('id', $streeks_user)->pluck('device_token');
			
			$streekName = Streeks::where('id',$streek_id)->select('name')->first();
			

			$image   = '';
			$message = $game_name['question'].' has changed in our '. $streekName->name .' Streek.  Please login immediately and make your new selection.';

			$data = array(
							'title'     => 'Game has been changed',
							'body'      => $message,
							"image"     => $image,
							'merchant'  => 'yes'
			);                    
			$this->send_push_notification($streek_users_tokens, 'web', $data);
		
			foreach ($streeks_user as $user_id){
				$this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $message, $image);
			}
			$deleteGame->delete();
		}
		
		if(!$deleteGame){
			Session::flash('error', trans("Something went wrong.")); 
			return Redirect::back();
		}else{
			Session::flash('success',trans("Game has been removed successfully"));
			return Redirect::back();
		}
	}


	
}// end BrandsController