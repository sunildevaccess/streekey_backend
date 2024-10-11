<?php
namespace App\Http\Controllers;

use App\Http\Controllers\BaseController;
use App\Model\Streeks;
use App\Model\StreekGames;
use App\Model\Games;
use App\Model\EmailTemplate;
use App\Model\StreekParticipant;
use App\Model\EmailAction;
use App\Model\Answers;
use App\Model\Payment;
use App\Model\StreekPayout;
use App\Model\User;

use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, Redirect, Request, Response, Session, URL, View, Validator;
use Carbon\Carbon;

/**
 * AvatarController Controller
 *
 * Add your methods in the class below
 *
 */
class CroneController extends BaseController{ 
    //streeks
    public function moveStatus(){
        // echo 1; die;
        try {
            //code...
            $streeksstatus = DB::table('streeks')->where('status', 1)
            ->get();
            // $streeksstatus = Streeks::where('status',1)->get();
            foreach ($streeksstatus as $streeks){
                $id = $streeks->id;
                $publishDateTime = strtotime($streeks->publish_date_time);
                $current_date = strtotime(date('Y-m-d H:i:s'));

            // if ($current_date > $publishDateTime) {

                //SEND NOTIFICATIONS
                $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                                        ->where('is_verified', 1)
                                        ->where('device_token', '!=', null)
                                        ->pluck('device_token');
                $image = $streeks->image;
                $noti_message = $streeks->name . ' Streek has been published and is ready to join. Please login in now and join this New Streek.';
                $data = array( 
                    'title' => 'Streek Publish',
                    'body' => $noti_message,
                    "image" => $image,
                    'merchant' => 'yes'
                );

                // echo "<pre>";
                // print_r($streek_users_tokens);
                // echo "</pre>";
                //  die;
                $pushnptofication = sendPushNotification($streek_users_tokens, 'web', $data);
                // dd($pushnptofication);

                $streekupdate = Streeks::where('id', $streeks->id)->update(['status' => 2]);
                
                //SAVE NOTIFICATIONS HISTORY
                // $save_notification_history = User::whereIn('device_token',$streek_users_tokens)->pluck('id');
                // // echo"<pre>"; print_r($save_notification_history);die;
                // foreach ($save_notification_history as $user_id) {
                //    $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
                // }

                //publish streeks
              

            // }
        }
        } catch (\Throwable $th) {
            //throw $th;
            // Log::error("")
            dd($th->getMessage()); 
            
        }
		 

    }

    public function moveStatusToActive(){
        $streeksstatus = DB::table('streeks')->where('status', 2)->get();

        foreach ($streeksstatus as $streeks){
            $live_date_time = strtotime($streeks->live_date_time);
            $current_date = strtotime(date('Y-m-d H:i:s'));

            if ($current_date > $live_date_time){
                
                $minimum_users = $streeks->minimum_users;
                $joined_user = StreekParticipant::where('streek_id', $streeks->id)->pluck('amount', 'user_id');

                $streeks_payout = DB::table('streeks_payout')->where('streek_id', $streeks->id)->count();

                if ($minimum_users > count($joined_user) || count($joined_user) < $streeks_payout){
                    foreach ($joined_user as $key => $value){
                        $user_amount    = User::where('id', $key)->pluck('amount')->first();
                        $payAmountBack  = User::where('id', $key)->update(['amount' => $user_amount + $value]);
                    }

                    //SEND NOTIFICATIONS
                    $joined_users = StreekParticipant::where('streek_id', $streeks->id)->pluck('user_id');
                    if(count($joined_users)>0){

                    
                        $streek_users_tokens = User::where('is_deleted', 0)
                                                ->where('is_active', 1)
                                                ->where('is_verified', 1)
                                                ->where('device_token', '!=', null)
                                                ->where('id', $joined_users)->pluck('device_token');

                        $image = $streeks->image;
                        $noti_message = $streeks->name . ' Streek has been cancelled and your entry fee has been refunded.  Please sign in and look for another Streek to join.  Thank you!';
                        $data = array(
                            'title' => 'Streek has been cancelled',
                            'body' => $noti_message,
                            "image" => $image,
                            'merchant' => 'yes'
                        );
                        // $this->send_push_notification($streek_users_tokens, 'web', $data);
                        sendPushNotification($streek_users_tokens, 'web', $data);

                        //SAVE NOTIFICATIONS HISTORY
                        foreach ($joined_users as $user_id) {
                            $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
                        }
                    }
                    //cancel streek
                    $status = 5;
                }else {
                    
                    //SEND NOTIFICATIONS
                    $joined_users = StreekParticipant::where('streek_id', $streeks->id)->pluck('user_id');
                    $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                                            ->where('is_verified', 1)
                                            ->where('device_token', '!=', null)
                                            ->whereIn('id', $joined_users)->pluck('device_token');
                    $image = $streeks->image;
                    $noti_message = $streeks->name . ' Streek has just started. Wishing you Good Luck the rest of the way!';
                    $data = array(
                        'title' => 'Streek has been started',
                        'body' => $noti_message,
                        "image" => $image,
                        'merchant' => 'yes'
                    );
                    $this->send_push_notification($streek_users_tokens, 'web', $data);

                    //SAVE NOTIFICATIONS HISTORY
                    foreach ($joined_users as $user_id) {
                        $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
                    }

                    //live streek
                    $status = 3;
                }
                $streekupdate = Streeks::where('id', $streeks->id)
                    ->update(['status' => $status]);
            }
        }

    }

