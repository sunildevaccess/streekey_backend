<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\BaseController;
use App\Model\Faqs;
use App\Model\CmsDescription;
use App\Model\Language;
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Redirect, Request, Response, Session, URL, View, Validator;

/**
 * Faqs Controller
 * Add your methods in the class below
 * This file will render views from views/Faqs
 */
class FaqsController extends BaseController
{
	public $model		=	'Faq';
	public $sectionName	=	'Faqs';
	public $sectionNameSingular  =  'Faq';
	public function __construct()
	{
		parent::__construct();
		View::share('modelName', $this->model);
		View::share('sectionName', $this->sectionName);
		View::share('sectionNameSingular', $this->sectionNameSingular);
	}
	/**
	 * Function for display all Faq page
	 *
	 * @param null
	 *
	 * @return view page. 
	 */
	public function index()
	{
		$id = Auth::user()->id;
		if (Auth::user()->user_role_id != SUPER_ADMIN_ROLE_ID) {
			Session::flash('error', trans("Sorry, you don't have access to this."));
			return Redirect::back();
		}

		$DB							=	Faqs::query();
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
				if (!empty($fieldValue) && $fieldName != "paging") {
					$DB->where("$fieldName", 'like', '%' . $fieldValue . '%');
					$searchVariable	=	array_merge($searchVariable, array($fieldName => $fieldValue));
				}
			}
		}
		$sortBy 					= 	(Request::get('sortBy')) ? Request::get('sortBy') : 'updated_at';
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

		return  View::make('admin.Faq.index', compact('result', 'searchVariable', 'sortBy', 'order', 'query_string'));
	}
	/**
	 * Function for display page  for add new Faq page 
	 *
	 * @param null
	 *
	 * @return view page. 
	 */
	public function add()
	{
		return  View::make('admin.Faq.add');
	}
	/**
	 * Function for save added Faq page
	 *
	 * @param null
	 *
	 * @return redirect page. 
	 */
	function save()
	{
		Request::replace($this->arrayStripTags(Request::all()));
		$thisData					=	Request::all();

		//echo '<pre>'; print_r($thisData); die;
		$validator = Validator::make(
			$thisData,
			array(
				'question' 				=> 'required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/',
				'answer' 				=> 'required',
				/* 'meta_title' 		=> 'required',
				'meta_description' 	=> 'required',
				'meta_keywords' 		=> 'required' */
			),
			array(

				"question.Regex"			=>	trans("The  question format is invalid."),
				"answer.required"			=>	trans("The answer field is required."),
			)
		);

		if ($validator->fails()) {
			return Redirect::back()->withErrors($validator)->withInput();
		} else {
			$Faq 						= new Faqs;
			$Faq->question    		= Request::get('question');
			$Faq->answer   			= Request::get('answer');
			$Faqs					=	$Faq->save();
			if (!$Faqs) {
				Session::flash('error', trans("Something went wrong."));
				return Redirect::back()->withInput();
			} else {

				Session::flash('flash_notice', trans("Faq added successfully"));
				return Redirect::route($this->model . ".index");
			}
		}
	}
	/**
	 * Function for display page  for edit Faqs page
	 *
	 * @param $Id ad id of Faqs page
	 *
	 * @return view page. 
	 */
	public function edit($Id)
	{
		$faq				=	Faqs::find($Id);
		if (empty($faq)) {
			return Redirect::to('/admin/faqs-manager');
			Session::flash('error', trans("Something went wrong."));
		}

		return  View::make('admin.Faq.edit', array('faq' => $faq));
	}
	/**
	 * Function for update Faqs page
	 *
	 * @param $Id ad id of Faqs page
	 *
	 * @return redirect page. 
	 */
	function update($modelId)
	{
		$model					=	Faqs::findorFail($modelId);
		if (empty($model)) {
			return Redirect::back();
		}

		Request::replace($this->arrayStripTags(Request::all()));
		$thisData					=	Request::all();
		//echo '<pre>'; print_r($thisData); die;

		$validator = Validator::make(
			$thisData,
			array(
				'question' 				=> 'required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/',
				'answer' 				=> 'required',
				/* 'meta_title' 		=> 'required',
			'meta_description' 	=> 'required',
			'meta_keywords' 		=> 'required' */
			),
			array(

				"question.Regex"			=>	trans("The  question format is invalid."),
				"answer.required"			=>	trans("The answer field is required."),
			)

		);
		if ($validator->fails()) {
			return Redirect::back()
				->withErrors($validator)->withInput();
		} else {
			$Faq = $model;
			$Faq->question    		= Request::get('question');
			$Faq->answer   			= Request::get('answer');
			$Faqs				=	$Faq->save();
			if (!$Faqs) {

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
	public function updateStatus($modelId = 0, $status = 0)
	{
		if ($status == 0) {
			$statusMessage	=	trans($this->sectionNameSingular . " has been deactivated successfully");
		} else {
			$statusMessage	=	trans($this->sectionNameSingular . " has been activated successfully");
		}

		Faqs::where('id', $modelId)->update(array('is_active' => $status));
		Session::flash('flash_notice', $statusMessage);
		return Redirect::back();
	} // end changeStatus()

	public function delete($id = 0)
	{
		$model	=	Faqs::find($id);
		if (empty($model)) {
			return Redirect::back();
		}
		if ($id) {
			Faqs::where('id', $id)->delete();
			Session::flash('flash_notice', trans($this->sectionNameSingular . " has been removed successfully"));
		}
		return Redirect::back();
	} // end delete()

}
