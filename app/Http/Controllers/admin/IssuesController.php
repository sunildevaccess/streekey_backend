<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\BaseController;
use App\Model\Issue;
use App\Model\EmailTemplate;
use App\Model\EmailAction;
use mjanssen\BreadcrumbsBundle\Breadcrumbs as Breadcrumb;
use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,mongoDate,Redirect,Request,Response,Session,URL,View,Validator;
/**
* Issues Controller
*
* Add your methods in the class below
*
* This file will render views from views/admin/Issue
*/
 
	class IssuesController extends BaseController {
/**
* $model Issue. 
*/	
	public $model	=	'Issue';
/**
* Function for __construct
*
* @param null
*
* @return model name
*/	
	public function __construct() {
		View::share('modelName',$this->model);
	}
/**
* Function for display list of  all Issue
*
* @param null
*
* @return view page. 
*/
	public function index(){
		$id = Auth::user()->id;
		if ( Auth::user()->user_role_id != SUPER_ADMIN_ROLE_ID){
			Session::flash('error', trans("Sorry, you don't have access to this.")); 
			return Redirect::back();
		}

		$DB 								= 	Issue::query();
		$searchVariable						=	array(); 
		$inputGet							=	Request::all();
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
			
			if(isset($searchData['per_page'])){
				unset($searchData['per_page']);
			}
			foreach($searchData as $fieldName => $fieldValue){
				if($fieldValue != ""){
					if($fieldName == "issue"){
						$DB->where("issues.issue",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "name"){
						$DB->where("issues.name",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "subject"){
						$DB->where("issues.subject",'like','%'.$fieldValue.'%');
					}
					if($fieldName == "status"){
						$DB->where("issues.status",$fieldValue);
					}
					$searchVariable			=	array_merge($searchVariable,array($fieldName => $fieldValue));
				}
			}
		}
		$sortBy 							= 	(Request::get('sortBy')) ? Request::get('sortBy') : 'created_at';
	    $order  							= 	(Request::get('order')) ? Request::get('order')   : 'DESC';
		$PerPageRecord					=	(Request::get('per_page')) ? Request::get('per_page'): Config::get("Reading.records_per_page");
		$model 								= 	$DB->orderBy($sortBy, $order)->paginate($PerPageRecord);
		$complete_string		=	Request::query();
		unset($complete_string["sortBy"]);
		unset($complete_string["order"]);
		$query_string			=	http_build_query($complete_string);
		$model->appends(Request::all())->render();
		
		return  View::make("admin.$this->model.index",compact('model' ,'searchVariable','sortBy','order','query_string'));
	} // end listIssue()
/**
* Function for display Issue detail
*
@param $modelId as id of Issue
*
* @return view page. 
*/
	public function view($modelId = 0){
		if($modelId){
			$model	=	Issue::where('id' ,$modelId)->first();
			if(empty($model)) {
				return Redirect::route($this->model.'.index');
			}
			return  View::make("admin.$this->model.view", compact('model','modelId'));
		} 
	} // end viewIssue()
/**
* Function for delete Issue
* 
* @param $modelId as id 
*
* @return redirect page. 
*/
	public function delete($modelId = 0){
		if($modelId){
			$model = Issue::findorFail($modelId);
			$model->delete();
			Session::flash('flash_notice',trans("$this->model.deleted successfully")); 
		}
		return Redirect::route("$this->model.index");
	}// end deleteIssue()
/**
* Function to reply a user 
* 
* @param $modelId as id 
*
* @return view page. 
*/	
	public function replyToUser($Id){
		Request::replace($this->arrayStripTags(Request::all()));
		if(!empty(Request::all())){
			$validationRules		=	array('message'	=> 'required|Regex:/\A(?!.*[:;]-\))[ -~]+\z/');
			$validator 				=	Validator::make(
				Request::all(),
				$validationRules
			);
			if($validator->fails()){
				 return Redirect::back()->withErrors($validator)->withInput();
			}else{ 
				$userData			=	Issue::where('id',$Id)->first();
				##### send email to user from admin,to inform user that your message has been received successfully #####
				$emailActions		=	EmailAction::where('action','=','replay_to_user')->get()->toArray();
				$emailTemplates		=	EmailTemplate::where('action','=','replay_to_user')->get(array('name','subject','action','body'))->toArray();
				$cons 				=	explode(',',$emailActions[0]['options']);
				$constants 			=	array();
				foreach($cons as $key=>$val){
					$constants[] 	=	'{'.$val.'}';
				}
				$name				=	$userData->name;
				$email				=	$userData->email;
				$message			=	Request::get('message');
				
				$subject 			=  	$emailTemplates[0]['subject'];
				$rep_Array 			=  	array($name,$message); 
				$messageBody		=  	str_replace($constants, $rep_Array, $emailTemplates[0]['body']);
				$this->sendMail($email,$name,$subject,$messageBody,Config::get("Site.Issue_email"));
				Session::flash('success','You have Successfully replied to '. $name);
				return Redirect::route("$this->model.index");
			}	
		}		
	}//end replyToUser()




	public function changeStatus(){ 
		$thisData					=	Request::all();

		//echo '<pre>'; print_r($thisData); die;
		$issue_id 		=  $thisData['issue_id'];
		$comment 		=   $thisData['comment'];
		$status         =   1;
        
		$statusMessage	=	trans("Issue has been resolved successfully");
		Issue::where('id',$issue_id)->update(array('status'=>$status,'comment'=>$comment));
		$issue_details 		=   Issue::where('id',$issue_id)->first();
		
		if(!empty($issue_details)){
			$full_name          =  	$issue_details->name;
			$email		        =	$issue_details->email;
			$issue				=	$issue_details->issue;
			$updated_status 	= 'resolved';
	
	
	
			$settingsEmail 		= 	Config::get('Site.email');
			$emailActions		= 	EmailAction::where('action','=','issue_status')->get()->toArray();
			$emailTemplates		= 	EmailTemplate::where('action','=','issue_status')->get(array('name','subject','action','body'))->toArray();
			$cons 				= 	explode(',',$emailActions[0]['options']);
			$constants 			= 	array();
			foreach($cons as $key => $val){
				$constants[] 	= '{'.$val.'}';
			} 
			$subject 			= 	$emailTemplates[0]['subject']; 
			$rep_Array 			= 	array($full_name,$issue,$updated_status); 
			$messageBody		= 	str_replace($constants, $rep_Array, $emailTemplates[0]['body']); 
			$mail				= 	$this->sendMail($email,$full_name,$subject,$messageBody,$settingsEmail);

		}

		Session::flash('flash_notice', $statusMessage); 
		return Redirect::back();
	}// end changeStatus()
}// end IssuesController
