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
use App\Model\AffiliatePartners;
use App\Model\DepositeCode;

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


                    $streek_payout = StreekPayout::where('streek_id', $streek_id)
                                    ->orderBy('position', 'asc')->sum('amount');


                    $joinByCoins = StreekParticipant::where('streek_id', $streek_id)->sum('join_coins');
                    $joinByAmount = StreekParticipant::where('streek_id', $streek_id)->sum('amount');
                    $payouts = $joinByCoins / (int)Config::get("Reading.coins_value_in_dollar");
                    // check if streek is free
                    if ($joinByCoins == 0 && (float)$joinByAmount == 0) {
                        $deductAmount = $streek_payout; // free streek → admin pays full payout
                    } else {
                        $deductAmount = $payouts;
                    }
                    // DB::table('admin_housing_amount')->decrement('amount', $payouts);
                    DB::table('admin_housing_amount')->insert([
                        'reason'              => 'Deposit Bonus Issued',
                        'amount' => -$deductAmount,
                        'created_at'          => now(),
                        'updated_at'          => now(),
                    ]);

                    // if ($AdminHA) {
                    //     $deductedAmount = $AdminHA->amount - $payouts;
                    //     $AdminHA->amount = $deductedAmount;
                    //     $AdminHA->save();
                    // }

                    $totalJoinAmount = $joinByAmount + $payouts;

                   
                    DB::table('transactions')->insert([
                        'streek_id'                  => $streek_id,
                        'amount'                     => $deductAmount,
                        'status'                     => 'done',
                        'reason'                     => 'Streek Coins Balance', 
                        'type'                       => 'Deposit',
                        'created_at'                 => now(),
                        'updated_at'                 => now(), 
                    ]);

				    Streeks::where('id',$streek_id)->update(['total_reciece_from_admin_chip' => $deductAmount,'total_join_amount' => $totalJoinAmount]);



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

            //    $AdminHA = AdminHousingAmount::where('streek_id', $streek_id)->first();

            //     if ($AdminHA) {
            //         $deductedAmount = $AdminHA->amount - $totalAmount;
            //         $AdminHA->amount = $deductedAmount;
            //         $AdminHA->save();
            //     }


            $totalJoinAmount =  Streeks::where('id', $streek_id)->value('total_join_amount');

            $fees = $totalJoinAmount - $totalAmount;

            Streeks::where('id', $streek_id)->update(['remain_fees' => $fees]);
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


    public function checkAdminHousingBalance()
    {
        $totalAmount = (float) DB::table('admin_housing_amount')->sum('amount');
        $totalCoinsBalance = (float) DB::table('admin_housing_amount')->sum('admin_holding_coins');

        $threshold = 50000;

        if ($totalAmount < $threshold || $totalCoinsBalance < $threshold) {

            $adminEmail = Config::get("Site.admin_email");
            $subject = "Low Chip Balance Alert";

            $adminMessageBody = "
                Hello Admin,

                This is to inform you that your current chip balance has fallen below the minimum threshold of {$threshold}.

                Current Balance Details:
                - Total Amount: {$totalAmount}
                - Total Coins Balance: {$totalCoinsBalance}

                Kindly recharge or add funds to your account at the earliest to avoid any service interruption.

                Thank you.
                        ";

            Mail::raw($adminMessageBody, function ($message) use ($adminEmail, $subject) {
                $message->to($adminEmail)
                        ->subject($subject);
            });

            \Log::warning('Low Admin Housing Balance Alert Email Sent.', [
                'total_amount' => $totalAmount,
                'total_coins_balance' => $totalCoinsBalance
            ]);
        }
    }




    public function updatePromosExpireStatus()
    {
        $today = Carbon::today()->toDateString();

        AffiliatePartners::where('status', 1)
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', $today)
            ->update([
                'status' => 2,
                'updated_at' => now()
            ]);

        DepositeCode::where('status', 1)
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', $today)
            ->update([
                'status' => 2,
                'updated_at' => now()
            ]);

        return response()->json([
            'today' => $today,
            'message' => 'Promo status updated successfully.'
        ]);
    }

}

