<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\BaseController;
use App\Model\AffiliatePartners;
use App\Model\EmailAction;
use App\Model\EmailTemplate;
use App\Model\Transaction;
use App\Model\TransactionHistory;
use Illuminate\Support\Str;  // Add this line
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Redirect, Request, Response, Session, URL, View, Validator;


class AffiliatePartnersController extends BaseController
{

	public $model		=	'AffiliatePartners';
	public $sectionName	=	'Affiliate Partners';
	public $sectionNameSingular  =  'AffiliatePartners';
	public function __construct()
	{
		parent::__construct();
		View::share('modelName', $this->model);
		View::share('sectionName', $this->sectionName);
		View::share('sectionNameSingular', $this->sectionNameSingular);
	}


	public function index()
	{
		$id = Auth::user()->id;
		if (Auth::user()->user_role_id != SUPER_ADMIN_ROLE_ID) {
			Session::flash('error', trans("Sorry, you don't have access to this."));
			return Redirect::back();
		}

		$DB							=	AffiliatePartners::query();
		$searchVariable				=	array();
		$inputGet					=	Request::all();
		if ((Request::all())) {
			$searchData				=	Request::all();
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
			foreach ($searchData as $fieldName => $fieldValue) {
				// echo $fieldName;
				
				if (!empty($fieldValue) && $fieldName != "paging") {
					if($fieldName == "status"){
						// echo 1; 
						$DB->where("affiliate_partners.status",$fieldValue);
					}
					$DB->where("$fieldName", 'like', '%' . $fieldValue . '%');
				}
				$searchVariable	=	array_merge($searchVariable, array($fieldName => $fieldValue));
			}
		}
		// echo "<pre>"; print_r($searchVariable); die;
		$sortBy 					= 	(Request::get('sortBy')) ? Request::get('sortBy') : 'created_at';
		$order  					= 	(Request::get('order')) ? Request::get('order')   : 'DESC';
		if (isset($inputGet['paging']) && !empty($inputGet['paging'])) {
			$result = $DB->orderBy($sortBy, $order)->paginate($inputGet['paging']);
		} else {
			$result = $DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
		}
		$complete_string			=	Request::query();
		unset($complete_string["sortBy"]);
		unset($complete_string["order"]);
		$query_string				=	http_build_query($complete_string);
		$result->appends(Request::all())->render();

		return View::make('admin.AffiliatePartners.index', compact('result', 'searchVariable', 'sortBy', 'order', 'query_string'));
	}


	public function add()
	{
		return View::make('admin.AffiliatePartners.add');
	}

	function save()
	{
		Request::replace($this->arrayStripTags(Request::all()));
		$request					=	Request::all();
		$validator = Validator::make(
			$request,
			array(
				'name'              => 'required|string|max:100',
				'email'             => 'required|email|max:150|unique:affiliate_partners,email',
				'phone'             => 'nullable|string|max:20',
				'commission_type'   => 'required|in:per_user,percentage,fixed',
				'commission_value'  => 'required|numeric|min:0',
				'coins_bonus'       => 'required|numeric|min:0',
			),
		);

		if ($validator->fails()) {
			return Redirect::back()->withErrors($validator)->withInput();
		} else {
			// pr($request); die;
			// ✅ Generate unique affiliate code (e.g. ABHI1234)
			$code = strtoupper(Str::slug(substr($request['name'], 0, 5))) . rand(100, 999);

			// ✅ Generate unique tracking link
			$uniqueLink = url('/register?aff=' . $code);
			// ✅ Create record
			$affiliate = new AffiliatePartners();
			$affiliate->name              = $request['name'];
			$affiliate->email             = $request['email'];
			$affiliate->phone             = $request['phone'];
			$affiliate->code              = $code;
			// $affiliate->unique_link       = $uniqueLink;
			$affiliate->commission_type   = $request['commission_type'];
			$affiliate->commission_value  = $request['commission_value'];
			$affiliate->status            = ACTIVE;
			$affiliate->total_referrals   = 0;
			$affiliate->total_earned      = 0.00;
			$affiliate->coins_bonus       = $request['coins_bonus'];


			if ($affiliate->save()) {
				$full_name          =  	$request['name'];
				$email		        =	$request['email'];
				$settingsEmail 		= 	Config::get('Site.email');
				$emailActions		= 	EmailAction::where('action', '=', 'affiliate_code')->get()->toArray();
				$emailTemplates		= 	EmailTemplate::where('action', '=', 'affiliate_code')->get(array('name', 'subject', 'action', 'body'))->toArray();
				$cons 				= 	explode(',', $emailActions[0]['options']);
				$constants 			= 	array();
				foreach ($cons as $key => $val) {
					$constants[] 	= '{' . $val . '}';
				}
				$subject 			= 	$emailTemplates[0]['subject'];
				$rep_Array 			= 	array($full_name, $affiliate->code);
				$messageBody		= 	str_replace($constants, $rep_Array, $emailTemplates[0]['body']);
				$mail				= 	$this->sendMail($email, $full_name, $subject, $messageBody, $settingsEmail);
			}
			if (!$affiliate) {
				Session::flash('error', trans("Something went wrong."));
				return Redirect::back()->withInput();
			} else {

				Session::flash('flash_notice', trans("Affiliate Partner added successfully. And Code has been send to partners email."));
				return redirect()->route('AffiliatePartners.index');
			}
		}
	}


