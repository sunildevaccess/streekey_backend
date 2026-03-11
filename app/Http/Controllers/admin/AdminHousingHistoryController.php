<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\BaseController;
use App\Model\AdminHousingAmount;
use App\Model\TransactionHistory;
use App\Model\StreekParticipant;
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


    public function index()
	{
		$DB = StreekParticipant::with('getStreek')
			->select(
				'streek_id',
				\DB::raw('SUM(amount) as total_amount'),
				\DB::raw('SUM(join_coins) as total_join_coins'),
				\DB::raw('COUNT(*) as total_participants') // <-- added
			)->whereNotNull('won_amount')
			->groupBy('streek_id');

		// 🔍 Filters
		$searchVariable = [];
		$inputGet = Request::all();

		if ($inputGet) {
			foreach ($inputGet as $fieldName => $fieldValue) {
				if ($fieldValue != "") {
					if ($fieldName == "name") {
						$DB->whereHas('getStreek', function ($query) use ($fieldValue) {
							$query->where('name', 'like', '%' . $fieldValue . '%');
						});
					}
				}
				$searchVariable[$fieldName] = $fieldValue;
			}
		}

		$sortBy = Request::get('sortBy', 'streek_id');
		$order  = Request::get('order', 'DESC');

		$results = $DB->orderBy($sortBy, $order)
			->paginate(Config::get("Reading.records_per_page"));

		// pr($results); die;
		return View::make(
			"admin.AdminHousing.index", 
			compact('results', 'searchVariable', 'sortBy', 'order')
		);
	}



	public function view($id, $type = ""){
		$model = AdminHousingAmount::with('streek','users','streekParticeipent')->where('id',$id)->first();
		$users = TransactionHistory::with('users')->where('streek_id',$model->streek_id)->get();
		// echo "<pre>"; print_r($user->toArray()); die;
		return View::make("admin.AdminHousing.view", compact('model','type','users'));
	}
}
   
?>