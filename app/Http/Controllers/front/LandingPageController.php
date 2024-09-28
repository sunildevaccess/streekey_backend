<?php


/**
 * User Controller
 */
namespace App\Http\Controllers\front;
use App\Http\Controllers\BaseController;
use Redirect;
use View;
use Input;
use Validator;
use Hash;
use App;
use DB;
use Session;
use Auth;
use Response;
use Config;
use Request;
use App\Model\User;
use App\Model\Contact;
use App\Model\EmailAction;
use App\Model\EmailTemplate;
use App\Model\Language;
use App\Model\Category;
use App\Model\CategoryDescription;
use App\Model\DropDown;
use App\Model\OtpVerification;
use App\Model\Cms;
use App\Model\TeamMember;

class LandingPageController extends BaseController {


	public function policy(){
		$policy		=	$this->cmsPages('privacy-policy');

		$streekey_policy		=	$this->cmsPages('streekey-policy');
		return View::make('front.landing_page.privacy_policy',compact('policy','streekey_policy'));
	}


	public function faqs(){
		$faqs = DB::table('faqs')->where('is_active',1)->get(); 
		return View::make('front.landing_page.faq',compact('faqs'));
	}


	public function rules(){
        $rules		=	  $this->cmsPages('rules-scoring');
		$streekey_rules		=	  $this->cmsPages('streekey-rules-section-on-rule');

		//echo '<pre>'; print_r($streekey_rules);die;
		return View::make('front.landing_page.rules',compact('rules','streekey_rules'));
	}


	public function condition(){
		$terms		=	  $this->cmsPages('landing-page-terms-conditions');
		$streekey_terms		=	  $this->cmsPages('streekey-terms-section-on-land');
		
		return View::make('front.landing_page.terms_and_conditions',compact('terms','streekey_terms'));
	}

	public function aboutStreekey(){
			//echo '<pre>'; print_r($terms); die;
			$about_us		=	$this->cmsPages('about-us');
			$aboutUsBanner2	=	$this->cmsPages('about-banner2');
			$our_mission	=	$this->cmsPages('our-mission');
			$our_team 		= 	$this->cmsPages('our-team');
			$team_members	= 	TeamMember::where('is_active',1)->get();

		return View::make('front.landing_page.about',compact('about_us','aboutUsBanner2','our_mission','our_team','team_members'));
	}

	public function contactStreekey(){  
		
		$contact_us		=	$this->cmsPages('contact-us');
		$contact_info		=	$this->cmsPages('contact-info');
		 return View::make('front.landing_page.contact',compact('contact_us','contact_info'));
	}

	


}// end UsersController class
