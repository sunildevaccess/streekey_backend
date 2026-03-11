<?php

/**
 * Apis Controller
 */

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\BaseController;
use App\Model\User;
use App\Model\Contact;
use App\Model\PaymentRequest;
use App\Model\Streeks;
use App\Model\Games;
use App\Model\Answers;
use App\Model\StreekGames;
use App\Model\EmailAction;
use App\Model\EmailTemplate;
use App\Model\NewsLettersubscriber;
use App\Model\Address;
use App\Model\StreekParticipant;
use App, Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, mongoDate, Redirect, Request, Response, Session, URL, View, Validator, Carbon;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Model\StreekPayout;
use App\Model\OptionChooseByUsers;

class StreeksController extends BaseController
{

	public function AllStreeks()
	{
		// echo 1; die;
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$validator = Validator::make(
				Request::all(),
				array(
					"user_id"				=> "required"
				),
				array(
					"user_id.required" 		=>	trans("The user id is required."),
				)
			);

			if ($validator->fails()) {
				$val = array_column(json_decode(json_encode($validator->errors()), true), 0);
				$response["status"]			=	"error";
				$response["message"]		=	$val;
				$response["data"]			=	null;
			} else {
				$user_id	=  Request::get('user_id');
				$joind_streeks = DB::table('streek_participant')->where('user_id', $user_id)->pluck('streek_id');
				// dd($joind_streeks);	
				$streeks	=	DB::table("streeks")->whereNotIn('id', $joind_streeks)->where('status', 2)->where('live_date_time', '>', now())
					->orderBy('live_date_time', 'asc')->get();

				foreach ($streeks as $streek_details) {
					if ($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streek_details->image)) {
						$streek_details->image = STREEKS_IMAGE_URL . $streek_details->image;
					} else {
						$streek_details->image = WEBSITE_FRONT_IMG_URL . 'logo.png';
					}
					$streek_details->participants = DB::table('streek_participant')->where('streek_id', $streek_details->id)->count();


					$game_ids =  DB::table('streeks_games')->where('streek_id', $streek_details->id)->pluck('game_id')->toArray();

					// echo '<pre>'; print_r($game_ids); die;
					$streek_details->games = DB::table('games')->whereIn('id', $game_ids)->where('games.status', '>', 0)->orderBy('end_time', 'Asc')->get();

					$streek_details->streeks_payout = DB::table('streeks_payout')->where('streek_id', $streek_details->id)->get();
				}
				// echo '<pre>'; print_r($streeks->toArray()); die;

				if ($streeks) {
					$response["status"]			=	"success";
					$response["message"]		=	"Streeks details found successfully";
					$response["data"]			=	$streeks;
				} else {
					$response["status"]			=	"error";
					$response["message"]		=	"Plsease try after some time";
					$response["data"]			=	array();
				}
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"invalid request";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	/**
	 * Function use for to get user details
	 *
	 * @param null
	 *
	 * @return response
	 */
	public function streekDetails()
	{

		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 			=> "required",
					"user_id"				=> "required"
				),
				array(
					"streek_id.required" 	=>	trans("The streek id is required."),
					"user_id.required" 		=>	trans("The user id is required."),
				)
			);

			if ($validator->fails()) {
				$val = array_column(json_decode(json_encode($validator->errors()), true), 0);
				$response["status"]			=	"error";
				$response["message"]		=	$val;
				$response["data"]			=	null;
			} else {
				$user_id	=  Request::get('user_id');
				$streek_id	=  Request::get('streek_id');

				$streek_details					=	Streeks::where('id', $streek_id)->first();

				// echo strip_tags($streek_details->description); die;	


				if (!empty($streek_details)) {

					if ($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streek_details->image)) {
						$streek_details->image = STREEKS_IMAGE_URL . $streek_details->image;
					}


					$streek_details->participants = DB::table('streek_participant')->where('streek_id', $streek_details->id)->count();
					$game_ids =  DB::table('streeks_games')->where('streek_id', $streek_details->id)->pluck('game_id')->toArray();

					$streek_details->games = DB::table('games')->whereIn('id', $game_ids)->where('games.status', '>', 0)->orderBy('end_time', 'Asc')->get();
					$streek_details->streeks_payout = DB::table('streeks_payout')->where('streek_id', $streek_details->id)->get();
					$streek_details->totalGames = DB::table('streeks_games')->where('streek_id', $streek_details->id)->count();

					// $streek_details->created_at = date(Config::get('Reading.date_format'), strtotime($streek_details->created_at));
					// $streek_details->updated_at = date(Config::get('Reading.date_format'), strtotime($streek_details->updated_at));


					$streek_details->won_amount = DB::table('streek_participant')->where('streek_id', $streek_details->id)->where('user_id',$user_id)->value('won_amount');

					foreach ($streek_details->games as $games) {
						if ($games->option_one_image != "") {
							$games->option_one_image  = GAME_OPTION_IMAGE_URL . $games->option_one_image;
						} else {
							$games->option_one_image = "";
						}


						if ($games->option_two_image != "") {
							$games->option_two_image  = GAME_OPTION_IMAGE_URL . $games->option_two_image;
						} else {
							$games->option_two_image = "";
						}
					}


					$optionChooseCount = OptionChooseByUsers::where('streek_id', $streek_id)->get();

					$optionArray = [
						'option_one' => 0,
						'option_two' => 0,
					];

					if (!$optionChooseCount->isEmpty()) {
						foreach ($optionChooseCount as $value) {
							if ($value->options === 'option_one') {
								$optionArray['option_one'] += 1;
							} elseif ($value->options === 'option_two') {
								$optionArray['option_two'] += 1;
							}
						}
					}


					$streek_details->active_participants = $active_participants	=	  DB::table('streek_participant')->where('streek_id', $streek_id)->where('knockout_status', 0)->count('user_id');

					$streek_details->eleminate_particiapants = $eleminate_particiapants = DB::table('streek_participant')->where('streek_id', $streek_id)->where('knockout_status', 2)->count('user_id');

					$cleanedDescription = $streek_details->description;

					// Decode HTML entities like &amp;, &rsquo;, etc.
					$cleanedDescription = html_entity_decode($cleanedDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8');

					// Remove HTML tags but keep <br> as newlines
					$cleanedDescription = strip_tags($cleanedDescription, '<br>');

					// Replace <br> tags with actual line breaks
					$cleanedDescription = str_ireplace('<br>', "\n", $cleanedDescription);

					// Remove &nbsp;
					$cleanedDescription = str_replace("\xc2\xa0", ' ', $cleanedDescription); // removes non-breaking space
					$cleanedDescription = str_replace('&nbsp;', ' ', $cleanedDescription);

					// Trim extra spaces
					$cleanedDescription = preg_replace('/[ ]+/', ' ', $cleanedDescription);
					$cleanedDescription = trim($cleanedDescription);

					// pr($cleanedDescription); die;
					$is_joined  = DB::table('streek_participant')
						->where('streek_id', $streek_id)
						->where('user_id', $user_id)
						->first();
					if (!empty($is_joined)) {
						$streek_details->is_joined  = 1;
					} else {
						$streek_details->is_joined  = 0;
					}

					$response["status"]		=	"success";
					$response["message"]	=	"Streek Details Found successfully";
					$response["data"]		=	$streek_details;
					$response["data"]['description'] = strip_tags($cleanedDescription);
					$response['option_choose_count'] = $optionArray;
				} else {
					$response["status"]		=	"error";
					$response["message"]	=	"Details not found";
					$response["data"]		=	array();
				}
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"invalid request";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}