    public function moveStatusToGameStart(){
        $response = 0;
        $GamesStatus = games::where('status', 0)->get();
        //echo '<pre>'; print_r($GamesStatus); die;
        $current_date = date('Y-m-d H:i:s');
        $blank_arr = array();
        foreach ($GamesStatus as $Game){
            if (!empty($Game->start_time)){
                if ($current_date > $Game->start_time){

                    
                    $streek_id = DB::table('streeks_games')->where('game_id', $Game->id)
                                ->pluck('streek_id')
                                ->first();
                    if(!empty($streek_id)){
                        $streeks = DB::table('streeks')->where('id', $streek_id)->first();
                        $joined_user = StreekParticipant::where('streek_id', $streek_id)->pluck('user_id');
    
                       
                        $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                                                ->where('is_verified', 1)
                                                ->where('device_token', '!=', null)
                                                ->whereIn('id', $joined_user)->pluck('device_token');
                                                
                        
                    if(!empty($streeks)){
                            $image = $streeks->image;
                        
                        $noti_message = 'A New Game has been released!!! '.$Game->question.' for '. $streeks->name.' Streek has been released.  Please login in NOW and make your selections!';
                        $data = array(
                            'title' => 'Game has been released',
                            'body' => $noti_message,
                            "image" => $image,
                            'merchant' => 'yes'  
                        );
                        // $this->send_push_notification($streek_users_tokens, 'web', $data);
                        sendPushNotification($streek_users_tokens, 'web', $data);
    
                        foreach ($joined_user as $user_id){
                           $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
                        }
                    }
                        
                    }
                    //publish streeks
                    $gamesupdate = games::where('id', $Game->id)->update(['status' => 1]);
                   array_push($blank_arr,$Game->id);
               
                }
                
            }
        }
        $release_game = $blank_arr;
        return json_encode($release_game);
    
    }

