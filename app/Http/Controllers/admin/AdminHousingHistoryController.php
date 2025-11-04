<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\BaseController;
use App\Model\AdminHousingAmount;
use App\Model\TransactionHistory;
use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Redirect,Request,Response,Session,URL,View,Validator;

class AdminHousingHistoryController extends BaseController{

    public $model = 'AdminHAmount';
    public $sectionName = 'Admin Housing History';
    public $sectionNameSingular = 'Admin Housing History';
    public function __construct(){
        parent::__construct();
        View::share('modelName', $this->model);
        View::share('sectionName', $this->sectionName);
        View::share('sectionNameSingular', $this->sectionNameSingular);
    }


    public function index(){
        $DB					=	AdminHousingAmount::with('streek','users');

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
					if($fieldName == "name"){
						$DB->whereHas('streek', function ($query) use ($fieldValue) {
							$query->where('name', 'like', '%'.$fieldValue.'%');
						});
					}
					if($fieldName == "username"){
						$DB->whereHas('users', function ($query) use ($fieldValue) {
							$query->where('username', 'like', '%'.$fieldValue.'%');
						});
					}
					if($fieldName == "email"){
						$DB->whereHas('users', function ($query) use ($fieldValue) {
							$query->where('email', 'like', '%'.$fieldValue.'%');
						});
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
			// echo '<pre>'; print_r($results->toArray()); die;
		return  View::make("admin.AdminHousing.index",compact('results','searchVariable','sortBy','order','query_string'));
    }



	public function view($id, $type = ""){
		$model = AdminHousingAmount::with('streek','users','streekParticeipent')->where('id',$id)->first();
		$users = TransactionHistory::with('users')->where('streek_id',$model->streek_id)->get();
		// echo "<pre>"; print_r($user->toArray()); die;
		return View::make("admin.AdminHousing.view", compact('model','type','users'));
	}
}
   
?>