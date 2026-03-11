<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\BaseController;

use App\Model\User;
use Pusher\Pusher;
use App\Model\Streeks;
use App\Model\Games;
use App\Model\StreekGames;
use App\Model\EmailTemplate;
use App\Model\EmailAction;
use App\Model\DepositeCode;
use App\Model\CodeUsesHistory;
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, Redirect, Request, Response, Session, URL, View, Validator;


class DepositeCodeController extends BaseController
{
    public $model        =    'DepositeCode';
    public $sectionName    =    'Deposite Code';
    public $sectionNameSingular    =    'Deposite Code';

    public function __construct()
    {
        parent::__construct();
        View::share('modelName', $this->model);
        View::share('sectionName', $this->sectionName);
        View::share('sectionNameSingular', $this->sectionNameSingular);
    }


    public function list()
    {
        $id = Auth::user()->id;
        $moduleName = $this->CheckAccess($id);
        if (!in_array("User Management", $moduleName) &&  Auth::user()->user_role_id != SUPER_ADMIN_ROLE_ID) {
            Session::flash('error', trans("Sorry, you don't have access to this."));
            return Redirect::back();
        }

        $DB                    =    DepositeCode::withTrashed();
        $searchVariable        =    array();
        $inputGet            =    Request::all();
        if ((Request::all())) {
            $searchData            =    Request::all();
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
                if ($fieldValue != "") {
                    if ($fieldName == "name") {
						$DB->where("deposite_codes.name", 'like', '%' . $fieldValue . '%');
					}
					if ($fieldName == "code") {
						$DB->where("deposite_codes.code", 'like', '%' . $fieldValue . '%');
					}
					if ($fieldName == "status") {
						$DB->where("deposite_codes.status", 'like', '%' . $fieldValue . '%');
					}
                }
                $searchVariable    =    array_merge($searchVariable, array($fieldName => $fieldValue));
            }
        } 
        // $DB->where("status", 0);
        $sortBy = (Request::get('sortBy')) ? Request::get('sortBy') : 'created_at';
        $order  = (Request::get('order')) ? Request::get('order')   : 'DESC';
        if (isset($inputGet['paging']) && !empty($inputGet['paging'])) {
            $results = $DB->orderBy($sortBy, $order)->paginate($inputGet['paging']);
        } else {
            $results = $DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
        }
        // $DB->withTrashed();
        $complete_string        =    Request::query();
        unset($complete_string["sortBy"]);
        unset($complete_string["order"]);
        $query_string            =    http_build_query($complete_string);
        $results->appends(Request::all())->render();

        // pr($results->toArray()); die;

        return  View::make("admin.$this->model.index", compact('results', 'searchVariable', 'sortBy', 'order', 'query_string'));
    }


    public function add(){ 
        return View::make('admin.DepositeCode.add');
    }


    public function store(){
        Request::replace($this->arrayStripTags(Request::all()));
		$request					=	Request::all();
		$validator = Validator::make(
			$request,
			array(
				'name'              => 'required|string|max:100',
				'code'              => 'required',
                'bouns_percentage'  => 'required',
                'description'       => 'required',
                'end_date'          => 'required',
			),
		);

        if ($validator->fails()) {
			return Redirect::back()->withErrors($validator)->withInput();
		} else {
			// ✅ Create record
			$depositeCode = new DepositeCode();
			$depositeCode->name              = $request['name'];
			$depositeCode->code              = $request['code'];
            $depositeCode->bouns_percentage  = $request['bouns_percentage'];
            $depositeCode->end_date          = $request['end_date'];

            $depositeCode->save();
			

			if (!$depositeCode) {
				Session::flash('error', trans("Something went wrong."));
				return Redirect::back()->withInput();
			} else {
				Session::flash('flash_notice', trans("Deposite code has been created successfully."));
				return redirect()->route('Deposite.list');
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

		DepositeCode::where('id', $modelId)->update(array('status' => $status));
		Session::flash('flash_notice', $statusMessage);
		return Redirect::back();
	} // end changeStatus()


    public function view($modelId){
        $model = DepositeCode::withTrashed()->find($modelId);

        return  View::make("admin.$this->model.view", compact('model'));
    }


    public function delete($modelId){
        DepositeCode::where('id', $modelId)->update(['status' => 3]);
        DepositeCode::where('id', $modelId)->delete();
        Session::flash('flash_notice', trans("Deposite code has been deleted successfully."));
		return redirect()->route('Deposite.list');
    }


    public function transaction($id){
        $DB = CodeUsesHistory::with('usedByUser','codeOwner');

		$searchVariable = array(); 
		$inputGet = Request::all();

		if (Request::all()) {

			$searchData = Request::all();
			unset($searchData['display'], $searchData['_token'], 
				$searchData['order'], $searchData['sortBy'], 
				$searchData['page']);

			foreach ($searchData as $fieldName => $fieldValue) {

				if ($fieldValue != "") {

					if ($fieldName == "code") {
						$DB->where("code", 'like', '%' . $fieldValue . '%');
					}

					if ($fieldName == "used_by_user_id") {
						$DB->where("used_by_user_id", $fieldValue);
					}
				}

				$searchVariable = array_merge($searchVariable, 
					array($fieldName => $fieldValue)
				);
			}
		}

		// ✅ Only affiliate records
		$DB->where('code_type', 'deposit');

		$sortBy = (Request::get('sortBy')) ? Request::get('sortBy') : 'created_at';
		$order  = (Request::get('order')) ? Request::get('order') : 'DESC';

		$results = $DB->orderBy($sortBy, $order)
					->paginate(Config::get("Reading.records_per_page"));

		$complete_string = Request::query();
		unset($complete_string["sortBy"], $complete_string["order"]);
		$query_string = http_build_query($complete_string);

		$results->appends(Request::all())->render();

		// pr($results->toArray()); die;

		return View::make(
            "admin.$this->model.transcation_index",
			compact('results', 'searchVariable', 'sortBy', 'order', 'query_string','id')
		);
    }
}
