<?php

use Kreait\Firebase\Exception\MessagingException;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use App\Model\Streeks;
use App\Model\StreekGames;
use App\Model\Games;
use App\Model\EmailTemplate;
use App\Model\StreekParticipant;
use App\Model\EmailAction;
use App\Model\Answers;
use App\Model\Payment;
use App\Model\User;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\MulticastSendReport;
use App\Model\StreekPayout;
use App\Model\TransactionHistory;
use App\Model\AdminHousingAmount;
use App\Model\UserReferralCommissionSetting;



function sendPushNotification($deviceToken ,$type, $data = array())
{
    
    try {   
        $test = [];
        $firebase = (new Factory)
        ->withServiceAccount(config('services.firebase_new.credentials.file'));
    
        foreach($deviceToken as $tokens){
                if($tokens){
                    try {
                        // $token = $tokens; 
                        $messaging = $firebase->createMessaging();
                        $message = CloudMessage::fromArray([
                            'notification' => [ 
                                'title' => $data['title'],
                                'body' => $data['body'],
                            ],
                            'token'=>$tokens,
                        ]);
                        // pr($message); die;
                        // \Log::info("messages send to user", $message);
                        // Send the notification
                        $response = $messaging->send($message);
                        // pr($response); die;
                        $test[] =$response; 
                    } catch (\Throwable $th) {
                      
                        \Log::error('notification error  >>>>>>>>>> ' ,['error' => $th->getMessage()]);
                        // dd($th->getMessage());
                   
                    }
                }
            }
        return [
            'status' => 1,
            'message' => 'Push notification sent successfully',
            'response' => $response,
        ];
    } catch (MessagingException $e) {
        return [
            'status' => 0,
            'error' => 'Failed to send push notification: ' . $e->getMessage(),
        ];
    } catch (\Throwable $e) {
        return [
            'status' => 0,
            'error' => 'Something went wrong: ' . $e->getMessage(),
        ];
    }
}



function generateUniqueUserCode()
{
    do {
        $code = rand(1000, 9999); // Step 1
    } while (User::where('user_id', $code)->exists()); // Step 2

    return $code; // Step 3
}


function gettransactionDetails($transactionId){
    $transaction = TransactionHistory::where('transaction_id',$transactionId)->select('type','reason')->get();

    return $transaction;
}



function getAddedGameCount($streek_id, $type = ""){
    $Games = StreekGames::where('streek_id',$streek_id)->pluck('game_id');
		
    if(!empty($Games)){
        if($type == "active_games"){
            $GamesDetails = Games::whereIn('id',$Games)->where('status',2)->orderBy('end_time', 'Asc')->count();    
        }else{
            $GamesDetails = Games::whereIn('id',$Games)->orderBy('end_time', 'Asc')->count();
        }
    }else{
        $GamesDetails = 0;
    }
    return $GamesDetails;
}


function getstreekParticipantsCounts($streekId){
    $streekcount = StreekParticipant::where('streek_id',$streekId)->count();

    return $streekcount;
}



function getTotalPayouts($streekId){
    $StreekPayout = StreekPayout::where('streek_id',$streekId)->sum('amount');

    return $StreekPayout;
}


function getStreeksOfGames($gameid){
    $streekId = StreekGames::where('game_id', $gameid)->pluck('streek_id');
    $streeks = Streeks::whereIn('id', $streekId) // ✅ Correct usage
        ->select('id', 'name', 'publish_date_time', 'live_date_time')
        ->get();

    return $streeks;
}

function generateReferralCode($firstName)
{
    $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $firstName), 0, 4));
    $random = strtoupper(Str::random(4));

    return $prefix . $random;
}

function generateUniqueReferralCode($firstName)
{
    do {
        $code = generateReferralCode($firstName);
    } while (
        DB::table('users')
            ->where('referral_code', $code)
            ->exists()
    );

    return $code;
}

function FullName($userID){
    $fullName = User::where('id', $userID)->value('fullname');
    return $fullName;
}


function getChipBalance($userId){
    // $data = AdminHousingAmount::where('user_id', $userId)->first();

    $data = DB::table('transactions')->where('user_id', $userId)->where('reason','User Deleted Account')->first();

    return $data;
}


function getReferralSettings(){
    $setting = UserReferralCommissionSetting::first();
    return $setting;
}

// function wonStreekHelper()
// {
//     $streeks = Streeks::where('id', 543)->get();
    
//     // pr($streeks); die;
//     $userData = [];
//     foreach ($streeks as $streek) {
//         $streek_id = $streek->id;
//         $userData[$streek_id] = [];
//         $answers = DB::table("answers")->where('streek_id', $streek_id)
//             ->where('valid_answer', '!=', '')
//             ->whereColumn('valid_answer', 'answer')
//             ->get()
//             ->toArray();

