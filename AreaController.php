<?php
namespace App\Http\Controllers\vendor;
use App\Http\Controllers\BaseController; 
use App\Model\VendorArea;
use App\Model\StateDescription;
use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,Redirect,Request,Response,Session,URL,View,Validator;

/**
* AreaController Controller
*
* Add your methods in the class below
*
*/
class AreaController extends BaseController {

	public $model		=	'Area';
	public $sectionName	=	'Area';
	public $sectionNameSingular	=	'Area';
	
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
		// $moduleName = $this->CheckAccess($id);
		// if (!in_array("Area & Zone Management", $moduleName) &&  Auth::user()->user_role_id != SUPER_vendor_ROLE_ID){
		// 	Session::flash('error', trans("Sorry, you don't have access to this.")); 
		// 	return Redirect::back();
		// }


		$DB							=	VendorArea::query();
		$searchVariable				=	array(); 
		$inputGet					=	Input::get();
		if((Input::get())){
			$searchData				=	Input::get();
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
						$DB->where("vendor_areas.area_id",'like','%'.$fieldValue.'%');
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		$DB->where("vendor_areas.vendor_id",Auth::user()->id)
		->where("vendor_areas.is_deleted",0)
		->leftjoin('areas','areas.id','=','vendor_areas.area_id')
		->leftjoin('cities','cities.id','=','vendor_areas.city_id')
		->select('vendor_areas.*','cities.city as city_id','areas.area as area_id');

		$sortBy 					= 	(Input::get('sortBy')) ? Input::get('sortBy') : 'updated_at';
	    $order  					= 	(Input::get('order')) ? Input::get('order')   : 'DESC';
		$results 					= 	$DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
		$complete_string			=	Input::query();
		unset($complete_string["sortBy"]);
		unset($complete_string["order"]);
		$query_string				=	http_build_query($complete_string);
		$results->appends(Input::all())->render();
		//echo '<pre>'; print_r($results); die;
		return  View::make("vendor.$this->model.index",compact('results','searchVariable','sortBy','order','query_string'));
	}
	
	/**
	* Function for add new State
	*
	* @param null
	*
	* @return view page. 
	*/
	public function add(){  

		$cities   = DB::table("cities")->pluck('city','id')->toArray();
	//	echo '<pre>'; print_r($cities); die;
		return  View::make("vendor.$this->model.add",compact('cities'));
	}// end add()


		/**
	* Function for get Area By Ajax
	*
	* @param null
	*
	* @return view page. 
	*/
	public function getAreaByAjax(){  
		$thisData	=	Input::all();
		$city 		= $thisData['city_id'];

		if(!empty($city)){
			$areas   	= DB::table("areas")->where('city_id',$city)->pluck('area','id')->toArray();

		}else{
			$areas = array();
		}
		return response()->json($areas);
	}// end add()
	
/**
* Function for save new Area
*
* @param null
*
* @return redirect page. 
*/
function save(){
	Input::replace($this->arrayStripTags(Input::all()));
	$thisData					=	Input::all();
	//echo '<pre>'; print_r($thisData); die;
	
	$validator = Validator::make(
		$thisData,
		array(
			'area_id' 			=> 'required',
			'city_id' 			=> 'required',
			'delivery_eta' 			=> 'required',
			//'description' 		=> 'required',
		)
		

	);
	
	if ($validator->fails()) {	
		return Redirect::back()
			->withErrors($validator)->withInput();
	}else{
		$obj = new VendorArea;
		$obj->area_id   			= Input::get('area_id');
		$obj->city_id   			= Input::get('city_id');
		$obj->eta   			= Input::get('delivery_eta');
		$obj->vendor_id   			= Auth::user()->id;
		$objSave				= $obj->save();
		if(!$objSave){
			
			Session::flash('error', trans("Something went wrong.")); 
			return Redirect::route("VendorArea.index");
		}else{
			Session::flash('success',trans($this->sectionNameSingular." has been added successfully"));
			return Redirect::route("VendorArea.index");
		}
	}
}//end save()

/**
* Function for update status
*
* @param $modelId as id of area 
* @param $status as status of area 
*
* @return redirect page. 
*/	
public function changeStatus($modelId = 0, $status = 0){ 
	if($status == 0){
		$statusMessage	=	trans($this->sectionNameSingular." has been deactivated successfully");
	}else{
		$statusMessage	=	trans($this->sectionNameSingular." has been activated successfully");
	}

	VendorArea::where('id',$modelId)->update(array('is_active'=>$status));
	Session::flash('flash_notice', $statusMessage); 
	return Redirect::back();
}// end changeStatus()

/**
* Function for display page for edit area
*
* @param $modelId id  of area
*
* @return view page. 
*/
public function edit($modelId = 0){
	$model				=	VendorArea::find($modelId);
	if(empty($model)) {
		return Redirect::route($this->model.".index");
	}
	$cities   = DB::table("cities")->pluck('city','id')->toArray();

	$areas   	= DB::table("areas")->where('city_id',$model->city_id)->pluck('area','id')->toArray();

	return  View::make("vendor.$this->model.edit",compact('model','cities','areas'));
} // end edit()


/**
* Function for update area 
*
* @param $modelId as id of area 
*
* @return redirect page. 
*/
function update($modelId){
	$model					=	VendorArea::findorFail($modelId);
	if(empty($model)) {
		return Redirect::back();
	}

	Input::replace($this->arrayStripTags(Input::all()));
	$thisData					=	Input::all();
	//echo '<pre>'; print_r($thisData); die;
	
	$validator = Validator::make(
		$thisData,
		array(
			'area_id' 			=> 'required',
			'city_id' 			=> 'required',
			'delivery_eta' 			=> 'required',
			//'description' 		=> 'required',
		)
		

	);
	
	if ($validator->fails()) {	
		return Redirect::back()
			->withErrors($validator)->withInput();
	}else{
		$obj = $model;
		$obj->area_id   			= Input::get('area_id');
		$obj->city_id   			= Input::get('city_id');
		$obj->eta   			= Input::get('delivery_eta');
		$objSave				= $obj->save();
		if(!$objSave){
			
			Session::flash('error', trans("Something went wrong.")); 
			return Redirect::route("VendorArea.index");
		}else{
			Session::flash('success',trans($this->sectionNameSingular." has been Updated successfully"));
			return Redirect::route("VendorArea.index");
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
	$model	=	VendorArea::find($id); 
	if(empty($model)) {
		return Redirect::back();
	}
	if($id){
		VendorArea::where('id',$id)->update(array('is_deleted'=>1));
		Session::flash('flash_notice',trans($this->sectionNameSingular." has been removed successfully")); 
	}
	return Redirect::back();
} // end delete()


 
}// end CategoriesController
