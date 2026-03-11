<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\BaseController;
use App\Model\User;
use App\Model\BankDetail;
use App\Model\Payment;
use App\Model\TransactionHistory;
use App\Model\AdminHousingAmount;
use App\Model\AffiliatePartners;
use App\Model\StreekPayout;
use mjanssen\BreadcrumbsBundle\Breadcrumbs as Breadcrumb;
use Carbon\Carbon;
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, mongoDate, Redirect, Request, Response, Session, URL, View, Validator;

/**
 * AdminDashBoard Controller
 *
 * Add your methods in the class below
 *
 * This file will render views\admin\dashboard
 */
class AdminDashboardController extends BaseController
{

	public $model = 'All Transaction';
    public $sectionName = 'All Amount History';
    public $sectionNameSingular = 'All Amount History';
    public function __construct(){
        parent::__construct();
        View::share('modelName', $this->model);
        View::share('sectionName', $this->sectionName);
        View::share('sectionNameSingular', $this->sectionNameSingular);
    }
	/**
	 * Function for display admin dashboard
	 *
	 * @param null
	 *

	 * @return view page. 
	 */
	public function showdashboard()
	{
		// $streek_payout = StreekPayout::where('streek_id', 696)
        //         ->orderBy('position', 'asc')->sum('amount');
		// 		echo $streek_payout; die;
	// 	$setting = getReferralSettings();

	// 	 // 2️⃣ Check Referral Code
	// 	 $referral = DB::table('user_referral_codes')
	// 	 ->where('referral_code', 'ARJURNDG')
	// 	 ->first();
 
	// $today = Carbon::today()->format('Y-m-d');
	//  if ($referral) {
 
	// 	 $expireDate = $setting->referral_code_expire_time;
	// 	 echo $expireDate; die;
 
	// 	 if (!empty($expireDate) && $expireDate > $today) {
	// 		 return response()->json([
	// 			 'status' => 0,
	// 			 'message' => 'Referral code has expired.'
	// 		 ], 422);
	// 	 }
 
	// 	 return response()->json(['status' => 1]);
	//  }
		// $time = Config::get('Reading.referral_code_expire_time');
		// echo $time; die;
		$totalCustomers			=	DB::table("users")->where("is_deleted", 0)->where("user_role_id", CUSTOMER_ROLE_ID)->where("is_verified", 1)->count();
		$totalVendors				=	DB::table("users")->where("is_deleted", 0)->where("user_role_id", VENDOR_ROLE_ID)->count();
		$totalDrivers				=	DB::table("users")->where("is_deleted", 0)->where("user_role_id", DRIVER_ROLE_ID)->count();


		$totalActiveStreek = DB::table("streeks")->where('status', STREEK_ACTIVE_STATUS)->count();
		$totalPublishStreek = DB::table("streeks")->where('status', STREEK_PUBLISH_STATUS)->count();
		$totalPaymentCompleteStreek = DB::table("streeks")->where('status',STREEK_COMPELETE_STATUS)->count();
		// echo $totalPaymentCompleteStreek; die;
		// $totalActiveUsers	=	DB::table("users")->where("user_role_id",FRONT_USER_ROLE_ID)->where("is_deleted",0)->where("is_active",1)->count();
		//User Graph Data
		$totalGames						=	DB::table("games")->where("is_deleted", 0)->where("is_active", 1)->where('status',2)->count();
		$totalStreeks					=	DB::table("streeks")->count();

		$month							=	date('m');

		$year							=	date('Y');
		for ($i = 0; $i < 12; $i++) {
			$months[] 					=	date("Y-m", strtotime(date('Y-m-01') . " -$i months"));
		}

		$months							=	array_reverse($months);
		$num							=	0;
		$allUsers						=	array();
		$thisMothUsers					=	0; 
		for ($i = 1; $i <= 12; $i++) {
			$currentDateMonth = date('Y-' . $i . '-d');
			//echo $currentDateMonth;die;
			$data = ['month' => date('M', strtotime($currentDateMonth))];
			$data['new_accounts']	=	DB::table('users')->whereMonth('created_at', '=', $i)->where("user_role_id", CUSTOMER_ROLE_ID)->where("is_verified", 1)->where('is_deleted', '!=', 1)->count();
			$data['games']	=	DB::table('games')->whereMonth('created_at', '=', $i)->where("is_deleted", 0)->where("is_active", 1)->count();
			$data['streeks']	=	DB::table('streeks')->whereMonth('created_at', '=', $i)->count();
			$data['total_deposite'] = DB::table('transactions')->whereMonth('created_at', $i)->where('type', 'Deposit')->sum('amount');
			$data['total_withdraw'] = DB::table('transactions')->whereMonth('created_at', $i)->where('type', 'Withdrawal')->sum('amount');
			$allUsers[] = $data;
		}
		// foreach($months as $month){
		// 	$month_start_date			=	date('Y-m-01 00:00:00', strtotime($month));
		// 	$month_end_date				=	date('Y-m-t 23:59:59', strtotime($month));
		// 	$allUsers[$num]['month']	=	$months;
		// 	$allUsers[$num]['users']	=	DB::table('users')->where('MONTH(created_at)','=',$month_start_date)->where('created_at','<=',$month_end_date)->where('is_deleted','!=',1)->count();
		// 	$allUsers[$num]['users']	=	DB::table('users')->where('created_at','>=',$month_start_date)->where('created_at','<=',$month_end_date)->where('is_deleted','!=',1)->count();
		// 	if($month_start_date == date( 'Y-m-01 00:00:00', strtotime( 'first day of ' . date( 'F Y')))){
		// 		$thisMothUsers	=	$allUsers[$num]['users'];
		// 	}	
		// 	$num ++;
		// }

		// echo "<pre>"; print_r($data); die;


		$allUsers				=	json_encode($allUsers);
		$total_wallet_amount	=	User::sum('amount');
		$total_credit_amount	=	Payment::sum('amount');
		$total_transaction		=	TransactionHistory::sum('amount');

		$total_holding = DB::table("users")->where("is_deleted", 0)->where("is_verified", 1)->where("user_role_id", CUSTOMER_ROLE_ID)->sum('amount');
		return  View::make('admin.dashboard.dashboard', compact("totalCustomers", "totalVendors", "totalDrivers", "allUsers", 'months', 'totalGames', 'totalStreeks', 'total_wallet_amount', 'total_credit_amount', 'total_transaction', 'total_holding', 'totalActiveStreek', 'totalPublishStreek','totalPaymentCompleteStreek'));
	}
	/**
	 * Function for display admin account detail
	 *
	 * @param null
	 *
	 * @return view page. 
	 */
	public function myaccount()
	{
		return  View::make('admin.dashboard.myaccount');
	} // end myaccount()
	/**
	 * Function for display bank detail
	 *
	 * @param null
	 *
	 * @return view page. 
	 */
	public function bankdetail()
	{
		$userInfo = BankDetail::where('user_id', Auth::user()->id)->first();
		return  View::make('admin.dashboard.bankdetail', compact('userInfo'));
	} // end myaccount()
	/**


	 * Function for change_password
	 *
	 * @param null
	 *
	 * @return view page. 
	 */
	public function change_password()
	{
		return  View::make('admin.dashboard.change_password');
	} // end myaccount()
	/**
	 * Function for update admin account update
	 *
	 * @param null
	 *
	 * @return redirect page. 
	 */
	public function myaccountUpdate()
	{
		$thisData				=	Request::all();

		//print_r($thisData); die;
		Request::replace($this->arrayStripTags($thisData));
		$ValidationRule = array(
			'first_name' => 'required|max:55|Regex:/\A(?!.*[:;]-\))[ -~]+\z/',
			'last_name' => 'required|max:55|Regex:/\A(?!.*[:;]-\))[ -~]+\z/',
			'email' => 'required|email|max:255',
			'image' => 'image|mimes:jpeg,png,jpg|max:2048',
		);
		$validator 				= 	Validator::make(Request::all(), $ValidationRule);
		if ($validator->fails()) {
			return Redirect::to('admin/myaccount')
				->withErrors($validator)->withInput();
		} else {
			$user 				= 	User::find(Auth::user()->id);
			$user->email	 	= 	Request::get('email');
			$user->first_name			= Request::get('first_name');
			$user->last_name			= Request::get('last_name');

			if (Request::hasFile('image')) {
				$extension 	=	 Request::file('image')->getClientOriginalExtension();
				$fileName	=	time() . '-user.' . $extension;

				$folderName     	= 	strtoupper(date('M') . date('Y')) . "/";
				$folderPath			=	USER_IMAGE_ROOT_PATH . $folderName;
				if (!File::exists($folderPath)) {
					File::makeDirectory($folderPath, $mode = 0777, true);
				}
				if (Request::file('image')->move($folderPath, $fileName)) {
					$user->image	=	$folderName . $fileName;
				}
			}


			if ($user->save()) {
				return Redirect::intended('admin/myaccount')
					->with('success', 'Information updated successfully.');
			}
		}
	} // end myaccountUpdate()
	/**
	 * 
	 * Function for update admin bank detail update
	 *
	 * @param null
	 *
	 * @return redirect page. 
	 */
	public function bankdetailUpdate()
	{
		$thisData				=	Request::all();
		//dd($thisData);
		//print_r($thisData); die;
		Request::replace($this->arrayStripTags($thisData));
		$ValidationRule = array(
			'account_holder_name' => 'required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/',
			'bank_name' => 'required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/',
			'account_number' => 'required|numeric|regex:/^\s*(?=.*[1-9])\d*(?:\.\d{1,2})?\s*$/',
			'account_type' => 'required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/',
			'iban_number' => 'required|numeric|regex:/^\s*(?=.*[1-9])\d*(?:\.\d{1,2})?\s*$/',
		);
		$validator 				= 	Validator::make(Request::all(), $ValidationRule);
		if ($validator->fails()) {
			return Redirect::to('admin/bankdetail')
				->withErrors($validator)->withInput();
		} else {
			$user 						= 	BankDetail::where('user_id', Auth::user()->id)->first();
			$user->account_holder_name	= 	Request::get('account_holder_name');
			$user->bank_name			=   Request::get('bank_name');
			$user->account_number		=   Request::get('account_number');
			$user->account_type	 		= 	Request::get('account_type');
			$user->iban_number			=   Request::get('iban_number');

			if ($user->save()) {
				return Redirect::intended('admin/bankdetail')
					->with('success', 'Information updated successfully.');
			}
		}
	} // end bankdetails()
	/**
	 * Function for changedPassword
	 *
	 * @param null
	 *
	 * @return redirect page. 
	 */
	public function changedPassword()
	{
		$thisData				=	Request::all();
		Request::replace($this->arrayStripTags($thisData));
		$old_password    		= 	Request::get('old_password');
		$password         		= 	Request::get('new_password');
		$confirm_password 		= 	Request::get('confirm_password');
		Validator::extend('custom_password', function ($attribute, $value, $parameters) {
			if (preg_match('#[0-9]#', $value) && preg_match('#[a-zA-Z]#', $value) && preg_match('#[\W]#', $value)) {
				return true;
			} else {
				return false;
			}
		});
		$rules        		  	= 	array(
			'old_password' 		=>	'required|max:255',
			'new_password'		=>	'required|min:8|max:255|custom_password',
			'confirm_password'  =>	'required|max:255|same:new_password'
		);
		$validator 				= 	Validator::make(
			Request::all(),
			$rules,
			array(
				"new_password.custom_password"	=>	"Password must have combination of numeric, alphabet and special characters.",
			)
		);
		if ($validator->fails()) {
			return Redirect::to('admin/change-password')
				->withErrors($validator)->withInput();
		} else {
			$user 				= User::find(Auth::user()->id);
			$old_password 		= Request::get('old_password');
			$password 			= Request::get('new_password');
			$confirm_password 	= Request::get('confirm_password');
			if ($old_password != '') {
				if (!Hash::check($old_password, $user->password)) {
					/* return Redirect::intended('change-password')
						->with('error', 'Your old password is incorrect.');
						 */
					Session::flash('error', trans("Your old password is incorrect."));
					return Redirect::to('admin/change-password');
				}
			}
			if (!empty($old_password) && !empty($password) && !empty($confirm_password)) {
				if (Hash::check($old_password, $user->password)) {
					$user->password = Hash::make($password);
					// save the new password
					if ($user->save()) {
						Session::flash('success', trans("Password changed successfully."));
						return Redirect::to('admin/change-password');
					}
				} else {
					/* return Redirect::intended('change-password')
						->with('error', 'Your old password is incorrect.'); */
					Session::flash('error', trans("Your old password is incorrect."));
					return Redirect::to('admin/change-password');
				}
			} else {
				$user->username = $username;
				if ($user->save()) {
					Session::flash('success', trans("Password changed successfully."));
					return Redirect::to('admin/change-password');
					/* return Redirect::intended('change-password')
						->with('success', 'Password changed successfully.'); */
				}
			}
		}
	} // end myaccountUpdate()
	/* 
	* For User Listing Demo 
	*/
	public function usersListing()
	{
		return View::make('admin.user.user');
	}