    //game
    public function moveStatusToGameEnd(){
        $response = 0;
        $GamesStatus = games::where('status', 1)->get();
        $blank_arr = array();
        foreach ($GamesStatus as $Games){
            if (!empty($Games->end_time)){
                $id = $Games->id;
                $end_time = strtotime($Games->end_time);
                $current_date = strtotime(date('Y-m-d H:i:s'));
                if ($current_date > $end_time){
                    $streekupdate = games::where('id', $Games->id)
                        ->update(['status' => 2]);

                    $streek_id = DB::table('streeks_games')
                        ->where('game_id', $Games->id)
                        ->pluck('streek_id')
                        ->first();
                    $streeks = DB::table('streeks')->where('id', $streek_id)->first();
                    $current_streek_id = $streek_id;
                    $current_game_id = $id;
                    
                    $joined_user = StreekParticipant::where('streek_id', $streek_id)->pluck('user_id');
                    $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                                            ->where('is_verified', 1)
                                            ->where('device_token', '!=', null)
                                            ->whereIn('id', $joined_user)->pluck('device_token');
                    $image = $streeks->image;
                    $noti_message = $Games->question . ' Game of ' . $streeks->name . ' Streek has just started. Please follow the immersive experience live on your TV!'; 

                    $data = array(
                        'title' => 'Game has been started',
                        'body' => $noti_message,
                        "image" => $image,
                        'merchant' => 'yes'
                    );
                    $this->send_push_notification($streek_users_tokens, 'web', $data);

                    foreach ($joined_user as $user_id){
                        $this->send_notification_History($user_id, $data, $current_streek_id = "", $current_game_id = "", $noti_message, $image);


                        if(!empty($streek_id)){
                            $user_game_answer = Answers::where('streek_id',$streek_id)->where('user_id',$user_id)->where('game_id',$id)->first();
            
                            if(empty($user_game_answer)){
            
                                    $option_one = Answers::where('game_id',$id)->where('streek_id',$streek_id)->where('answer','option_one')->count();
            
                                    $option_two = Answers::where('game_id',$id)->where('streek_id',$streek_id)->where('answer','option_two')->count();
            
                                    if($option_one > $option_two){
                                        $answer = 'option_one';
                                    }elseif($option_one < $option_two){
                                        $answer = 'option_two';
                                    }else{
                                        if($id % 2 == 0){
                                            $answer = 'option_one';
                                        }else{
                                            $answer = 'option_two';
                                        }
                                    }
            
            
                                $answers = new Answers();
                                $answers->streek_id = $streek_id;
                                $answers->game_id = $id;
                                $answers->user_id = $user_id;
                                $answers->answer = $answer;
                                $answers->created_at = date('Y-m-d H:i:s');
                                $answers->updated_at = date('Y-m-d H:i:s');
                                $insert = $answers->save();       
                            }
            
                        }
                    }

                    if ($streekupdate == 1){
                        $response = 1;
                    }
                    
                    array_push($blank_arr,$Games->id);
                }
            }

        }
        $game_locked = $blank_arr;
        return json_encode($game_locked);

        // return view::make('crone',compact('game_locked'));
        // $current_date =date('Y-m-d H:i:s');
        // //end game notification before one hour
        // $GamesDate = games::where('status',1)->where('end_time','>=',$current_date)->get();
        // foreach($GamesDate as $Game){
        // 	if(!empty($Game->end_time)){
        

        // 		$endtime = strtotime($Game->end_time);
        // 		$dateAndTime = date($endtime - 60*60);
        // 		$oneHOurBack =date('Y-m-d H:i:s', $dateAndTime);
        // 		$BackTime = strtotime($oneHOurBack);
        // 		$currentDate = strtotime(date('Y-m-d H:i:s'));
        // 		if($currentDate  >= $BackTime) {
        // 			$streek_id = StreekGames::where('game_id',$Game->id)->pluck('streek_id')->first();
        // 			$streek = DB::table('streeks')->where('id',$streek_id)->first();
        // 			$userId = StreekParticipant::where('streek_id',$streek_id)->pluck('user_id')->first();
        // 			$notifications = DB::table('notifications')->where('streek_id',$streek_id)->where('user_id',$userId)->where('title','Reminder for Game Time.')->where('game_id',$Game->id)->first();
        // 		//	echo '<pre>'; print_r($streek); die;
        // 			//dd($userId);
        // 			// if($streek->status == 3){
        // 			// 	if(empty($notifications)){
        // 			// 		$streek_users_tokens = User::where('is_deleted',0)->where('is_active',1)->where('is_verified',1)->where('device_token','!=',null)->where('id',$userId)->pluck('device_token','id');
        // 			// 		$image =$streek->image;
        // 			// 		$Game_id = $Game->id;
        // 			// 		$noti_message  =	 $Game->question.'is about to end in one hour.';
        // 			// 		$data = array('title'=>'Reminder for Game Time.','message'=>$noti_message,"image"=>$image,'merchant'=>'yes');
        // 			// 		foreach($streek_users_tokens  as $user_id => $token){
        // 			// 			$this->send_push_notification($token,'web',$data);
        // 			// 			$this->send_notification_History($user_id,$data,$streek_id,$Game_id,$noti_message,$image);
        // 			// 		}
        // 			// 	}
        // 			// }
        

        // 		}
        // 	}
        // }
        // // //End send notification
        

        // dd($response);
        // return Response::json($response);
    }

    public function endStreek(){
        $streeks = DB::table('streeks')->where('status', 3)->get();
        //$streeks = Streeks::where('status',3)->get();
        foreach ($streeks as $streek){
            
            $streek_id          = $streek->id;
            $number_of_contest  = $streek->number_of_contest;
            $streeks_game_ids   = StreekGames::where('streek_id', $streek_id)->pluck('game_id')
            ->toArray();
            // echo"<pre>"; print_r($number_of_contest);die;
            
            if (count($streeks_game_ids) == $number_of_contest){
                $answer = Games::WhereIn('id', $streeks_game_ids)->where('answer', '!=', '')
                ->pluck('answer')
                ->toArray();
                if (count($answer) == $number_of_contest){
                    
                    $date = date("Y-m-d h:i:s");
                    $streekupdate = Streeks::where('id', $streek_id)->update(['status' => 4, 'end_date_time' => $date]);

                    //start send notification for End Streek
                    $joined_user = StreekParticipant::where('streek_id', $streek_id)->pluck('user_id');

                    $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                                            ->where('is_verified', 1)
                                            ->where('device_token', '!=', null)
                                            ->whereIn('id',$joined_user)->pluck('device_token');
                    $image = $streek->image;
                    $noti_message =$streek->name .' Streek has now Ended. All Payouts will be processed soon!  Please login and sign up for another Streek to play!';

                    $data = array(
                        'title' => 'Streek has been Ended.',
                        'body' => $noti_message,
                        "image" => $image,
                        'merchant' => 'yes'
                    );
                    $this->send_push_notification($streek_users_tokens, 'web', $data);

                    foreach ($joined_user as $user_id){
                        $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
                    }
                    //End send notification for End Streek
                }
            }
        }

    }

