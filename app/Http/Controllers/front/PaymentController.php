<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\BaseController;
use App\Model\Streeks;
use App\Model\StreekGames;
use App\Model\Games;
use App\Model\EmailTemplate;
use App\Model\StreekParticipant;
use App\Model\EmailAction;
use App\Model\Answers;
use App\Model\Payment;
use App\Model\PaymentRequest;
use App\Model\User;
use App\Model\UserReferralCode;
use App\Model\AffiliatePartners;
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, Redirect, Request, Response, Session, URL, View, Validator;
use Carbon\Carbon;
use App\Model\CodeUsesHistory;

/**
 * AvatarController Controller
 *
 * Add your methods in the class below
 *
 */
class PaymentController extends BaseController
{
	private $client_id;
	private $secret_key;
	private $basic_token = null;

	public function __construct()
	{
		$this->client_id = env('PAYPAL_SANDBOX_API_CLIENT_ID');
		$this->secret_key = env('PAYPAL_SANDBOX_API_CLIENT_SECRET');

		// $this->basic_token ="QWJud1ZFc0JMZEk4QnMxZEx3RExuaThJSnh4OVJVcXZ5Z2poa3hyaVNrWWktYVhLWm10MURJQnJhUmVWcWZvWElWLXgybFR1UTJ4aEhMNnQ6RUE1S1c2TDRZbkRqX1VIWXlKaXpjT0NMN2kwUXNkRXdZTjl3SUZrcFVnUzRMT2hSTFQzSmlzQjdNZDNfVlRYdjhEZXRROGpERWFmcFZoM1Q=";
	}

	// public function Payment($user_id)
	// {

	// 	if (Request::isMethod('post')) {

	// 		$response = array();
	// 		$PaymentData = Request::all();
	// 		$UserAmount = User::where('id', $user_id)->pluck('amount')->first();
	// 		$UserTotalAmount = $UserAmount + Request::input('total_amount');
	// 		$updateTotalAmount = User::where('id', $user_id)->update(['amount' => $UserTotalAmount]);
	// 		if (!empty($PaymentData)) {
	// 			$obj 		=  new Payment;
	// 			$obj->user_id	= $user_id;
	// 			$obj->amount	= Request::input('total_amount');
	// 			$obj->total_amount	= $UserTotalAmount;
	// 			$obj->status	= Request::input('status');
	// 			$obj->transaction_id	= Request::input('transaction_id');
	// 			$obj->save();
	// 			$date = date('Y/m/d H:i:s');

	// 			DB::table('transactions')->insert(
	// 				array(
	// 					'user_id'     =>  $user_id,
	// 					'amount'      =>   Request::input('total_amount'),
	// 					'status'      =>   !empty(Request::input('status')) ? Request::input('status') : '',
	// 					'reason'      =>  'Deposit Form Account',
	// 					'type'       =>  'Deposit',
	// 					'transaction_id'   =>   !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
	// 					'created_at'   =>   $date,
	// 					'updated_at'   =>   $date,
	// 				)
	// 			);
	// 			$response["status"]		=	1;
	// 			$response["message"]	=	"success";
	// 		} else {
	// 			$response["status"]		=	0;
	// 			$response["message"]	=	"Error";
	// 		}

	// 		$response = json_encode($response);
	// 		echo $response;
	// 		exit();
	// 	} else {

	// 		return view::make('front/streeks/payment');   
	// 	}
	// }