	public function allTransactionDetails(){

		
		$total_holding_users = DB::table("users")->where("is_deleted",0)->where("is_verified",1)->where("user_role_id",CUSTOMER_ROLE_ID)->sum('amount');
		$total_holding_users_coins = DB::table("users")->where("is_deleted",0)->where("is_verified",1)->where("user_role_id",CUSTOMER_ROLE_ID)->sum('coins_balance');

		$totals = AdminHousingAmount::select(
			DB::raw('SUM(amount) as total_amount'),
			DB::raw('SUM(COALESCE(admin_holding_coins, 0)) as total_coins')
		)->first();

		$authUser = Auth::user();
		$adminTranscationHistory = TransactionHistory::with('users','streeks','affiliate')
						->whereIn('reason', [
							'Admin Self Debit',
							'Admin Withdrawal',
							'Admin Deposit',
							'Admin Coins Deposit',
							'Admin Coins Withdrawal',
							'Admin Self Deposit',
							'Admin Self Coins Deposit',
							'User Deleted Account',
							'Deposit Form Account',
							'Withdrawal To Account',
							'Deposit Bonus Issued',
							'Wallet Deposit',
							'Deposit Bonus',
							'Dedcuted for streek',
							'From Join Streek By Coins',
							'Streek Coins Balance',
							'Referral Bonus (Receiver)',
							'Referral Reward',
							'Bonus Pool Deduction',
							'Affiliate Bonus (Receiver)',          // ✅ NEW
							'Affiliate Commission Coins'  ,    // ✅ NEW
							'Affiliate Bonus Commission',
							'Referral Bonus Commission to referrer',
							'Commission',
							'Deducted for affiliate deposit',
							'Referral Deduction deposit',
							'Deduction deposit',
							'Withdraw Amount',
							'Referral Bonus Commission to user',
							'Deposit Commission to user',
							'Affiliate Bonus Commission to user',
							'Admin Reject Withdrawal Request'
						])
						->orderBy('created_at', 'DESC')
						->get();

		// pr($adminTranscationHistory->toArray()); die;
		return View::make('admin.Users.all_transaction_details',compact('total_holding_users','totals','total_holding_users_coins','authUser','adminTranscationHistory'));
	} 