	public function edit($id){
		$affiliate = AffiliatePartners::where('id', $id)->first();
		return View::make('admin.AffiliatePartners.edit', compact('affiliate'));
	}


	public function update($modelId){

		$model					=	AffiliatePartners::findorFail($modelId);
		if (empty($model)) {
			return Redirect::back();
		}
		Request::replace($this->arrayStripTags(Request::all()));
		$request					=	Request::all();
		$validator = Validator::make(
			$request,
			array(
				// 'name'              => 'required|string|max:100',
				// 'email'             => 'required|email|max:150|unique:affiliate_partners,email',
				// 'phone'             => 'nullable|string|max:20',
				'commission_type'   => 'required|in:per_user,percentage,fixed',
				'commission_value'  => 'required|numeric|min:0',
				'coins_bonus'       => 'required|numeric|min:0',
			),
		);

		if ($validator->fails()) {
			pr($validator->errors()->toArray()); die;
			return Redirect::back()->withErrors($validator)->withInput();
		} else {
			$affiliate = $model	;
			$affiliate->commission_type   = $request['commission_type'];
			$affiliate->commission_value  = $request['commission_value'];
			$affiliate->total_referrals   = 0;
			$affiliate->total_earned      = 0.00;
			$affiliate->coins_bonus       = $request['coins_bonus'];

			$affiliate = $affiliate->save();
			if (!$affiliate) {
				Session::flash('error', trans("Something went wrong."));
				return Redirect::route($this->model . ".index");
			} else {
				Session::flash('success', trans($this->sectionNameSingular . " has been updated successfully"));
				return Redirect::route($this->model . ".index");
			}
		}
	}


	public function changeStatus($modelId = 0, $status = 0)
	{
		if ($status == 0) {
			$statusMessage	=	trans($this->sectionNameSingular . " has been deactivated successfully");
		} else {
			$statusMessage	=	trans($this->sectionNameSingular . " has been activated successfully");
		}

		AffiliatePartners::where('id', $modelId)->update(array('status' => $status));
		Session::flash('flash_notice', $statusMessage);
		return Redirect::back();
	} // end changeStatus()


	public function AffiliateTransactionHistory($affiliateId){
		$DB					=	TransactionHistory::query();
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
					if($fieldName == "is_active"){
						$DB->where("avatars.is_active",$fieldValue);
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		$DB->whereNotNull('affiliate_code');
		$sortBy = (Request::get('sortBy')) ? Request::get('sortBy') : 'created_at';
	    $order  = (Request::get('order')) ? Request::get('order')   : 'DESC';
		$results = $DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
		$complete_string		=	Request::query();
		unset($complete_string["sortBy"]);
		unset($complete_string["order"]);
		$query_string			=	http_build_query($complete_string);
		$results->appends(Request::all())->render();
		// $result->appends(Request::all())->render();

		// echo "<pre>"; print_r($results); die;
		return View::make('admin.AffiliatePartners.transcation_index', compact('results', 'searchVariable', 'sortBy', 'order', 'query_string','affiliateId'));
	}


	public function view($affiliateId){
		//transactions
		$data = AffiliatePartners::with('transactions')->where('id', $affiliateId)->first();
		// echo "<pre>"; print_r($data); die;
		return View::make('admin.AffiliatePartners.view', compact('data'));
	}
}