	public function payment($user_id)
{
	if (!Request::isMethod('post')) {
		return View::make('front/streeks/payment');
	}

	$totalAmount   = (float) Request::input('total_amount');
	$enteredCode   = trim(Request::input('affiliate_code'));
	$paymentStatus = Request::input('status', 'success');
	$transactionId = Request::input('transaction_id', uniqid('TXN_'));

	if ($totalAmount <= 0) {
		return response()->json([
			'status' => 0,
			'message' => 'Invalid deposit amount.'
		], 422);
	}

	DB::beginTransaction();

	try {

		$user = User::lockForUpdate()->findOrFail($user_id);

		$coinPercentage = 0;
		$referrer = null;
		$affiliate = null;

		$userBonusCoins = 0;
		$referrerBonusCoins = 0;
		$affiliateCommissionCoins = 0;

		/*
		|--------------------------------------------------------------------------
		| 1️⃣ RESOLVE CODE
		|--------------------------------------------------------------------------
		*/

		if (!empty($enteredCode)) {

			// ✅ Check Affiliate First
			$affiliate = DB::table('affiliate_partners')
				->where('code', $enteredCode)
				->where('status', 1)
				->first();

				
			if ($affiliate) {
					
					// ✅ User gets FIXED coins_bonus
					$userBonusCoins = (int) ($affiliate->coins_bonus ?? 0);

				// echo $userBonusCoins; die;

				// ✅ Calculate commission amount (money logic)
				$commissionAmount = 0;

				if ($affiliate->commission_type === 'percentage') {
					$commissionAmount = ($totalAmount * $affiliate->commission_value) / 100;
				} else {
					$commissionAmount = $affiliate->commission_value;
				}

				// ✅ Convert commission money → coins
				$coinRate = 10; // 🔥 CHANGE IF NEEDED
				$affiliateCommissionCoins = floor($commissionAmount * 100) / 100;
				
				// echo $affiliateCommissionCoins; die;
			} else {

				// ✅ Check Referral
				$referral = UserReferralCode::where('referral_code', $enteredCode)->first();
				// pr($referral->user_id); die;

				if ($referral && $referral->user_id != $user_id) {

					$referrer = User::lockForUpdate()->find($referral->user_id);
					$setting = getReferralSettings();
					$coinPercentage = (int) $setting->referral_code_percent_user;
					$referrerPercentage = (int) $setting->referral_code_percent_referrer_user;

					$userBonusCoins = ($totalAmount * $coinPercentage) / 100;
					$referrerBonusCoins = ($totalAmount * $referrerPercentage) / 100;

					DB::table('user_referrals')->insert([
						'referral_code' => strtoupper($enteredCode),
						'referrer_user_id' => $referral->user_id,
						'referred_user_id' => $user_id,
						'created_at' => now()
					]);

				} else {

					// ✅ Check Deposit Code
					$depositCode = DB::table('deposite_codes')
						->where('code', $enteredCode)
						->where('status', 1)
						->first();

					if ($depositCode) {
						$coinPercentage = $depositCode->bouns_percentage;
						$userBonusCoins = ($totalAmount * $coinPercentage) / 100;
					} else {
						return response()->json([
							'status' => 0,
							'message' => 'Invalid code.'
						], 422);
					}
				}
			}
		}

		/*
		|--------------------------------------------------------------------------
		| 2️⃣ ADMIN BONUS POOL CHECK
		|--------------------------------------------------------------------------
		*/

		$totalAdminDeduction = $userBonusCoins + $referrerBonusCoins;

		// echo $totalAdminDeduction; die;

		if ($totalAdminDeduction > 0) {

			$adminCoins = DB::table('admin_housing_amount')
				->lockForUpdate()
				->sum('admin_holding_coins');

			if ($adminCoins < $totalAdminDeduction) {
				return response()->json([
					'status' => 0,
					'message' => 'Bonus pool exhausted.'
				], 422);
			}

			DB::table('admin_housing_amount')->insert([
				'reason' => 'Bonus Pool Deduction for referral',
				'admin_holding_coins' => -$totalAdminDeduction,
				'created_at' => now(),
				'updated_at' => now(),
			]);
		}

		/*
		|--------------------------------------------------------------------------
		| 🔥 NEW: ADMIN MONEY POOL CHECK (Deposit Amount)
		|--------------------------------------------------------------------------
		*/
		if($totalAmount > 0){

			$adminMoney = DB::table('admin_housing_amount')
			->lockForUpdate()
			->sum('amount'); // make sure this column exists

			if ($adminMoney < $totalAmount) {
				return response()->json([
					'status' => 0,
					'message' => 'Admin balance insufficient for deposit.'
				], 422);
			}

			// Deduct deposit money from admin pool
			DB::table('admin_housing_amount')->insert([
				'reason' => 'User Deposit Transfer',
				'amount' => -$totalAmount,
				'created_at' => now(),
				'updated_at' => now(),
			]);			
		}
		/*
		|--------------------------------------------------------------------------
		| 3️⃣ UPDATE USER BALANCE
		|--------------------------------------------------------------------------
		*/

		$user->amount += $totalAmount;
		$user->coins_balance += $userBonusCoins;
		$user->has_deposited = 1;
		$user->save();

		if ($referrer && $referrerBonusCoins > 0) {
			$referrer->coins_balance += $referrerBonusCoins;
			$referrer->save();
		}

		/*
		|--------------------------------------------------------------------------
		| 4️⃣ SAVE PAYMENT
		|--------------------------------------------------------------------------
		*/

		Payment::create([
			'user_id'        => $user_id,
			'amount'         => $totalAmount,
			'total_amount'   => $user->amount,
			'status'         => $paymentStatus,
			'transaction_id' => $transactionId,
			'affiliate_code' => $enteredCode,
		]);

		/*
		|--------------------------------------------------------------------------
		| 5️⃣ TRANSACTION LEDGER
		|--------------------------------------------------------------------------
		*/

		// Deposit Entry
		DB::table('transactions')->insert([
			'user_id'        => $user_id,
			'amount'         => $totalAmount,
			'type'           => 'Deposit',
			'reason'         => 'Wallet Deposit',
			'transaction_id' => $transactionId,
			'status'         => 'success',
			'created_at'     => now(),
			'updated_at'     => now(),
		]);


		DB::table('transactions')->insert([
			'user_id' => 1,
			'admin_id' => 1,
			'amount' => $totalAmount,
			'type' => 'withdraw',
			'reason' => $affiliate ? 'Deducted for affiliate deposit' :
						($referrer ? 'Referral Deduction deposit' : 'Deduction deposit'),
			'status' => 'success',
			'created_at' => now(),
			'updated_at' => now(),
		]);
		

		// User Bonus
		if ($userBonusCoins > 0) {
			DB::table('transactions')->insert([
				'user_id' => $user_id,
				'coins' => $userBonusCoins,
				'type' => 'Credit',
				'reason' => $affiliate ? 'Affiliate Bonus (Receiver)' :
							($referrer ? 'Referral Bonus (Receiver)' : 'Deposit Bonus'),
				'status' => 'success',
				'created_at' => now(),
				'updated_at' => now(),
			]);
		}

		// Referrer Bonus
		if ($referrerBonusCoins > 0) {
			DB::table('transactions')->insert([
				'user_id' => $referrer->id,
				'coins' => $referrerBonusCoins,
				'type' => 'Credit',
				'reason' => 'Referral Reward',
				'related_user_id' => $user_id,
				'status' => 'success',
				'created_at' => now(),
				'updated_at' => now(),
			]);
		}


		// referral deduction $totalAdminDeduction = $userBonusCoins + $referrerBonusCoins;
		DB::table('transactions')->insert([
			'user_id'        => 1,
			'admin_id'       => 1,
			'coins'         => $referrerBonusCoins,
			'type'           => 'withdraw',
			'reason' => $affiliate ? 'Affiliate Bonus Commission' :
							($referrer ? 'Referral Bonus Commission to referrer' : 'Deposit Commission'),
			'status'         => 'success',
			'created_at'     => now(),
			'updated_at'     => now(),
		]);


		// referral deduction 
		DB::table('transactions')->insert([
			'user_id'        => 1,
			'admin_id'       => 1,
			'coins'         => $userBonusCoins,
			'type'           => 'withdraw',
			'reason' => $affiliate ? 'Affiliate Bonus Commission to user' :
							($referrer ? 'Referral Bonus Commission to user' : 'Deposit Commission to user'),
			'status'         => 'success',
			'created_at'     => now(),
			'updated_at'     => now(),
		]);

		// ✅ Affiliate Commission (COINS ONLY — SINGLE BLOCK)
		if ($affiliate && $affiliateCommissionCoins > 0) {

			  // Optional total earned update
			  DB::table('affiliate_partners')
			  ->where('id', $affiliate->id)
			  ->increment('total_earned', $affiliateCommissionCoins);
		}

		/* ================================
		   5️⃣ CODE USAGE TRACKING (NEW)
		================================ */

		if ($enteredCode) {

			DB::table('code_usage_histories')->insert([
				'code' => $enteredCode,
				'code_type' => $affiliate ? 'affiliate' : ($referrer ? 'referral' : 'deposit'),
				'used_by_user_id' => $user_id,
				'code_owner_id' => $affiliate ? $affiliate->id : ($referrer ? $referrer->id : null),
				'user_bonus' => $userBonusCoins,
				'owner_bonus' => $referrerBonusCoins + $affiliateCommissionCoins,
				'deposit_amount' => $totalAmount,
				'created_at' => now(),
				'updated_at' => now(),
			]);
		}

		DB::commit();

		return response()->json([
			'status' => 1,
			'message' => 'Payment successful.'
		]);

	} catch (\Exception $e) {

		DB::rollBack();

		\Log::error('Payment Error', [
			'user_id' => $user_id,
			'error' => $e->getMessage()
		]);

		return response()->json([
			'status' => 0,
			'message' => 'Something went wrong.'
		], 500);
	};
}