	public function updateAdminCradit()
	{
		$id = Auth::user()->id;

		try {
			$inputGet = Request::all();

			$amount = $inputGet['cradit_bonus'] ?? $inputGet['debit_bonus'];
			$type   = $inputGet['type'] ?? 'credit'; // credit | debit

			// ✅ Validation
			if (empty($amount) || !is_numeric($amount) || $amount <= 0) {
				return redirect()->back()
					->with('error', 'Please enter a valid amount greater than 0.');
			}

			// ✅ Get Admin
			$admin = User::where('user_role_id', SUPER_ADMIN_ROLE_ID)
				->where('id', $id)
				->first();

			if (!$admin) {
				return redirect()->back()->with('error', 'Admin user not found.');
			}

			// ❌ Debit balance check
			if ($type === 'debit' && $admin->amount < $amount) {
				return redirect()->back()
					->with('error', 'Insufficient admin chip balance.');
			}

			DB::beginTransaction();

			$date = now();

			// ================================
			// CREDIT / DEBIT LOGIC
			// ================================
			if ($type === 'credit') {

				// ➕ CREDIT
				$admin->amount += $amount;

				DB::table('transactions')->insert([
					'user_id'        => $admin->id,
					'amount'         => $amount,
					'status'         => 'done',
					'reason'         => 'Admin Self Deposit',
					'type'           => 'Deposit',
					'transaction_id' => '',
					'created_at'     => $date,
					'updated_at'     => $date,
				]);

				DB::table('admin_housing_amount')->insert([
					'user_id'    => $admin->id,
					'amount'     => $amount,
					'reason'     => 'Admin Self Deposit',
					'created_at' => $date,
					'updated_at' => $date,
				]);
			} else {

				// ➖ DEBIT
				$admin->amount -= $amount;

				DB::table('transactions')->insert([
					'user_id'        => $admin->id,
					'amount'         => $amount,
					'status'         => 'done',
					'reason'         => 'Admin Self Debit',
					'type'           => 'Debit',
					'transaction_id' => '',
					'created_at'     => $date,
					'updated_at'     => $date,
				]);

				DB::table('admin_housing_amount')->insert([
					'user_id'    => $admin->id,
					'amount'     => -$amount, // 👈 important
					'reason'     => 'Admin Self Debit',
					'created_at' => $date,
					'updated_at' => $date,
				]);
			}

			$admin->save();
			DB::commit();

			return redirect()->back()
				->with('success', 'Admin credit updated successfully.');
		} catch (\Exception $e) {
			DB::rollBack();
			return redirect()->back()
				->with('error', 'Something went wrong: ' . $e->getMessage());
		}
	}