//             // pr($answers); die;
//         $wrong_answer_user = [];
//         $wrong_answer_array = DB::table("answers")->where('streek_id', $streek_id)
//             ->where('valid_answer', '!=', '')
//             ->get()
//             ->toArray();

//         foreach ($wrong_answer_array as $wrong_anwser) {
//             if ($wrong_anwser->answer != $wrong_anwser->valid_answer) {
//                 $wrong_answer_user[] = $wrong_anwser->user_id;
//             }
//         }

//         $right_question_user_array = [];
//         if (!empty($answers)) {

//             foreach ($answers as $answersData) {
//                 $user_id = $answersData->user_id;

//                 if (array_key_exists($user_id, $userData[$streek_id])) {
//                     $userData[$streek_id][$user_id] = ++$userData[$streek_id][$user_id];
//                 } else {

//                     $userData[$streek_id][$user_id] = 1;
//                 }

//                 if (!in_array($user_id, $right_question_user_array)) {
//                     $right_question_user_array[] = $user_id;
//                 }
//             }
//         }
//     }

//     // pr($wrong_answer_user);die;


//     if (count($streeks) > 0) {
//         $right_question_user_array = array_unique($right_question_user_array);
//     }
//     //forrank
//     $finelData = array();
//     foreach ($userData as $user_id => $value) {

//         arsort($value);
//         foreach ($value as $key => $x_value) {
//             $finelData[$key] = $x_value;
//         }
//     }

//     //forrank
//     $finalArr = [];
//     if ($userData) {
//         foreach ($userData as $key => $streekData) {
//             foreach ($streekData as $key2 => $winerData) {
//                 $finalArr[$key][$winerData][] = $key2;
    
//                 // Debugging: Print counts before array_diff
//                 // pr("Total wrong_answer_user: " . count($wrong_answer_user));
//                 // pr("Unique wrong_answer_user: " . count(array_unique($wrong_answer_user)));
//                 // pr("Total right_question_user_array: " . count($right_question_user_array));
    
//                 // For knockout user on first question 
//                 $result = array_diff(array_unique($wrong_answer_user), $right_question_user_array);
//                 // pr("Result after array_diff: " . count($result));
    
//                 $finalArr[$key][0] = array_values($result);
//             }
    
//             if (isset($finalArr[$key])) {
//                 krsort($finalArr[$key]);
//             }
//         }
//     }
//     die;

//     // pr($finalArr); die;
//     // pr($finalArr); die;

//     if ($finalArr) {
//         $winner_position = 0;
//         $total_paid_position = 0;
//         $pending_paid_position = 0;

//         foreach ($finalArr as $key => $all_winner_users_list) {

//             $streekId = $key;
//             $winner_position        =   count($all_winner_users_list);

//             // pr($all_winner_users_list);
//             // echo count($all_winner_users_list); 
//             $payout_array           =   StreekPayout::where('streek_id', $streekId)->select('amount')->orderBy('id', 'desc')->get();

//             // pr($payout_array->toArray()); 
//             $total_paid_position    =   count($payout_array);
//             $pending_paid_position  =   $total_paid_position - $winner_position;

//             // echo $pending_paid_position;
//             $array = [];
//             $rank = 1;

//             foreach ($finelData as $user_id => $answerCount) {
//                 if (in_array($answerCount, $array)) {
//                     $rank == $rank--;
//                 }

//                 DB::table("streek_participant")->where('streek_id', $streekId)->where('user_id', $user_id)->update(['rank' => $rank]);
//                 array_push($array, $answerCount);
//                 $rank++;
//                 Session::put('rank', $rank);
//             }

//             $all_winner_users_list = array_reverse($all_winner_users_list);

//             pr($all_winner_users_list);
//             $total_participant_user = DB::table("streek_participant")->where('streek_id', $streekId)->count();

//             echo "total participant" . $total_participant_user;
//             foreach ($payout_array as $key => $all_payout) {
//                 $payout_array[$key] = $all_payout['amount'];
//             }

//             $backup = 0;
//             $live = 0;
//             foreach ($all_winner_users_list as $users) {
//                 echo "user" ; pr($users);
//                 $slot = count($users);
//                 echo "slot" . $slot ."   ";
//                 $live += $slot;
//                 echo "live" . $live . "    ";
//                 $liveM = $total_participant_user - $live;
//                 echo "liveM" . $liveM . "   ";
//                 $array = $payout_array;
//                 pr($array);
//                 if ($liveM < count($array)) {
//                     echo 1;
//                     \Log::info("won streek", array());
//                     echo count($array) - $liveM ;
//                     $amount = 0;
//                     for ($i = 0; $i < count($array) - $liveM; $i++) {
//                         if (isset($array[$i])) { // Ensure the key exists before using it
//                             $amount += $array[$i];
//                         }
//                     }
//                     echo "slot". $slot;
//                     $payOut = ($amount - $backup) / $slot;
//                     $backup += ($amount - $backup);
//                     for ($i = 1; $i <= $slot; $i++) {

