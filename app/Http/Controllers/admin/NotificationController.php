<?php

namespace App\Http\Controllers\admin;

use App\Model\User;
use App\Model\Streeks;
use App\Model\Language;
use App\Model\Notification;
use App\Model\CmsDescription;

use App\Http\Controllers\BaseController;
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Redirect, Request, Response, Session, URL, View, Validator;

/**
 * Notification Controller
 * Add your methods in the class below
 * This file will render views from views/Cmtemplates
 */
class NotificationController extends BaseController
{
	public $model		=	'Notification';
	public $sectionName	=	'Notification Template';
	public $sectionNameSingular  =  'Notification Template';
	public function __construct()
	{
		parent::__construct();
		View::share('modelName', $this->model);
		View::share('sectionName', $this->sectionName);
		View::share('sectionNameSingular', $this->sectionNameSingular);
	}
	/**
	 * Function for display all template page
	 *
	 * @param null
	 *
	 * @return view page.
	 */
	public function list()
	{
		$id = Auth::user()->id;
		if (Auth::user()->user_role_id != SUPER_ADMIN_ROLE_ID) {
			Session::flash('error', trans("Sorry, you don't have access to this."));
			return Redirect::back();
		}
		$DB							=	Notification::query();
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
				if (!empty($fieldValue)) {
					$DB->where("$fieldName", 'like', '%' . $fieldValue . '%');
					$searchVariable	=	array_merge($searchVariable, array($fieldName => $fieldValue));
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

		return  View::make('admin.Notification.index', compact('result', 'searchVariable', 'sortBy', 'order', 'query_string'));
	}
	/**
	 * Function for display page  for add new Notification page
	 *
	 * @param null
	 *
	 * @return view page.
	 */
	public function add()
	{
		return  View::make('admin.Notification.add');
	}
	/**
	 * Function for save added Notification page
	 *
	 * @param null
	 *
	 * @return redirect page.
	 */
	function save(){
		Request::replace($this->arrayStripTags(Request::all()));
		$thisData					=	Request::all();
		$validator = Validator::make(
			$thisData,
			array(
				'title' 				=> 'required|max:255|Regex:/\A(?!.*[:;]-\))[ -~]+\z/|unique:notification_template',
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
		} else {
			$notification 					= new Notification;
			$notification->name    		= Request::get('name');
			$notification->title   			= Request::get('title');
			$notification->slug   			= $this->getSlug(Request::get('title'), 'title', 'Notification');

			$notification->description   			= Request::get('description');

			// $cms->meta_title   	= Input::get('meta_title');
			// $cms->meta_description  = Input::get('meta_description');
			// $cms->meta_keywords   	= Input::get('meta_keywords');

			$notification				=	$notification->save();
			if (!$notification) {
				Session::flash('error', trans("Something went wrong."));
				return Redirect::back()->withInput();
			} else {

				Session::flash('flash_notice', trans("Notification Template added successfully"));
				return Redirect::to('admin/notification-template');
			}
		}
	}
	/**
	 * Function for display page  for edit cms page
	 *
	 * @param $Id ad id of Notification
	 * @return view page.
	 */
	public function edit($Id)
	{
		$Notification				=	Notification::find($Id);
		if (empty($Notification)) {
			return Redirect::to('admin/notification-template');
			Session::flash('error', trans("Something went wrong."));
		}

		return  View::make('admin.Notification.edit', array('Notification' => $Notification));
	}
	/**
	 * Function for update Notification page
	 *
	 * @param $Id ad id of Notification page
	 *
	 * @return redirect page.
	 */
	function update($modelId)
	{
		$model					=	Notification::findorFail($modelId);
		if (empty($model)) {
			return Redirect::back();
		}

		Request::replace($this->arrayStripTags(Request::all()));
		$thisData					=	Request::all();
		//echo '<pre>'; print_r($thisData); die;

		$validator = Validator::make(
			$thisData,
			array(
				'title' 				=> "required|max:255|Regex:/\A(?!.*[:;]-\))[ -~]+\z/|unique:notification_template,title," . $modelId,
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
		} else {
			$notification = $model;
			$notification->name    		= Request::get('name');
			$notification->title   			= Request::get('title');
			$notification->description   			= Request::get('description');
			$notifications				=	$notification->save();
			if (!$notifications) {

				Session::flash('error', trans("Something went wrong."));
				return Redirect::route($this->model . ".index");
			} else {
				Session::flash('success', trans($this->sectionNameSingular . " has been updated successfully"));
				return Redirect::route($this->model . ".index");
			}
		}
	} // end update()
	/**
	 * Function for update cms page status
	 *
	 * @param $Id as id of cms page
	 * @param $Status as status of cms page
	 *
	 * @return redirect page.
	 */
	public function updateStatus($Id = 0, $Status = 0)
	{
		if ($Status == 0) {
			$statusMessage	=	trans("Notification template deactivated successfully");
		} else {
			$statusMessage	=	trans("Notification template page activated successfully");
		}
		$this->_update_all_status('notification_template', $Id, $Status);
		Session::flash('flash_notice',  $statusMessage);
		return Redirect::to('admin/notification-template');
	}

	public function NotificationPush(){

		$streek_users = User::where('is_deleted',0)->where('is_active',1)->where('is_verified',1)->where('user_role_id','!=',1)->select('id','username')->get();
		$allStreeks = Streeks::select('id','name')->get();
		// echo"<pre>"; print_r($allStreeks->toArray());die;
		return  View::make('admin.Notification.push',compact('streek_users','allStreeks'));

	}

	public function getStreekUsers($id = null)
	{
        if ($id)
        {
            $query = DB::table('streek_participant')
                    ->select('users.id', 'users.username')
                    ->leftJoin('users', 'users.id', '=', 'streek_participant.user_id')
                    ->where('streek_participant.streek_id', $id)
// ->where('users.is_deleted', 0)
//                     ->where('users.is_active', 1)
//                     ->where('users.is_verified', 1)
//                     ->where('users.user_role_id', '!=', 1)
                    ->get();

                    // dd($query);
            return response()->json($query);
        }

		$query = User::where('is_deleted', 0)
        ->select('id', 'username')
					->where('is_active', 1)
					->where('is_verified', 1)
					->where('user_role_id', '!=', 1)
                    ->get();
            // dd($query);

		return response()->json($query->select('id', 'username')->get());
	}


	public function Notificationsend(){

        $formData = Request::all();

        $validator = Validator::make($formData, array(
            'streek_users' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ) , array(
		));

        if ($validator->fails())
        {
            return Redirect::back()
                ->withErrors($validator)->withInput();
        }else{
            $select_users_list = Request::input('streek_users');

			// pr($select_users_list); die;

            $firebaseToken = User::where('is_deleted', 0)->where('is_active', 1)
                ->where('is_verified', 1)
                ->where('device_token', '!=', null)
                ->whereIn('id', $select_users_list)->pluck('device_token');

				// pr($firebaseToken); die;
				$data = array(
					'title' => $formData['subject'],
					'body' => $formData['message'],
				);

				sendPushNotification($firebaseToken, 'web', $data);

			Session::flash('flash_notice', 'Notification send successfully');
            return Redirect::to('admin/send-notification');
        }

    }
	public function delete($Id = 0){
	$Details	=	Notification::find($Id);
	if(empty($Details)) {
		return Redirect::route('Notification.index');
	}
	if($Id){
		Notification::where('id',$Id)->delete();
		Session::flash('flash_notice',trans($this->sectionNameSingular." has been removed successfully"));
	}
	return Redirect::back();
}// end delete()
}
