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
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, Redirect, Request, Response, Session, URL, View, Validator;
use Carbon\Carbon;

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


	public function Payment($user_id)
	{
		if (Request::isMethod('post')) {
			$response = [];
			$PaymentData = Request::all();
			$affiliateCode = Request::input('affiliate_code');
			$affiliate = null;
			$userBonus = 0;
			$partnerBonus = 0;

			// Step 1: Validate affiliate code and fetch partner details
			if (!empty($affiliateCode)) {
				$affiliate = DB::table('affiliate_partners')
					->where('code', $affiliateCode)
					->where('status', 1)
					->first();
					
				if ($affiliate) {

					// New CHECK: Has user used this code before?
					$alreadyUsed = DB::table('payments')
					->where('user_id', $user_id)
					->where('affiliate_code', $affiliateCode)
					->exists();
					if ($alreadyUsed) {
						// Respond with error and exit
						$response["status"] = 0;
						$response["message"] = "Limit exceeded. You have already used this affiliate code.";
						echo json_encode($response);
						exit();
					}

					// Choose logic based on commission type
					$commissionAmount = 0;
					if ($affiliate->commission_type == 'percentage') {
						$commissionAmount = (Request::input('total_amount') * $affiliate->commission_value) / 100;
					} else if ($affiliate->commission_type == 'fixed') {
						$commissionAmount = $affiliate->commission_value;
					} else if ($affiliate->commission_type == 'per_user') {
						$commissionAmount = $affiliate->commission_value; // e.g. fixed per referral
					}
					$partnerBonus = $commissionAmount;
					$userBonus = $affiliate->coins_bonus ?? 0;
				}else {
					$response["status"] = 0;
					$response["message"] = "Invalid Code.";
					echo json_encode($response);
					exit(); // stop execution if invalid code
				}
			}

			$User = User::find($user_id);
			$UserAmount = $User->amount;
			$UserCoins = $User->coins_balance;

			// Add deposited money to main wallet
			$User->amount = $UserAmount + Request::input('total_amount');
			// Add coin bonus (from affiliate) to separate balance
			$User->coins_balance = $UserCoins + $userBonus;
			$User->save();

			if (!empty($PaymentData)) {
				// Save payment info (include affiliate code for audit)
				$obj = new Payment;
				$obj->user_id = $user_id;
				$obj->amount = Request::input('total_amount');
				$obj->total_amount = $User->amount;
				$obj->status = Request::input('status');
				$obj->transaction_id = Request::input('transaction_id');
				$obj->affiliate_code = $affiliateCode; // Store used affiliate code
				$obj->save();

				$date = now();

				// Save transaction record (audit)
				DB::table('transactions')->insert([
					'user_id' => $user_id,
					'amount' => Request::input('total_amount'),
					'status' => Request::input('status'),
					'reason' => 'Deposit From Account',
					'type' => 'Deposit', 
					'transaction_id' => Request::input('transaction_id'),
					'affiliate_id' => $affiliate->id ?? null,
					'affiliate_code' => $affiliate->code ?? null,
					'affiliate_user_bonus' => $userBonus,
					'affiliate_partner_bonus' => $partnerBonus,
					'created_at' => $date,
					'updated_at' => $date,
				]);

				// Update affiliate stats if valid code was used
				if ($affiliate && $partnerBonus > 0) {
					// Increment affiliate partner's commission
					DB::table('affiliate_partners')
						->where('id', $affiliate->id)
						->increment('total_earned', $partnerBonus);

					// Increment referral count
					DB::table('affiliate_partners')
						->where('id', $affiliate->id)
						->increment('total_referrals', 1);
				}

				$response["status"] = 1;
				$response["message"] = "success";
			} else {
				$response["status"] = 0;
				$response["message"] = "Error";
			}

			echo json_encode($response);
			exit(); 
		} else {
			return view::make('front/streeks/payment');
		}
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
		// pr($formdata); die;
		// dd($formdata);
		$user = Auth::user();
		if (!empty($formdata['amount'])) {
			if ($formdata['amount'] < $user->amount) {
				$responce = array();

				$obj 		= new PaymentRequest;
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
}// end BrandsController