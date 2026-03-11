<?php
namespace App\Http\Controllers\front;
use App\Http\Controllers\BaseController;
use App\Model\Streeks;
use App\Model\StreekGames;
use App\Model\Games;
use App\Model\EmailTemplate;
use App\Model\StreekParticipant;
use App\Model\EmailAction;
use App\Model\Answers;
use App\Model\Payment;
use App\Model\User;
use App\Model\BankDetail;
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, Redirect, Request, Response, Session, URL, View, Validator;
use Carbon\Carbon;
use App\Model\OptionChooseByUsers;
use App\Model\AdminHousingAmount;
/**
 * AvatarController Controller
 *
 * Add your methods in the class below
 *
 */
class StreeksController extends BaseController { 
    public function dashboard() {
        $current_date = date('Y-m-d H:i:s');   
            // echo '<pre>'; print_r($current_date); die;

        $participants = DB::table('streek_participant')->where('user_id', Auth::id())->pluck('streek_id');
        $streeks = DB::table("streeks")->whereNotIn('id', $participants)->where('status', 2)->where('live_date_time','>',$current_date)->where('live_date_time', '>', now())
        ->orderBy('live_date_time', 'asc')->get();
        // foreach($streeks as $key=> $streek_details){
        //    $streeks[$key]->participants= DB::table('streek_participant')->where('streek_id',$streek_details->id)->count();
        // }
        //	$streeks	=	DB::table("streeks")->where('status',2)->get();
        foreach ($streeks as $streek_details) {
            if ($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streek_details->image)) {
                $streek_details->image = STREEKS_IMAGE_URL . $streek_details->image;
            }
            $streek_details->participants = DB::table('streek_participant')->where('streek_id', $streek_details->id)->count();
            $game_ids = DB::table('streeks_games')->where('streek_id', $streek_details->id)->pluck('game_id')->toArray();
            $streek_details->games = DB::table('games')->whereIn('id', $game_ids)->where('status','>',0)->orderBy('end_time', 'Asc')->get();
            $streek_details->streeks_payout = DB::table('streeks_payout')->where('streek_id', $streek_details->id)->get();
        }