	public function PaymentSuccess()
	{
		Session::flash('success', trans("Successfully added amount to your wallet."));
		return view::make('front/streeks/payment-success');
	}
	public function PaymentError()
	{

		return view::make('front/streeks/payment-error');
	}


	public function AddPayment()
	{
		$PaymentData = Request::all();
		$user_id = Auth::user()->id;
		$UserAmount = Auth::User()->amount;
		$UserTotalAmount = $UserAmount + Request::input('total_amount');
		$updateTotalAmount = User::where('id', $user_id)->update(['amount' => $UserTotalAmount]);
		if (!empty($PaymentData)) {
			$obj 		=  new Payment;
			$obj->user_id	= Request::input('user_id');
			$obj->amount	= Request::input('total_amount');
			$obj->total_amount	= $UserTotalAmount;
			$obj->status	= Request::input('status');
			$obj->transaction_id	= Request::input('transaction_id');
			$obj->save();

			$date = date('Y/m/d H:i:s');
			DB::table('transactions')->insert(
				array(
					'user_id'     =>   Request::input('user_id'),
					'amount'   =>   Request::input('total_amount'),
					'status'   =>   !empty(Request::input('status')) ? Request::input('status') : '',
					'reason'   =>  'Deposit Form Account',
					'type'   =>  'Deposit',
					'transaction_id'   =>   !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
					'created_at'   =>   $date,
					'updated_at'   =>   $date,
				)
			);


			$response["status"]		=	1;
			$response["message"]	=	"success";
		} else {
			$response["status"]		=	0;
			$response["message"]	=	"Error";
		}
		return json_encode($response);
	}
	// 	public function AppPayment($user_id){