    public function wonStreek(){
        $streeks = Streeks::where('status', 4)->get();
        $userData = [];
        foreach ($streeks as $streek){
            $streek_id = $streek->id;
            $userData[$streek_id] = [];
            $answers = DB::table("answers")->where('streek_id', $streek_id)
            ->where('valid_answer', '!=', '')
            ->whereColumn('valid_answer', 'answer')
            ->get()
            ->toArray();
            
            $wrong_answer_user=[];
            $wrong_answer_array= DB::table("answers")->where('streek_id', $streek_id)
            ->where('valid_answer', '!=', '')
            ->get()
            ->toArray();
            
            foreach($wrong_answer_array as $wrong_anwser){
                if($wrong_anwser->answer != $wrong_anwser->valid_answer){
                    $wrong_answer_user[]= $wrong_anwser->user_id;
                }
            }   
           
            $right_question_user_array=[];    
            if (!empty($answers)){
                
                foreach ($answers as $answersData){
                    $user_id = $answersData->user_id;
                    
                    if (array_key_exists($user_id, $userData[$streek_id])) {
                        $userData[$streek_id][$user_id] = ++$userData[$streek_id][$user_id];
                        
                    }else{
                        
                        $userData[$streek_id][$user_id] = 1;
                    }
                    
                    if(!in_array($user_id,$right_question_user_array)){
                        $right_question_user_array[]=$user_id;
                        
                    }
                }
            }
        }
        
        
        if(count($streeks)>0){
            $right_question_user_array=array_unique($right_question_user_array);
            
        }
        
        //forrank
        $finelData = array();
        foreach ($userData as $user_id => $value){
            
            arsort($value);
            foreach ($value as $key => $x_value){
                $finelData[$key] = $x_value;
                
            }
        }
        // echo"<pre>";  print_r($finelData);die;
        
        //forrank
        $finalArr = [];
        if ($userData){
            
            foreach ($userData as $key => $streekData){
                
                foreach ($streekData as $key2 => $winerData){
                    
                    $finalArr[$key][$winerData][] = $key2;
                    
                    // for knockout user on first question 
                    $result=array_diff(array_unique($wrong_answer_user),$right_question_user_array); 
                      $finalArr[$key][0] = array_values($result);
                    }if (isset($finalArr[$key])){
                        krsort($finalArr[$key]);
                    }
                }
                

        }

        
        if ($finalArr){
            $winner_position=0;
            $total_paid_position=0;
            $pending_paid_position=0;
            
            foreach ($finalArr as $key => $all_winner_users_list){
                
                $streekId = $key;
                $winner_position        =   count($all_winner_users_list);
                
                $payout_array           =   StreekPayout::where('streek_id', $streekId)->select('amount')->orderBy('id','desc')->get();
                
                $total_paid_position    =   count($payout_array);
                $pending_paid_position  =   $total_paid_position-$winner_position;
                
                $array = [];
                $rank = 1;
                
                foreach ($finelData as $user_id => $answerCount){
                    if (in_array($answerCount, $array)){
                        $rank == $rank--;
                    }
                    
                    DB::table("streek_participant")->where('streek_id', $streekId)->where('user_id', $user_id)->update(['rank' => $rank]);
                    array_push($array, $answerCount);
                    $rank++;
                    Session::put('rank', $rank);
                }

                $all_winner_users_list = array_reverse($all_winner_users_list);
                
                $total_participant_user = DB::table("streek_participant")->where('streek_id', $streekId)->count();
                
                foreach($payout_array as $key => $all_payout){
                    $payout_array[$key] = $all_payout['amount'];
                }
                
                // sqdkf
                $backup = 0;
                $live = 0;
                foreach ($all_winner_users_list as $users) {
                    $slot = count($users);
                    $live += $slot;
                    $liveM = $total_participant_user-$live;
                  $array = $payout_array;
                if ($liveM < count($array)) {
                    $amount = 0;
                    for ($i = 0; $i < count($array) - $liveM; $i++) {
                        $amount += $array[$i];
                    }
                    $payOut = ($amount - $backup) / $slot;
                    $backup += ($amount - $backup);
                    // for ($i = 1; $i <= $slot; $i++) {
                      
                    //   echo"<pre>"; echo "position " . ($liveM + $i) . " payOut " . $payOut . "\n";
                    // }
                    foreach($users as $user){
                        $user_amount = User::where('id', $user)->pluck('amount')->first();
                        $updateAmount       = $user_amount + $payOut;
                        $payAmountBack      = User::where('id', $user)->update(['amount' => $updateAmount]);
                        $PaymentDone        = Streeks::where('id', $streekId)->update(['status' => 6]);
                        $update_won_user    = DB::table("streek_participant")
                                            ->where('streek_id', $streekId)->where('user_id', $user)
                                            ->update(['status' => 3, 'won_amount' => $payOut]);

                        $finalWinUser[] = $user;

                        $date = date('Y/m/d H:i:s');
                        DB::table('transactions')->insert(array(
                            'user_id' => $user,
                            'amount' => $payOut,
                            'status' => 'done',
                            'reason' => 'Won Streek',
                            'type' => 'Credit',
                            'transaction_id' => !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
                            'created_at' => $date,
                            'updated_at' => $date,
                        ));
                    }
                    $streek_won_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                                                    ->where('is_verified', 1)
                                                    ->where('device_token', '!=', null)
                                                    ->whereIn('id', $users)->pluck('device_token');

                    $streek = DB::table('streeks')->where('id', $streekId)->first();
                    $image = $streek->image;
                    $noti_message = 'Congratulations!  You have Won our ' . $streek->name .' Streek. Please login and join another Streek to play!'; 

                    $data = array(
                        'title' => 'You have Won this streek',
                        'body' => $noti_message,
                        "image" => $image,
                        'merchant' => 'yes'
                    );
                    $this->send_push_notification($streek_won_users_tokens, 'web', $data);
                    foreach ($users as $user_id){
                        $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
                    }
                    $streek = DB::table('streek_participant')->where('streek_id', $streekId)->where('status',1)->update(['status'=>2]);

                } else {
                    foreach ($users as $userId){
                        $user_amount = User::where('id', $userId)->pluck('amount')->first();
                        $updateAmount       = $user_amount;
                        $payAmountBack      = User::where('id', $userId)->update(['amount' => $updateAmount]);
                        //    $PaymentDone        = Streeks::where('id', $streekId)->update(['status' => 6]);
                        $update_won_user    = DB::table("streek_participant")
                                                ->where('streek_id', $streekId)
                                                ->where('user_id', $userId)
                                                ->update(['status' => 2, 'won_amount' => 0]);

                        $finalWinUser[] = $userId;

                        $date = date('Y/m/d H:i:s');
                        DB::table('transactions')->insert(array(
                            'user_id' => $userId,
                            'amount' => 0,
                            'status' => 'done',
                            'reason' => 'Lost Streek',
                            'type' => 'Credit',
                            'transaction_id' => !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
                            'created_at' => $date,
                            'updated_at' => $date,
                        ));
                    }
                    $streek_lost_users_tokens = User::where('is_deleted', 0)
                    ->where('is_active', 1)
                    ->where('is_verified', 1)
                    ->where('device_token', '!=', null)
                    ->whereIn('id', $users)->pluck('device_token');

                    $streek = DB::table('streeks')->where('id', $streekId)->first();
                    $image = $streek->image;
                    $noti_message = 'Sorry!!! You have lost in our ' . $streek->name .' Streek. Please login and join another Streek!';
                    $data = array(
                    'title' => 'You have lost this streek',
                    'body' => $noti_message,
                    "image" => $image,
                    'merchant' => 'yes'
                    );
                    $this->send_push_notification($streek_lost_users_tokens, 'web', $data);
                    foreach ($users as $user_id){
                    $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
                    }

                    $streek = DB::table('streek_participant')->where('streek_id', $streekId)->where('status',1)->update(['status'=>2]);
                    echo "liveM less than payout position\n";
                  }
                  
                }
    
                $rank = Session::get('rank');
               }
            Session::forget('rank');
        }

    }
    public function sendNotificationUserBelowBalance(){

        //send notification blow blance $20
        $streek_users_tokens = User::where('is_deleted', 0)->where('amount', '<', 20)
                            ->where('is_active', 1)
                            ->where('is_verified', 1)
                            ->where('device_token', '!=', null)
                            ->pluck('device_token');
        $image = '';
        $noti_message = 'Hello!  Your balance is below $20. Please login and deposit some funds so you can continue to PLAY. Make sure to check and see what promos you are eligible for.';
        $data = array(
            'title' => 'Insufficient balance',
            'body' => $noti_message,
            "image" => $image,
            'merchant' => 'yes'
        );
        $this->send_push_notification($streek_users_tokens, 'web', $data);

        $save_notification_history = User::whereIn('device_token',$streek_users_tokens)->pluck('id');
        foreach ($save_notification_history as $user_id){
           $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image = "");
        }

    }

    public function sendNotificationUserToInfornToJoin(){
        $current_date = date('Y-m-d H:i:s');
        //end streen notification before one hour publish
        $StreekStatus = DB::table('streeks')->where('status', 2)
            ->where('live_date_time', '>=', $current_date)->get();
        foreach ($StreekStatus as $streek){
            if (!empty($streek->live_date_time)){

                $livedate = strtotime($streek->live_date_time);
                $dateAndTime = date($livedate - 60 * 60);

                $oneHOurBack = date('Y-m-d H:i:s', $dateAndTime);
                $BackTime = strtotime($oneHOurBack);
                $currentDate = strtotime(date('Y-m-d H:i:s'));

                if ($currentDate >= $BackTime){
                    $userId = StreekParticipant::where('streek_id', $streek->id)->pluck('user_id');

                    $notifications = DB::table('notifications')->where('streek_id', $streek->id)
                                    ->where('title', 'Reminder for Streek Join.')
                                    ->first();

                    if (empty($notifications)){
                        $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                                            ->where('is_verified', 1)
                                            ->where('device_token', '!=', null)
                                            ->whereNotIn('id', $userId)->pluck('device_token');
                        $streek_id = $streek->id;
                        $image = $streek->image;
                        $noti_message = $streek->name .' is about to Publish in one hour and then will be available to join.';
                        $data = array(
                            'title'     => 'Reminder for Streek Join.',
                            'body'      => $noti_message,
                            "image"     => $image,
                            'merchant'  => 'yes'
                        );
                        $this->send_push_notification($streek_users_tokens, 'web', $data);
                        $save_notification_history = User::whereIn('device_token',$streek_users_tokens)->pluck('id');
                        foreach ($save_notification_history as $user_id){
                           $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image = "");
                        }
                    }
                }
            }
        }
    }

    // public function rank(){
    // 	$streeks = Streeks::where('status',6)->get();
    // 	$userData = [];
    // 	foreach($streeks as $streek){
    // 		$streek_id = $streek->id;
    // 		$userData[$streek_id] = [];
    //         $answers		=	DB::table("answers")->where('streek_id',$streek_id)
    // 									->where('valid_answer','!=','')
    // 									->whereColumn('valid_answer','answer')
    // 									->get()->toArray();
    // 		$otherUser = DB::table("answers")->where('streek_id',$streek_id)
    // 					->where('valid_answer','!=','')
    // 					->whereColumn('valid_answer','answer')
    // 					->get()->toArray();
    

    // 		foreach($answers as $answersData){
    // 			$user_id = $answersData->user_id;
    // 			if(array_key_exists($user_id,$userData[$streek_id])){
    // 				$userData[$streek_id][$user_id] =	++$userData[$streek_id][$user_id];
    // 			}else{
    // 				$userData[$streek_id][$user_id] = 1;
    // 			}
    // 		}
    // 		echo '<pre>';
    // 		print_r($userData); die;
    // 		$finelData = array();
    // 		foreach($userData as $user_id=>$value){
    // 			arsort($value);
    // 			foreach($value as $key=>$x_value){
    // 				$finelData[$key] = $x_value;
    // 			}
    // 		}
    

    // 		$array=[];
    // 		$rank=1;
    // 		foreach($finelData as $user_id=>$answerCount){
    // 			if(in_array($answerCount,$array)){
    // 				$rank == $rank--;
    // 			}
    // 			DB::table("streek_participant")->where('streek_id',$streek_id)->where('user_id',$user_id)->update(['rank'=>$rank]);
    // 			array_push($array,$answerCount);
    // 			$rank++;
    // 		}
    // 	   }
    // }
    

    public function insertRendomAnswer(){
        $counter = 1;
        $current_time  = date('Y-m-d H:i:s');
        $streeksstatus = DB::table('streeks')
                        ->whereIn('status',[2,3])
                        ->get();
        foreach ($streeksstatus as $streeks){
            $streek_id = $streeks->id;
            $streek_game_array =   DB::table('streeks_games')->where('streek_id',$streek_id)->pluck('game_id')->toArray();
      
            if(!empty($streek_game_array)){
                $ended_games = DB::table('games')->whereIn('id',$streek_game_array)->where('status',2)->pluck('id')->toArray();
                
                if(!empty($ended_games)){
                    $streek_participants = DB::table('streek_participant')->where('streek_id',$streek_id)->where('knockout_status',0)->pluck('user_id')->toArray();
                    foreach ($ended_games as $game_id){
                        
                        foreach($streek_participants as $user_id){
                            $check_answer_exist = DB::table('answers')->where('streek_id',$streek_id)->where('game_id',$game_id)->where('user_id',$user_id)->pluck('id')->toArray();
                            if(empty($check_answer_exist)){

                                $total_questions_answer = DB::table('answers')->where('streek_id', $streek_id)->where('game_id', $game_id)->count();
                                
                                
                                $all_users_answers = DB::table('answers')->where('streek_id', $streek_id)->where('game_id', $game_id)->groupBy('answer')->select(DB::raw('count(*) as total'),'answer')
                                ->get();

                                $option_one_percent =0;
                                $option_two_percent =0;

                                foreach($all_users_answers as $user_answer){
                                    if($user_answer->answer == 'option_two'){
                                        $val1 =$user_answer->total/ $total_questions_answer;
                                        $option_two_percent = number_format($val1 * 100 , 0);
                                        
                                    }
                                    
                                    if($user_answer->answer == 'option_one'){
                                        $val1 =$user_answer->total/ $total_questions_answer;
                                        
                                        $option_one_percent = number_format($val1 * 100 , 0);
                                        
                                    }
                                }


                                if($option_one_percent > 50){
                                    $answer = 'option_one';

                                }elseif($option_two_percent > 50){
                                    $answer = 'option_two';

                                }else{
                                    if($counter % 2 == 0){
                                        $answer = 'option_one';
                                    }else{
                                        $answer = 'option_two';
                                    }
                                }

                                $knockout_status = DB::table('answers')->insert(['streek_id' => $streek_id,'user_id' => $user_id,'game_id' => $game_id,'answer' => $answer, "created_at" => date("Y-m-d H:i:s") , "updated_at" => date("Y-m-d H:i:s")]);
                            }
                            
                        }
                        $counter++;
                    }
                }
            }
        }
    }

    // public function knockout(){
    //     $counter = 1;
    //     $current_time  = date('Y-m-d H:i:s');
    //     $streeksstatus = DB::table('streeks')
    //                     ->whereIn('status',[2,3])
    //                     ->get();

       
    //     foreach ($streeksstatus as $streeks){
    //         $streek_id = $streeks->id;
    //         $streek_game_array =   DB::table('streeks_games')->where('streek_id',$streek_id)->pluck('game_id')->toArray();
      
    //         if(!empty($streek_game_array)){
    //             $ended_games = DB::table('games')->whereIn('id',$streek_game_array)->where('status',2)->pluck('id')->toArray();
                
    //             if(!empty($ended_games)){
    //                 $streek_participants = DB::table('streek_participant')->where('streek_id',$streek_id)->pluck('user_id')->toArray();
    //                 foreach ($ended_games as $game_id){
    //                     foreach($streek_participants as $user_id){


    //                         $checkKnockOut = DB::table('answers')->where('streek_id',$streek_id)
    //                                         ->where('game_id',$game_id)->where('user_id',$user_id)
    //                                         ->pluck('answer')->toArray();

    //                         dd($checkKnockOut);

    //                     }
    //                     $counter++;
    //                 }

    //             }
    //         }
    //     }
    // }


    // public function wonStreek(){
    //     $streeks = Streeks::where('status', 4)->get();
    //     $userData = [];
    //     foreach ($streeks as $streek){
    //         $streek_id = $streek->id;
    //         $userData[$streek_id] = [];
    //         $answers = DB::table("answers")->where('streek_id', $streek_id)->where('valid_answer', '!=', '')
    //             ->whereColumn('valid_answer', 'answer')
    //             ->get()
    //             ->toArray();

    //         if (!empty($answers)){
    //             foreach ($answers as $answersData){
    //                 $user_id = $answersData->user_id;
    //                 if (array_key_exists($user_id, $userData[$streek_id])) {
    //                     $userData[$streek_id][$user_id] = ++$userData[$streek_id][$user_id];

    //                 }else{

    //                     $userData[$streek_id][$user_id] = 1;
    //                 }
    //             }
    //         }else{
    //             $noresult = Streeks::where('id', $streek_id)->update(['status' => 7]);
    //         }
    //     }
    //     // echo '<pre>'; print_r( $userData); die;
    //     //forrank
    //     $finelData = array();
    //     foreach ($userData as $user_id => $value){
    //         arsort($value);
    //         foreach ($value as $key => $x_value){
    //             $finelData[$key] = $x_value;
    //         }
    //     }


    //     //forrank
    //     $finalArr = [];
    //     if ($userData){
    //         foreach ($userData as $key => $streekData){
    //             foreach ($streekData as $key2 => $winerData){
    //                 $finalArr[$key][$winerData][] = $key2;

    //             }if (isset($finalArr[$key])){
    //                 krsort($finalArr[$key]);
    //             }
    //         }
    //     }
    //     // echo '<pre>';
    //     // 	print_r($userData); die;

       
    //     if ($finalArr){

    //         // echo '<pre>';
    //         // print_r($finalArr); die;
    //         foreach ($finalArr as $key => $sendmony){
    //             $streekId = $key;
    //             $position = 1;
    //             $finalWinUser = [];
    //             foreach ($sendmony as $wiinerPos){

    //                 $curruntpossisionamount = StreekPayout::where('streek_id', $streekId)->where('position', $position)->pluck('amount')
    //                     ->first();
    //                 $distributeamount = $curruntpossisionamount / count($wiinerPos);
    //                 $distributeamount = round($distributeamount, 2);
    //                 $position++;

    //                 if (!empty($distributeamount) && $distributeamount > 0){
    //                     foreach ($wiinerPos as $userId){
    //                         $user_amount = User::where('id', $userId)->pluck('amount')->first();
    //                         $updateAmount       = $user_amount + $distributeamount;
    //                         $payAmountBack      = User::where('id', $userId)->update(['amount' => $updateAmount]);
    //                         $PaymentDone        = Streeks::where('id', $streekId)->update(['status' => 6]);
    //                         $update_won_user    = DB::table("streek_participant")
    //                                             ->where('streek_id', $streekId)->where('user_id', $userId)
    //                                             ->update(['status' => 3, 'won_amount' => $distributeamount]);

    //                         $finalWinUser[] = $userId;

    //                         $date = date('Y/m/d H:i:s');
    //                         DB::table('transactions')->insert(array(
    //                             'user_id' => $userId,
    //                             'amount' => $distributeamount,
    //                             'status' => 'done',
    //                             'reason' => 'Won Streek',
    //                             'type' => 'Credit',
    //                             'transaction_id' => !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
    //                             'created_at' => $date,
    //                             'updated_at' => $date,
    //                         ));

    //                     }
    //                 }
    //                 // else{
    //                 // 	$noresult = Streeks::where('id',$streek_id)->update(['status'=>7]);
    //                 // }
                    
    //             }

    //             $array = [];
    //             $rank = 1;

    //             foreach ($finelData as $user_id => $answerCount){
    //                 if (in_array($answerCount, $array)){
    //                     $rank == $rank--;
    //                 }

    //                 DB::table("streek_participant")->where('streek_id', $streekId)->where('user_id', $user_id)->update(['rank' => $rank]);
    //                 array_push($array, $answerCount);
    //                 $rank++;
    //                 Session::put('rank', $rank);
    //             }

    //             //send notification won users
    //             $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
    //                                     ->where('is_verified', 1)
    //                                     ->where('device_token', '!=', null)
    //                                     ->whereIn('id', $finalWinUser)->pluck('device_token', 'id');

    //             $streeks = DB::table('streeks')->where('id', $streekId)->first();
    //             //$streek_name  = 	Streeks::where('id',$streekId)->pluck('name');
    //             $streek_image = $streeks->image;
    //             $noti_message = 'You have won ' . $streeks->name . ' streek';
    //             $data = array(
    //                 'title' => 'You have won this streek',
    //                 'message' => $noti_message,
    //                 "image" => $streek_image,
    //                 'merchant' => 'yes'
    //             );
    //             foreach ($streek_users_tokens as $user_id => $token){
    //                 $this->send_push_notification($token, 'web', $data);
    //                 $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $streek_image);
    //             }

    //             $rank = Session::get('rank');
    //             ///	send notification lost users
    //             $lost_users = [];
    //             foreach ($finalWinUser as $key => $value){
    //                 $key = $key + 1;
    //                 $lost_users[$key] = $value;
    //             }

    //             $update_lost_user = DB::table("streek_participant")->where('streek_id', $streekId)->whereNotIn('user_id', $lost_users)->update(['status' => 2, 'won_amount' => 0]);

    //             // DB::table("streek_participant")->where('streek_id',$streekId)->where('user_id',$user_id)->update(['rank'=>$rank]);
    //             $lost_user_ids = DB::table("streek_participant")->where('streek_id', $streekId)->whereNotIn('user_id', $lost_users)->pluck('user_id')
    //                 ->toArray();

    //             $streek_lost_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
    //                                         ->where('is_verified', 1)
    //                                         ->where('device_token', '!=', null)
    //                                         ->whereIn('id', $lost_user_ids)->pluck('device_token', 'id');

    //             $streek = DB::table('streeks')->where('id', $streekId)->first();
    //             $image = $streek->image;
    //             $noti_message = 'You have lost this ' . $streek->name . 'streek';
    //             $data = array(
    //                 'title' => 'You have lost this streek',
    //                 'message' => $noti_message,
    //                 "image" => $image,
    //                 'merchant' => 'yes'
    //             );
    //             foreach ($streek_lost_users_tokens as $user_id => $token){
    //                 $this->send_push_notification($token, 'web', $data);
    //                 $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
    //             }
    //         }

    //         Session::forget('rank');
    //     }

    // }


    public function insertStreekManually(){
        date_default_timezone_set('Asia/Kolkata');
        $current_date = date('Y-m-d H:i:s');

        $publish_date_time = date("Y-m-d H:i:s", strtotime('+1 hour'));
        $live_date_time = date("Y-m-d H:i:s", strtotime('+9 hour'));
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

            // generate a pin based on 2 * 7 digits + a random character
        $pin = mt_rand(1000000, 9999999)
            . mt_rand(1000000, 9999999)
            . $characters[rand(0, strlen($characters) - 1)];
            
            // shuffle the result
        $string = str_shuffle($pin);
         DB::statement("INSERT INTO `streeks` (`id`, `name`, `slug`, `image`, `entry_fee`, `minimum_users`, `maximum_users`, `admin_cut`, `publish_date_time`, `live_date_time`, `end_date_time`, `number_of_contest`, `paid_position`, `status`, `description`, `created_at`, `updated_at`) VALUES (NULL, '$string', '$string', 'DEC2022/1670927081-streeks.jpg', '1.00', '1', '10', NULL, '$publish_date_time', '$live_date_time', NULL, '10', '1', '1', '$string', '2022-12-13 02:24:41', '2022-12-13 02:24:41')");
    }

    public function insertGameManually(){
        date_default_timezone_set('Asia/Kolkata');
        $current_date = date('Y-m-d H:i:s');

        $publish_date_time = date("Y-m-d H:i:s", strtotime('+1 hour'));
        $live_date_time = date("Y-m-d H:i:s", strtotime('+6 hour'));
        for($i=0 ; $i<10; $i++){
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        // generate a pin based on 2 * 7 digits + a random character
        $pin = mt_rand(1000000, 9999999)
                . mt_rand(1000000, 9999999)
                . $characters[rand(0, strlen($characters) - 1)];
            
            // shuffle the result
        $string = str_shuffle($pin);
            DB::statement(" INSERT INTO `games` (`id`, `name`, `question`, `option_one`, `option_two`, `answer`, `answerhint`, `start_time`, `end_time`, `hint`, `is_active`, `status`, `is_deleted`, `created_at`, `updated_at`) VALUES (NULL, NULL, '$string', 'a', 'b', NULL, NULL, '$publish_date_time', '$live_date_time', '', '1', '0', '0', '$current_date', '$current_date');");
        }
    }
}

