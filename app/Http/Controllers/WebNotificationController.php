<?php
namespace App\Http\Controllers;
use App\Http\Controllers\BaseController; 
use App\Model\User;
use App\Model\StateDescription;
use Auth,Blade,Config,Cache,Cookie,DB,File,Hash,Input,Mail,Redirect,Request,Response,Session,URL,View,Validator;

/**
* AdminRoleController Controller
*
* Add your methods in the class below
*
*/
class WebNotificationController extends BaseController {
    public function storeToken(){
        $inputGet			=	Request::all();
        $userId   = $inputGet['user_id'];
        User::where('id',$userId)->update(array('device_token'=>$inputGet['device_token']));
        return response()->json(['Token successfully stored.']);
    }
  
    public function sendWebNotification(){
        $url = 'https://fcm.googleapis.com/fcm/send';
        // $user_token = User::whereNotNull('device_key')->pluck('device_key')->all();
        $user_token  = User::where('id',Auth::user()->id)->pluck('device_token')->first();
        // $user_token ='fidMP2stcViab0MkHNEBN7:APA91bFmizIegI3VNRMK5tmk4eLjQWo5kRaNP1xYVkLCiYTiJ-ruUI4MHIxlmfZpJXM-RyE_5x57cvXag09K7NaF3JwdAULvN-iwRtslsUtVuAhKO701deY5YOWt9KSNfPQRV4KczxLq';
          
        $serverKey = 'AAAA6p2seTs:APA91bExTn83tLoc4nsoAc8LqpWltcr63_Iv3N07u5drwJ3chSfW-eLSpA0xnIIsG1a-JXJRls-HJrvKmLbnei8OoC3v1KvXaLtwKxyYQLdfulFRJuVRMJKtpCifhRZ5dndaubN3wbWD';
  
        $data = [
            'to' => $user_token,
            'notification' => array('title' => 'Tdsadsadt', 'body' => ' ravi'),
            'aps' => array('title' => 'Title', 'body' => 'Body of msg'),
            'data' => array('title' => 'Title', 'body' => 'Body of msgasd')
        ];
        $encodedData = json_encode($data);

        $headers = [
            'Authorization:key=' . $serverKey,
            'Content-Type: application/json',
        ];
    
        $ch = curl_init();
      
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        // Disabling SSL Certificate support temporarly
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);        
        curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
        // Execute post
        $result = curl_exec($ch);
        if ($result === FALSE) {
            die('Curl failed: ' . curl_error($ch));
        }        
        // Close connection
        curl_close($ch);
        // FCM response
        dd($result);        
    }
    public function notificationRead(Request $request)
    {
        $inputGet			=	Request::all();
        $id = $inputGet['id'];
        $update = DB::table('notifications')->where('id',$id)->update(array('is_read'=>1));
        if($update){
            $notifications = DB::table('notifications')->where('user_id',Auth::id())->where('is_read',0)->orderBy('created_at', 'DESC')->limit(5)->get();
            $html ='';
            foreach ($notifications as $Notification){
		    
			$html .='<li class="notification_alert" id="'. $Notification->id.'">
					<figure>';
						 if(!empty($Notification->image)) {
			$html .='<img src="'.STREEKS_IMAGE_URL.$Notification->image.'">';
						} else {
			$html .='<img src="'.WEBSITE_IMG_URL.'cydefav.png">';
					}
            $html .='		</figure>
					<figcaption>
						<div class="notify-head-R-inner">
							<h4>'. $Notification->title.'</h4>';
							$time = date("H:i",strtotime($Notification->created_at));
            $html .=' <small>'. $time.'</small>
						</div>
						<p>'.$Notification->message.'</p>
                        <div class="notification_clear" style="float:right;" id="'.$Notification->id.'"><i class="fa fa-times" aria-hidden="true" ></i></div>
					</figcaption>
				</li>';
      
            }
            $html .='<div class="notification-blog-head">
                        <a href="javascript:void(0)" class="see-all clear_all" style="float:right;">Clear all</a>
                    </div>';
        $response = [
            "count" => count($notifications),
            "notification" => $html        
        ]; 
        return $response;
        }
    }

    public function clear(Request $request)
    {
        $notifications = DB::table('notifications')->where('user_id',Auth::id())->where('is_read',0)->orderBy('created_at', 'DESC')->limit(5)->get();
        foreach ($notifications as $notification){
            $update = DB::table('notifications')->where('id',$notification->id)->update(array('is_read'=>1));
        }
        $html = '';
        if($update){
			$html .='<li class="notification_alert" ></li>';
            
        }
        $response = [
            "count" => 0,
            "notification" => $html        
        ]; 
        return $response;
    }
}