	/**
	 * Function use for to get user details
	 *
	 * @param null
	 *
	 * @return response
	 */
	public function streekGames()
	{
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 			=> "required",
					"user_id"				=> "required"
				),
				array(
					"streek_id.required" 	=>	trans("The streek id is required."),
					"user_id.required" 		=>	trans("The user id is required."),
				)
			);

			if ($validator->fails()) {
				$val = array_column(json_decode(json_encode($validator->errors()), true), 0);
				$response["status"]			=	"error";
				$response["message"]		=	$val;
				$response["data"]			=	null;
			} else {
				$streek_id = Request::get('streek_id');
				$user_id = Request::get('user_id');

				$knockout_status = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('knockout_status')->first();
				if ($knockout_status == 2) {
					$game_ids = Answers::where('streek_id', $streek_id)->where('user_id', $user_id)->pluck('game_id')->toArray();
				} else {
					$game_ids  =	StreekGames::where('streek_id', Request::get('streek_id'))->pluck('game_id')->toArray();
				}

				if (!empty($game_ids)) {
					$streek_games = Games::whereIn('id', $game_ids)->where('status', '>', 0)->orderBy('end_time', 'Asc')->get();

					// Get knockout status from streek_participant
					// Get all answered games in ascending order (oldest first)
					$answered_games = DB::table('answers')
						->where('streek_id', Request::get('streek_id'))
						->where('user_id', Request::get('user_id'))
						->orderBy('game_id', 'asc')
						->pluck('game_id')
						->toArray();

					// Get knockout status from streek_participant
					$knockout_status = DB::table('streek_participant')
						->where('streek_id', Request::get('streek_id'))
						->where('user_id', Request::get('user_id'))
						->pluck('knockout_status')
						->first();
					// Find the **first** game where the user was knocked out
					$knockout_game_id = null;
					if ($knockout_status == 2 && !empty($answered_games)) {
						$knockout_game_id = $answered_games[0]; // First answered game
					}
					foreach ($streek_games as &$game) {
						$selectedAnswer = DB::table('answers')
							->where('streek_id', Request::get('streek_id'))
							->where('game_id', $game->id)
							->where('user_id', Request::get('user_id'))
							->pluck('answer')
							->first();

						if ($game->option_one_image != "") {
							$game->option_one_image  = GAME_OPTION_IMAGE_URL . $game->option_one_image;
						} else {
							$game->option_one_image = "";
						}

						if ($game->option_two_image != "") {
							$game->option_two_image  = GAME_OPTION_IMAGE_URL . $game->option_two_image;
						} else {
							$game->option_two_image = "";
						}

						if (!empty($selectedAnswer)) {
							$game->user_answer = 	$selectedAnswer;
						} else {
							$game->user_answer = 	'';
						}
						
						// Assign knockout status based on the last answered game
						// Assign knockout status correctly
						if ($knockout_status == 2 && $knockout_game_id !== null && $game->id == $knockout_game_id) {
							$game->knockout_status = 2; // Mark as knocked out
						} else {
							$game->knockout_status = 1; // Mark as active
						}
					}
					$game_answered_count  = DB::table('answers')
						->where('streek_id', Request::get('streek_id'))
						->where('user_id', Request::get('user_id'))
						->count('id');
					if (!empty($game_answered_count)) {
						$game_answered_count = 	$game_answered_count;
					} else {
						$game_answered_count = 	0;
					}
					
				
					// $gameWiseOptionCounts = OptionChooseByUsers::where('streek_id', $streek_id)
					// ->select('game_id', 'options', DB::raw('COUNT(DISTINCT user_id) as total'))
					// ->groupBy('game_id', 'options')
					// ->get()
					// ->groupBy('game_id');


					$gameWiseOptionCounts = DB::table('answers')->where('streek_id', Request::get('streek_id'))->select('game_id', 'answer', DB::raw('COUNT(DISTINCT user_id) as total'))
					->groupBy('game_id', 'answer')
					->get()
					->groupBy('game_id');
					

					// pr($gameWiseOptionCounts->toArray()); die;

					$finalResult = [];
					
					foreach ($gameWiseOptionCounts as $game_id => $optionGroups) {
						$finalResult[$game_id] = [
							'option_one' => 0,
							'option_two' => 0,
						];
					
						foreach ($optionGroups as $record) {
							$finalResult[$game_id][$record->answer] = $record->total;
						}
					}

					$response["status"]		=	"success";
					$response["message"]	=	"Streek Games Found successfully";
					$response["data"]		=	$streek_games;
					$response["game_answered_count"]		=	$game_answered_count;
					$response["totel_game_count"]		=	count($streek_games);
					$response['knockout_status']   = $knockout_status;
					$response['option_choose_count'] = $finalResult;
				} else {
					$response["status"]		=	"error";
					$response["message"]	=	"Details not found";
					$response["data"]		=	array();
				}
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"invalid request";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	/**
	 * Function use for to get user details
	 *
	 * @param null
	 *
	 * @return response
	 */
	public function streekParticipant()
	{
		// echo 1; die;
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$streek_id	=  Request::get('streek_id');
			if (!empty($streek_id)) {
				$user_ids	=	  DB::table('streek_participant')->where('streek_id', $streek_id)->pluck('user_id');
				$streek_status	=	  DB::table('streeks')->where('id', $streek_id)->pluck('status')->first();
				$active_participant_ids	=	  DB::table('streek_participant')->where('streek_id', $streek_id)->where('knockout_status', 0)->pluck('user_id');
				$active_participant = User::whereIn('id', $active_participant_ids)->get()->toArray();
				// pr($active_participant); die;

				$streek_games = StreekGames::join("games", "streeks_games.game_id", "games.id")->where('streeks_games.streek_id', $streek_id)->where(function ($query) {
					$query->where('games.status', 2)
						->orWhere('games.status', 3);
				})->get();

				if (!empty($user_ids)) {
					// $streek_Users = User::whereIn('id',$user_ids)->get()->toArray();/var/www/streekey.com/public_html/app/Http/Controllers/api/v1
					$streek_Users = DB::table('streek_participant')->join('streeks', 'streek_participant.streek_id', "=", 'streeks.id')->join('users', 'streek_participant.user_id', "=", 'users.id')->where('streek_id', $streek_id)->where('streeks.status', ">=", 2)
						->orderByRaw('
									CASE 
										WHEN streek_participant.rank IS NULL THEN 1 
										ELSE 0 
									END,
									streek_participant.rank ASC,
									CAST(REPLACE(won_amount, ",", "") AS DECIMAL) DESC,
									streek_participant.created_at ASC
								')->get();


						$defaultImage = $defaultImage = AVATAR_IMAGE_URL . 'default-avatar.png';; // Adjust to your actual default image path

						// $streek_Users->transform(function ($user) use ($defaultImage) {
						// 	$user->image = isset($user->image) && trim($user->image) !== ''
						// 		? $user->image
						// 		: $defaultImage;
						// 	return $user;
						// });

						$streek_Users->transform(function ($user) {

							$image = $user->image;
						
							if(!empty($image) && file_exists(USER_IMAGE_ROOT_PATH.$image)){
						
								$user->image = USER_IMAGE_URL.$image;
						
							}elseif(!empty($image) && file_exists(AVATAR_IMAGE_ROOT_PATH.$image)){
						
								$user->image = AVATAR_IMAGE_URL.$image;
						
							}else{
						
								$user->image = AVATAR_IMAGE_URL.'default-avatar.png';
						
							}
						
							return $user;
						});

						// pr($streek_Users->toArray()); die;
					$response["status"]		=	"success";
					$response["message"]	=	"Streek Users Found successfully";
					$response["data"]		=	$streek_Users;
					$response["streek_status"]	=	$streek_games->count();
					$response["count"]		=	count($user_ids);
					$response['streek_games']  = $streek_games;
					$response["active_participant"]		=	$active_participant;
					$response["active_participant_count"]		=	count($active_participant_ids);
				} else {
					$response["status"]		=	"error";
					$response["message"]	=	"Details not found";
					$response["data"]		=	array();
				}
			} else {
				$response["status"]		=	"error";
				$response["message"]	=	"Streek id is required.";
				$response["data"]		=	array();
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"invalid request";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	/**
	 * Function use for to get user details
	 *
	 * @param null
	 *
	 * @return response
	 */
	// public function streekActiveParticipant()
	// {
	// 	$formData	=	Request::all();
	// 	$response	=	array();
	// 	if (!empty($formData)) {
	// 		$streek_id	=  Request::get('streek_id');
	// 		if (!empty($streek_id)) {
	// 			$streeks = Streeks::where('id', $streek_id)->first()->toArray();
	// 			$user_ids	=	  DB::table('streek_participant')->where('streek_id', $streek_id)->where('knockout_status', 0)->pluck('user_id');
	// 			if (!empty($user_ids)) {
	// 				$streek_Users = User::whereIn('id', $user_ids)->get()->toArray();
	// 			// Get latest game options selected per user
	// 			$latestRecords = OptionChooseByUsers::whereIn('user_id', $user_ids)
	// 			->whereIn(DB::raw('(user_id, updated_at)'), function ($query) {
	// 				$query->select(DB::raw('user_id, MAX(updated_at)'))
	// 					->from('option_choose_by_users')
	// 					->groupBy('user_id');
	// 			})
	// 			->select('user_id', 'game_id', 'options')
	// 			->get();

	// 			// Map: user_id => game selection
	// 			$latestByUser = $latestRecords->keyBy('user_id');

	// 			// Get related game details
	// 			$gameIds = $latestRecords->pluck('game_id')->unique()->toArray();

	// 			$userGames = Games::whereIn('id', $gameIds)
	// 			->select('id', 'name', 'option_one', 'option_two', 'answer', 'option_one_image', 'option_two_image')
	// 			->get()
	// 			->keyBy('id');

	// 			// Append game details to users
	// 			$finalUsers = [];

	// 				foreach ($streek_Users as &$streek_user_details) {
	// 					# code...
	// 					if ($streek_user_details['image'] != "") {
	// 						$streek_user_details['image'] = AVATAR_IMAGE_URL . $streek_user_details['image'];
	// 					} else {
	// 						$streek_user_details['image'] = AVATAR_IMAGE_URL . 'default-avatar.png';
	// 					}
	// 				}

	// 				$response["status"]		=	"success";
	// 				$response["message"]	=	"Active Participant Found successfully";
	// 				$response["data"]		=	$streek_Users;
	// 				$response["count"]		=	count($user_ids);
	// 				$response['streek_image'] = $streeks['image'];
	// 			} else {
	// 				$response["status"]		=	"error";
	// 				$response["message"]	=	"Details not found";
	// 				$response["data"]		=	array();
	// 			}
	// 		} else {
	// 			$response["status"]		=	"error";
	// 			$response["message"]	=	"Streek id is required.";
	// 			$response["data"]		=	array();
	// 		}
	// 	} else {
	// 		$response["status"]		=	"error";
	// 		$response["message"]	=	"invalid request";
	// 		$response["data"]		=	array();
	// 	}
	// 	return json_encode($response);
	// }
	public function streekActiveParticipant()
	{
		$formData = Request::all();
		$response = [];

		if (!empty($formData)) {
			$streek_id = Request::get('streek_id');

			if (!empty($streek_id)) {
				$streeks = Streeks::where('id', $streek_id)->first();

				$user_ids = DB::table('streek_participant')
					->where('streek_id', $streek_id)
					->where('knockout_status', 0)
					->pluck('user_id');

					

				// $streekuser = DB::table('streek_participant')
				// ->where('streek_id', $streek_id)->get();


				// Uncomment this when 
				$streekuser = DB::table('streek_participant')
				->where('streek_id', $streek_id)->orderBy('created_at','DESC')->get();
				if (!$user_ids->isEmpty()) {
					
					$streekUsers = User::whereIn('id', $user_ids)->get();

					$streekGames = StreekGames::where('streek_id', $streek_id)
						->pluck('game_id');

					$games = Games::whereIn('id', $streekGames)
							->where(function($query) {
								$query->where('status', 2)
									->orWhere('status', 3);
							})->orderBy('start_time','ASC')
							->pluck('id');

						
							$games = !empty($games) ? $games->last() : array();
				
					// Step 1: Get latest selected option per user
					$latestRecords = OptionChooseByUsers::whereIn('user_id', $user_ids)
						->where('streek_id', $streek_id)
						->where('game_id', $games)  // ✅ Use whereIn, not just one game
						->get()
						->unique('user_id') // ✅ Keep only latest per user
						->keyBy('user_id');

					// Step 2: Get related games
					$gameIds = $latestRecords->pluck('game_id')->unique()->toArray();
					
					$games = Games::whereIn('id', $gameIds)
						->select('id', 'option_one_image', 'option_two_image')
						->get()
						->keyBy('id');

					// Step 3: Loop users and attach selected option image
					$finalUsers = [];

					foreach ($streekuser as $participant) {
						$user = $streekUsers->where('id', $participant->user_id)->first();
						if (!$user) continue;
					
						$userData = $user->toArray();
						$userData['image'] = !empty($userData['image'])
							? AVATAR_IMAGE_URL . $userData['image']
							: AVATAR_IMAGE_URL . 'default-avatar.png';
					
						$userData['selected_game_id'] = null;
						$userData['selected_option'] = null;
						$userData['selected_option_image'] = null;
					
						// Get latest answered game by this user in this streek
						if (isset($latestRecords[$participant->user_id])) {
							$latest = $latestRecords[$participant->user_id];
							// Only fetch the game if it has started (status = 2)
							$game = Games::where('id', $latest->game_id)
									->where(function ($q) {
										$q->where('status', 2)->orWhere('status', 3);
									})
									->select('id', 'option_one_image', 'option_two_image')
									->first();


							if ($game) {
								$selectedOption = strtoupper($latest->options);
								$selectedImage = null;
					
								if ($selectedOption === 'OPTION_ONE') {
									$selectedImage = GAME_OPTION_IMAGE_URL . $game->option_one_image;
								} elseif ($selectedOption === 'OPTION_TWO') {
									$selectedImage = GAME_OPTION_IMAGE_URL . $game->option_two_image;
								}
								$userData['selected_game_id'] = $latest->game_id;
								$userData['selected_option'] = $selectedOption;
								$userData['selected_option_image'] = $selectedImage;
							}
						}
					
						$finalUsers[] = $userData;
					} 

					$finalUsers = collect($finalUsers)
								->sortBy([
									// 1. Sort by team (selected_option_image)
									// ['selected_option_image', 'asc'],
									// 2. Then by user name alphabetically
									['username', 'asc'],
								])
								->values() // reset keys
								->toArray();
					$response["status"] = "success";
					$response["message"] = "Active Participant Found successfully";
					$response["data"] = $finalUsers;
					$response["count"] = count($user_ids);
					$response['streek_image'] = $streeks->image ?? null;
				} else {
					$response = [
						"status" => "error",
						"message" => "Details not found",
						"data" => []
					];
				}
			} else {
				$response = [
					"status" => "error",
					"message" => "Streek id is required.",
					"data" => []
				];
			}
		} else {
			$response = [
				"status" => "error",
				"message" => "Invalid request",
				"data" => []
			];
		}

		return response()->json($response);
	}

	// public function joinStreek()
	// { 
	// 	$formData	=	Request::all();
	// 	$response	=	array();
	// 	if (!empty($formData)) {
	// 		$streek_id	= 	Request::get('streek_id');
	// 		$user_id	= 	Request::get('user_id');
	// 		$streek_amount		= 	Request::get('amount');
	// 		$user_amount  = User::where('id', $user_id)->pluck('amount')->first();
	// 		$maximum_users  = Streeks::where('id', $streek_id)->pluck('maximum_users')->first();
	// 		$totel_joined_user  = StreekParticipant::where('streek_id', '=', $streek_id)->pluck('user_id');

	// 		if (count($totel_joined_user) < $maximum_users) {


	// 			$checkExist = StreekParticipant::where('user_id', $user_id)->where('streek_id', '=', $streek_id)->first();

	// 			if (!empty($checkExist)) {
	// 				$response["status"]			=	"error";
	// 				$response["message"]		=	"You have already join this streek";
	// 				$response["data"]			=	null;
	// 			} else {
	// 				if ($user_amount >= $streek_amount) {
	// 					$RemainingBalance = $user_amount - $streek_amount;
	// 					$updateTotalAmount = User::where('id', $user_id)->update(['amount' => $RemainingBalance]);


	// 					$validator = Validator::make(
	// 						Request::all(),
	// 						array(
	// 							"streek_id" 			=> "required",
	// 							"user_id"				=> "required"
	// 						),
	// 						array(
	// 							"streek_id.required" 	=>	trans("The streek id is required."),
	// 							"user_id.required" 		=>	trans("The user id is required."),
	// 						)
	// 					);

	// 					if ($validator->fails()) {
	// 						$val = array_column(json_decode(json_encode($validator->errors()), true), 0);
	// 						$response["status"]			=	"error";
	// 						$response["message"]		=	$val;
	// 						$response["data"]			=	null;
	// 					} else {
	// 						$obj 		    =  new StreekParticipant;
	// 						$obj->streek_id	=  Request::get('streek_id');
	// 						$obj->user_id	=  Request::get('user_id');
	// 						$obj->amount	=  $streek_amount;
	// 						$obj->status	=  1;


	// 						if ($obj->save()) {
	// 							//send notification

	// 							// $streeks = DB::table('streeks')->where('id',Request::get('streek_id'))->first();
	// 							// $image =$streeks->image;
	// 							// $noti_message  =	'Streek Joind successfully '.$streeks->name.' this streek.';
	// 							// $user_token = DB::table('users')->where('id',$user_id)->select('device_id','device_type','device_token')->first();
	// 							// $data = array('title'=>'Joined Streek','message'=>$noti_message,"image"=>$image,'merchant'=>'yes');

	// 							// if($user_token->device_token != '' && $user_token->device_type != ''){

	// 							//  $this->send_push_notification($user_token->device_token,$user_token->device_type,$data);

	// 							//  DB::table('notifications')->insert(["user_id"=>$user_id,'is_send'=>1,"created_at"=>date("Y-m-d H:i:s"),"updated_at"=>date("Y-m-d H:i:s"),'image'=>$image,'title'=>$data['title'],'message'=>$noti_message]);
	// 							// }

	// 							 // Calculate total joined amount for this streek
	// 							$totalJoinedAmount = DB::table('streek_participant')
	// 								->where('streek_id', $streek_id)
	// 								->sum('amount');

	// 							// Update or insert into admin_housing_amount table
	// 							$adminHousingEntry = DB::table('admin_housing_amount')->where('streek_id', $streek_id)->first();

	// 							if ($adminHousingEntry) {
	// 								DB::table('admin_housing_amount')->where('streek_id', $streek_id)->update([
	// 									'amount' => $totalJoinedAmount,
	// 									'updated_at' => now(),
	// 								]);
	// 							} else {
	// 								DB::table('admin_housing_amount')->insert([
	// 									'streek_id' => $streek_id,
	// 									'amount' => $totalJoinedAmount,
	// 									'created_at' => now(),
	// 									'updated_at' => now(),
	// 								]);
	// 							}

	// 							$date = date('Y/m/d H:i:s');
	// 							DB::table('transactions')->insert(
	// 								array(
	// 									'streek_id'     	=>   $streek_id,
	// 									'user_id'     		=>   $user_id,
	// 									'amount'   			=>   $streek_amount,
	// 									'status'   			=>   'done',
	// 									'reason'   			=>   'Join Streek',
	// 									'type'   			=>   'Withdrawal',
	// 									'transaction_id'   	=>   !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
	// 									'created_at'  		=>   $date,
	// 									'updated_at'   		=>   $date,
	// 								)
	// 							);



	// 							$response["status"]		=	"success";
	// 							$response["message"]	=	"Join streek successfully.";
	// 							$response["data"]		=	array();
	// 						} else {
	// 							$response["status"]		=	"error";
	// 							$response["message"]	=	"Something went wrong. Please try again.";
	// 							$response["data"]		=	array();
	// 						}
	// 					}
	// 				} else {
	// 					$response["status"]			=	"error";
	// 					$response["message"]		=	"You Don't have sufficient amount to join this streek.";
	// 					$response["data"]			=	array();
	// 				}
	// 			}
	// 		} else {
	// 			$response["status"]			=	"error";
	// 			$response["message"]		=	"Maximum user limit reached for this streek.";
	// 			$response["data"]			=	array();
	// 		}
	// 	} else {
	// 		$response["status"]			=	"error";
	// 		$response["message"]		=	"Invalid Request.";
	// 		$response["data"]			=	array();
	// 	}
	// 	return json_encode($response);
	// }


	public function joinStreek()
	{
		$formData = Request::all();
		$response = [];

		\Log::info("join data", $formData);

		if (empty($formData)) {
			$response["status"] = "error";
			$response["message"] = "Invalid Request.";
			$response["data"] = [];
			return response()->json($response);
		}

		$streek_id      = Request::get('streek_id');
		$user_id        = Request::get('user_id');
		$streek_amount  = Request::get('amount');
		$streek_coins   = Request::get('coins');
		$join_type      = Request::get('join_type');

		$user_amount         = User::where('id', $user_id)->value('amount');
		$user_coins_balance  = User::where('id', $user_id)->value('coins_balance');
		$maximum_users       = Streeks::where('id', $streek_id)->value('maximum_users');
		$total_joined_user   = StreekParticipant::where('streek_id', $streek_id)->count();

		if ($total_joined_user >= $maximum_users) {
			$response["status"] = "error";
			$response["message"] = "Maximum user limit reached for this streek.";
			$response["data"] = [];
			return response()->json($response);
		}

		$checkExist = StreekParticipant::where('user_id', $user_id)->where('streek_id', $streek_id)->first();
		if ($checkExist) {
			$response["status"] = "error";
			$response["message"] = "You have already joined this streek";
			$response["data"] = [];
			return response()->json($response);
		}

		// Validation block
		$validator = Validator::make(
			Request::all(),
			[
				"streek_id" => "required",
				"user_id" => "required"
			],
			[
				"streek_id.required" => trans("The streek id is required."),
				"user_id.required" => trans("The user id is required.")
			]
		);
		if ($validator->fails()) {
			$val = array_column(json_decode(json_encode($validator->errors()), true), 0);
			$response["status"] = "error";
			$response["message"] = $val;
			$response["data"] = [];
			return response()->json($response);
		}

		// Handle joining with coins
		if ($join_type == "coin") {
			if ($user_coins_balance < $streek_coins) {
				$response["status"] = "error";
				$response["message"] = "You don't have sufficient coins to join this streek.";
				$response["data"] = [];
				return response()->json($response);
			}
			// Deduct coins and create participant row
			User::where('id', $user_id)->update(['coins_balance' => $user_coins_balance - $streek_coins]);
			$participant = StreekParticipant::create([
				'streek_id' => $streek_id,
				'user_id'   => $user_id,
				'join_coins' => $streek_coins,
				'status'    => 1,
			]);
			if ($participant) {
				// Admin housing update for coins
				$totalJoinedCoins = StreekParticipant::where('streek_id', $streek_id)->sum('join_coins');
				$adminHousingEntry = DB::table('admin_housing_amount')->where('streek_id', $streek_id)->first();
				DB::table('admin_housing_amount')->insert([
					'streek_id' => $streek_id,
					'admin_holding_coins' => $streek_coins,
					'created_at' => now(),
					'updated_at' => now(),
				]);
				// 	DB::table('admin_housing_amount')->insert([
				// 		'streek_id' => $streek_id,
				// 		'admin_holding_coins' => $totalJoinedCoins,
				// 		'created_at' => now(),
				// 		'updated_at' => now(),
				// 	]);
				// if ($adminHousingEntry) {
				// 	DB::table('admin_housing_amount')->where('streek_id', $streek_id)->update([
				// 		'admin_holding_coins' => $totalJoinedCoins, // <--- consistently named!
				// 		'updated_at' => now(),
				// 	]);
				// } else {
				// 	DB::table('admin_housing_amount')->insert([
				// 		'streek_id' => $streek_id,
				// 		'admin_holding_coins' => $totalJoinedCoins,
				// 		'created_at' => now(),
				// 		'updated_at' => now(),
				// 	]);
				// }
				$date = now(); 

				// this is for add coins in admin coins
				DB::table('transactions')->insert([
					'streek_id'         => $streek_id,
					'user_id'           => $user_id,
					'admin_id'          => 69,
					'coins'             => $streek_coins,
					'status'            => 'done',
					'reason'            => 'From Join Streek By Coins',
					'type'              => 'Credit',
					'created_at'        => $date,
					'updated_at'        => $date,
				]);

				DB::table('transactions')->insert([
					'streek_id'         => $streek_id,
					'user_id'           => $user_id,
					'coins'            => $streek_coins,
					'status'            => 'done',
					'reason'            => 'Join Streek',
					'type'              => 'Withdrawal',
					'transaction_id'    => Request::input('transaction_id', ''),
					'created_at'        => $date,
					'updated_at'        => $date,
				]);
				// Optional: add transaction row for coins here if you want
				$response["status"] = "success";
				$response["message"] = "Joined streek successfully.";
				$response["data"] = [];
				return response()->json($response);
			} else {
				$response["status"] = "error";
				$response["message"] = "Something went wrong. Please try again.";
				$response["data"] = [];
				return response()->json($response);
			}
		}
		// Handle joining with money
		else {
			if ($user_amount < $streek_amount) {
				$response["status"] = "error";
				$response["message"] = "You don't have sufficient amount to join this streek.";
				$response["data"] = [];
				return response()->json($response);
			}
			User::where('id', $user_id)->update(['amount' => $user_amount - $streek_amount]);
			$participant = StreekParticipant::create([
				'streek_id' => $streek_id,
				'user_id'   => $user_id,
				'amount'    => $streek_amount,
				'status'    => 1,
			]);
			if ($participant) {
				$totalJoinedAmount = StreekParticipant::where('streek_id', $streek_id)->sum('amount');
				$adminHousingEntry = DB::table('admin_housing_amount')->where('streek_id', $streek_id)->first();
				// if ($adminHousingEntry) {
				// 	DB::table('admin_housing_amount')->where('streek_id', $streek_id)->update([
				// 		'amount' => $totalJoinedAmount,
				// 		'updated_at' => now(),
				// 	]);
				// } else {
				// 	DB::table('admin_housing_amount')->insert([
				// 		'streek_id' => $streek_id,
				// 		'amount' => $totalJoinedAmount,
				// 		'created_at' => now(),
				// 		'updated_at' => now(),
				// 	]);
				// }
				// Add transaction record for money
				$date = now();
				DB::table('transactions')->insert([
					'streek_id'         => $streek_id,
					'user_id'           => $user_id,
					'amount'            => $streek_amount,
					'status'            => 'done',
					'reason'            => 'Join Streek',
					'type'              => 'Withdrawal',
					'transaction_id'    => Request::input('transaction_id', ''),
					'created_at'        => $date,
					'updated_at'        => $date,
				]);
				$response["status"] = "success";
				$response["message"] = "Joined streek successfully.";
				$response["data"] = [];
				return response()->json($response);
			} else {
				$response["status"] = "error";
				$response["message"] = "Something went wrong. Please try again.";
				$response["data"] = [];
				return response()->json($response);
			}
		}
	}

	public function upcomingStreeks()
	{
		$formData	=	Request::all();
		$response	=	array();
		$validator = Validator::make(
			$formData,
			array(
				"user_id"				=> "required"
			),
			array(
				"user_id.required" 		=>	trans("The user id is required."),
			)
		);

		if ($validator->fails()) {
			$val = array_column(json_decode(json_encode($validator->errors()), true), 0);
			$response["status"]			=	"error";
			$response["message"]		=	$val;
			$response["data"]			=	null;
		} else {
			$user_id	= 	Request::get('user_id');

			$streeks = DB::table("streeks")->where('streeks.status', 2)
				->join('streek_participant', 'streek_participant.streek_id', "=", 'streeks.id')
				->select('*', 'streeks.status as streeks_status')
				->where('streek_participant.status', 1)
				->where('streek_participant.user_id', $user_id)
				->orderBy('streeks.live_date_time', 'ASC')
				->get()->toArray();


			foreach ($streeks as $streek_details) {

				$streek_details->participants = DB::table('streek_participant')->where('streek_id', $streek_details->streek_id)->count();

				if ($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streek_details->image)) {
					$streek_details->image = STREEKS_IMAGE_URL . $streek_details->image;
				} else {
					$streek_details->image = WEBSITE_FRONT_IMG_URL . 'logo.png';
				}
			}
			if ($streeks) {
				$response["status"]			=	"success";
				$response["message"]		=	"Streeks details found successfully";
				$response["data"]			=	$streeks;
			} else {
				$response["status"]		=	"success";
				$response["message"]	=	"Details not found";
				$response["data"]		=	array();
			}
		}
		// return json_encode($response);
		return response()->json(
			$response
		);
	}

	public function myStreeks()
	{
		$formData	=	Request::all();
		\Log::info("my streek ", $formData);
		$response	=	array();

		if (!empty($formData)) {
			$user_id	= 	Request::get('user_id');
			$validator = Validator::make(
				Request::all(),
				array(
					"user_id"				=> "required"
				),
				array(
					"user_id.required" 		=>	trans("The user id is required."),
				)
			);

			if ($validator->fails()) {
				$val = array_column(json_decode(json_encode($validator->errors()), true), 0);
				$response["status"]			=	"error";
				$response["message"]		=	$val;
				$response["data"]			=	null;
			} else {

				$streeks = DB::table('streek_participant')
					->join('streeks', 'streek_participant.streek_id', '=', 'streeks.id')
					->where('streek_participant.user_id', $user_id)
					->where('streeks.status', 3)
					->orderBy('streeks.live_date_time', 'ASC')  // Order by live date time in ascending order
					->orderBy('streeks.id', 'DESC')  // Secondary order by ID for same live time
					->get()
					->toArray();



				foreach ($streeks as $key =>  $streek_details) {
					if ($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streek_details->image)) {
						$streek_details->image = STREEKS_IMAGE_URL . $streek_details->image;
					} else {
						$streek_details->image = WEBSITE_FRONT_IMG_URL . 'logo.png';
					}

					$streeks[$key]->participants = DB::table('streek_participant')->where('streek_id', $streek_details->id)->count();

					$streeks[$key]->alive_participants = DB::table('streek_participant')->where('streek_id', $streek_details->id)->where('knockout_status',0)->count();
				}
				if (!empty($streeks)) {
					$response["status"]			=	"success";
					$response["message"]		=	"Streeks details found successfully";
					$response["data"]			=	$streeks;
				} else {
					$response["status"]		=	"success";
					$response["message"]	=	"Details not found";
					$response["data"]		=	array();
				}
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request";
			$response["data"]		=   array();
		}


		\Log::info("my streek ", $response);
		return response()->json(
			$response
		);
	}

	public function recentStreeks()
	{
		$formData	=	Request::all();
		$response	=	array();

		if (!empty($formData)) {
			$user_id	= 	Request::get('user_id');
			$validator 	= Validator::make(
				Request::all(),
				array(
					"user_id"				=> "required"
				),
				array(
					"user_id.required" 		=>	trans("The user id is required."),
				)
			);

			if ($validator->fails()) {
				$val = array_column(json_decode(json_encode($validator->errors()), true), 0);
				$response["status"]			=	"error";
				$response["message"]		=	$val;
				$response["data"]			=	null;
			} else {
				$streeks = DB::table('streek_participant')
					->join('streeks', 'streek_participant.streek_id', "=", 'streeks.id')
					->where('streek_participant.user_id', $user_id)
					->where('streeks.status', 6)
					->orderBy('streeks.id', 'DESC')->get()->toArray();
				foreach ($streeks as $streek_details) {
					if ($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streek_details->image)) {
						$streek_details->image = STREEKS_IMAGE_URL . $streek_details->image;
					}
				}
				if (!empty($streeks)) {
					$response["status"]			=	"success";
					$response["message"]		=	"Streeks details found successfully";
					$response["data"]			=	$streeks;
				} else {
					$response["status"]		=	"error";
					$response["message"]	=	"Details not found";
					$response["data"]		=	array();
				}
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request";
			$response["data"]		=   array();
		}

		return json_encode($response);
	}

	public function leaveStreeks()
	{
		$formData = Request::all();
		$response = [];

		if (empty($formData)) {
			return response()->json([
				"status" => "error",
				"message" => "Invalid Request.",
				"data" => []
			]);
		}

		$streek_id = Request::get('streek_id');
		$user_id = Request::get('user_id');

		$participant = StreekParticipant::where('user_id', $user_id)
			->where('streek_id', $streek_id)
			->first();

		if (!$participant) {
			return response()->json([
				"status" => "error",
				"message" => "Details not found.",
				"data" => []
			]);
		}

		// Refund coins if present
		if (!empty($participant->join_coins) && is_numeric($participant->join_coins)) {
			$userCoins = User::where('id', $user_id)->value('coins_balance');
			$newCoinsBalance = $userCoins + $participant->join_coins;
			User::where('id', $user_id)->update(['coins_balance' => $newCoinsBalance]);

			$adminHAmount = DB::table('admin_housing_amount')->where('streek_id', $streek_id)->first();
			if ($adminHAmount) {
				$newAdminHoldingCoins = $adminHAmount->admin_holding_coins - $participant->join_coins;
				DB::table('admin_housing_amount')->where('streek_id', $streek_id)
					->update(['admin_holding_coins' => $newAdminHoldingCoins, 'updated_at' => now()]);
			}
		}
		// Refund amount if present
		else if (!empty($participant->amount) && is_numeric($participant->amount)) {
			$userAmount = User::where('id', $user_id)->value('amount');
			$newAmountBalance = $userAmount + $participant->amount;
			User::where('id', $user_id)->update(['amount' => $newAmountBalance]);

			$adminHAmount = DB::table('admin_housing_amount')->where('streek_id', $streek_id)->first();
			if ($adminHAmount) {
				$newAdminAmount = $adminHAmount->amount - $participant->amount;
				DB::table('admin_housing_amount')->where('streek_id', $streek_id)
					->update(['amount' => $newAdminAmount, 'updated_at' => now()]);
			}
		}

		// Delete participant
		$result = StreekParticipant::where('user_id', $user_id)
			->where('streek_id', $streek_id)
			->delete();

		// Cleanup transactions for user in this streek
		DB::table('transactions')->where('user_id', $user_id)->where('streek_id', $streek_id)->delete();

		if ($result) {
			return response()->json([
				"status" => "success",
				"message" => "Streek left successfully.",
				"data" => []
			]);
		} else {
			return response()->json([
				"status" => "error",
				"message" => "Something went wrong.",
				"data" => []
			]);
		}
	}

	public function wonStreeks()
	{
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$user_id	= 	Request::get('user_id');

			if (!empty($user_id)) {

				$wonStreeks = DB::table('streek_participant')
					->leftjoin('streeks', 'streek_participant.streek_id', "=", 'streeks.id')
					->where('streek_participant.user_id', $user_id)
					->where('streek_participant.status', 3)
					->orderBy('streeks.end_date_time', 'DESC') // <-- ordering by end_date_time
					->get()
					->toArray();


				foreach ($wonStreeks as &$streek_details) {
					if ($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streek_details->image)) {
						$streek_details->image = STREEKS_IMAGE_URL . $streek_details->image;
					} else {
						$streek_details->image = WEBSITE_FRONT_IMG_URL . 'logo.png';
					}
					$streek_details->joined_user = StreekParticipant::where('streek_id', $streek_details->id)->count('id');
				}

				$response["status"]			=	"success";
				$response["message"]		=	"Won streeks found successfully.";
				$response["data"]			=	$wonStreeks;
			} else {
				$response["status"]			=	"error";
				$response["message"]		=	"Details not found.";
				$response["data"]			=	array();
			}
		} else {
			$response["status"]			=	"error";
			$response["message"]		=	"Invalid Request.";
			$response["data"]			=	array();
		}
		return json_encode($response);
	}
	public function lostStreeks()
	{
		$formData	=	Request::all();
		$response	=	array();

		if (!empty($formData)) {
			$user_id	= 	Request::get('user_id');

			if (!empty($user_id)) {
				$lostStreeks = DB::table('streek_participant')
					->leftjoin('streeks', 'streek_participant.streek_id', "=", 'streeks.id')
					->where('streek_participant.user_id', $user_id)
					->where('streek_participant.status', 2)
					->orderBy('streeks.end_date_time', 'DESC') // <-- ordering by end_date_time
					->get()
					->toArray();
				foreach ($lostStreeks as &$streek_details) {
					if ($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streek_details->image)) {
						$streek_details->image = STREEKS_IMAGE_URL . $streek_details->image;
					} else {
						$streek_details->image = WEBSITE_FRONT_IMG_URL . 'logo.png';
					}
					$streek_details->joined_user = StreekParticipant::where('streek_id', $streek_details->id)->count('id');
				}
				$response["status"]			=	"success";
				$response["message"]		=	"Lost streeks found successfully.";
				$response["data"]			=	$lostStreeks;
			} else {
				$response["status"]			=	"error";
				$response["message"]		=	"Details not found.";
				$response["data"]			=	array();
			}
		} else {
			$response["status"]			=	"error";
			$response["message"]		=	"Invalid Request.";
			$response["data"]			=	array();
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
	public function selectAnswer()
	{
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 	=> "required",
					"game_id" 		=> "required",
					"user_id" 		=> "required",
					"answer" 		=> "required",

				),
				array(
					"answer.required"		=>	trans("The answer is required."),
				)
			);
			if ($validator->fails()) {
				$response["status"]			=	"error";
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			} else {

				$userEliminateStatus = StreekParticipant::where('streek_id', Request::get('streek_id'))->where('user_id',Request::get('user_id'))->first();

				// pr($userEliminateStatus); die;
				$checkExist = Answers::where('streek_id', Request::get('streek_id'))->where('game_id', Request::get('game_id'))->where('user_id', Request::get('user_id'))->first();

				if (empty($checkExist)) {
					// \Log::info("checkExist  >>>>>>", $checkExist); 
					$obj					 = 	new Answers();
					$obj->streek_id		     =	Request::get('streek_id');
					$obj->game_id		     =	Request::get('game_id');
					$obj->user_id		 	 =	Request::get('user_id');
					$obj->answer		 	 =	Request::get('answer');

					$obj->save();
				} else {
					Answers::where('streek_id', Request::get('streek_id'))->where('game_id', Request::get('game_id'))->where('user_id', Request::get('user_id'))->update(['answer' => Request::get('answer')]);
				}

				if($userEliminateStatus->knockout_status == 0){

					$choosen = OptionChooseByUsers::where('streek_id', Request::get('streek_id'))->where('game_id', Request::get('game_id'))->where('user_id', Request::get('user_id'))->first();
	
					if (!empty($choosen)) {
						OptionChooseByUsers::where('streek_id', Request::get('streek_id'))->where('game_id', Request::get('game_id'))->where('user_id', Request::get('user_id'))->update(['options' => Request::get('answer')]);
					} else {
						$obj = new OptionChooseByUsers();
						$obj->streek_id = Request::get('streek_id');
						$obj->game_id   = Request::get('game_id');
						$obj->user_id   = Request::get('user_id');
						$obj->options    = Request::get('answer');
						$obj->save();
					}
				}
				$response["status"]			=	"success";
				$response["message"]		=	"You have answerd successfully";
				$response["data"]			=	array();
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}
	public function validAnswer()
	{
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 	=> "required",
					"game_id" 		=> "required",
					"user_id" 		=> "required",
				),
				array(
					"game_id.required"		=>	trans("The game id is required."),
				)
			);
			if ($validator->fails()) {
				$response["status"]	 =	"error";
				$response["message"] =	$validator->errors();
				$response["data"]	 =	null;
			} else {

				$game = Games::where('id', Request::get('game_id'))->first();

				$selectedAnswer = DB::table('answers')
					->where('streek_id', Request::get('streek_id'))
					->where('game_id', Request::get('game_id'))
					->where('user_id', Request::get('user_id'))
					->pluck('answer')
					->first();

				$game->user_answer = 	$selectedAnswer;

				$response["status"]	 =	"success";
				$response["message"] =	"Game data Found successfully";
				$response["data"]	 =	$game;
			}
		} else {
			$response["status"]	 =	"error";
			$response["message"] =	"Invalid Request.";
			$response["data"]	 =	array();
		}
		return json_encode($response);
	}




	public function send_push_notification($deviceToken = "", $device_type = "", $data = array())
	{
		//echo '<pre>'; print_r($data); die;
		$serverKey			=	Config::get("Site.web_notification_server_key");
		$notification = array(
			'title' => $data['title'],
			'body' => $data['message'],
			'sound' => 'default',
			'badge' => '1',
			///	'image'	=> $data['image'],
			//	'notification_type'=> $notification_type,
			'mutable-content' => 1,
			'category' => 'rich-apns',
			'image-url' => $data['image']
		);
		$arrayToSend = array('to' => $deviceToken, 'notification' => $notification, 'priority' => 'high');
		$json = json_encode($arrayToSend);
		$headers = array();
		$headers[] = 'Content-Type: application/json';
		$headers[] = 'Authorization: key=' . $serverKey;

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, "https://fcm.googleapis.com/fcm/send");
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		$response = curl_exec($ch);
		// if ($response === FALSE){
		// 	die('FCM Send Error: ' . curl_error($ch));
		// }
		curl_close($ch);
	}

	public function streekWiners() 
	{
		// echo 1; die;
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 	=> "required",
				),
				array(
					"streek_id.required"		=>	trans("The streek id is required."),
				)
			);
			if ($validator->fails()) {
				$response["status"]			=	"error";
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			} else {

				$won_users = DB::table('streek_participant')->join('streeks', 'streek_participant.streek_id', "=", 'streeks.id')->join('users', 'streek_participant.user_id', "=", 'users.id')->select('*', 'streek_participant.status as streek_participantstatus')->where('streek_participant.status', 3)->where('streek_id', $formData['streek_id'])->where('streeks.status', 6)
					->orderByRaw('CASE WHEN REPLACE(won_amount, ",", "") = 0 THEN 1 ELSE 0 END, CAST(REPLACE(won_amount, ",", "") AS DECIMAL) DESC')->get();
				

				// Set default image if image is missing
				$defaultImage = AVATAR_IMAGE_URL . 'default-avatar.png'; // Adjust this path as per your setup
				$won_users->transform(function ($user) {

					$image = $user->image;
				
					if(!empty($image) && file_exists(USER_IMAGE_ROOT_PATH.$image)){
				
						$user->image = USER_IMAGE_URL.$image;
				
					}elseif(!empty($image) && file_exists(AVATAR_IMAGE_ROOT_PATH.$image)){
				
						$user->image = AVATAR_IMAGE_URL.$image;
				
					}else{
				
						$user->image = AVATAR_IMAGE_URL.'default-avatar.png';
				
					}
				
					return $user;
				});

					// pr($won_users->toArray()); die;

				$response["status"]			=	"success";
				$response["message"]		=	" data Found successfully";
				$response["data"]			=	$won_users;
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	public function selectRendomAnswerOld()
	{
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 	=> "required",
					// "game_id" 		=> "required",
					"user_id" 		=> "required",
					// "counter" 		=> "required",
				),
				array(
					"game_id.required"		=>	trans("The game id is required."),
				)
			);
			if ($validator->fails()) {
				$response["status"]			=	"error";
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			} else {
				$counter = Request::get('counter');
				$user_id = Request::get('user_id');
				$game_id = Request::get('game_id');
				$streek_id = Request::get('streek_id');
				$answer = '';
				if (empty($game_id)) {
					$game_ids = StreekGames::where('streek_id', $streek_id)->pluck('game_id')->toArray();
					if (!empty($game_ids)) {
						$streek_games = Games::whereIn('id', $game_ids)->where('status', 2)->orderBy('end_time', 'Asc')->get();
						$streek_status = Games::whereIn('id', $game_ids)->where('status', 3)->pluck('status')->first();

						foreach ($streek_games as $key => $game) {
							$selectedAnswer = DB::table('answers')->where('streek_id', $streek_id)->where('game_id', $game->id)->where('user_id', $user_id)->pluck('answer')->first();
							if (empty($selectedAnswer) && $game->status == 2 && empty($streek_status)) {
								$option_one = Answers::where('game_id', $game->id)->where('streek_id', $streek_id)->where('answer', 'option_one')->count();

								$option_two = Answers::where('game_id', $game->id)->where('streek_id', $streek_id)->where('answer', 'option_two')->count();


								if ($option_one > $option_two) {
									$answer = 'option_one';
								} elseif ($option_one < $option_two) {
									$answer = 'option_two';
								} else {
									if ($game->id % 2 == 0) {
										$answer = 'option_one';
									} else {
										$answer = 'option_two';
									}
								}

								$answers = new Answers();
								$answers->streek_id = $streek_id;
								$answers->game_id = $game->id;
								$answers->user_id = $user_id;
								$answers->answer = $answer;
								$answers->created_at = date('Y-m-d H:i:s');
								$answers->updated_at = date('Y-m-d H:i:s');
								$insert = $answers->save();

								$userEliminateStatus = StreekParticipant::where('streek_id', $streek_id)->where('user_id', $user_id)->first();

								if($userEliminateStatus->knockout_status == 0){
									$choosen = OptionChooseByUsers::where('streek_id', $streek_id)->where('game_id', $game->id)->where('user_id', $user_id)->first();
	
									if (!empty($choosen)) {
										OptionChooseByUsers::where('streek_id', $streek_id)->where('game_id', $game->id)->where('user_id', $user_id)->update(['options' => $answer]);
									} else {
										$obj = new OptionChooseByUsers();
										$obj->streek_id = $streek_id;
										$obj->game_id   = $game->id;
										$obj->user_id   = $user_id;
										$obj->options    = $answer;
										$obj->save();
									}
								}
							}
						}
					}
				} else {
					$check_user_answer = DB::table('answers')->where('streek_id', $streek_id)->where('user_id', $user_id)->where('game_id', $game_id)->pluck('id')->first();
					if (empty($check_user_answer)) {

						$option_one = Answers::where('game_id', $game_id)->where('streek_id', $streek_id)->where('answer', 'option_one')->count();

						$option_two = Answers::where('game_id', $game_id)->where('streek_id', $streek_id)->where('answer', 'option_two')->count();


						if ($option_one > $option_two) {
							$answer = 'option_one';
						} elseif ($option_one < $option_two) {
							$answer = 'option_two';
						} else {
							if ($counter % 2 == 0) {
								$answer = 'option_one';
							} else {
								$answer = 'option_two';
							}
						}
						$current_date_time = date('Y-m-d H:i:s');

						// DB::table('answers')->insert(['streek_id' => $streek_id, 'user_id' => $user_id,'game_id' => $game_id,'answer' => $answer,"created_at"=>$current_date_time,"updated_at"=>$current_date_time]);
						$obj					 = 	new Answers();
						$obj->streek_id		     =	$streek_id;
						$obj->game_id		     =	$game_id;
						$obj->user_id		 	 =	$user_id;
						$obj->answer		 	 =	$answer;
						$obj->created_at		 = $current_date_time;
						$obj->updated_at		 = $current_date_time;
						$obj->save();
						$answer =          $obj->id;
					}
				}


				$response["status"]			=	"success";
				$response["message"]		=	"rendom answer selected successfully";
				$response["data"]			=	array();
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	public function selectRendomAnswer1(Request $request)
	{
		$formData = $request->all();

		if (!empty($formData)) {
			$validator = Validator::make(
				$formData,
				[
					"streek_id" => "required",
					"user_id" => "required",
				],
				[
					"game_id.required" => trans("The game id is required."),
				]
			);

			if ($validator->fails()) {
				return response()->json([
					"status" => "error",
					"message" => $validator->errors(),
					"data" => null
				]);
			}

			$counter = $request->get('counter');
			$user_id = $request->get('user_id');
			$game_id = $request->get('game_id');
			$streek_id = $request->get('streek_id');
			$current_date_time = now();

			DB::transaction(function () use ($counter, $user_id, $game_id, $streek_id, $current_date_time) {
				if (empty($game_id)) {
					// Get all games for the given streek
					$game_ids = StreekGames::where('streek_id', $streek_id)->pluck('game_id')->toArray();

					if (!empty($game_ids)) {
						$streek_games = Games::whereIn('id', $game_ids)
							->where('status', 2)
							->orderBy('end_time', 'asc')
							->get();

						foreach ($streek_games as $game) {
							// Lock row and check if the user already answered this game
							$existingAnswer = Answers::where('streek_id', $streek_id)
								->where('game_id', $game->id)
								->where('user_id', $user_id)
								->lockForUpdate()
								->first();

							if (!$existingAnswer) {
								$option_one = Answers::where('game_id', $game->id)
									->where('streek_id', $streek_id)
									->where('answer', 'option_one')
									->count();

								$option_two = Answers::where('game_id', $game->id)
									->where('streek_id', $streek_id)
									->where('answer', 'option_two')
									->count();

								$answer = ($option_one > $option_two) ? 'option_one' : (($option_one < $option_two) ? 'option_two' : (($game->id % 2 == 0) ? 'option_one' : 'option_two'));

								// Insert answer if not exists
								Answers::firstOrCreate(
									[
										'streek_id' => $streek_id,
										'game_id' => $game->id,
										'user_id' => $user_id
									],
									[
										'answer' => $answer,
										'updated_at' => $current_date_time,
										'created_at' => $current_date_time
									]
								);
							}
						}
					}
				} else {
					// Single game scenario
					$existingAnswer = Answers::where('streek_id', $streek_id)
						->where('game_id', $game_id)
						->where('user_id', $user_id)
						->lockForUpdate()
						->first();

					if (!$existingAnswer) {
						$option_one = Answers::where('game_id', $game_id)
							->where('streek_id', $streek_id)
							->where('answer', 'option_one')
							->count();

						$option_two = Answers::where('game_id', $game_id)
							->where('streek_id', $streek_id)
							->where('answer', 'option_two')
							->count();

						$answer = ($option_one > $option_two) ? 'option_one' : (($option_one < $option_two) ? 'option_two' : (($counter % 2 == 0) ? 'option_one' : 'option_two'));

						Answers::firstOrCreate(
							[
								'streek_id' => $streek_id,
								'game_id' => $game_id,
								'user_id' => $user_id
							],
							[
								'answer' => $answer,
								'updated_at' => $current_date_time,
								'created_at' => $current_date_time
							]
						);
					}
				}
			});

			return response()->json([
				"status" => "success",
				"message" => "Random answer selected successfully.",
				"data" => []
			]);
		} else {
			return response()->json([
				"status" => "error",
				"message" => "Invalid Request.",
				"data" => []
			]);
		}
	}

	public function selectRendomAnswer(Request $request)
	{
		$allData = $request->all();

		$validator = Validator::make($allData, [
			"streek_id" => "required",
			// "game_id" => "required",
			"user_id" => "required",
		], [
			"game_id.required" => trans("The game id is required."),
		]);

		if ($validator->fails()) {
			return response()->json([
				"status" => "error",
				"message" => $validator->errors(),
				"data" => null,
			]);
		}

		$user_answer = Answers::where('game_id', $allData['game_id'])
			->where('streek_id', $allData['streek_id'])
			->where('user_id', $allData['user_id'])
			->first();

		if (empty($user_answer)) {
			$option_one = Answers::where('game_id', $allData['game_id'])
				->where('streek_id', $allData['streek_id'])
				->where('answer', 'option_one')
				->count();

			$option_two = Answers::where('game_id', $allData['game_id'])
				->where('streek_id', $allData['streek_id'])
				->where('answer', 'option_two')
				->count();

			if ($option_one > $option_two) {
				$answer = 'option_one';
			} elseif ($option_one < $option_two) {
				$answer = 'option_two';
			} else {
				$answer = ($allData['game_id'] % 2 == 0) ? 'option_one' : 'option_two';
			}

			$answers = new Answers();
			$answers->streek_id = $allData['streek_id'];
			$answers->game_id = $allData['game_id'];
			$answers->user_id = $allData['user_id'];
			$answers->answer = $answer;
			$answers->created_at = now();
			$answers->updated_at = now();
			$insert = $answers->save();

			if ($insert) {

				$userEliminateStatus = StreekParticipant::where('streek_id', $allData['streek_id'])->where('user_id', $allData['user_id'])->first();
				// Insert/update into `option_choose_by_users` table

				if($userEliminateStatus->knockout_status == 0){
					$existingOption = OptionChooseByUsers::where('streek_id', $allData['streek_id'])
					->where('game_id', $allData['game_id'])
					->where('user_id', $allData['user_id'])
					->first();

					if ($existingOption) {
						$existingOption->update(['options' => $answer]);
					} else {
						$optionObj = new OptionChooseByUsers();
						$optionObj->streek_id = $allData['streek_id'];
						$optionObj->game_id = $allData['game_id'];
						$optionObj->user_id = $allData['user_id'];
						$optionObj->options = $answer;
						$optionObj->save();
					}
				}

				return response()->json([
					"status" => "success",
					"message" => "Random answer selected successfully",
					"data" => ["game_id" => $allData['game_id'], "answer" => $answer]
				]);
			}
		} else {
			return response()->json([
				"status" => "success",
				"message" => "Answer already exists",
				"data" => ["game_id" => $allData['game_id'], "answer" => $user_answer->answer]
			]);
		}

		return response()->json([
			"status" => "error",
			"message" => "Something went wrong.",
			"data" => null
		]);
	}


	public function withdrawPayment()
	{
		$formdata	=	Request::all();
		if (!empty($formdata)) {
			$user_id = $formdata['user_id'];
			$old_amount = DB::table("users")->where('id', $user_id)->pluck('amount')->first();
			if ($formdata['amount'] < $old_amount) {
				$responce = array();

				$obj 						= new PaymentRequest;
				$obj->user_id				=  $formdata['user_id'];
				$obj->requested_amount		=  $formdata['amount'];
				$obj->status				=  'requested';
				$obj->save();
				$reqId =          $obj->id;



				$payoutDetail		=	DB::table('payment_requests')
					->where('id', $reqId)
					->where('status', 'requested')
					->first();

				if (!empty($payoutDetail)) {
					$merchantDetails =	DB::table('users')
						->where('id', $payoutDetail->user_id)
						->where('is_deleted', 0)
						->first();
					if (!empty($merchantDetails)) {
						$clientId  			=   env('PAYPAL_SANDBOX_API_CLIENT_ID');
						$secret     		=   env('PAYPAL_SANDBOX_API_CLIENT_SECRET');
						$paypalUrl   		=   'https://api-m.paypal.com';

						//echo '<pre>';print_r($merchantDetails->email); die; 
						$receiverEmailId 	=	$merchantDetails->email;
						$paymentAmount 		= 	$payoutDetail->requested_amount;
						/* INITIALIZE CURL */
						$ch 				= 	curl_init();
						$uniqueId 			= 	time() . '_' . uniqid();
						$time = time();
						//--- Prepare sender batch header
						$sender_batch_header["sender_batch_id"] = $time;
						$sender_batch_header["email_subject"]   = "Payout Received";
						$sender_batch_header["email_message"]   = "You have received a payout, Thank you for using our services";



						$data['items'][0]['recipient_type']	= 	"EMAIL";

						$data['items'][0]['amount']			= 	["value" => $paymentAmount, "currency" => "USD"];
						$data['items'][0]['note']			= 	"Thanks for your patronage!";
						$data['items'][0]['sender_item_id']	= 	"item_" . $uniqueId;
						$data['items'][0]['receiver']		= 	$receiverEmailId;
						// $data['items'][0]['alternate_notification_method']['phone']= ["country_code"=>"1","national_number"=> $merchantDetails->phone_number];
						$data['items'][0]['notification_language'] = "en-US";
						$data["sender_batch_header"] = $sender_batch_header;


						$accessToken	=	$this->generatePaypalAccessToken($clientId, $secret, $paypalUrl);

						$url 			= 	$paypalUrl . "/v1/payments/payouts";
						$header			=	["Content-Type: application/json", "Authorization: Bearer " . $accessToken];
						/* SETUP CURL URL */
						$ch = curl_init();
						curl_setopt($ch, CURLOPT_URL, $url);
						curl_setopt($ch, CURLOPT_POST, true);
						curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
						curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
						curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
						curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
						$result = curl_exec($ch);
						// echo '<pre>';print_r(json_decode($result['batch_header']['batch_status'])); die; 

						$status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
						curl_close($ch);
						//echo '<pre>';print_r($result); die; 
						$jsresult = array('result' => $result, 'status_code' => $status_code);

						$date = date('Y/m/d H:i:s');
						DB::table('transactions')->insert(
							array(
								'user_id'     =>   $formdata['user_id'],
								'amount'   =>   $formdata['amount'],
								'status'   =>   'released',
								'reason'   =>  'Withdrawal',
								'transaction_id'   =>   !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
								'created_at'   =>   $date,
								'updated_at'   =>   $date,
							)
						);

						// DB::table("payout_response")->insert(['event_id'=>$event_id,'type'=>$type,'invoice_number'=>$invoice_number,'unique_id'=>$uniqueId,'user_id'=>$user_id,'studio_id'=>$studio_id,'status_code'=>$status_code,'response'=>$result,'created_at'=>date("Y-m-d H:i:s"),'updated_at'=>date("Y-m-d H:i:s")]);
						// print_r($result);die;
						// return "success";
						DB::table("payment_requests")->where('id', $reqId)->update(['status' => 'released', 'email' => $merchantDetails->email]);
						$old_amount = DB::table("users")->where('id', $user_id)->pluck('amount')->first();
						$newAmount = $old_amount - $formdata['amount'];
						DB::table("users")->where('id', $user_id)->update(['amount' => $newAmount]);

						$date = date('Y/m/d H:i:s');
						DB::table('transactions')->insert(
							array(
								'user_id'     =>   $user_id,
								'amount'   =>   $formdata['amount'],
								'status'   =>   'released',
								'reason'   =>  'Withdrawal To Account',
								'type'   =>  'Withdraw',
								'transaction_id'   =>   !empty(Request::input('transaction_id')) ? Request::input('transaction_id') : '',
								'created_at'   =>   $date,
								'updated_at'   =>   $date,
							)
						);
						$response["status"]		=	'success';
						$response["message"]	=	"Amount successfully transfered to your paypal acount";
					} else {
						$response["status"]		=	'error';
						$response["message"]	=	"Something went wrong";
					}
				} else {
					$response["status"]		=	'error';
					$response["message"]	=	"Something went wrong";
				}
			} else {
				$response["status"]		=	'error';
				$response["message"]	=	"You don't have enough balance";
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}


	public function knockout()
	{
		$formData	=	Request::all();
		$response	=	array();
		if (!empty($formData)) {
			$validator = Validator::make(
				Request::all(),
				array(
					"streek_id" 	=> "required",
					"game_id" 		=> "required",
					"user_id" 		=> "required",
				),
				array(
					"game_id.required"		=>	trans("The game id is required."),
				)
			);
			if ($validator->fails()) {
				$response["status"]			=	"error";
				$response["message"]		=	$validator->errors();
				$response["data"]			=	null;
			} else {
				$current_time  = date('Y-m-d H:i:s');
				$user_id = Request::get('user_id');
				$game_id 	= Request::get('game_id');

				$game_ids 	= explode(",", $game_id['0']);

				$streek_id 		= Request::get('streek_id');
				$knockout_status = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->update((['knockout_status' => 1, 'knockout_time' => $current_time]));

				$knockout_game_ids = DB::table('answers')->where('streek_id', $streek_id)->where('user_id', $user_id)->whereNotIn('game_id', $game_ids)->pluck('game_id')->toArray();

				$deleteAnswers  = Answers::whereIn('game_id', $knockout_game_ids)->delete();


				$users = DB::table('streek_participant')->where('streek_id', $streek_id)->where('user_id', $user_id)->update((['knockout_status' => 2, 'knockout_time' => $current_time]));


				$checkAlreadyKnockout 	= DB::table('knockouts')->where('streek_id', $streek_id)->where('user_id', $user_id)->first();

				if (empty($checkAlreadyKnockout)) {
					$knockout_status = DB::table('knockouts')->insert(['streek_id' => $streek_id, 'user_id' => $user_id, 'knockout_status' => 1, 'knockout_time' => $current_time, "created_at" => date("Y-m-d H:i:s"), "updated_at" => date("Y-m-d H:i:s")]);
				}


				$response["status"]			=	"success";
				$response["message"]		=	"knockout successfully";
				$response["data"]			=	array();
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"Invalid Request.";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}

	// public function checkMajyorityPick(){


	// 	$formData	=	Request::all();
	// 	$response	=	array();
	// 	if(!empty($formData)){
	// 		$validator = Validator::make(
	// 			Request::all(),
	// 			array(
	// 				"streek_id" 	=> "required",
	// 				"game_id" 		=> "required",
	// 				"user_id" 		=> "required",

	// 				),array(
	// 				"game_id.required"		=>	trans("The game id is required."), 
	// 			)
	// 		);
	// 		if ($validator->fails()){
	// 			$response["status"]			=	"error"; 
	// 			$response["message"]		=	$validator->errors();
	// 			$response["data"]			=	null;
	// 		}else{
	// 			$counter = Request::get('counter');
	// 			$user_id = Request::get('user_id');
	// 			$game_id = Request::get('game_id');
	// 			$streek_id = Request::get('streek_id');
	// 			$answer = '';

	// 			$check_user_answer = DB::table('answers')->where('streek_id',$streek_id)->where('user_id',$user_id)->where('game_id',$game_id)->pluck('id')->first();
	// 			if(empty($check_user_answer)){

	// 				$option_two_count = DB::table('answers')->where('streek_id',$streek_id)->where('game_id',$game_id)->where('answer','option_two')->count();
	// 				$option_one_count = DB::table('answers')->where('streek_id',$streek_id)->where('game_id',$game_id)->where('answer','option_one')->count();


	// 				echo '<pre>'; print_r($check_user_answer); die;
	// 				if($option_two_count>=   $option_one_count){

	// 						if($counter % 2 == 0){
	// 							$answer = 'option_one';
	// 						}else{
	// 							$answer =  'option_two';
	// 						}
	// 					$current_date_time = date('Y-m-d H:i:s');

	// 					DB::table('answers')->insert(['streek_id' => $streek_id, 'user_id' => $user_id,'game_id' => $game_id,'answer' => $answer,"created_at"=>$current_date_time,"updated_at"=>$current_date_time]);
	// 				}

	// 				$response["status"]			=	"success"; 
	// 				$response["message"]		=	"rendom answer selected successfully";
	// 				$response["data"]			=	array();  
	// 		}
	// 	}else{
	// 		$response["status"]		=	"error";
	// 		$response["message"]	=	"Invalid Request.";
	// 		$response["data"]		=	array();
	// 	}
	// 	return json_encode($response);
	// }

	public function highestAmount()
	{
		$updateTotalAmount = User::OrderBy('amount', 'desc')
			->offset(3)
			->limit(1)
			->pluck('amount')->first();

		if ($updateTotalAmount) {
			$response["status"]			=	"success";
			$response["message"]		=	"Details found.";
			$response["data"]			=	$updateTotalAmount;
		} else {
			$response["status"]			=	"error";
			$response["message"]		=	"Details not found.";
			$response["data"]			=	array();
		}
		return json_encode($response);
	}




	public function getPaidPositions()
	{
		$formData	=	Request::all();

		if ($formData) {
			$getAllPaidPositions = StreekPayout::where('streek_id', $formData['streek_id'])->select('id', 'position', 'amount')->get();
			$response["status"]			=	"success";
			$response["message"]		=	"Details found.";
			$response["data"]			=	$getAllPaidPositions;
		} else {
			$response["status"]			=	"error";
			$response["message"]		=	"Details not found.";
			$response["data"]			=	array();
		}
		return json_encode($response);
	}


	public function searchStreek()
	{
		$formData	=	Request::all();

		$response	=	array();
		if (!empty($formData)) {
			if ($formData['name'] != "") {
				$streeks	=	DB::table("streeks")->where('name', 'like', '%' . $formData['name'] . '%')->where('status', $formData['status'])
					->orderBy('live_date_time', 'asc')->get();
			} else {
				$streeks	=	DB::table("streeks")->whereNotIn('id', $joind_streeks)->where('status', $formData['status'])
					->orderBy('live_date_time', 'asc')->get();
			}


			foreach ($streeks as $streek_details) {
				if ($streek_details->image != "" && File::exists(STREEKS_IMAGE_ROOT_PATH . $streek_details->image)) {
					$streek_details->image = STREEKS_IMAGE_URL . $streek_details->image;
				} else {
					$streek_details->image = WEBSITE_FRONT_IMG_URL . 'logo.png';
				}
				$streek_details->participants = DB::table('streek_participant')->where('streek_id', $streek_details->id)->count();


				$game_ids =  DB::table('streeks_games')->where('streek_id', $streek_details->id)->pluck('game_id')->toArray();

				$streek_details->games = DB::table('games')->whereIn('id', $game_ids)->where('games.status', '>', 0)->orderBy('end_time', 'Asc')->get();

				$streek_details->streeks_payout = DB::table('streeks_payout')->where('streek_id', $streek_details->id)->get();
			}

			if ($streeks) {
				$response["status"]			=	"success";
				$response["message"]		=	"Streeks details found successfully";
				$response["data"]			=	$streeks;
			} else {
				$response["status"]			=	"error";
				$response["message"]		=	"Plsease try after some time";
				$response["data"]			=	array();
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"invalid request";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}



	public function getEliminateUser()
	{
		$allData = Request::all();
		if (!empty($allData)) {
			// $users = StreekParticipant::with('getUsers')->where('streek_id', $allData['streek_id'])->where('knockout_status', 2)->get();
			$streeks = Streeks::where('id', $allData['streek_id'])->first()->toArray();
			$user_ids	=	  DB::table('streek_participant')->where('streek_id', $allData['streek_id'])->where('knockout_status', 2)->orderBy('knockout_time','DESC')->pluck('user_id');

			if ($user_ids->isNotEmpty()) {
				$streek_Users = User::whereIn('id', $user_ids)
					->orderByRaw('FIELD(id, ' . implode(',', $user_ids->toArray()) . ')')
					->get()
					->toArray();

				$answers = Answers::whereIn('user_id', $user_ids)
					->where('streek_id', $allData['streek_id'])
					->orderBy('updated_at', 'desc')
					->get()
					->groupBy('user_id');


				foreach ($streek_Users as &$user) {
					
						$user['image'] = isset($user['image']) && trim($user['image']) !== ''
						? AVATAR_IMAGE_URL . $user['image']
						: AVATAR_IMAGE_URL . 'default-avatar.png';

					$user['selected_option_image'] = null;

					$userAnswersRaw = $answers->get($user['id']);

					if (!empty($userAnswersRaw)) {
						$userAnswers = collect($userAnswersRaw);
						$wrongAnswers = $userAnswers->filter(function ($answer) {
							return $answer['answer'] !== $answer['valid_answer'];
						});

						foreach ($wrongAnswers as $wrongAnswer) {
							$game = Games::find($wrongAnswer->game_id);
						
							if ($game) {
								if ($wrongAnswer->answer === 'option_one') {
									$user['selected_option_image'] = GAME_OPTION_IMAGE_URL . $game->option_one_image;
								} elseif ($wrongAnswer->answer === 'option_two') {
									$user['selected_option_image'] = GAME_OPTION_IMAGE_URL . $game->option_two_image;
								} else {
									$user['selected_option_image'] = null; // fallback if answer is unexpected
								}
						
							}
						}
					}
				}

				$response["status"]			=	"success";
				$response["message"]		=	"User details found successfully.";
				$response["data"]			=	$streek_Users;
				$response['streek_image']   =   $streeks['image'];
			} else {
				$response["status"]			=	"error";
				$response["message"]		=	"No Record Found!";
				$response["data"]			=	array();
			}
		} else {
			$response["status"]		=	"error";
			$response["message"]	=	"invalid request";
			$response["data"]		=	array();
		}
		return json_encode($response);
	}


	public function unselectGameOption()
	{
		$allData = Request::all();
		$response = [];

		$streekId = $allData['streek_id'];
		$gameId = $allData['game_id'];
		$userId = $allData['user_id'];

		if ($streekId && $gameId && $userId) {
			$existingAnswer = Answers::where('streek_id', $streekId)
				->where('game_id', $gameId)
				->where('user_id', $userId)
				->first();

			if ($existingAnswer) {
				OptionChooseByUsers::where('streek_id',$streekId)->where('game_id', $gameId)->where('user_id', $userId)->delete();
				$existingAnswer->delete();

				$response["status"] = "success";
				$response["message"] = "User choice unselected successfully.";
				$response["data"] = [];
			} else {
				$response["status"] = "error";
				$response["message"] = "No matching answer found to unselect.";
				$response["data"] = [];
			}
		} else {
			$response["status"] = "error";
			$response["message"] = "Invalid request. Missing parameters.";
			$response["data"] = [];
		}

		return response()->json($response);
	}



	/**
	 * Retrieves and returns details of a Streek participant along with user and streek info.
	 *
	 * Checks if the provided streek_id and user_id exist and fetches the participant data including
	 * related user profile and streek details. Modifies the user's image URL to use a default avatar 
	 * if none exists.
	 *
	 * @param int $streek_id The ID of the streek.
	 * @param int $user_id The ID of the user.
	 * @return \Illuminate\Http\JsonResponse JSON response with status, message, and data.
	*/
	public function shareStreekUser()
	{
		$allData = Request::all();
		$streekId = $allData['streek_id'] ?? null;
		$userId = $allData['user_id'] ?? null;
	
		// Validate required parameters
		if (!$streekId || !$userId) {
			return response()->json([
				"status" => "error",
				"message" => "Invalid request. Missing parameters.",
				"data" => [],
			]);
		}
	
		// Query with relations
		$streekDetails = StreekParticipant::with(['getUsers', 'getStreek'])
			->where('streek_id', $streekId)
			->where('user_id', $userId)
			->first();
	
		if (!$streekDetails) {
			return response()->json([
				"status" => "error",
				"message" => "No matching answer found to unselect.",
				"data" => [],
			]);
		}
	
		// Safely set user image URL
		$user = $streekDetails->getUsers;
		if ($user) {
			$user->image = isset($user->image) && trim($user->image) !== ''
				? AVATAR_IMAGE_URL . $user->image
				: AVATAR_IMAGE_URL . 'default-avatar.png';
		}
	
		return response()->json([
			"status" => "success",
			"message" => "Streek details found successfully.",
			"data" => $streekDetails,
		]);
	}
	
}// end ApisController class