        return view::make('front.users.index', compact('streeks'));
    }

    public function MyStreeks() {
        $DB = Streeks::query();
        $searchVariable = array();
        $inputGet = Request::all();
        if ((Request::all())) {
            $searchData = Request::all();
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
                if ($fieldValue != "") {
                    if ($fieldName == "name") {
                        $DB->where("streeks.name", 'like', '%' . $fieldValue . '%');
                    }
                }
                $searchVariable = array_merge($searchVariable, array($fieldName => $fieldValue));
            }
        }
        $DB->where('streeks.status', 3)->join('streek_participant', 'streek_participant.streek_id', "=", 'streeks.id')->select('*', 'streeks.status as streeks_status')->where('streek_participant.user_id', Auth::id())->orderBy('streek_participant.id', 'ASC')->get();
      
        $sortBy = (Request::get('sortBy')) ? Request::get('sortBy') : 'streeks.created_at';
        $order = (Request::get('order')) ? Request::get('order') : 'DESC';
        $myStreeks = $DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
        $complete_string = Request::query();
        unset($complete_string["sortBy"]);
        unset($complete_string["order"]);
        $query_string = http_build_query($complete_string);
        $myStreeks->appends(Request::all())->render();
        foreach ($myStreeks as $key => $streek_details) {
            $myStreeks[$key]->participants = DB::table('streek_participant')->where('streek_id', $streek_details->streek_id)->count();
        }
        return view::make('front.streeks.my_streeks', compact('myStreeks'));
    }

    public function MyStreeksDetails($id) {
        $streeksDetails = Streeks::findorFail($id);
        if ($streeksDetails->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streeksDetails->image)) {
            $streeksDetails->image = STREEKS_IMAGE_URL . $streeksDetails->image;
        }
        $streeksDetails->participants = DB::table('streek_participant')->where('streek_id', $streeksDetails->id)->count();
        $game_ids = DB::table('streeks_games')->where('streek_id', $streeksDetails->id)->pluck('game_id')->toArray();
        $streeksDetails->games = DB::table('games')->whereIn('id', $game_ids)->where('status','>',0)->orderBy('end_time', 'Asc')->get();
        $streeksDetails->streeks_payout = DB::table('streeks_payout')->where('streek_id', $streeksDetails->id)->get();
        $streeksDetails->totalGames = DB::table('streeks_games')->where('streek_id', $streeksDetails->id)->count();
        // $myStreeks = DB::table('streek_participant')
        // 			->join('streeks','streek_participant.streek_id',"=",'streeks.id')
        // 			->where('streek_participant.streek_id',$id)
        // 			->first();
        // $myStreeks->participants= DB::table('streek_participant')->where('streek_id',$myStreeks->id)->count();
        $streeksDetails->active_participants	=	  DB::table('streek_participant')->where('streek_id',$streeksDetails->id)->where('knockout_status',0)->count();
  
        return view::make('front.streeks.my_streek_details', compact('streeksDetails'));
    }

    public function streeksDetails() {
        return View::make('front.streeks.streeks_details');
    }

    public function streeksDetailsView($streek_id) {
        $streeksDetails = Streeks::findorFail($streek_id);
        if ($streeksDetails->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streeksDetails->image)) {
            $streeksDetails->image = STREEKS_IMAGE_URL . $streeksDetails->image;
        }
        $streeksDetails->participants = DB::table('streek_participant')->where('streek_id', $streeksDetails->id)->count();
        $game_ids = DB::table('streeks_games')->where('streek_id', $streeksDetails->id)->pluck('game_id')->toArray();
        $streeksDetails->games = DB::table('games')->whereIn('id', $game_ids)->where('status','>',0)->orderBy('end_time', 'Asc')->get();
        $streeksDetails->streeks_payout = DB::table('streeks_payout')->where('streek_id', $streeksDetails->id)->get();
        $streeksDetails->totalGames = DB::table('streeks_games')->where('streek_id', $streeksDetails->id)->count();
     
        return View::make('front.streeks.streeks_details', compact('streeksDetails'));
    }

    public function Participants() {
        return view::make('front.streeks.participants');
    }

    public function ViewParticipants($streek_id = 0) {
        $participants = DB::table('streek_participant')->join('streeks', 'streek_participant.streek_id', "=", 'streeks.id')
                        ->join('users', 'streek_participant.user_id', "=", 'users.id')->where('streek_id', $streek_id)->where('streeks.status', 2)->where('users.is_active', 1)->get();
        $streek_participant = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', Auth::id())->first();
        if (!empty($streek_participant)) {
            $status = 1;
        } else {
            $status = 0;
        }

        $streek_games = StreekGames::join("games","streeks_games.game_id","games.id")
        ->where('streeks_games.streek_id',$streek_id)
        ->where("games.status",2)->count();
       $pageCheck = 'upcoming';

       // echo '<pre>'; print_r($participants); die;
        return view::make('front.streeks.participants', compact('participants', 'streek_id', 'status','streek_games','pageCheck'));
    }
	public function ViewParticipantsMystreeks($streek_id = 0){
		$participants = DB::table('streek_participant')
							->join('streeks','streek_participant.streek_id',"=",'streeks.id')
							->join('users','streek_participant.user_id',"=",'users.id')
							->where('streek_id',$streek_id)
							->where('streeks.status',3)
							->where('users.is_active',1)
							->get();

        $streek_games = StreekGames::join("games","streeks_games.game_id","games.id")->where('streeks_games.streek_id',$streek_id)->where(function($query) {
            $query->where('games.status',2)
            ->orWhere('games.status',3);
        })->count();
        $pageCheck = '';
	    return view::make('front.streeks.participants',compact('participants','streek_games','pageCheck'));
	}

    public function ViewActiveParticipants($streek_id = 0){
		$participants = DB::table('streek_participant')
							->join('streeks','streek_participant.streek_id',"=",'streeks.id')
							->join('users','streek_participant.user_id',"=",'users.id')
							->where('streek_id',$streek_id)
							->where('streeks.status',3)
                            ->where('streek_participant.knockout_status',0)
							->where('users.is_active',1)
							->get();

        $streek_games = StreekGames::join("games","streeks_games.game_id","games.id")->where('streeks_games.streek_id',$streek_id)->where(function($query) {
            $query->where('games.status',2)
            ->orWhere('games.status',3);
        })->count();
                          //  echo '<pre>'; print_r($participants); die;
	return view::make('front.streeks.active_participants',compact('participants','streek_games'));
	}



    public function ViewParticipantWonstreeks($streek_id = 0) {
        $participants = DB::table('streek_participant')->join('streeks', 'streek_participant.streek_id', "=", 'streeks.id')->join('users', 'streek_participant.user_id', "=", 'users.id')->where('streek_id', $streek_id)->where('streeks.status', ">=", 4)->where('users.is_active', 1)
        ->orderByRaw('CASE WHEN REPLACE(won_amount, ",", "") = 0 THEN 1 ELSE 0 END, CAST(REPLACE(won_amount, ",", "") AS DECIMAL) DESC')->get();

        $streek_games = StreekGames::join("games","streeks_games.game_id","games.id")->where('streeks_games.streek_id',$streek_id)->where(function($query) {
            $query->where('games.status',2)
            ->orWhere('games.status',3);
        })->count();
        return view::make('front.streeks.won-participants', compact('participants','streek_games'));
    } 

    public function JoinStreek() {
        $streek_id = Request::input('id');
        $streek_status = DB::table('streeks')->where('id', $streek_id)->pluck('status')->first();
        if ($streek_status == 3) {
            $response["status"] = 0;
            $response["message"] = "error";
            Session::flash('error', trans("Sorry! the streek is live now."));
            return json_encode($response);
        } else {
            $already_check = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', Auth::id())->first();

            if (!empty($already_check)) {
                $response["status"] = 0;
                $response["message"] = "error";
                Session::flash('error', trans("Sorry! You have already joined this streek."));
                return json_encode($response);
            } else {
                //userid,amount,streekid
                $BuyStreekAmount = Request::input('amount');
                $UserId = Auth::user()->id;
                $UserAmount = User::where('id', $UserId)->pluck('amount')->first();
                $RemainingBalance = $UserAmount - $BuyStreekAmount;
                if ($UserAmount < $BuyStreekAmount) {
                    $response["status"] = 0;
                    $response["message"] = "error";
                    Session::flash('error', trans("You don't have sufficient balance"));
                    return json_encode($response);
                } else {
                    $updateTotalAmount = User::where('id', $UserId)->update(['amount' => $RemainingBalance]);
                    if (!empty($streek_id)) {
                        $obj = new StreekParticipant;
                        $obj->streek_id = $streek_id;
                        $obj->user_id = Auth::id();
                        $obj->status = 1;
                        $obj->amount = $BuyStreekAmount;
                        $obj->save();

                        // Calculate total joined amount for this streek
                        $totalJoinedAmount = DB::table('streek_participant')
                            ->where('streek_id', $streek_id)
                            ->sum('amount');

                        // Update or insert into admin_housing_amount table
                        $adminHousingEntry = DB::table('admin_housing_amount')->where('streek_id', $streek_id)->first();

                        // if ($adminHousingEntry) {
                        //     DB::table('admin_housing_amount')->where('streek_id', $streek_id)->update([
                        //         'amount' => $totalJoinedAmount,
                        //         'updated_at' => now(),
                        //     ]);
                        // } else {
                        //     DB::table('admin_housing_amount')->insert([
                        //         'streek_id' => $streek_id,
                        //         'amount' => $totalJoinedAmount,
                        //         'created_at' => now(),
                        //         'updated_at' => now(),
                        //     ]);
                        // }

                        $response["status"] = 1;
                        $response["message"] = "success";

                        //save transactions history
                        $date = date('Y/m/d H:i:s');
                        DB::table('transactions')->insert([
                            'streek_id' => $streek_id,
                            'user_id' => Auth::id(),
                            'amount' => $BuyStreekAmount,
                            'status' => 'done',
                            'reason' => 'Join Streek',
                            'type' => 'Withdrawal',
                            'transaction_id' => !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
                            'created_at' => $date,
                            'updated_at' => $date,
                        ]);

                        //send notification
                        $streeks = DB::table('streeks')->where('id', $streek_id)->first();
                        $image = $streeks->image;
                        $noti_message = 'You have successfully joined our ' . $streeks->name . ' streek.';
                        $user_token = DB::table('users')->where('id', $UserId)->select('device_id', 'device_type', 'device_token')->first();
                        $data = array('title' => 'Joined Streek', 'message' => $noti_message, "image" => $image, 'merchant' => 'yes');
                        if ($user_token->device_token != '' && $user_token->device_type != '') {
                            $this->send_push_notification($user_token->device_token, $user_token->device_type, $data);
                            DB::table('notifications')->insert([
                                "user_id" => $UserId,
                                'is_send' => 1,
                                "created_at" => date("Y-m-d H:i:s"),
                                "updated_at" => date("Y-m-d H:i:s"),
                                'image' => $image,
                                'title' => $data['title'],
                                'message' => $noti_message
                            ]);
                        }
                        Session::flash('success', trans("Streek has been joined successfully"));
                    }
                }
            }
        }
        return json_encode($response);
    }


    public function CheckMaxUser() {
        $Streek_id = Request::input('id');
        $CheckMaxUser = StreekParticipant::where('streek_id', $Streek_id)->count('id');
        $streekMaxUsers = Streeks::where('id', $Streek_id)->pluck('maximum_users')->first();
        if ($CheckMaxUser >= $streekMaxUsers) {
            $response["status"] = 0;
            $response["message"] = "error";
            Session::flash('error', trans("Maximum user Already Join this Streek"));
            return json_encode($response);
        } else {
            $response["status"] = 1;
            $response["message"] = "success";
            return json_encode($response);
        }
    }

    public function LeaveStreek() {
        $streek_id = Request::input('id');

        $streek_status = Streeks::where('id', $streek_id)->pluck('status')->first(); 

        if($streek_status == 2 || $streek_status == 1){
            $LeaveStreekAmount = Request::input('amount');
            $UserId = Auth::user()->id;
            $UserAmount = User::where('id', $UserId)->pluck('amount')->first(); //161
            $RemainingBalance = $UserAmount + $LeaveStreekAmount;
            $updateTotalAmount = User::where('id', $UserId)->update(['amount' => $RemainingBalance]);  
			$adminHAmount = DB::table('admin_housing_amount')->where('streek_id', $streek_id)->first();
			if ($adminHAmount) {
				$newAmount = $adminHAmount->amount - Request::input('amount');
				DB::table('admin_housing_amount')
					->where('streek_id', $streek_id)
					->update(['amount' => $newAmount, 'updated_at' => now()]);
			}

            $LeaveStreek = StreekParticipant::where('streek_id', $streek_id)->where('user_id', Auth::id())->delete();
            $Leavetransactions = DB::table('transactions')->where('streek_id', $streek_id)->where('user_id', Auth::id())->delete();
            // $LeaveAnswers = DB::table('answers')->where('streek_id', $streek_id)->where('user_id', Auth::id())->delete();
            if ($updateTotalAmount == true && $updateTotalAmount == true) {
                $response["status"] = 1;
                $response["message"] = "success";
              
                // Session::flash('success',trans("Streek leaved successfully"));
                
            } else {
                $response["status"] = 0;
                $response["message"] = "error";
               
            }
        }else{
            $response["status"] = 0;
            $response["message"] = "error";
            
        }

        return json_encode($response);
    }

    public function upcomingStreeks() {
        $DB = Streeks::query();
        $searchVariable = array();
        $inputGet = Request::all();
        if ((Request::all())) {
            $searchData = Request::all();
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
                if ($fieldValue != "") {
                    if ($fieldName == "name") {
                        $DB->where("streeks.name", 'like', '%' . $fieldValue . '%');
                    }
                }
                $searchVariable = array_merge($searchVariable, array($fieldName => $fieldValue));
            }
        }
        $DB->where('streeks.status', 2)->join('streek_participant', 'streek_participant.streek_id', "=", 'streeks.id')->select('*', 'streeks.status as streeks_status')->where('streek_participant.status', 1)->where('user_id', Auth::id())->get();

        $sortBy = (Request::get('sortBy')) ? Request::get('sortBy') : 'streeks.created_at';
        $order = (Request::get('order')) ? Request::get('order') : 'DESC';
        $upcomingStreeks = $DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
        $complete_string = Request::query();
        unset($complete_string["sortBy"]);
        unset($complete_string["order"]);
        $query_string = http_build_query($complete_string);
        $upcomingStreeks->appends(Request::all())->render();
        foreach ($upcomingStreeks as $key => $streek_details) {
            $upcomingStreeks[$key]->participants = DB::table('streek_participant')->where('streek_id', $streek_details->streek_id)->count();
        }
        return View::make("front.streeks.upcoming_streeks", compact('upcomingStreeks', 'searchVariable', 'sortBy', 'order', 'query_string'));
    } // end index()

    public function upcomingStreeksDetails($id) {
        // $streeksDetails = DB::table('streek_participant')
        // 		->join('streeks','streek_participant.streek_id',"=",'streeks.id')
        // 		->select('*','streeks.status as streeks_status')
        // 		->where('streek_participant.streek_id',$id)
        // 		->first();
        //$streeksDetails->participants= DB::table('streek_participant')->where('streek_id',$streeksDetails->id)->count();
        $streeksDetails = Streeks::findorFail($id);
        if ($streeksDetails->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streeksDetails->image)) {
            $streeksDetails->image = STREEKS_IMAGE_URL . $streeksDetails->image;
        }
        $streeksDetails->participants = DB::table('streek_participant')->where('streek_id', $streeksDetails->id)->count();
        $game_ids = DB::table('streeks_games')->where('streek_id', $streeksDetails->id)->pluck('game_id')->toArray();
        $streeksDetails->games = DB::table('games')->whereIn('id', $game_ids)->where('status','>',0)->orderBy('end_time', 'Asc')->get();
        $streeksDetails->streeks_payout = DB::table('streeks_payout')->where('streek_id', $streeksDetails->id)->get();
        $streeksDetails->totalGames = DB::table('streeks_games')->where('streek_id', $streeksDetails->id)->count();
        return view::make('front.streeks.upcoming_streeks_details', compact('streeksDetails'));
    }

    public function RecentStreeks() {
        $wonStreeks = DB::table('streek_participant')->join('streeks', 'streek_participant.streek_id', "=", 'streeks.id')->where('streeks.status', 6)->where('streek_participant.status', 3)->where('streek_participant.user_id', Auth::id())->orderBy('streek_participant.created_at', 'DESC')->get();
        foreach($wonStreeks as $key => $streek_details) {
            $wonStreeks[$key]->participants = DB::table('streek_participant')->where('streek_id', $streek_details->streek_id)->count();
        }
        $lostStreeks = DB::table('streek_participant')->join('streeks', 'streek_participant.streek_id', "=", 'streeks.id')->where('streeks.status', 6)->where('streek_participant.status', 2)->where('streek_participant.user_id', Auth::id())->orderBy('streek_participant.created_at', 'DESC')->get();
        foreach ($lostStreeks as $key => $streek_details) {
            $lostStreeks[$key]->participants = DB::table('streek_participant')->where('streek_id', $streek_details->streek_id)->count();
        }
        return view::make('front.streeks.recent-streek-details', compact('wonStreeks', 'lostStreeks'));
    }

    public function WonStreeksDetail($id) {
        $streeksDetails = Streeks::findorFail($id);
        if ($streeksDetails->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streeksDetails->image)) {
            $streeksDetails->image = STREEKS_IMAGE_URL . $streeksDetails->image;
        }
        $streeksDetails->participants = DB::table('streek_participant')->where('streek_id', $streeksDetails->id)->count();
        $streeksDetails->participantsData = DB::table('streek_participant')->where('streek_id', $streeksDetails->id)->first();
        $game_ids = DB::table('streeks_games')->where('streek_id', $streeksDetails->id)->pluck('game_id')->toArray();
        $streeksDetails->games = DB::table('games')->whereIn('id', $game_ids)->where('status','>',0)->orderBy('end_time', 'Asc')->get();
        $streeksDetails->streeks_payout = DB::table('streeks_payout')->where('streek_id', $streeksDetails->id)->get();
        $streeksDetails->totalGames = DB::table('streeks_games')->where('streek_id', $streeksDetails->id)->count();
        return view::make('front.streeks.won-streek-details', compact('streeksDetails'));
    }

    public function LostStreeksDetail($id) {
        $streeksDetails = Streeks::findorFail($id);
        if ($streeksDetails->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streeksDetails->image)) {
            $streeksDetails->image = STREEKS_IMAGE_URL . $streeksDetails->image;
        }
        $streeksDetails->participants = DB::table('streek_participant')->where('streek_id', $streeksDetails->id)->count();
        $streeksDetails->participantsData = DB::table('streek_participant')->where('streek_id', $streeksDetails->id)->first();
        $game_ids = DB::table('streeks_games')->where('streek_id', $streeksDetails->id)->pluck('game_id')->toArray();
        $streeksDetails->games = DB::table('games')->whereIn('id', $game_ids)->where('status','>',0)->orderBy('end_time', 'Asc')->get();
        $streeksDetails->streeks_payout = DB::table('streeks_payout')->where('streek_id', $streeksDetails->id)->get();
        $streeksDetails->totalGames = DB::table('streeks_games')->where('streek_id', $streeksDetails->id)->count();
        return view::make('front.streeks.lost_streeks_details', compact('streeksDetails'));
    }

    public function StreeksWinners($streek_id = 0) {
        $winners = DB::table('streek_participant')->join('streeks', 'streek_participant.streek_id', "=", 'streeks.id')->join('users', 'streek_participant.user_id', "=", 'users.id')->select('*', 'streek_participant.status as streek_participantstatus')->where('streek_participant.status', 3)->where('streek_id', $streek_id)->where('streeks.status', 6)->where('users.is_active', 1)
        ->orderByRaw('CASE WHEN REPLACE(won_amount, ",", "") = 0 THEN 1 ELSE 0 END, CAST(REPLACE(won_amount, ",", "") AS DECIMAL) DESC')->get();
        return view::make('front.streeks.winners', compact('winners'));
    } 

    public function MyStreeksGame($streek_id) {

        $user_id = Auth::user()->id;
        
        $knockout_status = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('knockout_status')->first();
        if($knockout_status == 2){
            $game_ids = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('game_id')->toArray();
        }else{
            $game_ids = StreekGames::where('streek_id', $streek_id)->pluck('game_id')->toArray();
        }

        // pr($game_ids); die;
        if (!empty($game_ids)) {
            $streek_games = DB::table('games')->whereIn('id',$game_ids)->where('status','>',0)->orderBy('end_time', 'Asc')->get();
            foreach ($streek_games as $key => $game) {
                $selectedAnswer = DB::table('answers')->where('streek_id', $streek_id)->where('game_id', $game->id)->where('user_id', Auth::id())->pluck('answer')->first();
                if(empty($selectedAnswer) && $game->status == 2){
                    $option_one = Answers::where('game_id',$game->id)->where('streek_id',$streek_id)->where('answer','option_one')->count();

                    $option_two = Answers::where('game_id',$game->id)->where('streek_id',$streek_id)->where('answer','option_two')->count();


                        if($option_one > $option_two){
                            $answer = 'option_one';
                        }elseif($option_one < $option_two){
                            $answer = 'option_two';
                        }else{
                            if($game->id % 2 == 0){
                                $answer = 'option_one';
                            }else{
                                $answer = 'option_two';
                            }
                        }

                   $answers = new Answers();
                   $answers->streek_id = $streek_id;
                   $answers->game_id = $game->id;
                   $answers->user_id = Auth::id();
                   $answers->answer = $answer;
                   $answers->created_at = date('Y-m-d H:i:s');
                   $answers->updated_at = date('Y-m-d H:i:s');
                   $insert = $answers->save();  

                }
                if (!empty($selectedAnswer)) {
                    $streek_games[$key]->user_answer = $selectedAnswer;
                } else {
                    $streek_games[$key]->user_answer = '';
                }
            } 
        } else {
            $response["status"] = 0;
            $response["message"] = "error";
            Session::flash('error', trans("Game not available at this time"));
            return redirect()->back();
            return json_encode($response);
        }
      
        $selectedAnswer = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->get();

        $streeksStatus = Streeks::where('id', $streek_id)->pluck('status')->toArray();

        $number_of_contest = Streeks::where('id', $streek_id)->pluck('number_of_contest')->first();
        $total_game = StreekGames::where('streek_id', $streek_id)->pluck('game_id')->toArray();
        $total_release_game = Games::whereIn('id',$total_game)->where('status','>',0)->count();
        return view::make('front.streeks.my_streeks_games', compact('streek_games', 'streek_id', 'selectedAnswer', 'number_of_contest','streeksStatus','knockout_status','total_release_game'));
    }  

    public function SaveAnswer() {  
        $formData = Request::all();
        $response = array();
        if (!empty($formData)) {
            $validator = Validator::make(Request::all(), array("streek_id" => "required", "game_id" => "required", "user_id" => "required", "answer" => "required",), array("answer.required" => trans("The answer is required."),));
            if ($validator->fails()) {
                $response["status"] = "error";
                $response["message"] = $validator->errors();
                $response["data"] = null;
            } else {
                $checkExist = Answers::where('streek_id', Request::get('streek_id'))->where('game_id', Request::get('game_id'))->where('user_id', Request::get('user_id'))->first();
                if (empty($checkExist)) {
                    $obj = new Answers();
                    $obj->streek_id = Request::get('streek_id');
                    $obj->game_id   = Request::get('game_id');
                    $obj->user_id   = Request::get('user_id');
                    $obj->answer    = Request::get('answer');
                    $obj->save();
                } else {
                    Answers::where('streek_id', Request::get('streek_id'))->where('game_id', Request::get('game_id'))->where('user_id', Request::get('user_id'))->update(['answer' => Request::get('answer') ]);
                }

                $userEliminateStatus = StreekParticipant::where('streek_id', Request::get('streek_id'))->where('user_id', Request::get('user_id'))->first();

                if($userEliminateStatus->knockout_status == 0){
                    $choosen = OptionChooseByUsers::where('streek_id', Request::get('streek_id'))->where('game_id', Request::get('game_id'))->where('user_id', Request::get('user_id'))->first();
    
                    if (!empty($choosen)) {
                        OptionChooseByUsers::where('streek_id', Request::get('streek_id'))->where('game_id', Request::get('game_id'))->where('user_id', Request::get('user_id'))->update(['options' => Request::get('answer')]);
                    } else {
                        $obj = new OptionChooseByUsers();
                        $obj->streek_id = Request::get('streek_id');
                        $obj->game_id   = Request::get('game_id');
                        $obj->user_id   = Request::get('user_id');
                        $obj->options   = Request::get('answer');
                        $obj->save();
                    }
                    $response["status"] = "success";
                    $response["message"] = "You have answerd successfully";
                    $response["data"] = array();
                }

            } 
        } else {
            $response["status"] = "error";
            $response["message"] = "Invalid Request.";
            $response["data"] = array();
        }
        return json_encode($response);
    }



    public function MyWallet() {
        $wonStreeks = DB::table('streek_participant')->join('streeks', 'streek_participant.streek_id', "=", 'streeks.id')->where('streeks.status', 6)->where('streek_participant.status', 3)->where('streek_participant.user_id', Auth::id())->orderBy('streek_participant.created_at', 'DESC')->limit(4)->get();
        foreach ($wonStreeks as $key => $streek_details) {
            $wonStreeks[$key]->participants = DB::table('streek_participant')->where('streek_id', $streek_details->streek_id)->count();
        }
        // $transactionHistory	= StreekParticipant::where('user_id',Auth::user()->id)
        // 						->orderBy('streek_participant.created_at', 'DESC')
        // 						->get();
        $transactionHistory = DB::table('transactions')->where('user_id', Auth::user()->id)->orderBy('transactions.created_at', 'DESC')->get();
        $payments_history = Payment::where('user_id', Auth::user()->id)->orderBy('payments.created_at', 'DESC')->get();
        $bankDetails = BankDetail::where('user_id', Auth::user()->id)->first();
        return view::make('front.streeks.my_wallet', compact('wonStreeks', 'transactionHistory', 'payments_history', 'bankDetails'));
    }
 
    public function MyGames() {
        return view::make('front.streeks.my_games');
    }

    public function moveStatusToActive() {   
        $streeksstatus = Streeks::where('status', 2)->get();
        foreach ($streeksstatus as $streeks) {
            $id = $streeks->id;
            $live_date_time = strtotime($streeks->live_date_time);
            $current_date = strtotime(date('Y-m-d H:i:s'));
            if ($current_date > $live_date_time) {
                $streekupdate = Streeks::where('id', $streeks->id)->update(['status' => 3]);
            }
        }
    }
    //check question if release
    public function checkQuestion() {
        $response = array();
        $formData = Request::all();
        $game_id = Request::input('game_id');
        $streek_id = Request::input('streek_id');
        $question_count = Request::input('question_count');
        $latestGameCount = StreekGames::where('streek_id', $streek_id)->count('game_id');
        if ($question_count < $latestGameCount) {
            $response["status"] = "success";
            $response["data"] = array();
            return Response::json($response);
        } else {
            $response["status"] = "fail";
            $response["data"] = array();
            return Response::json($response);
        }
        return Response::json($response);
    }

    public function notifications() {
        $yesterday = Carbon::yesterday();
        $todayNotifications = DB::table('notifications')->where('user_id', Auth::id())->whereDay('created_at', Carbon::today())->orderBy('created_at', 'DESC')->get()->toArray();

        $yesterdayNotifications = DB::table('notifications')->where('user_id', Auth::id())->whereDay('created_at', Carbon::yesterday())->orderBy('created_at', 'DESC')->get()->toArray();
        $MonthNotifications = DB::table('notifications')->where('user_id', Auth::id())->whereYear('created_at', Carbon::now()->year)->whereMonth('created_at', Carbon::now()->month)->orderBy('created_at', 'DESC')->get()->toArray();
        return view::make('front.dashboard.notifications', compact('todayNotifications', 'yesterdayNotifications', 'MonthNotifications'));
    }

    public function ViewUserParticipants($streek_id, $user_id) {
        $knockout_status = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('knockout_status')->first();

        if($knockout_status == 2){
            $game_ids = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('game_id')->toArray();
        }else{
            $game_ids = StreekGames::where('streek_id', $streek_id)->pluck('game_id')->toArray();
        }
        if (!empty($game_ids)) {
            $streek_games = Games::whereIn('id', $game_ids)->where('status','>',0)->orderBy('end_time', 'Asc')->get();
            foreach ($streek_games as & $game) {
                $selectedAnswer = DB::table('answers')->where('streek_id', $streek_id)->where('game_id', $game->id)->where('user_id', $user_id)->pluck('answer')->first();
                
                if (!empty($selectedAnswer)) {
                    $game->user_answer = $selectedAnswer;
                } else {
                    $game->user_answer = '';
                }
            }
        } else {
            $streek_games = array();
        }

        $streek = Streeks::where('id',$streek_id)->select('name','image')->first();
        $user = User::where('id',$user_id)->select('fullname','image')->first();
        $TotalAnswerCount = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->count();
        $TotalQuestionCount = DB::table('streeks_games')->where('streek_id', $streek_id)->pluck('game_id')->count(); 
        $selectedAnswer = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->get();
        $streeksStatus = Streeks::where('id', $streek_id)->pluck('status')->toArray();
        return view::make('front.streeks.user_participant', compact('streeksStatus','streek_games', 'streek_id', 'user_id', 'TotalAnswerCount', 'TotalQuestionCount','knockout_status','streek','user'));
    } 

    public function wonMyStreeksGame($streek_id) {
        $user_id = Auth::user()->id;
        $knockout_status = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('knockout_status')->first();
        if($knockout_status == 2){
            $game_ids = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('game_id')->toArray();
           
        }else{
            $game_ids = StreekGames::where('streek_id', $streek_id)->pluck('game_id')->toArray();
        }
    
        if (!empty($game_ids)) {
            $streek_games = Games::whereIn('id', $game_ids)->where('status','>',0)->orderBy('end_time', 'Asc')->get();
            foreach ($streek_games as & $game) {
                $selectedAnswer = DB::table('answers')->where('streek_id', $streek_id)->where('game_id', $game->id)->where('user_id', Auth::id())->pluck('answer')->first();
                if (!empty($selectedAnswer)) {
                    $game->user_answer = $selectedAnswer;
                } else {
                    $game->user_answer = '';
                }
            }
        } else {
            $response["status"] = 0;
            $response["message"] = "error";
            Session::flash('error', trans("Game not available at this time"));
            return redirect()->back();
            return json_encode($response);
        }
        $TotalAnswerCount = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->count(); 
        $TotalQuestionCount = DB::table('streeks_games')->where('streek_id', $streek_id)->pluck('game_id')->count();
        $selectedAnswer = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->get();
        $streeksStatus = Streeks::where('id', $streek_id)->pluck('status')->toArray();
        return view::make('front.streeks.won_my_streeks_games', compact('streek_games', 'streek_id', 'TotalAnswerCount', 'TotalQuestionCount', 'selectedAnswer', 'streeksStatus'));
    }  

    public function lostMyStreeksGame($streek_id) {
        $user_id = Auth::user()->id;
        $knockout_status = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('knockout_status')->first();
        if($knockout_status == 2){
            $game_ids = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('game_id')->toArray();
        }else{
            $game_ids = StreekGames::where('streek_id', $streek_id)->pluck('game_id')->toArray();
        }
        if (!empty($game_ids)) {
            $streek_games = Games::whereIn('id', $game_ids)->where('status','>',0)->orderBy('end_time', 'Asc')->get();
            foreach ($streek_games as & $game) {
                $selectedAnswer = DB::table('answers')->where('streek_id', $streek_id)->where('game_id', $game->id)->where('user_id', Auth::id())->pluck('answer')->first();
                if (!empty($selectedAnswer)) {
                    $game->user_answer = $selectedAnswer;
                } else {
                    $game->user_answer = '';
                }
            }
        } else {
            $response["status"] = 0;
            $response["message"] = "error";
            Session::flash('error', trans("Game not available at this time"));
            return redirect()->back();
            return json_encode($response);
        }
      
        $TotalAnswerCount = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->count();
        $TotalQuestionCount = DB::table('streeks_games')->where('streek_id', $streek_id)->pluck('game_id')->count();
      
        $selectedAnswer = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->get();
       
        $streeksStatus = Streeks::where('id', $streek_id)->pluck('status')->toArray();
        return view::make('front.streeks.lost_my_streeks_games', compact('streek_games', 'streek_id', 'TotalAnswerCount', 'TotalQuestionCount', 'selectedAnswer', 'streeksStatus'));
    }

    public function saveBankDetails() {
        Request::replace($this->arrayStripTags(Request::all()));
        $formData = Request::all();
        $user_id = Request::get('user_id');
        $userDetial = BankDetail::where('user_id', $user_id)->first();
        $response = array();
        if (!empty($user_id)) {
            $validator = Validator::make(Request::all(), array('account_holder_name' => 'required|max:255', 'bank_name' => 'required|max:255', 'account_number' => 'required|numeric', 'account_type' => 'required|max:255', 'iban_number' => 'required|numeric',), array('account_holder_name' => trans('Account hoder name is required.'), 'bank_name' => trans('Bank name is required.'), 'account_number' => trans('Account Number is required.'), 'account_type' => trans('Account Type is required.'), 'iban_number' => trans('Iban Number is required.'),));
            if ($validator->fails()) {
                $response = array('success' => '1', 'errors' => $validator->errors());
                return Response::json($response);
                die;
            } else {
                $obj = $userDetial;
                $obj->user_id = Auth::id();
                $obj->account_holder_name = Request::get('account_holder_name');
                $obj->bank_name = Request::get('bank_name');
                $obj->account_number = Request::get('account_number');
                $obj->account_type = Request::get('account_type');
                $obj->iban_number = Request::get('iban_number');
                $obj->save();
            }
            return json_encode($response);
        } else {
            $response = array();
            if (!empty($formData)) {
                $validator = Validator::make(Request::all(), array('account_holder_name' => 'required|max:55', 'bank_name' => 'required|max:255', 'account_number' => 'required|numeric', 'account_type' => 'required|max:255', 'iban_number' => 'required|numeric',), array('account_holder_name' => trans('Account hoder name is required.'), 'bank_name' => trans('Bank name is required.'), 'account_number' => trans('Account Number is required.'), 'account_type' => trans('Account Type is required.'), 'iban_number' => trans('Iban Number is required.'),));
                if ($validator->fails()) {
                    $response = array('success' => '1', 'errors' => $validator->errors());
                    return Response::json($response);
                    die;
                } else {
                    $obj = new BankDetail;
                    $obj->user_id = Auth::id();
                    $obj->account_holder_name = Request::get('account_holder_name');
                    $obj->bank_name = Request::get('bank_name');
                    $obj->account_number = Request::get('account_number');
                    $obj->account_type = Request::get('account_type');
                    $obj->iban_number = Request::get('iban_number');
                    $obj->save();
                }
            } else {
                $response["status"] = "error";
                $response["message"] = "Invalid Request.";
                $response["data"] = array();
            }
            Session::flash('sucess', trans("Bank Details save successfully."));
            return json_encode($response);
        }
    }

    public function StreekGameGet()
    {
        $data = Request::all();  
           
        $gameId = $data['game_id'];
        $knockout_stat = StreekParticipant::where('streek_id', $data['streek_id'])->where('user_id', $data['user_id'])->pluck('knockout_status')->first();
        
        $game_ids = StreekGames::where('streek_id', $data['streek_id'])->where('game_id', $data['game_id'])->pluck('game_id')->first();

        if($knockout_stat != 2 &&!empty($game_ids)){
            $streek_games = Games::where('id',$game_ids)->where('status',1)->first();
            return $streek_games; 
        }else{
            return "knockoutUser";
        }
    }

    public function RandomAnswerSelect(Request $request){
        $allData = Request::all();
      
        $user_answer = Answers::where('game_id',$allData['game_id'])->where('streek_id',$allData['streek_id'])->where('user_id',$allData['user_id'])->first();
       
        
        if(empty($user_answer)){
            $option_one = Answers::where('game_id',$allData['game_id'])->where('streek_id',$allData['streek_id'])->where('answer','option_one')->count();

            $option_two = Answers::where('game_id',$allData['game_id'])->where('streek_id',$allData['streek_id'])->where('answer','option_two')->count();

            if($option_one > $option_two){
                $answer = 'option_one';
            }elseif($option_one < $option_two){
                $answer = 'option_two';
            }else{
                if($allData['game_id'] % 2 == 0){
                    $answer = 'option_one';
                }else{
                    $answer = 'option_two';
                }
            }

            $answers = new Answers();
            $answers->streek_id = $allData['streek_id'];
            $answers->game_id = $allData['game_id'];
            $answers->user_id = $allData['user_id'];
            $answers->answer = $answer;
            $answers->created_at = date('Y-m-d H:i:s');
            $answers->updated_at = date('Y-m-d H:i:s');
            $insert = $answers->save();       

            $userEliminateStatus = StreekParticipant::where('streek_id', $allData['streek_id'])->where('user_id', $allData['user_id'])->first();
            
            if($userEliminateStatus->knockout_status == 0){

                $choosen = OptionChooseByUsers::where('streek_id', $allData['streek_id'])->where('game_id', $allData['game_id'])->where('user_id', $allData['user_id'])->first();
    
                if (!empty($choosen)) {
                    OptionChooseByUsers::where('streek_id', $allData['streek_id'])->where('game_id', $allData['game_id'])->where('user_id', $allData['user_id'])->update(['options' => $answer]);
                } else {
                    $obj = new OptionChooseByUsers();
                    $obj->streek_id = $allData['streek_id'];
                    $obj->game_id   = $allData['game_id'];
                    $obj->user_id   = $allData['user_id'];
                    $obj->options    = $answer;
                    $obj->save();
                }
            }
            
            if($insert){
                $response= array('game_id'=>$allData['game_id'],'answer'=>$answer);
                return $response; 
            }    

            
        }else{
            $response= array('game_id'=>$allData['game_id'],'answer'=>$user_answer['answer']);
            return $response;
        }
    }

    public function UserKnockout(Request $request) 
    {
        $allData = Request::all();
        $correct_answer = Answers::where('game_id',$allData['game_id'])->where('streek_id',$allData['streek_id'])->where('user_id',$allData['user_id'])->whereColumn('valid_answer','answer')->first();

        $wrong_answer = Answers::where('game_id',$allData['game_id'])->where('streek_id',$allData['streek_id'])->where('user_id',$allData['user_id'])->whereColumn('valid_answer','!=','answer')->first();
        if(empty($correct_answer)){
            return array('message'=>'user knockout','answer'=>$wrong_answer['answer']);
        }else{
            return array('message'=>'correct answer','answer'=>$correct_answer['answer']);
        }
    }

    public function AllAnswerGet(Request $request){
        $allData = Request::all();
        
        $user_answer = Answers::where('game_id',$allData['game_id'])->where('streek_id',$allData['streek_id'])->where('user_id',$allData['user_id'])->first();
        $streek_games = Games::where('id',$allData['game_id'])->where('status',2)->first();

        if(!empty($user_answer) && !empty($streek_games)){
            return array('game_id'=>$allData['game_id'],'answer'=>$user_answer['answer']);
        }
    }
} // end BrandsController
