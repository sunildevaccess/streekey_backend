<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\BaseController;
use App\Model\Games;
use App\Model\User;
use App\Model\Streeks;
use App\Model\StreekParticipant;
use App\Model\StreekGames;
use App\Model\EmailTemplate;
use App\Model\EmailAction;
use App\Model\Answers;
use App\Model\OptionChooseByUsers;
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, Redirect, Request, Response, Session, URL, View, Validator;
/**
 * GamesController Controller
 *
 * Add your methods in the class below
 *
 */
class GamesController extends BaseController{
    public $model = 'Games';
    public $sectionName = 'Game';
    public $sectionNameSingular = 'Game';
    public function __construct(){
        parent::__construct();
        View::share('modelName', $this->model);
        View::share('sectionName', $this->sectionName);
        View::share('sectionNameSingular', $this->sectionNameSingular);
    }
    /**
     * Function for display all Users
     *
     * @param null
     *
     * @return view page.
     */
    public function index(){ 
        $DB = Games::query();
        $searchVariable = array();
        $inputGet = Request::all();
        if ((Request::all())) {
            $searchData = Request::all();
            unset($searchData['display']);
            unset($searchData['_token']);
            if (isset($searchData['order'])){
                unset($searchData['order']);
            }
            if (isset($searchData['sortBy'])){
                unset($searchData['sortBy']);
            }
            if (isset($searchData['page'])){
                unset($searchData['page']);
            }
            foreach ($searchData as $fieldName => $fieldValue){
                if ($fieldValue != ""){
                    if ($fieldName == "name"){
                        $DB->where("games.name", 'like', '%' . $fieldValue . '%');
                    }
                    if ($fieldName == "question"){
                        $DB->where("games.question", 'like', '%' . $fieldValue . '%');
                    }
                    if ($fieldName == "id") {
                        $DB->where("games.id", 'like', '%' . $fieldValue . '%');
                    }
                    if ($fieldName == "status"){
                        $DB->where("games.status", $fieldValue);
                    }

                }
                $searchVariable = array_merge($searchVariable, array(
                    $fieldName => $fieldValue
                ));
            }
        }
        // echo "<pre>"; print_r($searchVariable); die;
        $DB->where("is_deleted", 0);
        $sortBy = (Request::get('sortBy')) ? Request::get('sortBy') : 'id';
        $order = (Request::get('order')) ? Request::get('order') : 'DESC';
        if(isset($inputGet['paging']) && !empty($inputGet['paging'])){
			$results = $DB->orderBy($sortBy, $order)->paginate($inputGet['paging']);
		}else{
			$results = $DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
		}
        $complete_string = Request::query();
        unset($complete_string["sortBy"]);
        unset($complete_string["order"]);
        $query_string = http_build_query($complete_string);
        $results->appends(Request::all())
            ->render();
        $StreekStatus = DB::table('streeks_games')->join('streeks', 'streeks_games.streek_id', "=", 'streeks.id')
            ->where('streeks.status', 3)
            ->first();

            $game_names = Games::where("is_deleted", 0)->pluck('question')->toArray();
            $game_names = implode(', ', $game_names);

            // echo "<pre>"; print_r($results->toArray()); die;
        return View::make("admin.$this->model.index", compact('results', 'searchVariable', 'sortBy', 'order', 'query_string', 'StreekStatus','game_names'));
    } // end index()
    
    /**
     * Function for add new customer
     *
     * @param null
     *
     * @return view page.
     */
    public function add()
    {
        return View::make("admin.$this->model.add");
    } // end add()
    
    /**
     * Function for save new customer
     *
     * @param null
     *
     * @return redirect page.
     */
    function save(){
        Request::replace($this->arrayStripTags(Request::all()));
        $formData = Request::all();
        //echo '<pre>'; print_r($formData); die;
        if (!empty($formData)){
            $validator = Validator::make(Request::all() , array(
              //  'name' => 'required',
                'question' => 'required',
                'option_one' => 'required',
                'option_two' => 'required',
                'start_time' => 'required',
                'end_time' => 'required',
                // 'answer' 			=> 'required',
                'hint' 	=> 'max:39',
                'option_one_image' => 'nullable|image|max:2048',
                'option_two_image' => 'nullable|image|max:2048'
            ) , array(
                "first_name.required" => trans("The name field is required.") ,
                "start_time.required" => trans("The game release time field is required.") ,
                "end_time.required" => trans("The game start time field is required.") ,
            ));
            if ($validator->fails()){
                return Redirect::back()
                    ->withErrors($validator)->withInput();
            }else{
                $obj = new Games;
                $obj->name = Request::get('name');
                $obj->question = Request::get('question');
                //$obj->answerhint						= Request::get('answerhint');
                $obj->option_one = Request::get('option_one');
                $obj->option_two = Request::get('option_two');
                // $obj->answer = Request::get('answer');
                $obj->start_time	 					= Request::get('start_time');
                $obj->end_time	 						= Request::get('end_time');
                $obj->hint = Request::get('hint');
                $obj->is_active = 1;
                $obj->status = 0;
                $obj->is_deleted = 0;


                if (Request::hasFile('option_one_image')) {
					$extension 	=	 Request::file('option_one_image')->getClientOriginalExtension();
					$fileName	=	time() . '-game_option_one_image.' . $extension;
					$folderPath			=	GAME_OPTION_IMAGE_ROOT_PATH;
					if (Request::file('option_one_image')->move($folderPath, $fileName)) {
						$obj->option_one_image	=	 $fileName;
					}
				}

                if (Request::hasFile('option_two_image')) {
					$extension 	=	 Request::file('option_two_image')->getClientOriginalExtension();
					$fileName	=	time() . '-game_option_two_image.' . $extension;
					$folderPath			=	GAME_OPTION_IMAGE_ROOT_PATH;
					if (Request::file('option_two_image')->move($folderPath, $fileName)) {
						$obj->option_two_image	=	 $fileName; 
					}
				}
                $obj->save();
                Session::flash('success', trans($this->sectionNameSingular . " has been added successfully"));
                return Redirect::route($this->model . ".index");
            }
        }
    } //end save()
    
