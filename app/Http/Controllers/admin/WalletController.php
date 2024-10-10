<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\BaseController;
use App\Model\Avatar;
use App\Model\User;
use App\Model\EmailTemplate;
use App\Model\EmailAction;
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
					// if($fieldName == "name"){
					// 	$DB->where("avatars.name",'like','%'.$fieldValue.'%');
					// }
					// if($fieldName == "question"){
					// 	$DB->where("avatars.question",'like','%'.$fieldValue.'%');
					// }
					// if($fieldName == "id"){
					// 	$DB->where("avatars.id",'like','%'.$fieldValue.'%');
					// }
					if($fieldName == "fullname"){
						$DB->where("users.fullname",'like','%'.$fieldValue.'%');
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		$DB->where("is_deleted",0);
		$DB->where('is_verified',1);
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

		return  View::make("admin.$this->model.index",compact('results','searchVariable','sortBy','order','query_string'));
	}// end index()



	public function updateCradit(){ 
		try {
		
			$inputGet  =	Request::all();
		
			$amount    =   DB::table('users')->where('id',$inputGet['user_id'])->pluck('amount')->first();
			$cradit_bonus  = $inputGet['cradit_bonus'];	
			
			if(empty($cradit_bonus)){
				Session::flash('error',trans("Something went wrong.")); 
				return Redirect::back();
			}else{
				$new_amount = $cradit_bonus+$amount;
				User::where('id',$inputGet['user_id'])->update(array('amount'=>$new_amount));


				$date = date('Y/m/d H:i:s');

				DB::table('transactions')->insert(
					array(
							'user_id'     =>  $inputGet['user_id'], 
							'amount'      =>   $cradit_bonus,
							'status'      =>   'done',
							'reason'      =>  'Admin Deposit',
							'type'       =>  'Deposit',
							'transaction_id'   =>   '',
							'created_at'   =>   $date,
							'updated_at'   =>   $date,
					)
				);


				Session::flash('success',trans("Credit bonus has been added successfully")); 
				return Redirect::back();
			}
		} catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: '.$e->getMessage());
        }
	}
	
	public function updateDabit(){ 
		try {
				//code...
			
			$inputGet  =	Request::all();

			$amount    =   DB::table('users')->where('id',$inputGet['user_id'])->pluck('amount')->first();
			$dabit_bonus  = $inputGet['dabit_bonus'];	
			

			if($dabit_bonus>$amount){
				Session::flash('error',trans("Something went wrong.")); 
				return Redirect::back();
			}else{
				if(empty($dabit_bonus)){
					Session::flash('error',trans("Something went wrong.")); 
					return Redirect::back();
				}else{
					$new_amount = $amount-$dabit_bonus;
					User::where('id',$inputGet['user_id'])->update(array('amount'=>$new_amount));
					$date = date('Y/m/d H:i:s');

					DB::table('transactions')->insert(
						array(
								'user_id'     =>  $inputGet['user_id'], 
								'amount'      =>   $dabit_bonus,
								'status'      =>   'done',
								'reason'      =>  'Admin Withdrawal',
								'type'       =>  'Withdrawal',
								'transaction_id'   =>   '',
								'created_at'   =>   $date,
								'updated_at'   =>   $date,
						)
					);
					// $streek_users_tokens    =   DB::table('users')->where('id',$inputGet['user_id'])->pluck('token')->first();
					// $image		 	=	$streekdata->image;
					// $noti_message  	=	'$'.$dabit_bonus.'subtracted from your account.';
					// $data 			= 	array('title'=>'amount subtracted from your account','body'=>$noti_message,"image"=>$image,'merchant'=>'yes');
					// $this->send_push_notification($streek_users_tokens,'web',$data);



					Session::flash('success',trans("Amount has been subtracted successfully")); 
					return Redirect::back();
				}
			}
		} catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: '.$e->getMessage());
        }
	}
}// end BrandsController