	// 	$PaymentData = Request::all();

	// 	$UserAmount = Auth::User()->amount;
	// 	$UserTotalAmount = $UserAmount+ Request::input('total_amount');
	// 	$updateTotalAmount = User::where('id',$user_id)->update(['amount'=> $UserTotalAmount]);	
	// 	if(!empty($PaymentData)){
	// 		$obj 		=  new Payment;
	// 		$obj->user_id	= Request::input('user_id');
	// 		$obj->amount	= Request::input('total_amount');
	// 		$obj->total_amount	= $UserTotalAmount;	
	// 		$obj->status	= Request::input('status');
	// 		$obj->transaction_id	= Request::input('transaction_id');
	// 		$obj->save();
	// 		$response["status"]		=	1;
	// 		$response["message"]	=	"success";
	// 	}else{
	// 		$response["status"]		=	0;
	// 		$response["message"]	=	"Error";
	// 	}
	// 	return json_encode($response);
	// }

	/**
	 * Function for display all  
	 *
	 * @param null
	 *
	 * @return view page. 
	 */
	public function index(Request $request)
	{
		$DB						=	PayoutRequest::query()
			->leftJoin('users', 'payout_requests.merchant_id', 'users.id')
			->where("users.user_role_id", VENDOR_ROLE_ID);
		$searchVariable			=	array();
		$inputGet				=	$request->all();
		if ($request->all()) {
			$searchData			=	$request->all();
			unset($searchData['display']);
			unset($searchData['_token']);

			if (isset($searchData['order'])) {
				unset($searchData['order']);
			}
			if (isset($searchData['sortBy'])) {
				unset($searchData['sortBy']);
			}
			if (isset($searchData['page'])) {
				unset($searchData['page']);
			}
			if ((!empty($searchData['date_from'])) && (!empty($searchData['date_to']))) {
				$dateS 			= 	$searchData['date_from'];
				$dateE 			= 	$searchData['date_to'];
				$DB->whereBetween('payout_requests.updated_at', [$dateS . " 00:00:00", $dateE . " 23:59:59"]);
			} elseif (!empty($searchData['date_from'])) {
				$dateS 			= 	$searchData['date_from'];
				$DB->where('payout_requests.updated_at', '>=', [$dateS . " 00:00:00"]);
			} elseif (!empty($searchData['date_to'])) {
				$dateE 			= 	$searchData['date_to'];
				$DB->where('payout_requests.updated_at', '<=', [$dateE . " 00:00:00"]);
			}
			foreach ($searchData as $fieldName => $fieldValue) {
				if ($fieldValue != "") {
					if ($fieldName == "title") {
						$DB->where("payout_requests.title", 'like', '%' . $fieldValue . '%');
					}
					if ($fieldName == "merchant_name") {
						$DB->where("users.name", $fieldValue);
					}
				}
				$searchVariable	=	array_merge($searchVariable, array($fieldName => $fieldValue));
			}
		}
		$sortBy 		= 	($request->input('sortBy')) ? $request->input('sortBy') : 'payout_requests.updated_at';
		$order  		= 	($request->input('order')) ? $request->input('order')   : 'DESC';
		$results 		= 	$DB->select('payout_requests.*', 'users.name as merchant_name')
			->orderBy($sortBy, $order)
			->paginate(Config::get("Reading.records_per_page"));

		$complete_string =	$request->query();
		unset($complete_string["sortBy"]);
		unset($complete_string["order"]);
		$query_string	=	http_build_query($complete_string);
		$results->appends($inputGet)->render();



		return View::make("admin.$this->model.index", compact('results', 'searchVariable', 'sortBy', 'order', 'query_string'));
	} // end index()

