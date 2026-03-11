<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\BaseController;
use App\Model\Avatar;
use App\Model\Transaction;
use App\Model\TransactionHistory;
use App\Model\User;
use App\Model\PaymentRequest;
use App\Model\EmailTemplate;
use App\Model\EmailAction;
use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,Redirect,Request,Response,Session,URL,View,Validator;

/**
* PaymentController Controller
*
* Add your methods in the class below
*
*/
class PaymentController extends BaseController {


	public $model		=	'Payment';
	public $sectionName	=	'Payment';
	public $sectionNameSingular	=	'Payment';
	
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
		$DB					=	Transaction::query();
		$DB->leftJoin('users','users.id','=','payments.user_id')
		->leftJoin('transactions','transactions.transaction_id','=','payments.transaction_id')->select('payments.*','users.username as username','transactions.type as type','transactions.reason as transaction_reason'); 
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
				$DB->whereBetween('payments.created_at', [$dateS." 00:00:00", $dateE." 23:59:59"]); 											
			}elseif(!empty($searchData['date_from'])){
				$dateS = $searchData['date_from'];
				$DB->where('payments.created_at','>=' ,[$dateS." 00:00:00"]); 
			}elseif(!empty($searchData['date_to'])){
				$dateE = $searchData['date_to'];
				$DB->where('payments.created_at','<=' ,[$dateE." 00:00:00"]); 						
			}

			foreach($searchData as $fieldName => $fieldValue){
				if($fieldValue != ""){
					if($fieldName == "username"){
						$DB->where("users.username",'like','%'.$fieldValue.'%');
					}
					// if($fieldName == "question"){
					// 	$DB->where("avatars.question",'like','%'.$fieldValue.'%');
					// }
					// if($fieldName == "id"){
					// 	$DB->where("avatars.id",'like','%'.$fieldValue.'%');
					// }
					if($fieldName == "is_active"){
						$DB->where("avatars.is_active",$fieldValue);
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		
		
		 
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

		// pr($results->toArray()); die;
		return  View::make("admin.$this->model.index",compact('results','searchVariable','sortBy','order','query_string'));
	}// end index()

	/**
	* Function for display all Users 
	*
	* @param null
	*
	* @return view page. 
	*/
	public function TransactionHistory(){ 
		$DB					=	TransactionHistory::query();
		$DB->leftJoin('users','users.id','=','transactions.user_id')->select('transactions.*','users.username as username');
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
				$DB->whereBetween('transactions.created_at', [$dateS." 00:00:00", $dateE." 23:59:59"]); 											
			}elseif(!empty($searchData['date_from'])){
				$dateS = $searchData['date_from'];
				$DB->where('transactions.created_at','>=' ,[$dateS." 00:00:00"]); 
			}elseif(!empty($searchData['date_to'])){
				$dateE = $searchData['date_to'];
				$DB->where('transactions.created_at','<=' ,[$dateE." 00:00:00"]); 						
			}

			foreach($searchData as $fieldName => $fieldValue){
				if($fieldValue != ""){
					if($fieldName == "username"){
						$DB->where("users.username",'like','%'.$fieldValue.'%');
					}
					// if($fieldName == "question"){
					// 	$DB->where("avatars.question",'like','%'.$fieldValue.'%');
					// }
					// if($fieldName == "id"){
					// 	$DB->where("avatars.id",'like','%'.$fieldValue.'%');
					// }
					if($fieldName == "reason"){
						$DB->where("transactions.reason",$fieldValue);
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		// $DB->where('reason','!=','Join Streek');

		$DB->whereNotIn('reason',['Join Streek','Lost Streek','Won Streek']);
		
		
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

		//echo '<pre>'; print_r($results); die; 
		return  View::make("admin.$this->model.TransactionHistory",compact('results','searchVariable','sortBy','order','query_string'));
	}// end index()	

	public function withdraw_request(){
		try {
			$all_data = PaymentRequest::with('User')->whereHas('User', function ($query) {
				$query->whereNotNull('id');
			})->whereIn('status',[1,3])->orderBy('id','Desc')->paginate(Config::get("Reading.records_per_page"));
			return  View::make("admin.$this->model.withdrawRequest",compact('all_data'));
		} catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: '.$e->getMessage());
        }
	}
	
	public function withdraw_request_status($id = 0,$status =0){ 
		try {
			$payoutDetail = PaymentRequest::where('id',$id)->first();
			$merchantDetails=	User::where('id',$payoutDetail->user_id)->where('is_deleted',0)->first();
			if(!empty($merchantDetails) && $status == 2){
				$clientId  			=   env('PAYPAL_SANDBOX_API_CLIENT_ID');
				$secret     		=   env('PAYPAL_SANDBOX_API_CLIENT_SECRET');
				$paypalUrl   		=   'https://api-m.paypal.com';
		
				$receiverEmailId 	=	$merchantDetails->paypal_email;
				$paymentAmount 		= 	$payoutDetail->requested_amount;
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
				$jsresult = array('result'=>$result,'status_code' => $status_code); 
			
						
				// DB::table("payout_response")->insert(['event_id'=>$event_id,'type'=>$type,'invoice_number'=>$invoice_number,'unique_id'=>$uniqueId,'user_id'=>$user_id,'studio_id'=>$studio_id,'status_code'=>$status_code,'response'=>$result,'created_at'=>date("Y-m-d H:i:s"),'updated_at'=>date("Y-m-d H:i:s")]);
				// print_r($result);die;
				// return "success";
				// DB::table("payout_requests")->where('id',$reqId)->update(['status'=>'released']);	
				PaymentRequest::where('id',$id)->update(['status'=>2]);	
				$old_amount = User::where('id',$payoutDetail->user_id)->pluck('amount')->first();
				// $newAmount = $old_amount - $payoutDetail->requested_amount;
				$newAmount = $old_amount;
				User::where('id',$payoutDetail->user_id)->update(['amount'=>$newAmount]);	
				$date = date('Y/m/d H:i:s');

				// $adminCoins = DB::table('admin_housing_amount')
				// ->lockForUpdate()
				// ->sum('amount');

				DB::table('admin_housing_amount')->insert([
					'reason' => 'Withdraw Amount',
					'amount' => $payoutDetail->requested_amount,
					'created_at' => now(),
					'updated_at' => now(),
				]);		

				DB::table('transactions')->insert([
					'user_id' => $payoutDetail->user_id,
					'admin_id' => 1,
					'amount' => $payoutDetail->requested_amount,
					'type' => 'credit',
					'reason' => 'Withdraw Amount',
					'status' => 'success',
					'created_at' => now(),
					'updated_at' => now(),
				]);

				DB::table('transactions')->insert(
					array(
						'user_id'          =>  $payoutDetail->user_id, 
						'amount'           =>  $payoutDetail->requested_amount,
						'status'           =>  'released',
						'reason'           =>  'Withdrawal To Account',
						'type'             =>  'Withdraw',
						'transaction_id'   =>  !empty(Request::input('transaction_id'))?Request::input('transaction_id'):'',
						'created_at'       =>  $date,
						'updated_at'       =>  $date,
					)
				);
			}elseif(!empty($merchantDetails) && $status == 3){
				$currentAmount = PaymentRequest::where('user_id',$payoutDetail->user_id)->where('status',1)->sum('requested_amount');;
				// pr($currentAmount); die;
				$old_amount = User::where('id',$payoutDetail->user_id)->value('amount');
				$amount = $currentAmount + $old_amount;
				// echo $amount; die;
				DB::table('transactions')->insert(
					array(
						'user_id'          =>  $payoutDetail->user_id, 
						'amount'           =>  $currentAmount,
						'admin_id' 		   =>  1,
						'status'           =>  'return',
						'reason'           =>  'Admin Reject Withdrawal Request',
						'type'             =>  'Withdraw',
						'transaction_id'   =>  !empty(Request::input('transaction_id'))?Request::input('transaction_id'):'',
						'created_at'       =>  $date,
						'updated_at'       =>  $date,
					)
				);
				User::where('id',$payoutDetail->user_id)->update(['amount'=>$amount]);	
				PaymentRequest::where('id',$id)->update(['status'=>3]);	
			}elseif(!empty($merchantDetails) && $status == 4){
				PaymentRequest::where('id',$id)->update(['status'=>4]);	
			}
            return redirect()->back()->with('success', 'User amount withdrawal successfully');
		} catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: '.$e->getMessage());
        }
	}


	public function JoinStreekTransactionHistory(){
		$DB					=	TransactionHistory::query();
		$DB->leftJoin('users','users.id','=','transactions.user_id')->select('transactions.*','users.username as username');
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
				$DB->whereBetween('transactions.created_at', [$dateS." 00:00:00", $dateE." 23:59:59"]); 											
			}elseif(!empty($searchData['date_from'])){
				$dateS = $searchData['date_from'];
				$DB->where('transactions.created_at','>=' ,[$dateS." 00:00:00"]); 
			}elseif(!empty($searchData['date_to'])){
				$dateE = $searchData['date_to'];
				$DB->where('transactions.created_at','<=' ,[$dateE." 00:00:00"]); 						
			}

			foreach($searchData as $fieldName => $fieldValue){
				if($fieldValue != ""){
					if($fieldName == "username"){
						$DB->where("users.username",'like','%'.$fieldValue.'%');
					}
					// if($fieldName == "question"){
					// 	$DB->where("avatars.question",'like','%'.$fieldValue.'%');
					// }
					// if($fieldName == "id"){
					// 	$DB->where("avatars.id",'like','%'.$fieldValue.'%');
					// }
					if($fieldName == "is_active"){
						$DB->where("avatars.is_active",$fieldValue);
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		
		$DB->where('reason','Join Streek');
		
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
		return  View::make("admin.$this->model.JoinStreekTransactionHistory",compact('results','searchVariable','sortBy','order','query_string'));
	}
}// end BrandsController
