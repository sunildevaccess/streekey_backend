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
use App\Model\OptionChooseByUsers;
use App\Model\AdminHousingAmount;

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

                // $pushnptofication =  $this->send_push_notification($streek_users_tokens, 'web', $data);
                $pushnptofication = sendPushNotification($streek_users_tokens, 'web', $data);
                // echo "<pre>";
                // print_r($streek_users_tokens);
                // echo "</pre>";
                //  die;
                $pushnptofication = sendPushNotification($streek_users_tokens, 'web', $data);
                // dd($pushnptofication);

                $streekupdate = Streeks::where('id', $streeks->id)->update(['status' => 2]);
                
               // SAVE NOTIFICATIONS HISTORY
                $save_notification_history = User::whereIn('device_token',$streek_users_tokens)->pluck('id');
                foreach ($save_notification_history as $user_id) {
                   $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
                }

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

                    AdminHousingAmount::where('streek_id',$streeks->id)->update(['amount'=> 0]);

                    //SEND NOTIFICATIONS
                    $joined_users = StreekParticipant::where('streek_id', $streeks->id)->pluck('user_id');
                    if(count($joined_users)>0){

                    
                        $streek_users_tokens = User::where('is_deleted', 0)
                                                ->where('is_active', 1)
                                                ->where('is_verified', 1)
                                                ->where('device_token', '!=', null)
                                                ->whereIn('id', $joined_users)->pluck('device_token');

                        $image = $streeks->image;
                        $noti_message = $streeks->name . ' Streek has been cancelled and your entry fee has been refunded.  Please sign in and look for another Streek to join.  Thank you!';
                        $data = array(
                            'title' => 'Streek has been cancelled',
                            'body' => $noti_message,
                            "image" => $image,
                            'merchant' => 'yes'
                        );
                        // $this->send_push_notification($streek_users_tokens, 'web', $data);
                        $pushnptofication = sendPushNotification($streek_users_tokens, 'web', $data);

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
                    // $this->send_push_notification($streek_users_tokens, 'web', $data);
                    $pushnptofication = sendPushNotification($streek_users_tokens, 'web', $data);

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
        // $streeks = Streeks::where('status', 3)->get(); 
        $GamesStatus = games::where('status', 0)->get();  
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
                            // $pushnptofication = sendPushNotification($streek_users_tokens, 'web', $data);
        
                            foreach ($joined_user as $user_id){
                            $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
                            }
                            $gamesupdate = games::where('id', $Game->id)->update(['status' => 1]);
                            array_push($blank_arr,$Game->id);
                        }
                        
                    }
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

                        \Log::info("api for set status 2 for games", array());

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
                    // $this->send_push_notification($streek_users_tokens, 'web', $data);
                    $pushnptofication = sendPushNotification($streek_users_tokens, 'web', $data);

                    $streekjoinUsers = StreekParticipant::where('streek_id', $streek_id)->get();
                    foreach ($streekjoinUsers as $user_id){
                        $this->send_notification_History($user_id->user_id, $data, $current_streek_id = "", $current_game_id = "", $noti_message, $image);


                        if(!empty($streek_id) && $user_id->knockout_status != 2){
                            $user_game_answer = Answers::where('streek_id',$streek_id)->where('user_id',$user_id->user_id)->where('game_id',$id)->first();
            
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
                                $answers->user_id = $user_id->user_id;
                                $answers->answer = $answer;
                                $answers->created_at = date('Y-m-d H:i:s');
                                $answers->updated_at = date('Y-m-d H:i:s');
                                $insert = $answers->save();
                                
                                
                                $choosen = OptionChooseByUsers::where('streek_id', $streek_id)->where('game_id', $id)->where('user_id', $user_id->user_id)->first();

                                if (!empty($choosen)) {
                                    OptionChooseByUsers::where('streek_id', $streek_id)->where('game_id', $id)->where('user_id', $user_id->user_id)->update(['options' => $answer]);
                                } else {
                                    $obj = new OptionChooseByUsers();
                                    $obj->streek_id = $streek_id;
                                    $obj->game_id   = $id;
                                    $obj->user_id   = $user_id->user_id;
                                    $obj->options    = $answer;
                                    $obj->save();
                                }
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


                    // assing first rank to those user who alive until the game streek end 

                    $aliveUsers = StreekParticipant::where('streek_id',$streek_id)->where('knockout_status',0)->pluck('user_id');

                    if ($aliveUsers->count() > 0) {
                        // All alive users get rank 1
                        foreach ($aliveUsers as $uid) {
                            DB::table('streek_participant')
                                ->where('streek_id', $streek_id)
                                ->where('user_id', $uid)
                                ->update(['rank' => 1]);
                        }
                    }

                    // assign first rank code end here 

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
                    // $this->send_push_notification($streek_users_tokens, 'web', $data);
                    $pushnptofication = sendPushNotification($streek_users_tokens, 'web', $data);

                    foreach ($joined_user as $user_id){
                        $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
                    }
                    //End send notification for End Streek
                }
            }
        }
    }

    // public function wonStreek(){ 
    //     $streeks = Streeks::where('status', 4)->get();
    //     // pr($streeks->toArray()); die;
    //     $userData = [];
    //     $totalPartcipents = [];
    //     $totalPaidPosition = [];
    //     foreach ($streeks as $streek){
    //         $streek_id = $streek->id;
    //         $userData[$streek_id] = [];
    //         $answers = DB::table("answers")
    //         ->where('streek_id', $streek_id)
    //         ->whereNotNull('valid_answer')
    //         ->whereColumn('valid_answer', 'answer')
    //         ->get()
    //         ->toArray();

    //         if(empty($answer)){
    //             $totalPartcipents[$streek->id] = DB::table('streek_participant')->where('streek_id', $streek->id)->where('knockout_status',2)->count();
    //             $totalPaidPosition[$streek->id] = DB::table('streeks_payout')->where('streek_id', $streek->id)->sum('amount');
    //         }
    //         // pr($answers); die;
            
    //         $wrong_answer_user=[];
    //         $wrong_answer_array= DB::table("answers")->where('streek_id', $streek_id)
    //         ->where('valid_answer', '!=', '')
    //         ->get()
    //         ->toArray();
    //         // pr($wrong_answer_array); 
            
    //         foreach($wrong_answer_array as $wrong_anwser){
    //             if($wrong_anwser->answer != $wrong_anwser->valid_answer){
    //                 $wrong_answer_user[]= $wrong_anwser->user_id;
    //             }
    //         }   
           
    //         $right_question_user_array=[];    
    //         if (!empty($answers)){
                
    //             foreach ($answers as $answersData){
    //                 $user_id = $answersData->user_id;
                    
    //                 if (array_key_exists($user_id, $userData[$streek_id])) {
    //                     $userData[$streek_id][$user_id] = ++$userData[$streek_id][$user_id];
    //                 }else{                        
    //                     $userData[$streek_id][$user_id] = 1;
    //                 }                   
    //                 if(!in_array($user_id,$right_question_user_array)){
    //                     $right_question_user_array[]=$user_id; 
    //                 }
    //             }
    //         }
    //     }
    //     if(count($streeks)>0){
    //         $right_question_user_array=array_unique($right_question_user_array);
            
    //     }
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
                    
    //                 // for knockout user on first question 
    //                 $result=array_diff(array_unique($wrong_answer_user),$right_question_user_array); 
    //                   $finalArr[$key][0] = array_values($result);
    //             }   if (isset($finalArr[$key])){
    //                     krsort($finalArr[$key]);
    //                 }
    //             }
    //     }

    //     // pr($finalArr); die;
    //     if ($finalArr){
    //         // echo 1; die;
    //         $winner_position=0;
    //         $total_paid_position=0;
    //         $pending_paid_position=0;
            
    //         foreach ($finalArr as $key => $all_winner_users_list){
                
    //             $streekId = $key;
    //             $winner_position        =   count($all_winner_users_list);
                
    //             $payout_array           =   StreekPayout::where('streek_id', $streekId)->select('amount')->orderBy('id','desc')->get();
                
    //             $total_paid_position    =   count($payout_array);
    //             $pending_paid_position  =   $total_paid_position-$winner_position;
                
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

    //             $all_winner_users_list = array_reverse($all_winner_users_list);
                
    //             $total_participant_user = DB::table("streek_participant")->where('streek_id', $streekId)->count();
                
    //             foreach($payout_array as $key => $all_payout){
    //                 $payout_array[$key] = $all_payout['amount'];
    //             }
                
    //             $backup = 0;
    //             $live = 0;
    //             foreach ($all_winner_users_list as $users) {
    //                 $slot = count($users);
    //                 $live += $slot;
    //                 $liveM = $total_participant_user-$live;
    //                 $array = $payout_array;
    //             if ($liveM < count($array)) {
    //                 \Log::info("won streek",array()); 
    //                 $amount = 0;
    //                 for ($i = 0; $i < count($array) - $liveM; $i++) {
    //                     if (isset($array[$i])) { // Ensure the key exists before using it
    //                         $amount += $array[$i];
    //                     }
    //                 }
    //                 $payOut = ($amount - $backup) / $slot;
    //                 $backup += ($amount - $backup);
    //                 // for ($i = 1; $i <= $slot; $i++) {
                      
    //                 //   echo"<pre>"; echo "position " . ($liveM + $i) . " payOut " . $payOut . "\n";
    //                 // }
    //                 foreach($users as $user){
    //                     $payOut = floor($payOut * 100) / 100;
    //                     $user_amount = User::where('id', $user)->pluck('amount')->first();
    //                     $updateAmount       = $user_amount + $payOut;
    //                     $payAmountBack      = User::where('id', $user)->update(['amount' => $updateAmount]);
    //                     $PaymentDone        = Streeks::where('id', $streekId)->update(['status' => 6]);
    //                     $update_won_user    = DB::table("streek_participant")
    //                                         ->where('streek_id', $streekId)->where('user_id', $user)
    //                                         ->update(['status' => 3, 'won_amount' => $payOut]);

    //                     $finalWinUser[] = $user;

    //                     $date = date('Y/m/d H:i:s');
    //                     DB::table('transactions')->insert(array(
    //                         'user_id' => $user,
    //                         'amount' => $payOut,
    //                         'status' => 'done',
    //                         'reason' => 'Won Streek',
    //                         'type' => 'Credit',
    //                         'transaction_id' => !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
    //                         'created_at' => $date,
    //                         'updated_at' => $date,
    //                     ));
    //                 }
    //                 $streek_won_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
    //                                                 ->where('is_verified', 1)
    //                                                 ->where('device_token', '!=', null)
    //                                                 ->whereIn('id', $users)->pluck('device_token');

    //                 $streek = DB::table('streeks')->where('id', $streekId)->first();
    //                 $image = $streek->image;
    //                 $noti_message = 'Congratulations!  You have Won our ' . $streek->name .' Streek. Please login and join another Streek to play!'; 

    //                 $data = array(
    //                     'title' => 'You have Won this streek',
    //                     'body' => $noti_message,
    //                     "image" => $image,
    //                     'merchant' => 'yes'
    //                 );
    //                 // $this->send_push_notification($streek_won_users_tokens, 'web', $data);
    //                 $pushnptofication = sendPushNotification($streek_won_users_tokens, 'web', $data);
    //                 foreach ($users as $user_id){
    //                     $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
    //                 }
    //                 $streek = DB::table('streek_participant')->where('streek_id', $streekId)->where('status',1)->update(['status'=>2]);

    //             } else {
    //                 foreach ($users as $userId){
    //                     $user_amount = User::where('id', $userId)->pluck('amount')->first();
    //                     $updateAmount       = $user_amount;
    //                     $payAmountBack      = User::where('id', $userId)->update(['amount' => $updateAmount]);
    //                     //    $PaymentDone        = Streeks::where('id', $streekId)->update(['status' => 6]);
    //                     $update_won_user    = DB::table("streek_participant")
    //                                             ->where('streek_id', $streekId)
    //                                             ->where('user_id', $userId)
    //                                             ->update(['status' => 2, 'won_amount' => 0]);

    //                     $finalWinUser[] = $userId;

    //                     $date = date('Y/m/d H:i:s');
    //                     DB::table('transactions')->insert(array(
    //                         'user_id' => $userId,
    //                         'amount' => 0,
    //                         'status' => 'done',
    //                         'reason' => 'Lost Streek',
    //                         'type' => 'Credit',
    //                         'transaction_id' => !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
    //                         'created_at' => $date,
    //                         'updated_at' => $date,
    //                     ));
    //                 }
    //                 $streek_lost_users_tokens = User::where('is_deleted', 0)
    //                 ->where('is_active', 1)
    //                 ->where('is_verified', 1)
    //                 ->where('device_token', '!=', null)
    //                 ->whereIn('id', $users)->pluck('device_token');

    //                 $streek = DB::table('streeks')->where('id', $streekId)->first();
    //                 // pr($streek);
    //                 $image = $streek->image;
    //                 $noti_message = 'Sorry!!! You have lost in our ' . $streek->name .' Streek. Please login and join another Streek!';
    //                 $data = array(
    //                 'title' => 'You have lost this streek',
    //                 'body' => $noti_message, 
    //                 "image" => $image,
    //                 'merchant' => 'yes'
    //                 ); 
    //                 // $this->send_push_notification($streek_lost_users_tokens, 'web', $data);
    //                 $pushnptofication = sendPushNotification($streek_lost_users_tokens, 'web', $data);
    //                 foreach ($users as $user_id){ 
    //                 $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
    //                 }

    //                 $streek = DB::table('streek_participant')->where('streek_id', $streekId)->where('status',1)->update(['status'=>2]);
    //                 echo "liveM less than payout position\n";
    //               }
                  
    //             }
    
    //             $rank = Session::get('rank');
    //            }
    //         //    die;
    //         Session::forget('rank');
    //     }
    //     elseif(empty($finalArr)){

    //         // $totalPartcipents = [];
    //         // $totalPaidPosition = [];
           
    //         foreach ($totalPartcipents as $streek_id => $participents) {
    //             # code...
    //             if($participents > 0){
    //                 foreach ($totalPaidPosition as $id => $amount) {
    //                     # code...
    //                     if($id == $streek_id){
    //                         $distributeAmount = $amount / $participents;
    //                         // $distributeAmount = floor($distributeAmount * 100) /100;

    //                         $users = DB::table("streek_participant")
    //                         ->where('streek_id', $streek_id)->pluck('user_id')->toArray();

    //                         foreach($users as $userkey => $user){
    //                             // echo $user . "   ";
    //                             // echo "distributeAmount   ". $distributeAmount;
    //                             $distributeAmount = floor($distributeAmount * 100) /100;
    //                             $user_amount = User::where('id', $user)->pluck('amount')->first();
    //                             // pr($user_amount); 
    //                             $updateAmount       = $user_amount + $distributeAmount;
    //                             $payAmountBack      = User::where('id', $user)->update(['amount' => $updateAmount]);
    //                             $PaymentDone        = Streeks::where('id', $id)->update(['status' => 6]);
    //                             $update_won_user    = DB::table("streek_participant")
    //                                                 ->where('streek_id', $id)->where('user_id', $user)
    //                                                 ->update(['status' => 3, 'won_amount' => $distributeAmount,'rank' => '1']);
        
    //                             // $finalWinUser[] = $user;
    //                             // DB::table("streek_participant")->where('streek_id', $streekId)->where('user_id', $user_id)->update(['rank' => $rank]);
        
    //                             $date = date('Y/m/d H:i:s');
    //                             DB::table('transactions')->insert(array(
    //                                 'user_id' => $user,
    //                                 'amount' => $distributeAmount,
    //                                 'status' => 'done',
    //                                 'reason' => 'Lost Streek',
    //                                 'type' => 'Credit',
    //                                 'transaction_id' => !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
    //                                 'created_at' => $date,
    //                                 'updated_at' => $date,
    //                             ));

    //                         }
    //                         // die;

    //                     }
    //                 }
    //             }
    //         }
    //     }
    // }


    // public function wonStreek()
    // {
    //     $streeks = Streeks::where('status', 4)->get();

    //     foreach ($streeks as $streek) {
    //         DB::beginTransaction();

    //         try {
    //             $streekId = $streek->id;

    //             // All participants still in the game
    //             $participants = DB::table('streek_participant')
    //                 ->where('streek_id', $streekId)
    //                 ->where('knockout_status', 2)
    //                 ->pluck('user_id')
    //                 ->toArray();

    //             // Dynamic payout table from DB
    //             $payoutSpots = StreekPayout::where('streek_id', $streekId)
    //                 ->orderBy('id')
    //                 ->pluck('amount')
    //                 ->toArray();
    //             $payoutSpotsCount = count($payoutSpots);

    //             // Prepare data
    //             $aliveUsers = $participants;
    //             $ranking = [];
    //             $eliminationOrder = []; // user_id => round number eliminated

    //             // All answers grouped by question
    //             $allAnswers = DB::table("answers")
    //                 ->where('streek_id', $streekId)
    //                 ->orderBy('game_id')
    //                 ->get();
    //             $groupedByQuestion = $allAnswers->groupBy('game_id');

    //             // Wrong answer counts for tie-break
    //             $wrongCount = array_fill_keys($participants, 0);
    //             foreach ($allAnswers as $ans) {
    //                 if ($ans->answer != $ans->valid_answer) {
    //                     $wrongCount[$ans->user_id]++;
    //                 }
    //             }

    //             // ====== ELIMINATION LOOP ======
    //             $roundNumber = 0;
    //             foreach ($groupedByQuestion as $questionId => $answers) {
    //                 $roundNumber++;
    //                 $roundEliminated = [];

    //                 // Detect players who answered wrong this round
    //                 foreach ($answers as $answer) {
    //                     if ($answer->answer != $answer->valid_answer) {
    //                         $roundEliminated[] = $answer->user_id;
    //                     }
    //                 }
    //                 $roundEliminated = array_unique($roundEliminated);
    //                 $roundEliminated = array_values(array_intersect($roundEliminated, $aliveUsers));
    //                 if (empty($roundEliminated)) {
    //                     continue;
    //                 }

    //                 $afterElimination = array_values(array_diff($aliveUsers, $roundEliminated));

    //                 // Mass elimination guard
    //                 if (count($afterElimination) === 0 && count($aliveUsers) > 1) {
    //                     $minWrong = min(array_map(fn($uid) => $wrongCount[$uid], $aliveUsers));
    //                     $best = array_filter($aliveUsers, fn($uid) => $wrongCount[$uid] === $minWrong);
    //                     sort($best, SORT_NUMERIC);
    //                     $winnerId = reset($best);

    //                     $afterElimination = [$winnerId];
    //                     $roundEliminated = array_values(array_diff($aliveUsers, [$winnerId]));
    //                 }

    //                 // Mark eliminated players
    //                 foreach ($roundEliminated as $userId) {
    //                     $eliminationOrder[$userId] = $roundNumber;
    //                     $aliveUsers = array_values(array_diff($aliveUsers, [$userId]));

    //                     // Immediate update: Lost
    //                     DB::table('streek_participant')
    //                         ->where('streek_id', $streekId)
    //                         ->where('user_id', $userId)
    //                         ->update([
    //                             'status' => 2,
    //                             'won_amount' => 0
    //                         ]);
    //                 }
    //             }

    //             // ====== FINAL RANK ASSIGNMENT ======
    //             // Survivors get best ranks starting at 1
    //             usort($aliveUsers, function ($a, $b) use ($wrongCount) {
    //                 return $wrongCount[$a] <=> $wrongCount[$b] ?: $a <=> $b;
    //             });
    //             $pos = 1;
    //             foreach ($aliveUsers as $uid) {
    //                 $ranking[$uid] = $pos++;
    //             }

    //             // Eliminated players ordered by latest-out gets better rank
    //             $eliminated = array_keys($eliminationOrder);
    //             usort($eliminated, function ($a, $b) use ($eliminationOrder) {
    //                 return $eliminationOrder[$a] <=> $eliminationOrder[$b];
    //             });
    //             foreach ($eliminated as $uid) {
    //                 $ranking[$uid] = $pos++;
    //             }

    //             // Safety: assign missing ranks
    //             $missing = array_diff($participants, array_keys($ranking));
    //             if (!empty($missing)) {
    //                 foreach ($missing as $uid) {
    //                     $ranking[$uid] = $pos++;
    //                 }
    //             }

    //             asort($ranking); // sort by rank asc

    //             // ====== PAYOUT DISTRIBUTION ======
    //             $rankGroups = [];
    //             foreach ($ranking as $userId => $rank) {
    //                 $rankGroups[$rank][] = $userId;
    //             }
    //             $paidAlready = [];

    //             foreach ($rankGroups as $rank => $userIds) {
    //                 if ($rank > $payoutSpotsCount) {
    //                     // losers are already marked status=2 above
    //                     continue;
    //                 }

    //                 // All unpaid spots from this rank onwards
    //                 $availableSpots = array_diff(range(1, $payoutSpotsCount), $paidAlready);
    //                 $eligibleSpots = array_filter($availableSpots, fn($s) => $s >= $rank);
    //                 if (empty($eligibleSpots)) {
    //                     continue;
    //                 }

    //                 $eligibleAmounts = array_map(fn($spot) => $payoutSpots[$spot - 1], $eligibleSpots);
    //                 $totalAmount = array_sum($eligibleAmounts);
    //                 $splitAmount = round($totalAmount / count($userIds), 2);

    //                 foreach ($userIds as $userId) {
    //                     $currentAmount = User::where('id', $userId)->value('amount');
    //                     User::where('id', $userId)->update([
    //                         'amount' => $currentAmount + $splitAmount
    //                     ]);

    //                     // Mark as Won
    //                     DB::table('streek_participant')
    //                         ->where('streek_id', $streekId)
    //                         ->where('user_id', $userId)
    //                         ->update([
    //                             'rank' => $rank,
    //                             'status' => 3,
    //                             'won_amount' => $splitAmount
    //                         ]);

    //                     DB::table('transactions')->insert([
    //                         'user_id' => $userId,
    //                         'amount' => $splitAmount,
    //                         'status' => 'done',
    //                         'reason' => 'Won Streek',
    //                         'type' => 'Credit',
    //                         'transaction_id' => '',
    //                         'created_at' => now(),
    //                         'updated_at' => now()
    //                     ]);
    //                 }

    //                 $paidAlready = array_merge($paidAlready, $eligibleSpots);
    //             }

    //             // Mark Streak complete
    //             Streeks::where('id', $streekId)->update(['status' => 6]);
    //             DB::commit();

    //         } catch (\Exception $e) {
    //             DB::rollBack();
    //             throw $e;
    //         }
    //     }
    // }


    public function wonStreek()
    {
        $streeks = Streeks::where('status',4)->get();

        foreach ($streeks as $streek) {
            $streek_id = $streek->id;

            // Fetch participants
            $participants = DB::table('streek_participant')
                ->where('streek_id', $streek_id)
                ->get();

            if ($participants->isEmpty()) {
                continue;
            }

            // Payout structure: [position => amount], positions start at 1
            $payoutStructure = StreekPayout::where('streek_id', $streek_id)
                ->orderBy('position', 'asc')
                ->pluck('amount', 'position');

            $paidSpots = $payoutStructure->count();

            // Group by rank and process ranks from highest number (worst) to lowest (best)
            $participantsByRank = $participants->groupBy('rank')->sortKeysDesc();

            $alreadyPaidPositions = []; // which payout positions are consumed

            foreach ($participantsByRank as $rank => $users) {
                $rank = (int) $rank;

                // If rank exceeds number of paid spots, they can never win money
                if ($rank > $paidSpots) {
                    foreach ($users as $user) {
                        DB::table('streek_participant')
                            ->where('streek_id', $streek_id)
                            ->where('user_id', $user->user_id)
                            ->update([
                                'status' => 2,        // Lost
                                'won_amount' => 0.00,
                            ]);

                        $this->sendLossNotification($user->user_id, $streek);
                    }
                    continue;
                }

                // Collect remaining (unpaid) positions starting from this rank up to last paid spot
                $availableSpots = [];
                for ($pos = $rank; $pos <= $paidSpots; $pos++) {
                    if (!in_array($pos, $alreadyPaidPositions, true) && isset($payoutStructure[$pos])) {
                        $availableSpots[] = $pos;
                    }
                }

                // Sum those remaining spot amounts
                $totalAmount = 0.0;
                foreach ($availableSpots as $pos) {
                    $totalAmount += (float) $payoutStructure[$pos];
                }

               $AdminHA = AdminHousingAmount::where('streek_id', $streek_id)->first();

                if ($AdminHA) {
                    $deductedAmount = $AdminHA->amount - $totalAmount;
                    $AdminHA->amount = $deductedAmount;
                    $AdminHA->save();
                }


                // Split among all users at this rank
                $userCount = max(1, count($users));
                $perUserAmount = $totalAmount / $userCount;
                // $perUserAmount = round($perUserAmount, 2); // store 2 decimals
                $perUserAmount = floor($perUserAmount * 100) /100 ;

                // Mark ONLY these spots as paid, so better ranks get what's left
                foreach ($availableSpots as $pos) {
                    $alreadyPaidPositions[] = $pos;
                }

                // Update each user
                foreach ($users as $user) {
                    $userModel = User::find($user->user_id);
                    if (!$userModel) {
                        continue;
                    }

                    if ($perUserAmount > 0) {
                        // credit wallet
                        $userModel->amount += $perUserAmount;
                        $userModel->save();

                        // mark as won
                        DB::table('streek_participant')
                            ->where('streek_id', $streek_id)
                            ->where('user_id', $user->user_id)
                            ->update([
                                'status' => 3, // Won
                                'won_amount' => $perUserAmount,
                            ]);

                        // transaction log
                        DB::table('transactions')->insert([
                            'user_id'    => $user->user_id,
                            'amount'     => $perUserAmount,
                            'status'     => 'done',
                            'reason'     => 'Won Streek',
                            'type'       => 'Credit',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        $this->sendWinNotification($user->user_id, $streek, $perUserAmount);
                    } else {
                        // no money -> lost
                        DB::table('streek_participant')
                            ->where('streek_id', $streek_id)
                            ->where('user_id', $user->user_id)
                            ->update([
                                'status' => 2, // Lost
                                'won_amount' => 0.00,
                            ]);

                        $this->sendLossNotification($user->user_id, $streek);
                    }
                }
            }

            // Close the streek
            $streek->status = 6;
            $streek->save();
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
        // $this->send_push_notification($streek_users_tokens, 'web', $data);
        $pushnptofication = sendPushNotification($streek_users_tokens, 'web', $data);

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
                        // $this->send_push_notification($streek_users_tokens, 'web', $data);
                        $pushnptofication = sendPushNotification($streek_users_tokens, 'web', $data);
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

                                $userEliminateStatus = StreekParticipant::where('streek_id', $streek_id)->where('user_id', $user_id)->first();

                                
                                if($userEliminateStatus->knockout_status == 0){
                                    $knockout_status = DB::table('answers')->insert(['streek_id' => $streek_id,'user_id' => $user_id,'game_id' => $game_id,'answer' => $answer, "created_at" => date("Y-m-d H:i:s") , "updated_at" => date("Y-m-d H:i:s")]);
                                
                                    // ✅ Insert or Update OptionChooseByUsers
                                    $choosen = DB::table('option_choose_by_users')
                                    ->where('streek_id', $streek_id)
                                    ->where('game_id', $game_id)
                                    ->where('user_id', $user_id)
                                    ->first();

                                    if (!empty($choosen)) {
                                        DB::table('option_choose_by_users')
                                            ->where('streek_id', $streek_id)
                                            ->where('game_id', $game_id)
                                            ->where('user_id', $user_id)
                                            ->update(['options' => $answer, 'updated_at' => $current_time]);
                                    } else {
                                        DB::table('option_choose_by_users')->insert([
                                            'streek_id' => $streek_id,
                                            'game_id' => $game_id,
                                            'user_id' => $user_id,
                                            'options' => $answer,
                                            'created_at' => $current_time,
                                        ]);
                                    }
                                }
                                
                            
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





    // public function wonStreekCheck()
    // {
    //     $streeks = Streeks::where('id', 672)->get();

    //     foreach ($streeks as $streek) {
    //         $streek_id = $streek->id;

    //         // Fetch participants
    //         $participants = DB::table('streek_participant')
    //             ->where('streek_id', $streek_id)
    //             ->get();

    //         if ($participants->isEmpty()) {
    //             continue;
    //         }

    //         // Payout structure: [position => amount], positions start at 1
    //         $payoutStructure = StreekPayout::where('streek_id', $streek_id)
    //             ->orderBy('position', 'asc')
    //             ->pluck('amount', 'position');

    //         $paidSpots = $payoutStructure->count();

    //         // Group by rank and process ranks from highest number (worst) to lowest (best)
    //         $participantsByRank = $participants->groupBy('rank')->sortKeysDesc();

    //         $alreadyPaidPositions = []; // which payout positions are consumed

    //         foreach ($participantsByRank as $rank => $users) {
    //             $rank = (int) $rank;

    //             // If rank exceeds number of paid spots, they can never win money
    //             if ($rank > $paidSpots) {
    //                 foreach ($users as $user) {
    //                     DB::table('streek_participant')
    //                         ->where('streek_id', $streek_id)
    //                         ->where('user_id', $user->user_id)
    //                         ->update([
    //                             'status' => 2,        // Lost
    //                             'won_amount' => 0.00,
    //                         ]);

    //                     $this->sendLossNotification($user->user_id, $streek);
    //                 }
    //                 continue;
    //             }

    //             // Collect remaining (unpaid) positions starting from this rank up to last paid spot
    //             $availableSpots = [];
    //             for ($pos = $rank; $pos <= $paidSpots; $pos++) {
    //                 if (!in_array($pos, $alreadyPaidPositions, true) && isset($payoutStructure[$pos])) {
    //                     $availableSpots[] = $pos;
    //                 }
    //             }

    //             // Sum those remaining spot amounts
    //             $totalAmount = 0.0;
    //             foreach ($availableSpots as $pos) {
    //                 $totalAmount += (float) $payoutStructure[$pos];
    //             }

    //             // Split among all users at this rank
    //             $userCount = max(1, count($users));
    //             $perUserAmount = $totalAmount / $userCount;
    //             $perUserAmount = round($perUserAmount, 2); // store 2 decimals

    //             // Mark ONLY these spots as paid, so better ranks get what's left
    //             foreach ($availableSpots as $pos) {
    //                 $alreadyPaidPositions[] = $pos;
    //             }

    //             // Update each user
    //             foreach ($users as $user) {
    //                 $userModel = User::find($user->user_id);
    //                 if (!$userModel) {
    //                     continue;
    //                 }

    //                 if ($perUserAmount > 0) {
    //                     // credit wallet
    //                     $userModel->amount += $perUserAmount;
    //                     $userModel->save();

    //                     // mark as won
    //                     DB::table('streek_participant')
    //                         ->where('streek_id', $streek_id)
    //                         ->where('user_id', $user->user_id)
    //                         ->update([
    //                             'status' => 3, // Won
    //                             'won_amount' => $perUserAmount,
    //                         ]);

    //                     // transaction log
    //                     DB::table('transactions')->insert([
    //                         'user_id'    => $user->user_id,
    //                         'amount'     => $perUserAmount,
    //                         'status'     => 'done',
    //                         'reason'     => 'Won Streek',
    //                         'type'       => 'Credit',
    //                         'created_at' => now(),
    //                         'updated_at' => now(),
    //                     ]);

    //                     $this->sendWinNotification($user->user_id, $streek, $perUserAmount);
    //                 } else {
    //                     // no money -> lost
    //                     DB::table('streek_participant')
    //                         ->where('streek_id', $streek_id)
    //                         ->where('user_id', $user->user_id)
    //                         ->update([
    //                             'status' => 2, // Lost
    //                             'won_amount' => 0.00,
    //                         ]);

    //                     $this->sendLossNotification($user->user_id, $streek);
    //                 }
    //             }
    //         }

    //         // Close the streek
    //         $streek->status = 6;
    //         $streek->save();
    //     }
    // }

	/**
	 * Send win notification to user
	 */
	private function sendWinNotification($userId, $streek, $amount)
	{
		$user = User::find($userId);
		if ($user && $user->device_token) {
			$data = [
				'title' => 'Congratulations! You won!',
				'body' => "You won \${$amount} in {$streek->name} Streek!",
				'image' => $streek->image,
				'merchant' => 'yes'
			];

			sendPushNotification([$user->device_token], 'web', $data);
			$this->send_notification_History($userId, $data, $streek->id, "", $data['body'], $streek->image);
		}
	}

	/**
	 * Send loss notification to user
	 */
	private function sendLossNotification($userId, $streek)
	{
		$user = User::find($userId);
		if ($user && $user->device_token) {
			$data = [
				'title' => 'Better luck next time!',
				'body' => "You didn't win in {$streek->name} Streek. Try again!",
				'image' => $streek->image,
				'merchant' => 'yes'
			];

			sendPushNotification([$user->device_token], 'web', $data);
			$this->send_notification_History($userId, $data, $streek->id, "", $data['body'], $streek->image);
		}
	}

}