	public function withdrawPaymentView($user_id)
	{
		$data = User::find($user_id);
		session(['user_id' => $user_id]);
		return view::make('front/streeks/withdraw', compact('data'));
	}

	public function paypalVerify(Request $request)
	{
		try {
			$query = Request::all();
			$user_id = session('user_id');
			$tokenResponse = $this->get_connect_access_token($query['code']);

			$tokenObject = json_decode($tokenResponse, true);

			$userInfoResponse = $this->get_paypal_user_info($tokenObject['access_token']);
			$userInfo = json_decode($userInfoResponse, true);
			if (isset($userInfo['error']) && !empty(isset($userInfo['error']))) {
				Session::flash('error', "Something went wrong.");
				return redirect('withdraw-payment-view/' . $user_id);
			}
			$data = DB::table('users')->where('id', $user_id)->update(array(
				'paypal_email' => $userInfo['emails']['0']['value']
			));
			return redirect('withdraw-success');
		} catch (\Exception $e) {
			return redirect('withdraw-error');
		}
		return json_encode($response);
	}
	public function withdrawSuccess()
	{
		Session::flash('success', trans("PayPal email verification has been done successfully."));
		return view::make('front/streeks/withdraw-success');
	}
	public function withdrawError()
	{
		Session::flash('error', trans("Something went wrong."));
		return view::make('front/streeks/withdraw-error');
	}
	public function get_connect_access_token($authorise_code)
	{
		$this->basic_token = "QWJ4N2hwZDZTRlNkT0lrWVVlTGppUkZhTnFLMW5aSjBpYlk3ZzR2eUNqME8wMUxfYjlZWVJIY0FmSW1JZTZRdWdpTDhOWTYzU2hqUVRaWHU6RUJxVHNXNVpDYVpxR3NKWVZRV2FYRkRjazhYTDBWRVA1OG5GVGVKNkVxNnJXSk1kOWtmLU44WkxYTXUyamloeXFqbUFWRnYzWnpYWi01dlQ=";
		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => 'https://api.paypal.com/v1/oauth2/token',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => 'grant_type=authorization_code&code=' . $authorise_code,
			CURLOPT_HTTPHEADER => array(
				'Authorization: Basic ' . $this->basic_token,
				'Content-Type: application/x-www-form-urlencoded'
			),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		return $response;
	}

