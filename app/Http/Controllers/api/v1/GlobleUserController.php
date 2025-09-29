<?php

/**
 * Apis Controller
 */

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\BaseController;
use App\Model\User;
use App\Model\Contact;
use App\Model\Issue;
use App\Model\EmailAction;
use App\Model\EmailTemplate;
use App\Model\NewsLettersubscriber;
use App\Model\Address;
use App, Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, mongoDate, Redirect, Request, Response, Session, URL, View, Validator, Carbon;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Model\AppVersion;



class GlobleUserController extends BaseController
{

	public function CmsPage()
	{
		$CmsPage	=	DB::table("cms_pages")->where("is_active", 1)->get()->toArray();
		if ($CmsPage) {
			$response["status"]			=	"success";
			$response["message"]		=	"Cms details found successfully";
			$response["data"]			=	$CmsPage;
		} else {
			$response["status"]			=	"error";
			$response["message"]		=	"Plsease try after some time";
			$response["data"]			=	array();
		}
		return json_encode($response);
	}

	public function Faqs()
	{
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$validator = Validator::make(
				Request::all(),
				array(
					"lang_code" 		=> "required",
				)
			);
			if ($validator->fails()) {
				$response["status"]			=	"error";
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			} else {
				$lang = 'en_question';
				$langAns = 'en_answer';
				switch ($formData['lang_code']) {
					case 'ar': {
							$lang = 'ar_question';
							$langAns = 'ar_answer';
						}
						break;
				}
				$Faqs	=	DB::table("faqs")->where("is_active", 1)->selectRaw("$lang as question,$langAns as answer")->get()->toArray();

				if ($Faqs) {
					$response["status"]			=	"success";
					$response["message"]		=	"Faqs details found successfully";
					$response["data"]			=	$Faqs;
				} else {
					$response["status"]			=	"error";
					$response["message"]		=	"Plsease try after some time";
					$response["data"]			=	array();
				}
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}
	/** 
	 * Function to submit subscriber form
	 *
	 * @param null
	 * 
	 * @return response
	 */
	public function ReportAnIssue()
	{
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$currentUser = Auth::user();
			$user_details					=	User::where('id', $currentUser->id)->first();
			if (!empty($user_details)) {
				$validator = Validator::make(
					Request::all(),
					array(
						"subject" 				=> "required",
						"issue" 				=> "required",
					)
				);
				if ($validator->fails()) {
					$response["status"]			=	"error";
					$response["message"]		=	$validator->errors();
					$response["data"]			=	null;
				} else {
					$obj					 = 	new Issue();
					$obj->user_id			=	$user_details->id;
					$obj->name				 =	$user_details->name;
					$obj->email				 =	$user_details->email;
					$obj->issue		 	 	 =	Request::get('issue');
					$obj->subject		 	 =	Request::get('subject');
					$obj->created_at		 =	date('Y-m-d H:i:s');
					$obj->updated_at		 =	date('Y-m-d H:i:s');
					$obj->save();
					//send email to site admin with user information,to inform that user wants to contact
					$emailActions		=  EmailAction::where('action', '=', 'issue_reported')->get()->toArray();
					$emailTemplates		=  EmailTemplate::where('action', '=', 'issue_reported')->get()->toArray();
					$cons 				=  explode(',', $emailActions[0]['options']);
					$constants 			=  array();
					foreach ($cons as $key => $val) {
						$constants[] = '{' . $val . '}';
					}
					$name				=	$user_details->name;
					$email				=	$user_details->email;
					$issue			=	nl2br(Request::get('issue'));
					$sub			=	Request::get('subject');
					$subject 			=  $emailTemplates[0]['subject'];
					$rep_Array 			=  array($name, $email, $sub, $issue);
					$messageBody		=  str_replace($constants, $rep_Array, $emailTemplates[0]['body']);
					$settingsEmail 		= 	Config::get('Site.email');
					$this->sendMail(Config::get("Site.email"), 'Admin', $subject, $messageBody, $settingsEmail, $files = false);

					$response["status"]			=	"success";
					$response["message"]		=	"Issue  has been raised successfully";
					$response["data"]			=	array();
				}
			} else {
				$response["status"]		=	"error";
				$response["message"]	=	"Invalid Request.";
				$response["data"]		=	array();
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"Login your account first.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	public function userNotification()
	{
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$validator = Validator::make(
				Request::all(),
				array(
					"user_id" 		=> "required",
				)
			);
			if ($validator->fails()) {
				$response["status"]			=	"error";
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			} else {
				$user_id = Request::get('user_id');
				$notifications	=	DB::table("notifications")->where("user_id", $user_id)->where('is_read' , 0)->get()->toArray();
				foreach ($notifications as $notification) {
					if ($notification->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $notification->image)) {
						$notification->image = STREEKS_IMAGE_URL . $notification->image;
					}else {
						$notification->image = WEBSITE_FRONT_IMG_URL.'logo.png';
					}
				}



				if ($notifications) {
					$response["status"]			=	"success";
					$response["message"]		=	"Notification details found successfully";
					$response["data"]			=	$notifications;
				} else {
					$response["status"]			=	"error";
					$response["message"]		=	"Plsease try after some time";
					$response["data"]			=	array();
				}
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	public function CmsPageAbout()
	{

		$CmsPage	=	DB::table("cms_pages")->where("is_active", 1)->where('slug', 'about-banner2')->first();
		$CmsPage->image = CMS_IMAGE_URL . $CmsPage->image;
		if ($CmsPage) {
			$response["status"]			=	"success";
			$response["message"]		=	"Cms details found successfully";
			$response["data"]			=	$CmsPage;
			
		} else {
			$response["status"]			=	"error";
			$response["message"]		=	"Plsease try after some time";
			$response["data"]			=	array();
		}
		return json_encode($response);
	}

	public function readNotification()
	{
		$formData	=	Request::all();
		$response	=	array();

		if (!empty($formData)) {
			$readNotification = DB::table("notifications")->where("id", $formData['notification_id'])->update(['is_read' => 1]);
			if ($readNotification) {
				$response["status"]		=	"success";
				$response["message"]	=	"Notification Read successfully.";
				$response["data"]		=	array();
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	public function CmsPageTermsAndConditon(){
		// echo 1; die;
		$CmsTermsAndContionPage	=	DB::table("cms_pages")->where("is_active", 1)->where('slug', 'streekey-terms-section-on-land')->first();
		
		$CmsTermsAndContionPage->image = CMS_IMAGE_URL . $CmsTermsAndContionPage->image;

		if ($CmsTermsAndContionPage) {
			$response["status"]			=	"success";
			$response["message"]		=	"Cms details found successfully";
			$response["data"]			=	$CmsTermsAndContionPage;
		} else {
			$response["status"]			=	"error";
			$response["message"]		=	"Plsease try after some time";
			$response["data"]			=	array();
		}
		return json_encode($response);

	}


	public function getLastActiveUser(){
		$formData	=	Request::all();
		\Log::info("form data last active api", $formData);

		if($formData['last_active'] != ""){
			User::where('id',$formData['user_id'])->update(['last_active' => $formData['last_active'],'last_active_on'=>'App']);
			$response["status"]			=	"success";
			$response["message"]		=	"Time update successfully.";
			$response["data"]			=	 array();
		}else {
			$response["status"]			=	"error";
			$response["message"]		=	"Plsease try after some time";
			$response["data"]			=	array();
		}
		return json_encode($response);
	}


	public function userNotificationNew()
	{
		$formData = Request::all();
		$response = [];

		if (!empty($formData)) {
			$validator = Validator::make(
				$formData,
				[
					"user_id" => "required",
				]
			);

			if ($validator->fails()) {
				$response["status"]  = "error";
				$response["message"] = $validator->errors();
				$response["data"]    = null;
			} else {
				$user_id = $formData['user_id'];

				$notifications = DB::table("notifications")
					->where("user_id", $user_id)
					->where("is_read", 0)
					->orderBy("created_at", "desc")
					->get();

				$data = [
					'today' => [],
					'yesterday' => [],
				];

				foreach ($notifications as $notification) {
					// Handle image
					if (!empty($notification->image) && File::exists(STREEKS_IMAGE_ROOT_PATH . $notification->image)) {
						$notification->image = STREEKS_IMAGE_URL . $notification->image;
					} else {
						$notification->image = WEBSITE_FRONT_IMG_URL . 'logo.png';
					}

					// Categorize by date
					$createdDate = \Carbon\Carbon::parse($notification->created_at);
					if ($createdDate->isToday()) {
						$data['today'][] = $notification;
					} elseif ($createdDate > $createdDate->isToday()) {
						$data['yesterday'][] = $notification;
					}
				}

				if (!empty($data['today']) || !empty($data['yesterday'])) {
					$response["status"]  = "success";
					$response["message"] = "Notification details found successfully";
					$response["data"]    = $data;
				} else {
					$response["status"]  = "error";
					$response["message"] = "No new notifications";
					$response["data"]    = [];
				}
			}
		} else {
			$response["status"]  = "error";
			$response["message"] = "Invalid Request.";
			$response["data"]    = [];
		}

		return response()->json($response);
	}



	public function checkVersionUpdate()
	{
		$formData = Request::all();
		$platform = $formData['platform']; // 'android' or 'ios'
		$version  = $formData['version'];  // e.g. '1.8'
		$build    = $formData['build'];    // e.g. 31
	
		$record = DB::table('settings')
			->where('key', 'App.version')
			->first();

		$isValid = true;
	
		if (!$record) {
			// No record, insert baseline
			DB::table('settings')->where('key', 'App.version')->insert([
				'value'    => $version,
			]);
			$message = 'Baseline version stored.';
		} else {
			// Compare versions
			$isValid = version_compare($version, (float)$record->value, '>=');
			$message = $isValid ? 'App version is valid.' : 'Force update required.';
	
			// Always update with the latest version from app
			DB::table('settings')
				->where('key', 'App.version')
				->update([
					'value'    => $version,
				]);
		}
	
		return response()->json([
			'success'   => true,
			'is_valid'  => $isValid,
			'message'   => $message,
		]);
	}


	public function CmsPageRulesAndScoring(){
		$CmsRulesAndScoringPage	=	DB::table("cms_pages")->where("is_active", 1)->where('slug', 'rules-scoring')->first();
		
		$CmsRulesAndScoringPage->image = CMS_IMAGE_URL . $CmsRulesAndScoringPage->image;
		
		if ($CmsRulesAndScoringPage) {
			$response["status"]			=	"success";
			$response["message"]		=	"Cms details found successfully";
			$response["data"]			=	$CmsRulesAndScoringPage;
		} else {
			$response["status"]			=	"error";
			$response["message"]		=	"Plsease try after some time";
			$response["data"]			=	array();
		}
		return json_encode($response);

	}


	public function CmsPageHowToPlay(){
		$CmsHowToPlayPage	=	DB::table("cms_pages")->where("is_active", 1)->where('slug', 'how-to-play')->first();
		
		$CmsHowToPlayPage->image = CMS_IMAGE_URL . $CmsHowToPlayPage->image;
		
		if ($CmsHowToPlayPage) {
			$response["status"]			=	"success";
			$response["message"]		=	"Cms details found successfully";
			$response["data"]			=	$CmsHowToPlayPage;
		} else {
			$response["status"]			=	"error";
			$response["message"]		=	"Plsease try after some time";
			$response["data"]			=	array();
		}
		return json_encode($response);
		
	}


}// end ApisController class