    public function gameReleased()
    {
        $data = Request::all();
        $game_id = $data['game_id'];
        $status = $data['status'];

        $game = games::where('id', $game_id)->first();
        if ($status == 1) {
            $statusMessage = trans($this->sectionNameSingular . "has been released successfully");
            Games::where('id', $game_id)->update(array( 'status' => $status,'start_time' => date("Y-m-d H:i:s")));

            $streek_id = DB::table('streeks_games')->where('game_id', $game_id)->pluck('streek_id')->first();
            $streeks = DB::table('streeks')->where('id', $streek_id)->first();
            //SEND NOTIFICATIONS
            if($streeks){
                $joined_users = StreekParticipant::where('streek_id', $streeks->id)->pluck('user_id');
                $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                                        ->where('is_verified', 1)
                                        ->where('device_token', '!=', null)
                                        ->whereIn('id', $joined_users)->pluck('device_token');
                $image = $streeks->image;
                $noti_message = 'A New Game has been released!!! '.$game->question.' for '. $streeks->name.' Streek has been released.  Please login in NOW and make your selections!';
    
                $data = array(
                    'title' => 'Game has been released',
                    'body' => $noti_message,
                    "image" => $image,
                    'merchant' => 'yes'
                );
                // $this->send_push_notification($streek_users_tokens, 'web', $data);
                // sendPushNotification($streek_users_tokens, 'web', $data);
     
                //SAVE NOTIFICATIONS HISTORY
                foreach ($joined_users as $user_id) {
                    $this->send_notification_History($user_id, $data, $streek_id = "", $game_id = "", $noti_message, $image);
                }
            } else {
                // Optionally log the issue or handle gracefully
                \Log::warning("No streek assigned to game ID {$game_id}");
            }

        }
    }
    public function changeStatus($game_id = 0, $status = 0){
      
        $game = games::where('id', $game_id)->first();
        
        $statusMessage = trans($this->sectionNameSingular . " has been ended successfully");
        Games::where('id', $game_id)->update(array(
            'status' => $status,
            'end_time' => date("Y-m-d H:i:s")
        ));


        $streek_id = DB::table('streeks_games')->where('game_id', $game_id)->pluck('streek_id')->first();
        $current_streek_id = $streek_id;
        $current_game_id = $game_id;

        $streeks = DB::table('streeks')->where('id', $streek_id)->first();

        $joined_user = StreekParticipant::where('streek_id', $streek_id)->pluck('user_id');
        $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                                    ->where('is_verified', 1)
                                    ->where('device_token', '!=', null)
                                    ->whereIn('id', $joined_user)->pluck('device_token');
        $image = $streeks->image ?? "";
        $noti_message = $game->question . ' Game of ' . $streeks->name . ' Streek has just started. Please follow the immersive experience live on your TV!'; 
        $data = array(
            'title' => 'Game has been started',
            'body' => $noti_message,
            "image" => $image,
            'merchant' => 'yes' 
        );
        // $this->send_push_notification($streek_users_tokens, 'web', $data);
        sendPushNotification($streek_users_tokens, 'web', $data);

        $streekjoinUsers = StreekParticipant::where('streek_id', $streek_id)->get();

        foreach ($streekjoinUsers as $user_id){
            $this->send_notification_History($user_id->user_id, $data, $current_streek_id = "", $current_game_id = "", $noti_message, $image);
            ;
            if($status == 2 && !empty($streek_id) && $user_id->knockout_status != 2){
                $user_game_answer = Answers::where('streek_id',$streek_id)->where('user_id',$user_id->user_id)->where('game_id',$game_id)->first();

                if(empty($user_game_answer)){

                        $option_one = Answers::where('game_id',$game_id)->where('streek_id',$streek_id)->where('answer','option_one')->count();

                        $option_two = Answers::where('game_id',$game_id)->where('streek_id',$streek_id)->where('answer','option_two')->count();

                        if($option_one > $option_two){
                            $answer = 'option_one';
                        }elseif($option_one < $option_two){
                            $answer = 'option_two';
                        }else{
                            if($game_id % 2 == 0){
                                $answer = 'option_one';
                            }else{
                                $answer = 'option_two';
                            }
                        }


                    $answers = new Answers();
                    $answers->streek_id = $streek_id;
                    $answers->game_id = $game_id;
                    $answers->user_id = $user_id->user_id;
                    $answers->answer = $answer;
                    $answers->created_at = date('Y-m-d H:i:s');
                    $answers->updated_at = date('Y-m-d H:i:s');
                    $insert = $answers->save();   
                    
                    
                    $choosen = OptionChooseByUsers::where('streek_id', $streek_id)->where('game_id', $game_id)->where('user_id', $user_id->user_id)->first();

                    if (!empty($choosen)) {
                        OptionChooseByUsers::where('streek_id', $streek_id)->where('game_id', $game_id)->where('user_id', $user_id->user_id)->update(['options' => $answer]);
                    } else {
                        $obj = new OptionChooseByUsers();
                        $obj->streek_id = $streek_id;
                        $obj->game_id   = $game_id;
                        $obj->user_id   = $user_id->user_id;
                        $obj->options    = $answer;
                        $obj->save();
                    }
                }

            }
    
        }
       
        Session::flash('flash_notice', $statusMessage);
        return Redirect::back();
    } // end changeStatus()
    