	public function get_paypal_user_info($token)
	{
		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => 'https://api.paypal.com/v1/identity/oauth2/userinfo?schema=paypalv1.1',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET',
			CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json',
				'Authorization: Bearer ' . $token
			),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		return $response;
	}

	public function withdrawPayment(Request $request)
	{
		$formdata = Request::all();
	
		$user = Auth::user();
		if (!empty($formdata['amount'])) {
			if ($formdata['amount'] < $user->amount) {
				$responce = array();

				$old_amount = User::where('id',$user->id)->pluck('amount')->first();
				$newAmount = $old_amount - $formdata['amount'];
				User::where('id',$user->id)->update(['amount'=>$newAmount]);	
				// User::where('id',$user->id)->update(['amount' => 0]);

				$obj 		       						=  new PaymentRequest;
				$obj->user_id							=  $user->id;
				$obj->email								=  $user->email;
				$obj->requested_amount					=  $formdata['amount'];
				$obj->status							=  1;

				if ($obj->save()) {
					$userData = User::find($user->id);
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
					$response["status"]		=	1;
					$response["message"]	=	"Amount request send to admin successfully";
				} else {
					$response["status"]		=	0;
					$response["message"]	=	"Something went wrong";
				}
			} else {
				$response["status"]		=	0;
				$response["message"]	=	"Something went wrong";
			}
		} else {
			$response["status"]		=	0;
			$response["message"]	=	"You don't have enough balance";
		}

		return json_encode($response);
	} 


	public function validateAffiliate(Request $request)
{
	$query = Request::all();
    $code = $query['affiliate_code'];
	$setting = getReferralSettings();

    if (empty($code)) {
        return response()->json(['status' => 1]); // optional field
    }

    $today = Carbon::today()->format('Y-m-d');

    // 1️⃣ Check Affiliate Partner
    $affiliate = DB::table('affiliate_partners')
        ->where('code', $code)
        ->where('status', 1)
        ->first();

    if ($affiliate) {

        if (!empty($affiliate->end_date) && $affiliate->end_date < $today) {
            return response()->json([
                'status' => 0,
                'message' => 'Affiliate code has expired.'
            ], 422);
        }

        return response()->json(['status' => 1]);
    }

    // 2️⃣ Check Referral Code
    $referral = DB::table('user_referral_codes')
        ->where('referral_code', $code)
        ->first();

    if ($referral) {

        $expireDate = $setting->referral_code_expire_time;

		if (!empty($expireDate) && $expireDate < $today) {
            return response()->json([
                'status' => 0,
                'message' => 'Referral code has expired.'
            ], 422);
        }

        return response()->json(['status' => 1]);
    }

    // 3️⃣ Check Deposit Code
    $depositCode = DB::table('deposite_codes')
        ->where('code', $code)
        ->where('status', 1)
        ->first();

    if ($depositCode) {

        if (!empty($depositCode->end_date) && $depositCode->end_date < $today) {
            return response()->json([
                'status' => 0,
                'message' => 'Deposit code has expired.'
            ], 422);
        }

        return response()->json(['status' => 1]);
    }

    // ❌ If none matched
    return response()->json([
        'status' => 0,
        'message' => 'Invalid code.'
    ], 422);
}

}// end BrandsController