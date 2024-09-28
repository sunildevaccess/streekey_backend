<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\BaseController;
use App\Model\Avatar;
use App\Model\Transaction;

use App\Model\EmailTemplate;
use App\Model\EmailAction;
use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,Redirect,Request,Response,Session,URL,View,Validator;

/**
* TransactionController Controller
*
* Add your methods in the class below
*
*/
class TransactionController extends BaseController {


	public $model		=	'Transaction';
	public $sectionName	=	'Transaction';
	public $sectionNameSingular	=	'Transaction';
	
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
		// $DB->where("is_deleted",0);
		$sortBy = (Request::get('sortBy')) ? Request::get('sortBy') : 'created_at';
	    $order  = (Request::get('order')) ? Request::get('order')   : 'DESC';
		$results = $DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
		$complete_string		=	Request::query();
		unset($complete_string["sortBy"]);
		unset($complete_string["order"]);
		$query_string			=	http_build_query($complete_string);
		$results->appends(Request::all())->render();
		

		return  View::make("admin.$this->model.index",compact('results','searchVariable','sortBy','order','query_string'));
	}// end index()



	
}// end BrandsController
