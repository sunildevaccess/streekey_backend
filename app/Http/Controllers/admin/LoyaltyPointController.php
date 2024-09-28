<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\BaseController; 
use App\Model\ServiceFee;
use App\Model\LoyaltyPoint;
use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,Redirect,Request,Response,Session,URL,View,Validator;

/**
* LoyaltyPointController Controller
*
* Add your methods in the class below
*
*/
class LoyaltyPointController extends BaseController {

	public $model		=	'LoyaltyPoint';
	public $sectionName	=	'Loyalty Point';
	public $sectionNameSingular	=	'Loyalty Point';
	
	public function __construct() {
		parent::__construct();
		View::share('modelName',$this->model);
		View::share('sectionName',$this->sectionName);
		View::share('sectionNameSingular',$this->sectionNameSingular);
	}
	 
	/**
	* Function for display all State 
	*
	* @param null
	*
	* @return view page. 
	*/
	public function index(){	
		$id = Auth::user()->id;
		$moduleName = $this->CheckAccess($id);
		if (!in_array("Loyalty Point Management", $moduleName) &&  Auth::user()->user_role_id != SUPER_ADMIN_ROLE_ID){
			Session::flash('error', trans("Sorry, you don't have access to this.")); 
			return Redirect::back();
		}
		$DB							=	LoyaltyPoint::query();
//echo 'dsaa'; die;
		
		$searchVariable				=	array(); 
		$inputGet					=	Request::all();
		if((Request::all())){
			$searchData				=	Request::all();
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
					if($fieldName == "area_id"){
						$DB->where("service_fee.area_id",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "is_active"){
						$DB->where("service_fee.is_active",$fieldValue);
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		$DB->where("service_fee.is_deleted",0);
		$sortBy 					= 	(Request::get('sortBy')) ? Request::get('sortBy') : 'updated_at';
	    $order  					= 	(Request::get('order')) ? Request::get('order')   : 'DESC';
		$results 					= 	$DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
		$complete_string			=	Request::query();
		unset($complete_string["sortBy"]);
		unset($complete_string["order"]);
		$query_string				=	http_build_query($complete_string);
		$results->appends(Request::all())->render();
		//echo '<pre>'; print_r($results); die;
		$area_type_arr  =   Config::get('area_type_arr');
		return  View::make("admin.$this->model.index",compact('results','searchVariable','sortBy','order','query_string','area_type_arr'));
	}
	


/**
* Function for display page for edit ServiceFee
*
* @param $modelId id  of ServiceFee
*
* @return view page. 
*/
public function edit($modelId = 0){
	$model				=	LoyaltyPoint::find($modelId);
	if(empty($model)) {
		return Redirect::back();
	}

	return  View::make("admin.$this->model.edit",compact('model'));
} // end edit()


/**
* Function for update ServiceFee 
*
* @param $modelId as id of ServiceFee 
*
* @return redirect page. 
*/
function update($modelId){

	//echo 'ravi'; die;
	$model					=	LoyaltyPoint::findorFail($modelId);
	if(empty($model)) {
		return Redirect::back();
	}

	Request::replace($this->arrayStripTags(Request::all()));
	$thisData					=	Request::all();
	
	
	$validator = Validator::make(
		array(
			'point' 			=> Request::get('point'),
			'amount' 			=> Request::get('amount'),
		
		),
		array(
			'point' 			=> 'required|max:255',
			'amount' 			=> "required|numeric|regex:/^\s*(?=.*[1-9])\d*(?:\.\d{1,2})?\s*$/",
			//'description' 		=> 'required',
		)
		

	);
	
	if ($validator->fails()) {	
		return Redirect::back()
			->withErrors($validator)->withInput();
	}else{
		$obj = $model;
		$obj->amount   			= Request::get('amount');
		$obj->point   			= Request::get('point');
		$objSave				= $obj->save();
		if(!$objSave){
			
			Session::flash('error', trans("Something went wrong.")); 
			return Redirect::back();
		}else{
			Session::flash('success',trans($this->sectionNameSingular." has been Updated successfully"));
			return Redirect::back();
		}
	}
}// end update()


/**
* Function for mark a couse as deleted 
*
* @param $userId as id of couse
*
* @return redirect page. 
*/
public function delete($id = 0){
	$model	=	ServiceFee::find($id); 
	if(empty($model)) {
		return Redirect::back();
	}
	if($id){
		ServiceFee::where('id',$id)->update(array('is_deleted'=>1));
		Session::flash('flash_notice',trans($this->sectionNameSingular." has been removed successfully")); 
	}
	return Redirect::back();
} // end delete()


 
}// end CategoriesController
