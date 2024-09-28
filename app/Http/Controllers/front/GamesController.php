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


use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, Redirect, Request, Response, Session, URL, View, Validator;
use Carbon\Carbon;

/**
 * AvatarController Controller
 *
 * Add your methods in the class below
 *
 */
class GamesController extends BaseController
{
		public function StatusToEnd(){
		$GamesStatus = games::where('status',1)->get();
		foreach($GamesStatus as $Games){
			if(!empty($Games->end_time)){
			$id = $Games->id;
			$end_time = strtotime($Games->end_time);
			$current_date = strtotime(date('Y-m-d H:i:s'));
			if($current_date  > $end_time) {
				 $streekupdate = games::where('id',$Games->id)->update(['status'=> 4]);
				}
			}
				
		}
		
	}
	
}// end GamesController