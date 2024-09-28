<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\BaseController;
use App\Model\HowItWorks;
use App\Model\CmsDescription;
use App\Model\Language;
use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Redirect,Request,Response,Session,URL,View,Validator;

/**
* Cms Controller
* Add your methods in the class below
* This file will render views from views/Cms
*/
class HowItWorksController extends BaseController {
	public $model		=	'HowItWorks';
	public $sectionName	=	'How It Works';
	public $sectionNameSingular  =  'How It Works';
	public function __construct() {
		parent::__construct();
		View::share('modelName',$this->model);
		View::share('sectionName',$this->sectionName);
		View::share('sectionNameSingular',$this->sectionNameSingular);

	}
/**
* Function for display all cms page
*
* @param null
*
* @return view page. 
*/
	public function listHowItWorks(){	
		$id = Auth::user()->id;
		if ( Auth::user()->user_role_id != SUPER_ADMIN_ROLE_ID){
			Session::flash('error', trans("Sorry, you don't have access to this.")); 
			return Redirect::back();
		}

		$DB							=	HowItWorks::query();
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
				if(!empty($fieldValue)){
					$DB->where("$fieldName",'like','%'.$fieldValue.'%');
					$searchVariable	=	array_merge($searchVariable,array($fieldName => $fieldValue));
				}
			}
		}
		$sortBy 					= 	(Request::get('sortBy')) ? Request::get('sortBy') : 'updated_at';
	    $order  					= 	(Request::get('order')) ? Request::get('order')   : 'DESC';
		$result 					= 	$DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
		$complete_string			=	Request::query();
		unset($complete_string["sortBy"]);
		unset($complete_string["order"]);
		$query_string				=	http_build_query($complete_string);
		$result->appends(Request::all())->render();
		
		return  View::make('admin.HowItWorks.index',compact('result','searchVariable','sortBy','order','query_string'));
	}
/**
* Function for display page  for add new HowItWorks page 
*
* @param null
*
* @return view page. 
*/
	public function addHowItWorks(){
		return  View::make('admin.HowItWorks.add');
	}
/**
* Function for save added HowItWorks page
*
* @param null
*
* @return redirect page. 
*/
	function saveHowItWorks(){
		Request::replace($this->arrayStripTags(Request::all()));
		$thisData					=	Request::all();
		$validator = Validator::make(
			$thisData,
			array(
				'title' 				=> 'required|max:255|Regex:/\A(?!.*[:;]-\))[ -~]+\z/|unique:how_it_works',
				'name' 			=> 'required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/|max:255',
				'description' 				=> 'required',
				/* 'meta_title' 		=> 'required',
				'meta_description' 	=> 'required',
				'meta_keywords' 		=> 'required' */
			),
			array(

				"description.Regex"			=>	trans("The description format is invalid."),
				"name.Regex"			=>	trans("The  name format is invalid."),
				
			)
		);
		
		if ($validator->fails()) {	
			return Redirect::back()->withErrors($validator)->withInput();
		}else{
			$HowItWorks 					= new HowItWorks;
			$HowItWorks->name    		= Request::get('name');
			$HowItWorks->title   			= Request::get('title');
			$HowItWorks->slug   			= $this->getSlug(Request::get('title'),'title','HowItWorks');

			$HowItWorks->description   			= Request::get('description');
			
		 	if(Request::hasFile('image')){
				$extension 	=	 Request::file('image')->getClientOriginalExtension();
				$fileName	=	time().'-howitworks.'.$extension;
				
				$folderName     	= 	strtoupper(date('M'). date('Y'))."/";
				$folderPath			=	HOWITWORKS_IMAGE_ROOT_PATH.$folderName;
				if(!File::exists($folderPath)) {
					File::makeDirectory($folderPath, $mode = 0777,true);
				}
				if(Request::file('image')->move($folderPath, $fileName)){
					$HowItWorks->image	=	$folderName.$fileName;
				}
			}
			
			$HowItWorks				=	$HowItWorks->save();
			if(!$HowItWorks) {
				Session::flash('error', trans("Something went wrong.")); 
				return Redirect::back()->withInput();
			}else{

				Session::flash('flash_notice', trans("How it works added successfully")); 
				return Redirect::to('admin/how-it-works');
			}
		}
	}
/**
* Function for display page  for edit HowItWorks page
*
* @param $Id ad id of HowItWorks page
*
* @return view page. 
*/	
	public function editHowItWorks($Id){
		$HowItWorks				=	HowItWorks::find($Id);
		if(empty($HowItWorks)) {
			return Redirect::to('admin/how-it-works');
			Session::flash('error', trans("Something went wrong.")); 
		}
		
		return  View::make('admin.HowItWorks.edit',array('HowItWorks' => $HowItWorks));
	}
/**
* Function for update HowItWorks page
*
* @param $Id ad id of HowItWorks page
*
* @return redirect page. 
*/
function updateHowItWorks($modelId){
	$model					=	HowItWorks::findorFail($modelId);
	if(empty($model)) {
		return Redirect::back();
	}

	Request::replace($this->arrayStripTags(Request::all()));
	$thisData					=	Request::all();
	//echo '<pre>'; print_r($thisData); die;
	
	$validator = Validator::make(
		$thisData,
		array(
			'title' 				=> "required|max:255|Regex:/\A(?!.*[:;]-\))[ -~]+\z/|unique:how_it_works,title,".$modelId,
			'name' 			=> 'required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/|max:255',
			'description' 				=> 'required',
			/* 'meta_title' 		=> 'required',
			'meta_description' 	=> 'required',
			'meta_keywords' 		=> 'required' */
		),
		array(

			"description.Regex"			=>	trans("The description format is invalid."),
				"name.Regex"			=>	trans("The  name format is invalid."),
		)
	);
	if ($validator->fails()) {	
		return Redirect::back()
			->withErrors($validator)->withInput();
	}else{
		$HowItWorks = $model;
		$HowItWorks->name    		= Request::get('name');
			$HowItWorks->title   			= Request::get('title');
		$HowItWorks->description   			= Request::get('description');
		if(Request::hasFile('image')){
			$extension 	=	 Request::file('image')->getClientOriginalExtension();
			$fileName	=	time().'-howitworks.'.$extension;
			
			$folderName     	= 	strtoupper(date('M'). date('Y'))."/";
			$folderPath			=	HOWITWORKS_IMAGE_ROOT_PATH.$folderName;
			if(!File::exists($folderPath)) {
				File::makeDirectory($folderPath, $mode = 0777,true);
			}
			if(Request::file('image')->move($folderPath, $fileName)){
				$HowItWorks->image	=	$folderName.$fileName;
			}
		}
		$HowItWorks				=	$HowItWorks->save();
		if(!$HowItWorks){
			
			Session::flash('error', trans("Something went wrong.")); 
			return Redirect::route($this->model.".index");
		}else{
			Session::flash('success',trans($this->sectionNameSingular." has been added successfully"));
			return Redirect::route($this->model.".index");
		}
	}
}// end update()
/**
* Function for update HowItWorks page status
*
* @param $Id as id of HowItWorks page
* @param $Status as status of HowItWorks page
*
* @return redirect page. 
*/	
	public function updateHowItWorksStatus($Id = 0, $Status = 0){
		if($Status == 0	){
			$statusMessage	=	trans("How it works deactivated successfully");
		}else{
			$statusMessage	=	trans("How it works activated successfully");
		}
		$this->_update_all_status('how_it_works',$Id,$Status);
		Session::flash('flash_notice',  $statusMessage); 
		return Redirect::to('admin/how-it-works');
	}
}