    /**
     * Function for display page for edit customer
     *
     * @param $modelId id  of customer
     *
     * @return view page.
     */
    public function edit($modelId = 0) {
        $model = Games::findorFail($modelId);
        if (empty($model)) {
            return Redirect::back();
        }
        return View::make("admin.$this->model.edit", compact('model'));
    } // end edit()
    
    /**
     * Function for update customer
     *
     * @param $modelId as id of customer
     *
     * @return redirect page.
     */
    function update($modelId){
        $model = Games::findorFail($modelId);
        if (empty($model)){
            return Redirect::back();
        }
        Request::replace($this->arrayStripTags(Request::all()));
        $formData = Request::all();
        if (!empty($formData)){
            $validator = Validator::make(Request::all() , array(
              //  'name' => 'required',
                'question' => 'required',
                'option_one' => 'required',
                'option_two' => 'required',
                'start_time' => 'required',
                'end_time' => 'required',
                // 'answer' 			=> 'required',
                'hint' 	=> 'max:39',
                
            ) , array(
                "name.required" => trans("The name field is required.") ,
                "start_time.required" => trans("The game release time field is required.") ,
                "end_time.required" => trans("The game start time field is required.") ,
            ));

            $validator->sometimes('option_one_image', 'image|max:2048', function ($input) {
                return Request::hasFile('option_one_image');
            });
            $validator->sometimes('option_two_image', 'image|max:2048', function ($input) {
                return Request::hasFile('option_two_image');
            });
            if ($validator->fails()) {
                return Redirect::back()
                    ->withErrors($validator)->withInput();
            }else{
                $obj = $model;
                $obj->name          = Request::get('name');
                $obj->question      = Request::get('question');
                $obj->option_one    = Request::get('option_one');
                $obj->option_two    = Request::get('option_two');
                // $obj->answerhint    = Request::get('answerhint');
                // $obj->answer        = Request::get('answer');
                $obj->start_time	= Request::get('start_time');
                $obj->end_time	= Request::get('end_time');
                $obj->hint = Request::get('hint');
                if (!empty(Request::get('answer'))){
                    $obj->status = 3;
                    DB::table('answers')
                        ->where('game_id', $modelId)->update(array(
                        'valid_answer' => Request::get('answer')
                    ));
                }

                if (Request::hasFile('option_one_image')) {
					$extension 	=	 Request::file('option_one_image')->getClientOriginalExtension();
					$fileName	=	time() . '-game_option_one_image.' . $extension;
					$folderPath			=	GAME_OPTION_IMAGE_ROOT_PATH;
					if (Request::file('option_one_image')->move($folderPath, $fileName)) {
						$obj->option_one_image	=	 $fileName;
					}
				}

                if (Request::hasFile('option_two_image')) {
					$extension 	=	 Request::file('option_two_image')->getClientOriginalExtension();
					$fileName	=	time() . '-game_option_two_image.' . $extension;
					$folderPath			=	GAME_OPTION_IMAGE_ROOT_PATH;
					if (Request::file('option_two_image')->move($folderPath, $fileName)) {
						$obj->option_two_image	=	 $fileName;
					}
				}
                $obj->save();
 
                
                $game_id = $obj->id;
                if (!$game_id){
                    Session::flash('error', trans("Something went wrong."));
                    return Redirect::back()->withInput();
                }
                Session::flash('success', trans($this->sectionNameSingular . " has been updated successfully"));
                return Redirect::route($this->model . ".index");
            }
        }
    } // end update()
    
    /**
     * Function for update Currency  status
     *
     * @param $modelId as id of Currency
     * @param $modelStatus as status of Currency
     *
     * @return redirect page.
     */
    public function delete($game_id = 0){
        $gameDetails = Games::find($game_id);
        if (empty($gameDetails)){
            return Redirect::route($this->model . ".index");
        }
        if ($game_id) {
            Games::where('id', $game_id)->update(array(
                'is_deleted' => 1
            ));
            Session::flash('flash_notice', trans($this->sectionNameSingular . " has been removed successfully"));
        }
        return Redirect::back();
    } // end delete()
    
