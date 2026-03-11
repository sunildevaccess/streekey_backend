<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\BaseController;
use App\Model\Avatar;
use App\Model\User;
use App\Model\EmailTemplate;
use App\Model\EmailAction;
use App\Model\AdminHousingAmount;
use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,Redirect,Request,Response,Session,URL,View,Validator;

/**
* TransactionController Controller
*
* Add your methods in the class below
*
*/
class WalletController extends BaseController {


	public $model		=	'Wallet';
	public $sectionName	=	'Wallet';
	public $sectionNameSingular	=	'Wallet';
	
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
			foreach($searchData as $fieldName => $fieldValue){
				if($fieldValue != ""){
					if($fieldName == "status"){
						if($fieldValue == "is_deleted"){
							$DB->where("users.is_deleted",1);
						}else{
							$DB->where("users.is_active",$fieldValue)->where("users.is_deleted",0);
						}
					}
					if($fieldName == "fullname"){
						$DB->where("users.fullname",'like','%'.$fieldValue.'%');
					} else if($fieldName == "username"){
						$DB->where("users.username",'like','%'.$fieldValue.'%');
					} else if($fieldName == "email"){
						$DB->where("users.email",'like','%'.$fieldValue.'%');
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		// $DB->where("is_deleted",0);
		// $DB->where('is_verified',1);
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

		// // echo "<pre>"; print_r($results->toArray()); die;
		// $AdminHousingAmount = AdminHousingAmount::whereNotNull('streek_id')->sum('amount');
		$totals = AdminHousingAmount::select(
			DB::raw('SUM(amount) as total_amount'),
			DB::raw('SUM(COALESCE(admin_holding_coins, 0)) as total_coins')
		)->first();

		// echo "<pre>"; print_r($totals->toArray()); die;
		$total_holding = DB::table("users")->where("is_deleted", 0)->where("is_verified", 1)->where("user_role_id", CUSTOMER_ROLE_ID)->sum('amount');
		
		return  View::make("admin.$this->model.index",compact('results','searchVariable','sortBy','order','query_string','total_holding','totals'));
	}// end index()  
 


	public function updateCradit()
	{
		try {
			$inputGet  = Request::all();
			// echo "<pre>"; print_r($inputGet); die;
			$userIds = explode(',', $inputGet['user_id']);
			$cradit_bonus  = $inputGet['cradit_bonus'];
			$cradit_bonus_coins  = $inputGet['cradit_bonus_coins'];
 
			// echo $cradit_bonus; die;
			if (
				(empty($cradit_bonus) || !is_numeric($cradit_bonus) || $cradit_bonus <= 0) &&
				(empty($cradit_bonus_coins) || !is_numeric($cradit_bonus_coins) || $cradit_bonus_coins <= 0)
			) {
				Session::flash('error', trans("Please enter a valid bonus amount or coin value greater than 0."));
				return Redirect::back();
			}

			// $adminHousingAmount = AdminHousingAmount::select(DB::raw('SUM(amount) as total_amount'));
			$date = date('Y/m/d H:i:s');

			foreach ($userIds as $userId) {
				$user = User::find($userId);

				if ($user) {
					// Update credit bonus (amount)
					if (!empty($cradit_bonus) && is_numeric($cradit_bonus) && $cradit_bonus > 0) {
						$user->amount += $cradit_bonus;

						DB::table('admin_housing_amount')->insert([
							'user_id'    => $user->id,
							'amount'     => -$cradit_bonus, // 🔻 ADMIN BALANCE DECREASE
							'reason'     => 'Admin Wallet Transfer to User',
							'created_at' => now(),
							'updated_at' => now(),
						]);
						// Log transaction for amount
						DB::table('transactions')->insert([
							'user_id'        => $userId,
							'admin_id'       => 1,
							'amount'         => $cradit_bonus,
							'status'         => 'done',
							'reason'         => 'Admin Deposit',
							'type'           => 'Deposit',
							'transaction_id' => '',
							'created_at'     => $date,
							'updated_at'     => $date,
						]);
					}
					// Update credit bonus coins
					if (!empty($cradit_bonus_coins) && is_numeric($cradit_bonus_coins) && $cradit_bonus_coins > 0) {
						$user->coins_balance += $cradit_bonus_coins;

						DB::table('admin_housing_amount')->insert([
							'user_id'              => $user->id,
							'admin_holding_coins'  => -$cradit_bonus_coins, // 🔻 ADMIN COINS DECREASE
							'reason'               => 'Admin Coins Transfer to User',
							'created_at'           => now(),
							'updated_at'           => now(),
						]);
						// Log transaction for coins (customize if you want a separate record)
						DB::table('transactions')->insert([
							'user_id'        => $userId,
							'admin_id'       => 1,
							'coins'         => $cradit_bonus_coins,
							'status'         => 'done',
							'reason'         => 'Admin Coins Deposit',
							'type'           => 'Deposit',
							'transaction_id' => '',
							'created_at'     => $date,
							'updated_at'     => $date,
						]);
					}
					$user->save();
				}
			}

			Session::flash('success', trans("Credit bonus has been added successfully."));
			return Redirect::back();
		} catch (\Exception $e) {
			return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
		}
	}
	
	// public function updateDabit(){ 
	// 	try {
	// 			//code...
			
	// 		$inputGet  =	Request::all();

	// 		$amount    =   DB::table('users')->where('id',$inputGet['user_id'])->pluck('amount')->first();
	// 		$dabit_bonus  = $inputGet['dabit_bonus'];	
			
	// 		if (!is_numeric($dabit_bonus) || $dabit_bonus <= 0) {
	// 			Session::flash('error', trans("Please enter a valid amount greater than 0."));
	// 			return Redirect::back();
	// 		}

	// 		if($dabit_bonus>$amount){
	// 			Session::flash('error',trans("This user does not have enough balance.")); 
	// 			return Redirect::back();
	// 		}else{
	// 			// if(empty($dabit_bonus)){
	// 			// 	Session::flash('error',trans("Something went wrong.")); 
	// 			// 	return Redirect::back();
	// 			// }else{
	// 				$new_amount = $amount-$dabit_bonus;
	// 				User::where('id',$inputGet['user_id'])->update(array('amount'=>$new_amount));
	// 				$date = date('Y/m/d H:i:s');

	// 				DB::table('transactions')->insert(
	// 					array(
	// 							'user_id'     =>  $inputGet['user_id'], 
	// 							'amount'      =>   $dabit_bonus,
	// 							'status'      =>   'done',
	// 							'reason'      =>  'Admin Withdrawal',
	// 							'type'        =>  'Withdrawal',
	// 							'transaction_id'   =>   '', 
	// 							'created_at'   =>   $date,
	// 							'updated_at'   =>   $date,
	// 					)
	// 				);
	// 				// $streek_users_tokens    =   DB::table('users')->where('id',$inputGet['user_id'])->pluck('token')->first();
	// 				// $image		 	=	$streekdata->image;
	// 				// $noti_message  	=	'$'.$dabit_bonus.'subtracted from your account.';
	// 				// $data 			= 	array('title'=>'amount subtracted from your account','body'=>$noti_message,"image"=>$image,'merchant'=>'yes');
	// 				// $this->send_push_notification($streek_users_tokens,'web',$data);

	// 				Session::flash('success',trans("Amount has been subtracted successfully")); 
	// 				return Redirect::back();
	// 			// }
	// 		}
	// 	} catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'Something went wrong: '.$e->getMessage());
    //     }
	// }
	public function updateDabit()
	{
		try {
			$input = Request::all();
			// echo "<pre>"; print_r($input); die;
			$userIds = explode(',', $input['user_id']);
			$dabit_bonus = $input['dabit_bonus'];
			$dabit_bonus_coins = $input['dabit_bonus_coins'];

			if (
				(empty($dabit_bonus) || !is_numeric($dabit_bonus) || $dabit_bonus <= 0)
				&&
				(empty($dabit_bonus_coins) || !is_numeric($dabit_bonus_coins) || $dabit_bonus_coins <= 0)
			) {
				return redirect()->back()->with('error', "Please enter a valid debit amount or coin value greater than 0.");
			}

			foreach ($userIds as $userId) {
				$user = User::find($userId);

				if (!$user) continue;

				// Debit wallet amount if applicable
				if (!empty($dabit_bonus) && is_numeric($dabit_bonus) && $dabit_bonus > 0) {
					if ($user->amount < $dabit_bonus) {
						return redirect()->back()
							->with('error', "User {$user->username} does not have enough wallet balance.");
					}
					$user->decrement('amount', $dabit_bonus); // Use decrement for atomic update [web:2]
					DB::table('transactions')->insert([
						'user_id'        => $user->id,
						'admin_id'       => 1,
						'amount'         => $dabit_bonus,
						'status'         => 'done',
						'reason'         => 'Admin Withdrawal',
						'type'           => 'Withdrawal',
						'transaction_id' => '',
						'created_at'     => now(),
						'updated_at'     => now(),
					]);
					DB::table('admin_housing_amount')->insert([
						'user_id'    => $user->id,
						'amount'     => $dabit_bonus,
						'reason'     => 'Admin Withdrawal', 
					]);
				}
	
				// Debit coins if applicable
				if (!empty($dabit_bonus_coins) && is_numeric($dabit_bonus_coins) && $dabit_bonus_coins > 0) {
					if ($user->coins_balance < $dabit_bonus_coins) {
						return redirect()->back()
							->with('error', "User {$user->username} does not have enough coins balance.");
					}
					$user->decrement('coins_balance', $dabit_bonus_coins); // Use decrement [web:2]
					DB::table('transactions')->insert([
						'user_id'        => $user->id,
						'admin_id'       => 1,
						'admin_deposite_coins'         => $dabit_bonus_coins,
						'status'         => 'done',
						'reason'         => 'Admin Coins Withdrawal',
						'type'           => 'Coins Withdrawal',
						'transaction_id' => '',
						'created_at'     => now(),
						'updated_at'     => now(),
					]);
					DB::table('admin_housing_amount')->insert([
						'user_id'    => $user->id,
						'admin_holding_coins'     => $dabit_bonus_coins,
						'reason'     => 'Admin Coins Withdrawal',
					]);
				}
				$user->save();
			}

			return redirect()->back()->with('success', trans("Amount has been subtracted successfully."));
		} catch (\Exception $e) {
			return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
		}
	}
	
}// end BrandsController
