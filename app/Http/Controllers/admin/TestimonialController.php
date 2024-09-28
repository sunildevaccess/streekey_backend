<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\BaseController;
use App\Model\Testimonial;
use App\Model\EmailTemplate;
use App\Model\EmailAction;
use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,Redirect,Request,Response,Session,URL,View,Validator;

/**
* AvatarController Controller
*
* Add your methods in the class below
*
*/
class TestimonialController extends BaseController {

	public $model		=	'Testimonial';
	public $sectionName	=	'Testimonial';
	public $sectionNameSingular	=	'Testimonial';
	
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
		$DB					=	Testimonial::query();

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
			// echo "<pre>";
			//  print_r($searchData);
			//  die();
			foreach($searchData as $fieldName => $fieldValue){
				if($fieldValue != "" && $fieldName != "paging"){
					if($fieldName == "name"){
						$DB->where("testimonial.name",'like','%'.$fieldValue.'%');
					}
					// if($fieldName == "question"){
					// 	$DB->where("avatars.question",'like','%'.$fieldValue.'%');
					// }
					// if($fieldName == "id"){
					// 	$DB->where("avatars.id",'like','%'.$fieldValue.'%');
					// }team_member
					if($fieldName == "is_active"){
						$DB->where("testimonial.is_active",$fieldValue);
					}
				}
				$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
			}
		}
		$DB->where("is_deleted",0);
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
		

		return  View::make("admin.$this->model.index",compact('results','searchVariable','sortBy','order','query_string'));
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
		//echo '<pre>'; print_r($formData); die;
		if(!empty($formData)){
			$validator 					=	Validator::make(
				Request::all(),
				array(
					'name' 			=> 'required',
					'description' 			=> 'required',
					'image' 			=> 'required|mimes:jpeg,jpg,png,gif',
					
				),
				array(
					// "first_name.required"					=>	trans("The name field is required."),
				)
			);
			if ($validator->fails()){
				return Redirect::back()->withErrors($validator)->withInput();
			}else{ 
				$obj 									= new Testimonial;
				$obj->name   		= Request::get('name');
				$obj->description   = Request::get('description');
				$obj->is_active		=  1;
				$obj->is_deleted	=  0;

				if(Request::hasFile('image')){
				$extension 	=	 Request::file('image')->getClientOriginalExtension();
				$fileName	=	time().'-testimonial.'.$extension;
				
				$folderName     	= 	strtoupper(date('M'). date('Y'))."/";
				$folderPath			=	TEAM_MEMBERS_IMAGE_ROOT_PATH.$folderName;
				if(!File::exists($folderPath)) {
					File::makeDirectory($folderPath, $mode = 0777,true);
				}
				if(Request::file('image')->move($folderPath, $fileName)){
					$obj->image	=	$folderName.$fileName;
				}
			}
				$obj->save();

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
		Testimonial::where('id',$modelId)->update(array('is_active'=>$status));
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
		$model					=	Testimonial::findorFail($modelId);
		if(empty($model)) {
			return Redirect::back();
		}
		return  View::make("admin.$this->model.edit",compact('model'));
	} // end edit()
	
	

	
	function update($modelId){
		$model					=	Testimonial::findorFail($modelId);
		if(empty($model)) {
			return Redirect::back();
		}

		Request::replace($this->arrayStripTags(Request::all()));
		$formData						=	Request::all();
		if(!empty($formData)){
			$validator 					=	Validator::make(
				Request::all(),
				array(
					'name' 			=> 'required',
					'description' 			=> 'required',
					'image' 			=> 'nullable|mimes:jpeg,jpg,png,gif',

				),
				array(
					
				)
			);
			if ($validator->fails()){
				return Redirect::back()->withErrors($validator)->withInput();
			}else{ 
				$obj 									= $model;
				$obj->name 								= Request::get('name');
				$obj->description	 						= Request::get('description');

				if(Request::hasFile('image')){
					$extension 	=	 Request::file('image')->getClientOriginalExtension();
					$fileName	=	time().'-testimonial.'.$extension;
					
					$folderName     	= 	strtoupper(date('M'). date('Y'))."/";
					$folderPath			=	TEAM_MEMBERS_IMAGE_ROOT_PATH.$folderName;
					if(!File::exists($folderPath)) {
						File::makeDirectory($folderPath, $mode = 0777,true);
					}
					if(Request::file('image')->move($folderPath, $fileName)){
						$obj->image	=	$folderName.$fileName;
					}
				}
				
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
		$userDetails	=	Testimonial::find($userId); 
		if(empty($userDetails)) {
			return Redirect::route($this->model.".index");
		}
		if($userId){
			Testimonial::where('id',$userId)->update(array('is_deleted'=>1));
			Session::flash('flash_notice',trans($this->sectionNameSingular." has been removed successfully")); 
		}
		return Redirect::back();
	}// end delete()

	public function view($modelId = 0){
		$model	=	Testimonial::where('id',"$modelId")->select('testimonial.*')->first(); 
		if(empty($model)) {
			return Redirect::route($this->model.".index");
		}
		return  View::make("admin.$this->model.view",compact('model'));
	} // end view()
	


	
}// end BrandsController