    public function view($modelId = 0){
        $model = Games::where('id', "$modelId")->select('games.*')
            ->first();

            // echo $modelId; die;
        $streekId = StreekGames::where('game_id',$modelId)->pluck('streek_id');
        $streeks = Streeks::whereIn('id',[$streekId])->select('id','name','publish_date_time','live_date_time')->get();
        // echo "<pre>"; print_r($streeks); die;
        if (empty($model)) {
            return Redirect::route($this->model . ".index");
        }
        return View::make("admin.$this->model.view", compact('model','streeks'));
    } // end view()
    
    /**
     * Function for update status
     *
     * @param $modelId as id of customer
     * @param $status as status of customer
     *
     * @return redirect page.
     */
    function storeGame() {
        Request::replace($this->arrayStripTags(Request::all()));
        $formData = Request::all();
        $response = array();
        if (!empty($formData)) {
            $validator = Validator::make(Request::all() , array(
                //'name' => 'required',
                'question'      => 'required',
                'option_one'    => 'required',
                'option_two'    => 'required',
                'start_time'    => 'required',
                'end_time'      => 'required',
                // 'answer' 			=> 'required',
                'hint' 	=> 'max:39',
                'option_one_image' => 'required|image|max:2048',
                'option_two_image' => 'required|image|max:2048'
                
            ));
            if ($validator->fails()){
                $response = array(
                    'success' => '1',
                    'errors' => $validator->errors()
                );
                return Response::json($response);
                die;
            }else{
                $obj = new Games;
                $obj->name = Request::get('name');
                $obj->question      = Request::get('question');
                //$obj->answerhint						= Request::get('answerhint');
                $obj->option_one    = Request::get('option_one');
                $obj->option_two    = Request::get('option_two');
                $obj->answer        = Request::get('answer');
                $obj->start_time	= Request::get('start_time');
                $obj->end_time	    = Request::get('end_time');
                $obj->hint          = Request::get('hint');
                $obj->is_active     = 1;
                $obj->status        = 0;
                $obj->is_deleted    = 0;


                if (Request::hasFile('option_one_image')) {
					$extension 	=	 Request::file('option_one_image')->getClientOriginalExtension();
					$fileName	=	time() . '-game_option_one_image.' . $extension;
					$folderPath			=	GAME_OPTION_IMAGE_ROOT_PATH;
					if (Request::file('option_one_image')->move($folderPath, $fileName)) {
						$obj->option_one_image	=	 $fileName;
					}
				}

                if (Request::hasFile('option_two_image')) {
					$extension 	=	 Request::file('option_two_image')->getClientOriginalExtension();
					$fileName	=	time() . '-game_option_two_image.' . $extension;
					$folderPath			=	GAME_OPTION_IMAGE_ROOT_PATH;
					if (Request::file('option_two_image')->move($folderPath, $fileName)) {
						$obj->option_two_image	=	 $fileName;
					}
				}
                $obj->save();
                $game_id = $obj->id;
                if(!empty($game_id)){
                    $game_name = $obj->name;
                    $delete_game_id = Request::get('game_id');
                    $streek_id = Request::get('streek_id');
                    if(!empty($delete_game_id) && !empty($streek_id)){
                        $this->deleteGame($game_id,$delete_game_id,$streek_id);
                        $response["status"]     = "delete";
                        $response["messasge"]   = "You have sucessfully submit"; 
                        $response["game_id"]    = $game_id;
                        $response["game_name"]  = $game_name;
                    }else{
                        $response["status"]     = "Sucess";
                        $response["messasge"]   = "You have sucessfully submit";
                        $response["game_id"]    = $game_id;
                        $response["game_name"]  = $game_name;
                    }

                    
                }
            }
        }else{
            $response["status"] = "error";
            $response["message"] = "Invalid Request.";
            $response["data"] = array();
        }
        return json_encode($response);
    } //end save()
    //change game time on streeks page
    // function ChangeGameTime() {
    

    //     $game_id = Request::input('game_id');
    //     $games = games::findorFail($game_id);
    //     if (empty($games)) {
    //         return Redirect::back();
    //     }
    //     Request::replace($this->arrayStripTags(Request::all()));
    //     $formData = Request::all();
    //     $response = array();
    //     $obj = $games;
    //     $obj->start_time = Request::get('start_time');
    //     $obj->end_time = Request::get('end_time');
    //     if ($obj->save()) {
    //         $response["status"] = "1";
    //         $response["messasge"] = "You have sucessfully submit";
    //     } else {
    //         $response["status"] = "error";
    //         $response["messasge"] = "Invalid Request";
    //     }
    //     return json_encode($response);
    // } //end save()
    function ChangeGameTimeOnView(){
		$game_id = Request::input('game_id');
		$games		=	games::findorFail($game_id);

		if(empty($games)) {
			return Redirect::back();
		}

		Request::replace($this->arrayStripTags(Request::all()));
		$formData						=	Request::all();
		$response	=	array();

		$obj = $games;
		$obj->start_time 	= Request::get('start_time');
		$obj->end_time 		= Request::get('end_time');
		
		if($obj->save()){
			$response["status"]			=	"1";
			$response["messasge"]		=	"You have sucessfully submit";	
		}else{
			$response["status"]			=	"error";
			$response["messasge"]		=	"Invalid Request";
		}
		return json_encode($response);
	}//end save()

