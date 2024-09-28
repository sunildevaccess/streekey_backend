<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\BaseController;
use App\Model\Banners;
use App\Model\CmsDescription;
use App\Model\Language;
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Redirect, Request, Response, Session, URL, View, Validator;

/**
 * Cms Controller
 * Add your methods in the class below
 * This file will render views from views/Cms
 */
class BannersController extends BaseController
{
	public $model		=	'Banners';
	public $sectionName	=	'Banner';
	public $sectionNameSingular  =  'Banner';
	public function __construct()
	{
		parent::__construct();
		View::share('modelName', $this->model);
		View::share('sectionName', $this->sectionName);
		View::share('sectionNameSingular', $this->sectionNameSingular);
	}
	/**
	 * Function for display all cms page
	 *
	 * @param null
	 *
	 * @return view page. 
	 */
	public function listBanner()
	{
		// $id = Auth::user()->id;
		// if (Auth::user()->user_role_id != SUPER_ADMIN_ROLE_ID) {
		// 	Session::flash('error', trans("Sorry, you don't have access to this."));
		// 	return Redirect::back();
		// }

		$DB							=	Banners::query();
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


		return  View::make('admin.Banners.index', compact('result', 'searchVariable', 'sortBy', 'order', 'query_string'));
	}
	/**
	 * Function for display page  for add new addImageSlider page 
	 *
	 * @param null
	 *
	 * @return view page. 
	 */
	public function addBanner()
	{
		return  View::make('admin.Banners.add');
	}
	/**
	 * Function for save added addImageSlider page
	 *
	 * @param null
	 *
	 * @return redirect page. 
	 */
	function saveBanner()
	{
		Request::replace($this->arrayStripTags(Request::all()));

		$thisData					=	Request::all();

		$validator = Validator::make(
			$thisData,
			array(
				'title' 				=> 'required|max:255|Regex:/\A(?!.*[:;]-\))[ -~]+\z/|unique:banners',
				// 'heading' 			=> 'required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/|max:255',
				// 'description' 				=> 'required',
				'image'					=> 'required|mimes:jpeg,jpg,png,gif|max:8192'
				/* 'meta_title' 		=> 'required',
				'meta_description' 	=> 'required',
				'meta_keywords' 		=> 'required' */
			),
			array(

				"description.Regex"			=>	trans("The description format is invalid."),
				"heading.Regex"			=>	trans("The  heading format is invalid."),

			)
		);


		if ($validator->fails()) {
			return Redirect::back()->withErrors($validator)->withInput();
		} else {
			$ImageSlider 					= new Banners;
			//	$ImageSlider->heading    		= Request::get('heading');
			$ImageSlider->title   			= Request::get('title');
			$ImageSlider->slug   			= $this->getSlug(Request::get('title'), 'title', 'Banners');

			//$ImageSlider->description   			= Request::get('description');

			if (Request::hasFile('image')) {
				$extension 	=	 Request::file('image')->getClientOriginalExtension();
				$fileName	=	time() . '-banner.' . $extension;

				$folderName     	= 	strtoupper(date('M') . date('Y')) . "/";
				$folderPath			=	BANNER_IMAGE_ROOT_PATH . $folderName;
				if (!File::exists($folderPath)) {
					File::makeDirectory($folderPath, $mode = 0777, true);
				}
				if (Request::file('image')->move($folderPath, $fileName)) {
					$ImageSlider->image	=	$folderName . $fileName;
				}
			}

			$ImageSlider				=	$ImageSlider->save();
			if (!$ImageSlider) {
				Session::flash('error', trans("Something went wrong."));
				return Redirect::back()->withInput();
			} else {

				Session::flash('flash_notice', trans("Banner added successfully"));
				return Redirect::to('admin/banners');
			}
		}
	}
	/**
	 * Function for display page  for edit ImageSlider page
	 *
	 * @param $Id ad id of ImageSlider page
	 *
	 * @return view page. 
	 */
	public function editBanner($Id)
	{

		$ImageSlider				=	Banners::find($Id);
		if (empty($ImageSlider)) {
			return Redirect::to('admin/Banners');
			Session::flash('error', trans("Something went wrong."));
		}

		return  View::make('admin.Banners.edit', array('ImageSlider' => $ImageSlider));
	}
	/**
	 * Function for update ImageSlider page
	 *
	 * @param $Id ad id of ImageSlider page
	 *
	 * @return redirect page. 
	 */
	function updateBanner($modelId)
	{

		$model					=	Banners::findorFail($modelId);
		if (empty($model)) {
			return Redirect::back();
		}

		Request::replace($this->arrayStripTags(Request::all()));
		$thisData					=	Request::all();
		// echo '<pre>';
		// print_r($thisData);
		// die;

		$validator = Validator::make(
			$thisData,
			array(
				'title' 				=> "required|max:255|Regex:/\A(?!.*[:;]-\))[ -~]+\z/|unique:banners,title," . $modelId,
				//'heading' 			=> 'required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/|max:255',
				//'description' 				=> 'required',
				'image' 			=> 'nullable|mimes:jpeg,jpg,png,gif|max:8192',

				/* 'meta_title' 		=> 'required',
			'meta_description' 	=> 'required',
			'meta_keywords' 		=> 'required' */
			),
			array(

				"description.Regex"			=>	trans("The description format is invalid."),
				"heading.Regex"			=>	trans("The  heading format is invalid."),
			)
		);
		if ($validator->fails()) {
			return Redirect::back()
				->withErrors($validator)->withInput();
		} else {
			$ImageSlider = $model;
			//	$ImageSlider->heading    		= Request::get('heading');
			$ImageSlider->title   			= Request::get('title');
			//$ImageSlider->description   			= Request::get('description');
			if (Request::hasFile('image')) {
				$extension 	=	 Request::file('image')->getClientOriginalExtension();
				$fileName	=	time() . '-banner.' . $extension;

				$folderName     	= 	strtoupper(date('M') . date('Y')) . "/";
				$folderPath			=	BANNER_IMAGE_ROOT_PATH . $folderName;
				if (!File::exists($folderPath)) {
					File::makeDirectory($folderPath, $mode = 0777, true);
				}
				if (Request::file('image')->move($folderPath, $fileName)) {
					$ImageSlider->image	=	$folderName . $fileName;
				}
			}
			$ImageSlider				=	$ImageSlider->save();
			if (!$ImageSlider) {

				Session::flash('error', trans("Something went wrong."));
				return Redirect::route("Banners.index");
			} else {
				Session::flash('success', trans($this->sectionNameSingular . " has been Updated successfully"));
				return Redirect::route("Banners.index");
			}
		}
	} // end update()
	/**
	 * Function for update ImageSlider page status
	 *
	 * @param $Id as id of ImageSlider page
	 * @param $Status as status of ImageSlider page
	 *
	 * @return redirect page. 
	 */
	// public function updateBannerStatus($Id = 0, $Status = 0)
	// {
	// 	if ($Status == 0) {
	// 		$statusMessage	=	trans("Image Slider deactivated successfully");
	// 	} else {
	// 		$statusMessage	=	trans("Image Slider activated successfully");
	// 	}

	// 	Banners::where('id', $Id)->update(array('is_active' => $Status));

	// 	Session::flash('flash_notice',  $statusMessage);
	// 	return Redirect::back();
	// }
}