//                       echo"<pre>"; echo "position " . ($liveM + $i) . " payOut " . $payOut . "\n";
//                     }
//                     foreach ($users as $user) {
//                         $payOut = floor($payOut * 100) / 100;
//                         $user_amount = User::where('id', $user)->pluck('amount')->first();
//                         $updateAmount       = $user_amount + $payOut;
//                         // $payAmountBack      = User::where('id', $user)->update(['amount' => $updateAmount]);
//                         // $PaymentDone        = Streeks::where('id', $streekId)->update(['status' => 6]);
//                         // $update_won_user    = DB::table("streek_participant")
//                         //                     ->where('streek_id', $streekId)->where('user_id', $user)
//                         //                     ->update(['status' => 3, 'won_amount' => $payOut]);

//                         // $finalWinUser[] = $user;

//                         // $date = date('Y/m/d H:i:s');
//                         // DB::table('transactions')->insert(array(
//                         //     'user_id' => $user,
//                         //     'amount' => $payOut,
//                         //     'status' => 'done',
//                         //     'reason' => 'Won Streek',
//                         //     'type' => 'Credit',
//                         //     'transaction_id' => !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
//                         //     'created_at' => $date,
//                         //     'updated_at' => $date,
//                         // ));
//                     }
//                     // $streek_won_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
//                     //                                 ->where('is_verified', 1)
//                     //                                 ->where('device_token', '!=', null)
//                     //                                 ->whereIn('id', $users)->pluck('device_token');

//                     // $streek = DB::table('streeks')->where('id', $streekId)->first();
//                     // $image = $streek->image;
//                     // $noti_message = 'Congratulations!  You have Won our ' . $streek->name .' Streek. Please login and join another Streek to play!'; 

//                     // $data = array(
//                     //     'title' => 'You have Won this streek',
//                     //     'body' => $noti_message,
//                     //     "image" => $image,
//                     //     'merchant' => 'yes'
//                     // );
//                     // // $this->send_push_notification($streek_won_users_tokens, 'web', $data);
//                     // $pushnptofication = sendPushNotification($streek_won_users_tokens, 'web', $data);
//                     // foreach ($users as $user_id){
//                     //     $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
//                     // }
//                     // $streek = DB::table('streek_participant')->where('streek_id', $streekId)->where('status',1)->update(['status'=>2]);

//                 } else {
//                     // foreach ($users as $userId){
//                     //     $user_amount = User::where('id', $userId)->pluck('amount')->first();
//                     //     $updateAmount       = $user_amount;
//                     //     $payAmountBack      = User::where('id', $userId)->update(['amount' => $updateAmount]);
//                     //     //    $PaymentDone        = Streeks::where('id', $streekId)->update(['status' => 6]);
//                     //     $update_won_user    = DB::table("streek_participant")
//                     //                             ->where('streek_id', $streekId)
//                     //                             ->where('user_id', $userId)
//                     //                             ->update(['status' => 2, 'won_amount' => 0]);

//                     //     $finalWinUser[] = $userId;

//                     //     $date = date('Y/m/d H:i:s');
//                     //     DB::table('transactions')->insert(array(
//                     //         'user_id' => $userId,
//                     //         'amount' => 0,
//                     //         'status' => 'done',
//                     //         'reason' => 'Lost Streek',
//                     //         'type' => 'Credit',
//                     //         'transaction_id' => !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
//                     //         'created_at' => $date,
//                     //         'updated_at' => $date,
//                     //     ));
//                     // }
//                     // $streek_lost_users_tokens = User::where('is_deleted', 0)
//                     // ->where('is_active', 1)
//                     // ->where('is_verified', 1)
//                     // ->where('device_token', '!=', null)
//                     // ->whereIn('id', $users)->pluck('device_token');

//                     // $streek = DB::table('streeks')->where('id', $streekId)->first();
//                     // // pr($streek);
//                     // $image = $streek->image;
//                     // $noti_message = 'Sorry!!! You have lost in our ' . $streek->name .' Streek. Please login and join another Streek!';
//                     // $data = array(
//                     // 'title' => 'You have lost this streek',
//                     // 'body' => $noti_message, 
//                     // "image" => $image,
//                     // 'merchant' => 'yes'
//                     // ); 
//                     // $this->send_push_notification($streek_lost_users_tokens, 'web', $data);
//                     // $pushnptofication = sendPushNotification($streek_lost_users_tokens, 'web', $data);
//                     // foreach ($users as $user_id){ 
//                     // $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);
//                     // }

//                     $streek = DB::table('streek_participant')->where('streek_id', $streekId)->where('status', 1)->update(['status' => 2]);
//                     echo "liveM less than payout position\n";
//                 }
//             }

//             $rank = Session::get('rank');
//         }
//         die;
//         Session::forget('rank');
//     }
// }