    public function ChangeGameTime(){
        $formData = Request::all();

        $response = array();
        if (!empty($formData)) {
            $validator = Validator::make(Request::all() , array(
                "start_time" => "required",
                "end_time" => "required",
            ));
            if ($validator->fails()){
                $response = array(
                    'success' => '1',
                    'errors' => $validator->errors()
                );
                return Response::json($response);
                die;
            }else{
                $totelGame =  StreekGames::where('streek_id', Request::get('streek_id'))->where('game_id', Request::get('game_id'))->count('id');
               
                if(!empty($totelGame)){
                    $response["status"]		=	"2";
                	$response["message"]	=	"You have already added this game to the streek.";
                	$response["data"]		=	null;
                }else{
                    $obj            = new StreekGames;
                    $obj->streek_id = Request::get('streek_id');
                    $obj->game_id   = Request::get('game_id');
                    $obj->save();

                    if ($obj->save()){

                        Games::where('id', Request::get('game_id'))
                            ->update(array(
                            'end_time'      => Request::get('end_time') ,
                            'start_time'    => Request::get('start_time')
                        ));

                        Session::flash('success', trans("Game  has been added to streek successfully."));
                        $response = array(
                            'success' => '0',
                            $response["message"] = "Game  has been added to streek successfully."
                        );


                    $streeks_user =     DB::table('streeks_games')
                    ->join('streek_participant', 'streeks_games.streek_id', "=", 'streek_participant.streek_id')
                    ->where('streeks_games.game_id', Request::get('game_id'))->pluck('streek_participant.user_id');

                    $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                        ->where('is_verified', 1)
                        ->where('device_token', '!=', null)
                        ->whereIn('id', $streeks_user)->pluck('device_token');
                    
                        \Log::info("ChangeGameTime ", $streek_users_tokens->toArray());
                    $streek_name = Streeks::where('id',Request::get('streek_id'))->select('name')->first();

                    $image   = '';
                    $message = 'A New Game has been added to this '. $streek_name->name. ' streek.';
                    $data = array( 
                        'title'     => 'Game Added',
                        'body'      => $message,
                        "image"     => $image,
                        'merchant'  => 'yes'
                    ); 
                            
                    // $this->send_push_notification($streek_users_tokens, 'web', $data);
                    // sendPushNotification($streek_users_tokens, 'web', $data); 
    
                    foreach ($streeks_user as $user_id){
                            $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $message, $image);
                    }
                    return Response::json($response);
                    die;
                        //$response["otp"]		=	null;
                        
                    }else{
                        $response["status"] = "2";
                        $response["message"] = "Error in adding game";
                        $response["data"] = null;
                    }
                }
                
            }
        }else{
            $response["status"] = "error";
            $response["message"] = "Invalid Request.";
            $response["data"] = array();
        }
        return json_encode($response);
    }

    //release-answer
    // function releaseAnswer(){

    //     $formData   = Request::all();
    //     $game_id    = Request::input('game_id');
    //     $games      = games::findorFail($game_id);
    //     if (empty($games)){
    //         return Redirect::back();
    //     }
    //     $response = array();
    //     $obj = $games;
    //     $obj->answer = Request::get('answer');
    //     if (!empty(Request::get('answer'))){
    //         $obj->status = 3;
    //         DB::table('answers')
    //         ->where('game_id', $game_id)->update(array(
    //             'valid_answer' => Request::get('answer')
    //         ));
    //     }
    //     if ($obj->save()){
            
    //         //send notification to user release user
    //         $streeks_user =     DB::table('streeks_games')
    //         ->join('streek_participant', 'streeks_games.streek_id', "=", 'streek_participant.streek_id')
    //         ->where('streeks_games.game_id', $game_id)->pluck('streek_participant.user_id');
            
            
            
    //         $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
    //         ->where('is_verified', 1)
    //         ->where('device_token', '!=', null)
    //         ->whereIn('id', $streeks_user)->pluck('device_token');
            
    //         $streek_id      =   DB::table('streeks_games')->where('game_id', $game_id)->pluck('streek_id')->first();
    //         $user_streek_id = $streek_id;
    //         $game_name      =   Games::where('id', $game_id)->first();
    //         $streek         =   DB::table('streeks')->where('id', $streek_id)->first();
    //         $notification_title = 'Released Answer';
    //         $image   = '';
    //         $message = 'The Answer for ' .$game_name->question. ' for ' . $streek->name . ' Streek has been released!  Please login in to see how you Faired!';

    //         $data = array(
    //             'title'     => 'Released Answer',
    //             'body'      => $message,
    //             "image"     => $image,
    //             'merchant'  => 'yes'
    //         );
            
    //         // $this->send_push_notification($streek_users_tokens, 'web', $data);
    //         // sendPushNotification($streek_users_tokens, 'web', $data);
            
    //         foreach ($streeks_user as $user_id){
    //             // $this->send_notification_History($user_id, $data, $user_streek_id = "", $Game_id = "", $message, $image);
            
                
    //             $get_all_right_answer = DB::table('answers')->where('streek_id',$streek_id)->where('user_id',$user_id)
    //             ->whereColumn('valid_answer','answer')->pluck('id')->toArray();
                
    //             $get_all_wrong_answer = DB::table('answers')->where('streek_id',$streek_id)->where('user_id',$user_id)
    //             ->whereColumn([ ['valid_answer', '!=', 'answer']])->pluck('id')->toArray();
                
                
                
    //             if(!empty($get_all_wrong_answer)){
                    
    //                 $current_time  = date('Y-m-d H:i:s');
    //                 $checkAlreadyKnockout 	= DB::table('knockouts')->where('streek_id',$streek_id)->where('user_id',$user_id)->first();
                    
    //                 if(empty($checkAlreadyKnockout)){
    //                     $knockout_status = DB::table('knockouts')->insert(['streek_id' => $streek_id,'user_id' => $user_id,'knockout_status' => 1,'knockout_time' => $current_time, "created_at" => date("Y-m-d H:i:s") , "updated_at" => date("Y-m-d H:i:s")]);
    //                 }	
                    
    //                 $users = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->update((['knockout_status' => 2,'knockout_time' => $current_time]));
                    
    //                 $notifications = DB::table('notifications')->where('streek_id', $streek_id)->where('user_id', $user_id)->where('title', 'Knocked Out')->first();
    //                 if (empty($notifications)){
                        
    //                     $streeks = DB::table('streeks')->where('id', $streek_id)->first();
    //                         //knocout notification code
    //                         $image = $streeks->image;
    //                         $noti_message = 'Sorry but you have been knocked out of our ' . $streeks->name . ' Streek.';
    //                         $user_token = DB::table('users')->where('id', $user_id)->select('device_id', 'device_type', 'device_token')
    //                             ->first();
    //                         $data = array(
    //                             'title' => 'Knocked Out', 
    //                             'message' => $noti_message,
    //                             "image" => $image,
    //                             'merchant' => 'yes'
    //                         );
                    
    //                         if ($user_token->device_token != '' && $user_token->device_type != '') {
    //                             // $this->send_push_notification($user_token->device_token, $user_token->device_type, $data);
    //                             sendPushNotification($streek_users_tokens, 'web', $data);
                                
    //                             DB::table('notifications')->insert(["user_id" => $user_id, "streek_id" => $streek_id, 'is_send' => 1, "created_at" => date("Y-m-d H:i:s") , "updated_at" => date("Y-m-d H:i:s") , 'image' => $image, 'title' => $data['title'], 'message' => $noti_message]);
    //                         }
    //                         //End knocout notification code
                            
    //                     } 

                        
    //                     $final_answer =  array_merge($get_all_right_answer,$get_all_wrong_answer);
                        
    //                     $knockout_stat = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('knockout_status')->first();
                        
	// 				    if($knockout_stat == 2){
    //                         $knockout = DB::table('answers')->whereNotIn('id',$final_answer)->where('streek_id', $streek_id)->where('user_id', $user_id)->delete();
    //                     }
    //                 }
    //             }
                        
    //          //End send notification
    //         $response["status"] = "1";
    //         $response["message"] = $game_id;
    //     }else{
    //         $response["status"] = "error";
    //         $response["message"] = "Invalid Request";
    //     }
    //     // Session::flash('success', trans("Answer has been released successfully"));
    //     return json_encode($response);
    // } //end save()
    function releaseAnswer()
    {
        $formData = Request::all();
        $game_id = Request::input('game_id');
        $answer = Request::get('answer');

        $game = games::find($game_id);
        if (!$game) {
            return Redirect::back();
        }

        DB::beginTransaction();
        try {
            // Update game answer and status
            $game->answer = $answer;
            if (!empty($answer)) {
                $game->status = 3;
                DB::table('answers')->where('game_id', $game_id)
                    ->update(['valid_answer' => $answer]);
            }
            $game->save();

            // Get all related user IDs
            $streeks_user = DB::table('streeks_games')
                ->join('streek_participant', 'streeks_games.streek_id', '=', 'streek_participant.streek_id')
                ->where('streeks_games.game_id', $game_id)
                ->pluck('streek_participant.user_id');

            if ($streeks_user->isEmpty()) {
                DB::commit();
                return json_encode(['status' => 1, 'message' => $game_id]);
            }

            $streek_id = DB::table('streeks_games')->where('game_id', $game_id)->value('streek_id');
            $game_name = $game->question ?? '';
            $streek = DB::table('streeks')->where('id', $streek_id)->first();

            // ------------------------
            // Store knocked out users for batch rank update
            // ------------------------
            $knockedOutUsers = [];

            foreach ($streeks_user as $user_id) {

                // Determine right/wrong answers
                $correct_answers = DB::table('answers')
                    ->where('streek_id', $streek_id)
                    ->where('user_id', $user_id)
                    ->whereColumn('valid_answer', 'answer')
                    ->pluck('id')
                    ->toArray();

                $wrong_answers = DB::table('answers')
                    ->where('streek_id', $streek_id)
                    ->where('user_id', $user_id)
                    ->whereColumn('valid_answer', '!=', 'answer')
                    ->pluck('id')
                    ->toArray();

                if (!empty($wrong_answers)) {
                    $now = now();

                    $alreadyKnockedOut = DB::table('knockouts')
                        ->where('streek_id', $streek_id)
                        ->where('user_id', $user_id)
                        ->exists();

                    if (!$alreadyKnockedOut) {
                        DB::table('knockouts')->insert([
                            'streek_id' => $streek_id,
                            'user_id' => $user_id,
                            'knockout_status' => 1,
                            'knockout_time' => $now,
                            'created_at' => $now,
                            'updated_at' => $now
                        ]);
                    }

                    DB::table('streek_participant')
                        ->where('streek_id', $streek_id)
                        ->where('user_id', $user_id)
                        ->update([
                            'knockout_status' => 2,
                            'knockout_time' => $now
                        ]);

                    $knockedOutUsers[] = $user_id;

                    // Old notification + cleanup logic stays the same...
                    $alreadyNotified = DB::table('notifications')
                        ->where('streek_id', $streek_id)
                        ->where('user_id', $user_id)
                        ->where('title', 'Knocked Out')
                        ->exists();

                    if (!$alreadyNotified) {
                        $noti_message = "Sorry but you have been knocked out of our {$streek->name} Streek.";
                        $user_token = DB::table('users')
                            ->where('id', $user_id)
                            ->select('device_token', 'device_type')
                            ->first();

                        $data = [
                            'title' => 'Knocked Out',
                            'message' => $noti_message,
                            'image' => $streek->image ?? '',
                            'merchant' => 'yes'
                        ];

                        if (!empty($user_token->device_token) && !empty($user_token->device_type)) {
                            DB::table('notifications')->insert([
                                'user_id' => $user_id,
                                'streek_id' => $streek_id,
                                'is_send' => 1,
                                'created_at' => $now,
                                'updated_at' => $now,
                                'image' => $data['image'],
                                'title' => $data['title'],
                                'message' => $data['message']
                            ]);
                        }
                    }

                    $final_answer_ids = array_merge($correct_answers, $wrong_answers);
                    $knockout_stat = DB::table('streek_participant')
                        ->where('streek_id', $streek_id)
                        ->where('user_id', $user_id)
                        ->value('knockout_status');

                    if ($knockout_stat == 2) {
                        DB::table('answers')
                            ->where('streek_id', $streek_id)
                            ->where('user_id', $user_id)
                            ->whereNotIn('id', $final_answer_ids)
                            ->delete();
                    }
                }
            }

            // ------------------------
            // Assign rank to knocked-out users in this round
            // ------------------------
            if (!empty($knockedOutUsers)) {
                $aliveUsersCount = DB::table('streek_participant')
                    ->where('streek_id', $streek_id)
                    ->where('knockout_status', 0)
                    ->count();
            
                $rank = $aliveUsersCount + 1;
            
                DB::table('streek_participant')
                    ->where('streek_id', $streek_id)
                    ->whereIn('user_id', $knockedOutUsers)
                    ->whereNull('rank') // ✅ Prevent overwriting existing rank
                    ->update(['rank' => $rank]);
            }

            // ------------------------
            // If game ends and only 1 user remains alive → assign final ranks to alive users
            // ------------------------
            // $streekend = DB::table('streeks')->where('status',4)->get();

            // $streekGames = DB::table('streeks_games')
            //     ->where('streek_id', $streek_id)
            //     ->pluck('game_id');

            // $remainingGames = games::whereIn('id', $streekGames)->where('status',)
            // $aliveUsers = DB::table('streek_participant')
            //     ->where('streek_id', $streek_id)
            //     ->where('knockout_status', 0)
            //     ->pluck('user_id');

            // if ($aliveUsers->count() > 0) {
            //     // All alive users get rank 1
            //     foreach ($aliveUsers as $uid) {
            //         DB::table('streek_participant')
            //             ->where('streek_id', $streek_id)
            //             ->where('user_id', $uid)
            //             ->update(['rank' => 1]);
            //     }
            // }
            DB::commit();
            return json_encode(['status' => 1, 'message' => $game_id]);

        } catch (\Exception $e) {
            DB::rollBack();
            return json_encode(['status' => 'error', 'message' => 'Something went wrong', 'error' => $e->getMessage()]);
        }
    }


    

    public function ReleaseMultipleGames(){
        $formData = Request::all();
        $status = 1;
      
        //	print_r($status); die;
        // $Game = games::whereIn('id', $formData['data'])->first();

        // echo '<pre>'; print_r($Game); die;
        if ($status == 1){
            $statusMessage = trans($this->sectionNameSingular . " has been released successfully");
            Games::whereIn('id', $formData['data'])->update(array(
                'status' => $status,
                'start_time' => date("Y-m-d H:i:s")
            ));


            // $streek_id = DB::table('streeks_games')->where('game_id', $game_id)->pluck('streek_id')
            //     ->first();
            // $streeks = DB::table('streeks')->where('id', $streek_id)->first();
            // $joined_user = StreekParticipant::where('streek_id', $streek_id)->pluck('amount', 'user_id');

            // foreach ($joined_user as $key => $value) {
            //     $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
            //         ->where('is_verified', 1)
            //         ->where('device_token', '!=', null)
            //         ->where('id', $key)->pluck('device_token', 'id');
            //     $image = $streeks->image;
            //     $noti_message = $Game->question . ' game of streek ' . $streeks->name . ' has been started.';
            //     $data = array(
            //         'title' => 'Game has been started',
            //         'body' => $noti_message,
            //         "image" => $image,
            //         'merchant' => 'yes'
            //     );
            //     foreach ($streek_users_tokens as $user_id => $token){
            //         $this->send_push_notification($token, 'web', $data);
            //         $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $noti_message, $image);

            //     }

            // }

        }
      

        Session::flash('flash_notice', $statusMessage);
        return Redirect::back();
    }
    public function deleteGame($game_id,$delete_game_id,$streek_id)
    {
        $streekGame = StreekGames::where('game_id',$delete_game_id)->where('streek_id',$streek_id)->delete();
        if($streekGame){
            Answers::where('game_id',$delete_game_id)->where('streek_id',$streek_id)->delete();
            $games =  Games::where('id',$delete_game_id)->first();
            if($games){
                $getName  = $games->question;
                $games->delete();
            }

            $obj            = new StreekGames;
            $obj->streek_id = $streek_id;
            $obj->game_id   = $game_id;
            $insert = $obj->save();
            if($insert){
                $users = StreekParticipant::where('streek_id',$streek_id)->pluck('user_id');
                $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                ->where('is_verified', 1)
                ->where('device_token', '!=', null)
                ->whereIn('id', $users)->pluck('device_token');
                $streekName = Streeks::where('id',$streek_id)->select('name')->first();

                $image   = '';
                $message = $getName.' has changed in our'. $streekName->name .'Streek.  Please login immediately and make your new selection.';

                $data = array(
                                'title'     => 'Game has been changed',
                                'body'      => $message,
                                "image"     => $image,
                                'merchant'  => 'yes'
                );                    
                // $this->send_push_notification($streek_users_tokens, 'web', $data);
                sendPushNotification($streek_users_tokens, 'web', $data);
            
                foreach ($users as $user_id){
                    $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $message, $image);
                }
                return $insert;
            }
        }
    }




    
    public function renderAddGameModal()
    {
        $request = Request::all();
        $gameId = $request['game_id'];

        // Get all streek_ids where this game is already assigned
        $alreadyAssignedStreeks = StreekGames::where('game_id', $gameId)->pluck('streek_id')->toArray();

        // Get all streek records with specific status where the game is NOT already assigned
        $streeks = Streeks::whereNotIn('id', $alreadyAssignedStreeks)
            ->whereIn('status', [1, 2, 3])
            ->orderBy('created_at', 'desc')
            ->select('id', 'name') // only get the necessary columns
            ->get();


        return view("admin.$this->model.add_game_modal", compact('gameId', 'streeks'))->render();
    }



    public function assignGameToStreeks()
    {
        $request = Request::all();

        $gameId = $request['game_id'];
        $streekIds = $request['streek_ids'];

        foreach ($streekIds as $streekId) {
            // Check if already assigned (to prevent duplicate entry)
            $alreadyExists = StreekGames::where('game_id', $gameId)
                ->where('streek_id', $streekId)
                ->exists();

            $streeks_user =     DB::table('streeks_games')
                ->join('streek_participant', 'streeks_games.streek_id', "=", 'streek_participant.streek_id')
                ->where('streeks_games.game_id', $gameId)->pluck('streek_participant.user_id');

            $streek_users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
                ->where('is_verified', 1)
                ->where('device_token', '!=', null)
                ->whereIn('id', $streeks_user)->pluck('device_token');

            \Log::info("assignGameToStreeks ", $streek_users_tokens->toArray());
            $streek_name = Streeks::where('id',$streekId)->select('name')->first();

            $image   = '';
            $message = 'A New Game has been added to this ' . $streek_name->name . ' streek.';
            $data = array(
                'title'     => 'Game Added',
                'body'      => $message,
                "image"     => $image,
                'merchant'  => 'yes'
            );

            // $this->send_push_notification($streek_users_tokens, 'web', $data);
            // sendPushNotification($streek_users_tokens, 'web', $data); 

            foreach ($streeks_user as $user_id) {
                $this->send_notification_History($user_id, $data, $streek_id = "", $Game_id = "", $message, $image);
            }

            if (!$alreadyExists) {
                $obj = new StreekGames();
                $obj->game_id = $gameId;
                $obj->streek_id = $streekId;
                $obj->save();

            }
        }

        return redirect()->back()->with('success', 'Game successfully assigned to selected streek(s).');
    }
} // end BrandsController

