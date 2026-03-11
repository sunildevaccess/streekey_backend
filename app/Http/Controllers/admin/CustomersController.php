<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\BaseController;
use App\Model\User;
use Pusher\Pusher;
use App\Model\Streeks;
use App\Model\Games;
use App\Model\StreekGames;
use App\Model\EmailTemplate;
use App\Model\EmailAction;
use App\Model\AdminHousingAmount;

use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,Redirect,Request,Response,Session,URL,View,Validator;

/**
* CustomersController Controller
*
* Add your methods in the class below
*
*/ 
class CustomersController extends BaseController {

	public $model		=	'Users';
	public $sectionName	=	'User'; 
	public $sectionNameSingular	=	'User';
	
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
		
		$id = Auth::user()->id;
		$moduleName = $this->CheckAccess($id);
		if (!in_array("User Management", $moduleName) &&  Auth::user()->user_role_id != SUPER_ADMIN_ROLE_ID){
			Session::flash('error', trans("Sorry, you don't have access to this.")); 
			return Redirect::back();
		}
		$DB					=	User::query();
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
				$DB->whereBetween('users.created_at', [$dateS." 00:00:00", $dateE." 23:59:59"]); 											
			}elseif(!empty($searchData['date_from'])){
				$dateS = $searchData['date_from'];
				$DB->where('users.created_at','>=' ,[$dateS." 00:00:00"]); 
			}elseif(!empty($searchData['date_to'])){
				$dateE = $searchData['date_to'];
				$DB->where('users.created_at','<=' ,[$dateE." 00:00:00"]); 						
			}
			
			foreach($searchData as $fieldName => $fieldValue){
				if($fieldValue != ""){
					if($fieldName == "first_name"){
					$DB->where("users.first_name",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "mobile_number"){
						$DB->where("users.mobile_number",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "email"){
						$DB->where("users.email",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "is_active"){
						$DB->where("users.is_active",$fieldValue);
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		$DB->where("is_deleted",0)->where("is_verified",1);
		$DB->where("user_role_id",Config::get('constants.user.CUSTOMER_ROLE_ID'));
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

		$total_holding = DB::table("users")->where("is_deleted",0)->where("is_verified",1)->where("user_role_id",CUSTOMER_ROLE_ID)->sum('amount');

		// echo "<pre>";
		// print_r(($results->toArray()));
		// echo "</pre>"; 
		// die;

		// $AdminHousingAmount = AdminHousingAmount::whereNotNull('streek_id')->sum('amount');

		$totals = AdminHousingAmount::select(
			DB::raw('SUM(amount) as total_amount'),
			DB::raw('SUM(COALESCE(admin_holding_coins, 0)) as total_coins')
		)->first();
		// echo $AdminHousingAmount; die;
  
		return  View::make("admin.$this->model.index",compact('results','searchVariable','sortBy','order','query_string','total_holding','totals'));
	}// end index()

	
	/**
	* Function for add new customer
	*
	* @param null
	*
	* @return view page. 
	*/
	public function add(){  
		return  View::make("admin.$this->model.add");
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
					'first_name'				=> 'required|max:55',
					'username'					=> 'required|max:55|unique:users',
					'last_name'					=> 'required|max:55',
					'email' 					=> 'required|max:255|email|unique:users|regex:/(.+)@(.+)\.(.+)/i',
					'mobile_number' 			=> 'required|min:10|regex:/^([0-9\s\-\+\(\)]*)$/|unique:users',
					'password'					=> 'required|min:8',
					'confirm_password'  		=> 'required|same:password',
				),
				array(
					"first_name.required"					=>	trans("The first name field is required."),
				)
			);
			$password 					= 	Request::get('password');
			if (preg_match('#[0-9]#', $password) && preg_match('#[a-zA-Z]#', $password) && preg_match('#[\W]#', $password)) {
				$correctPassword		=	md5($password);
			}else{
				$errors 				=	$validator->messages();
				$errors->add('password', trans("Password must have be a combination of numeric, alphabet and special characters."));
				return Redirect::back()->withErrors($errors)->withInput();
			}
			if ($validator->fails()){
				return Redirect::back()->withErrors($validator)->withInput();
			}else{ 
				$userUniqueId = generateUniqueUserCode();
				$obj 									=  new User;
				$validateString							=  md5(time() . Request::get('email'));
				$obj->validate_string					=  $validateString;					
				$obj->first_name 						=  Request::get('first_name');
				$first_name = Request::get("first_name");
				$last_name = Request::get("last_name");
				$fullname = $first_name. " " .$last_name;
				$obj->fullname							=  $fullname;
				$obj->username 							=  Request::get('username');

				// create random user id for users 
				$obj->user_id 							=  $userUniqueId;

				
				$obj->last_name 						=  Request::get('last_name');
				$obj->email 							=  Request::get('email');
				$obj->mobile_number 					=  Request::get('mobile_number');
				//$obj->password	 						= 	md5(Request::get('password'));
				$obj->password	 						= 	Hash::make(Request::get('password'));
				$obj->user_role_id						=  CUSTOMER_ROLE_ID;
				$obj->is_active							=  1;
				$obj->amount							=  0.00; 
				$obj->is_verified						=  1;
				$obj->save();
				$userId					=	$obj->id;
				if ($userId) {
					$referralCode = generateUniqueReferralCode($obj->first_name);

					DB::table('user_referral_codes')->insert([
						'user_id'       => $userId,
						'referral_code' => $referralCode,
						'is_expired' => 0,
						'created_at'    => now()
					]);
				}
				if(!$userId){
					Session::flash('error', trans("Something went wrong.")); 
					return Redirect::back()->withInput();
				}
				//mail email and password to new registered user
				$settingsEmail 			=	Config::get('Site.email');
				$full_name				= 	$obj->name; 
				$email					= 	$obj->email;
				$password				= 	Request::get('password');
				$route_url     			= 	URL::to('/login');
				$click_link   			=   $route_url;
				$emailActions			= 	EmailAction::where('action','=','user_registration_information')->get()->toArray();
				$emailTemplates			= 	EmailTemplate::where('action','=','user_registration_information')->get(array('name','subject','action','body'))->toArray();
				$cons 					= 	explode(',',$emailActions[0]['options']);
				$constants 				= 	array();
				foreach($cons as $key => $val){
					$constants[] 		= 	'{'.$val.'}';
				}
				$subject 				= 	$emailTemplates[0]['subject'];
				$rep_Array 				= 	array($full_name,$email,$obj->mobile_number,$email,$password); 
				$messageBody			= 	str_replace($constants, $rep_Array, $emailTemplates[0]['body']);
				$mail					= 	$this->sendMail($email,$full_name,$subject,$messageBody,$settingsEmail);	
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
	public function changeStatus($modelId = 0, $status = 0){ 
		if($status == 0){
			$statusMessage	=	trans($this->sectionNameSingular." has been deactivated successfully");
		}else{
			$statusMessage	=	trans($this->sectionNameSingular." has been activated successfully");
		}
		User::where('id',$modelId)->update(array('is_active'=>$status));
		Session::flash('flash_notice', $statusMessage); 
		return Redirect::back();
	}// end changeStatus()
	
	/**
	* Function for display page for edit customer
	*
	* @param $modelId id  of customer
	*
	* @return view page. 
	*/
	public function edit($modelId = 0){
		$model					=	User::findorFail($modelId);
		if(empty($model)) {
			return Redirect::back();
		}
		return  View::make("admin.$this->model.edit",compact('model'));
	} // end edit()
	
	
	/**
	* Function for update customer 
	*
	* @param $modelId as id of customer 
	*
	* @return redirect page. 
	*/
	function update($modelId){
		$model					=	User::findorFail($modelId);
		if(empty($model)) {
			return Redirect::back();
		}

		Request::replace($this->arrayStripTags(Request::all()));
		$formData						=	Request::all();
		if(!empty($formData)){
			$validator 					=	Validator::make(
				Request::all(),
				array(
					'first_name'				=> 'required|max:55',
					'last_name'					=> 'required|max:55',
					'email' 					=> "required|email|max:255|unique:users,email,$modelId|regex:/(.+)@(.+)\.(.+)/i",
					'mobile_number' 			=> "required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|unique:users,mobile_number,$modelId",
				),
				array(
					"name.required"					=>	trans("The name field is required."),
				)
			);
			if ($validator->fails()){
				return Redirect::back()->withErrors($validator)->withInput();
			}else{ 
				$obj 									=  $model;	
				$obj->first_name 						=  Request::get('first_name');
				$first_name 							= Request::get("first_name");
				$last_name 								= Request::get("last_name");
				$fullname 								= $first_name. " " .$last_name;
				$obj->fullname							=  $fullname;
			//	$obj->username 							=  Request::get('username');
				$obj->last_name 						=  Request::get('last_name');			
				$obj->email 							=  Request::get('email');
				$obj->mobile_number 					=  Request::get('mobile_number');
				$obj->save();
				$userId					=	$obj->id;
				if(!$userId){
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
		
		$userDetails	=	User::find($userId); 

		if($userDetails->amount > 0){
			Session::flash('error', trans("This account cannot be deleted because the user has an active balance.Please ensure the remaining balance is withdrawn or adjusted before deleting the account."));
			return Redirect::back();	
		}

		$activeStreekExists = DB::table('streek_participant as sp')
			->join('streeks as s', 's.id', '=', 'sp.streek_id')
			->where('sp.user_id', $userId)
			->whereIn('s.status', [2,3,4]) // change according to your status column
			->exists();

		if ($activeStreekExists) {
			Session::flash('error', trans("You cannot delete your account because you are part of an active streek."));
			return Redirect::back();
		}

		
		if(empty($userDetails)) {
			return Redirect::route($this->model.".index");
		}
		if($userId){
			// echo $userId; die;
			// $email 			=	'delete_'.$userId.'_'.$userDetails->email;		
			// $mobile_number 		=	'delete_'.$userId.'_'.$userDetails->mobile_number;
			// $username 		=	'delete_'.$userId.'_'.$userDetails->username;		
			$walletAmount = $userDetails->amount ?? 0;
			$userBalanceCoin = $userDetails->coins_balance ?? 0;

			if($userBalanceCoin > 0){

				$obj = new AdminHousingAmount;
				$obj->user_id = $userId; 
				// $obj->amount = $userDetails->amount;
				$obj->admin_holding_coins = $userDetails->coins_balance;
				$obj->reason = "User Deleted Account - Coins Transferred";
				$obj->save();
	
				DB::table('transactions')->insert([
					'user_id'        => $userId,
					'admin_id'       => 1,
					'coins'         => $userDetails->coins_balance,
					'status'         => 'done',
					'reason'         => 'User Deleted Account',
					'type'           => 'Deleted Account',
					'created_at'     => now(),
					'updated_at'     => now(),
				]);
			}

			
			User::where('id',$userId)->update(array('is_deleted'=>1,'is_active'=>0,'amount'=> 0, 'coins_balance'=> 0,'deleted_at' => now()));
			if ($walletAmount > 0 || $userBalanceCoin > 0) {
				$adminEmail 		= 	'streekey369@gmail.com';
				$subject = "User Deletion with Wallet Balance";
				$adminMessageBody = "
						Hello Admin, 
						The following user attempted to delete their account but still has $" . $walletAmount . " amount and " . $userBalanceCoin . " coins left in their wallet.

						Name: {$userDetails->fullname}
						User Name: {$userDetails->username}
						Email: {$userDetails->email}
						User ID: {$userDetails->user_id}

						Please take the necessary action.

						Thank you.
						";

				// Send email
				Mail::raw($adminMessageBody, function ($message) use ($adminEmail, $subject) {
					$message->to($adminEmail)
						->subject($subject);
				});
			}
			Session::flash('flash_notice',trans($this->sectionNameSingular." has been removed successfully")); 
		}
		return Redirect::back();
	}// end delete()

	public function view($modelId = 0){
		$model	=	User::where('id',"$modelId")->select('users.*')->first(); 
		$UserInvestAmount = DB::table('streek_participant')->where('user_id',$model->id)->sum('amount');
		$won_amount = DB::table('streek_participant')->where('user_id',$model->id)->sum('won_amount');
		
		if(empty($model)) {
			return Redirect::route($this->model.".index");
		}
		$Activestreeks = DB::table('streek_participant')
						->join('streeks','streek_participant.streek_id',"=",'streeks.id')
						 ->where('streek_participant.user_id',$model->id)
						// ->where('streek_participant.status',3)
						->orderBy('streeks.id', 'desc')
						->where('streeks.status',3)
						->get();
		$Historystreeks = DB::table('streek_participant')
							->join('streeks','streek_participant.streek_id',"=",'streeks.id')
							->where('streek_participant.user_id',$model->id)
							->whereNotIn('streeks.status',[3,1])
							->orderBy('streeks.id', 'desc')
							->get();

							// echo '<pre>'; print_r($model); die;
		return  View::make("admin.$this->model.view",compact('model','Activestreeks','Historystreeks','UserInvestAmount','won_amount'));
	} // end view()
	


	/**
	* Function for display admin Customer dashboard
	*
	* @param null
	*
	* @return view page. 
	*/
	public function showdashboard(){
		
		/* TOTAL CUSTOMER COUNT */
		$totalCustomerCount		=	User::where("user_role_id",FRONT_USER_ROLE_ID)
									->where('is_deleted',0)
									->count('id');

		/* TOTAL ACTIVE CUSTOMER COUNT */
		$totalActiveCustomerCount	=	User::where("user_role_id",FRONT_USER_ROLE_ID)
										->where('is_deleted',0)
										->where('is_active',1)
										->count('id');
		/* TOTAL INACTIVE CUSTOMER COUNT */							
		$totalInactiveCustomerCount	=	$totalCustomerCount - $totalActiveCustomerCount;
		/* LAST THREE CUSTOMERs */		
		$lastThreeCustomers		=	User::where("user_role_id",FRONT_USER_ROLE_ID)
										->where('is_deleted',0)
										->orderBy('created_at','DESC')
										->select("name","email","mobile_number",'id as user_id','is_active')
										->take(3)
										->get()
										->toArray();

	/*  THREE HIGHEST RATED CUSTOMERs */	
		$highestRatedCustomers		=	AmbulanceRideRating::groupBy("customer_id")
										->where("rating_by","driver")
										->leftJoin('users', 'users.id', '=', 'ambulance_ride_ratings.customer_id')
										->select(DB::raw("(AVG(ambulance_ride_ratings.rating)) as rating"),
										DB::raw("(select count(id) from ambulance_rides where customer_id=ambulance_ride_ratings.customer_id AND status='completed') as total_rides"),
										"users.name","users.email","users.mobile_number",'users.id as user_id')
										->orderBy(DB::raw("(select count(id) from ambulance_rides where customer_id=ambulance_ride_ratings.customer_id AND status='completed')"), 'DESC')
										->orderBy('ambulance_ride_ratings.rating', 'DESC')
										->take(3)
										->get()
										->toArray();
	/*  TOP THREE  RIDES CUSTOMERs */	
		$topThreeRidesCustomers		=	AmbulanceRideRating::groupBy("customer_id")
										->leftJoin('users', 'users.id', '=', 'ambulance_ride_ratings.customer_id')
										->select(DB::raw("(select count(id) from ambulance_rides where customer_id=ambulance_ride_ratings.customer_id AND status='completed') as total_rides"),
										"users.name","users.email","users.mobile_number",'users.id as user_id')
										->orderBy(DB::raw("(select count(id) from ambulance_rides where customer_id=ambulance_ride_ratings.customer_id AND status='completed')"), 'DESC')
										->take(3)
										->get()
										->toArray();

		$productiveCustomerCount	=	AmbulanceRide::groupBy("customer_id")
										->where("ambulance_rides.status","completed")
										->leftJoin('users', 'users.id', '=', 'ambulance_rides.customer_id')
										->select(DB::raw("(select count(id) from ambulance_rides where customer_id=users.id AND status='completed') as productive_count"))
										->first();

		$productiveCustomerCount	=	 (!empty($productiveCustomerCount->productive_count)) ? $productiveCustomerCount->productive_count : 0;
		
	 	$nonProductiveCustomerCount	=	$totalCustomerCount - $productiveCustomerCount;

		return  View::make('admin.AmbulanceCustomers.dashboard',compact('totalCustomerCount','totalActiveCustomerCount','totalInactiveCustomerCount','lastThreeCustomers','highestRatedCustomers','topThreeRidesCustomers','productiveCustomerCount','nonProductiveCustomerCount'));
	}
	public function detailActiveStreeks($id=0){
		$streeks = DB::table('streek_participant')
							->join('streeks','streek_participant.streek_id',"=",'streeks.id')
							->where('streek_participant.streek_id',$id)
							// ->where('streek_participant.status',3)
							->where('streeks.status',3)
							->first();


		$Games = StreekGames::where('streek_id',$id)->pluck('game_id');
		
		if(!empty($Games)){
			$GamesDetails = Games::whereIn('id',$Games)->get();
		}else{
			$GamesDetails = array();
		}


		return  View::make("admin.$this->model.detail_active_streeks",compact('streeks','GamesDetails'));
	}
	public function detailHistoryStreeks($id=0){
		
		$streeks = DB::table('streek_participant')
							->join('streeks','streek_participant.streek_id',"=",'streeks.id')
							->where('streek_participant.streek_id',$id)
							->whereNotIn('streeks.status',[3,1])
							->first();

							// echo '<pre>'; print_r($streeks); die;

		$Games = StreekGames::where('streek_id',$id)->pluck('game_id');
		
		if(!empty($Games)){
			$GamesDetails = Games::whereIn('id',$Games)->get();
		}else{
			$GamesDetails = array();
		}
		return  View::make("admin.$this->model.detail_history_streeks",compact('streeks','GamesDetails'));
	}

	public function deletedUsers(){
		$id = Auth::user()->id;
		$moduleName = $this->CheckAccess($id);
		if (!in_array("User Management", $moduleName) &&  Auth::user()->user_role_id != SUPER_ADMIN_ROLE_ID){
			Session::flash('error', trans("Sorry, you don't have access to this.")); 
			return Redirect::back();
		}
		$DB					=	User::query();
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
				$DB->whereBetween('users.created_at', [$dateS." 00:00:00", $dateE." 23:59:59"]); 											
			}elseif(!empty($searchData['date_from'])){
				$dateS = $searchData['date_from'];
				$DB->where('users.created_at','>=' ,[$dateS." 00:00:00"]); 
			}elseif(!empty($searchData['date_to'])){
				$dateE = $searchData['date_to'];
				$DB->where('users.created_at','<=' ,[$dateE." 00:00:00"]); 						
			}
			
			foreach($searchData as $fieldName => $fieldValue){
				if($fieldValue != ""){
					if($fieldName == "first_name"){
					$DB->where("users.first_name",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "mobile_number"){
						$DB->where("users.mobile_number",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "email"){
						$DB->where("users.email",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "is_active"){
						$DB->where("users.is_active",$fieldValue);
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		$DB->where("is_deleted",1)->where("is_verified",1);
		$DB->where("user_role_id",Config::get('constants.user.CUSTOMER_ROLE_ID'));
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

		$total_holding = DB::table("users")->where("is_deleted",0)->where("is_verified",1)->where("user_role_id",CUSTOMER_ROLE_ID)->sum('amount');

		// echo "<pre>";
		// print_r(($results->toArray()));
		// echo "</pre>"; 
		// die;

		// $AdminHousingAmount = AdminHousingAmount::whereNotNull('streek_id')->sum('amount');

		$totals = AdminHousingAmount::select(
			DB::raw('SUM(amount) as total_amount'),
			DB::raw('SUM(COALESCE(admin_holding_coins, 0)) as total_coins')
		)->first();
		// echo $AdminHousingAmount; die;

		return  View::make("admin.$this->model.deleted_users",compact('results','searchVariable','sortBy','order','query_string','total_holding','totals'));
	} 



	public function deletedView($modelId = 0){
		$model	=	User::where('id',"$modelId")->select('users.*')->first(); 
		$UserInvestAmount = DB::table('streek_participant')->where('user_id',$model->id)->sum('amount');
		$won_amount = DB::table('streek_participant')->where('user_id',$model->id)->sum('won_amount');
		
		if(empty($model)) {
			return Redirect::route($this->model.".index");
		}
		$Activestreeks = DB::table('streek_participant')
						->join('streeks','streek_participant.streek_id',"=",'streeks.id')
						 ->where('streek_participant.user_id',$model->id)
						// ->where('streek_participant.status',3)
						->orderBy('streeks.id', 'desc')
						->where('streeks.status',3)
						->get();
		$Historystreeks = DB::table('streek_participant')
							->join('streeks','streek_participant.streek_id',"=",'streeks.id')
							->where('streek_participant.user_id',$model->id)
							->whereNotIn('streeks.status',[3,1])
							->orderBy('streeks.id', 'desc')
							->get();
 
							// echo '<pre>'; print_r($model); die;
		return  View::make("admin.$this->model.deletd_view",compact('model','Activestreeks','Historystreeks','UserInvestAmount','won_amount'));
	} // end view()
	
}// end BrandsController