	public function updateAdminCraditCoins()
	{
		$id = Auth::user()->id;

		try {
			$inputGet = Request::all();
			$type = $inputGet['type'] ?? 'credit'; // credit | debit

			// ✅ Get correct amount based on type
			$cradit_bonus_coins = $type === 'credit'
				? ($inputGet['cradit_bonus_coins'] ?? 0)
				: ($inputGet['debit_bonus_coins'] ?? 0);

			// ✅ Validation
			if (empty($cradit_bonus_coins) || !is_numeric($cradit_bonus_coins) || $cradit_bonus_coins <= 0) {
				return redirect()->back()
					->with('error', 'Please enter a valid amount greater than 0.');
			}

			// ✅ Get Admin
			$admin = User::where('user_role_id', SUPER_ADMIN_ROLE_ID)
				->where('id', $id)
				->lockForUpdate()
				->first();

			if (!$admin) {
				return redirect()->back()->with('error', 'Admin user not found.');
			}

			// ❌ Debit balance check
			if ($type === 'debit' && $admin->coins_balance < $cradit_bonus_coins) {
				return redirect()->back()
					->with('error', 'Insufficient admin coin balance.');
			}

			DB::beginTransaction();
			$date = now();

			// ================================
			// CREDIT / DEBIT COINS
			// ================================
			if ($type === 'credit') {
				// ➕ CREDIT
				$admin->coins_balance += $cradit_bonus_coins;
			} else {
				// ➖ DEBIT
				$admin->coins_balance -= $cradit_bonus_coins;
			}

			$admin->save();

			// 🧾 Transactions Log
			DB::table('transactions')->insert([
				'user_id'               => $admin->id,
				'admin_deposite_coins'  => $cradit_bonus_coins,
				'status'                => 'done',
				'reason'                => $type === 'credit'
					? 'Admin Coins Credit'
					: 'Admin Coins Withdrawal',
				'type'                  => $type === 'credit'
					? 'Credit'
					: 'Coins Debit',
				'transaction_id'        => '',
				'created_at'            => $date,
				'updated_at'            => $date,
			]);

			// 🏦 Admin Housing Ledger (ALWAYS INSERT – NO DECREMENT)
			DB::table('admin_housing_amount')->insert([
				'user_id'              => $admin->id,
				'admin_holding_coins'  => $type === 'credit'
					? $cradit_bonus_coins
					: -$cradit_bonus_coins,
				'reason'               => $type === 'credit'
					? 'Admin Coins Deposit'
					: 'Admin Coins Withdrawal',
				'created_at'           => $date,
				'updated_at'           => $date,
			]);

			DB::commit();

			return redirect()->back()
				->with('success', 'Admin coin balance updated successfully.');
		} catch (\Exception $e) {
			DB::rollBack();
			return redirect()->back()
				->with('error', 'Something went wrong: ' . $e->getMessage());
		}
	}
	
} //end AdminDashBoardController()