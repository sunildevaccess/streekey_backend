<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\BaseController;

use App\Model\User;
use Pusher\Pusher;
use App\Model\Streeks;
use App\Model\Games;
use App\Model\StreekGames;
use App\Model\EmailTemplate;
use App\Model\EmailAction;
use App\Model\UserReferrals;
use App\Model\UserReferralCommissionSetting;
use App\Model\CodeUsesHistory;
use Auth, Blade, Config, Cache, Cookie, DB, File, Hash, Input, Mail, Redirect, Request, Response, Session, URL, View, Validator;

class ReferralController extends BaseController
{

    public $model        =    'Refferal';
    public $sectionName    =    'Referral';
    public $sectionNameSingular    =    'Referral';

    public function __construct()
    {
        parent::__construct();
        View::share('modelName', $this->model);
        View::share('sectionName', $this->sectionName);
        View::share('sectionNameSingular', $this->sectionNameSingular);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function referralList()
    {
        $DB = CodeUsesHistory::with([
            'referrer',      // owner of code
            'usedByUser'     // user who used code
        ])->where('code_type', 'referral');
    
        $searchVariable = [];
        $inputGet = Request::all();
    
        if (Request::all()) {
    
            $searchData = Request::all();
            unset($searchData['display'], $searchData['_token'], 
                  $searchData['order'], $searchData['sortBy'], 
                  $searchData['page']);
    
            foreach ($searchData as $fieldName => $fieldValue) {
    
                if ($fieldValue != "") {
    
                    if ($fieldName == "user_name") {
                        $DB->whereHas('referrer', function ($q) use ($fieldValue) {
                            $q->where("username", 'like', '%' . $fieldValue . '%');
                        });
                    }
    
                    if ($fieldName == "email") {
                        $DB->whereHas('referrer', function ($q) use ($fieldValue) {
                            $q->where("email", 'like', '%' . $fieldValue . '%');
                        });
                    }
                }
    
                $searchVariable = array_merge($searchVariable, [$fieldName => $fieldValue]);
            }
        }
    
        $sortBy = Request::get('sortBy', 'created_at');
        $order  = Request::get('order', 'DESC');
    
        $results = $DB->orderBy($sortBy, $order)
                      ->paginate(Config::get("Reading.records_per_page"));
                      $complete_string = Request::query(); 
                      unset($complete_string["sortBy"]); 
                      unset($complete_string["order"]); 
                      $query_string = http_build_query($complete_string);
    
        $results->appends(Request::all())->render();

        // pr($results); die;
        $setting = UserReferralCommissionSetting::first();
    
        return View::make("admin.$this->model.index",
            compact('results', 'searchVariable', 'sortBy', 'order', 'setting','query_string')
        );
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function saveReferralRequest()
    {
        $formData = Request::all();
        // pr($formData); die;
        // Validation
        $validator = Validator::make($formData, [
            'referral_code'  => 'required|string|max:50|unique:referral_requests_by_users,referral_code',
            'referrer_coins' => 'required|numeric|min:0',
            'referee_coins'  => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $referral = ReferralRequestByUsers::where('user_id', $formData['user_id'])->update(['referral_code' => $formData['referral_code'], 'referrer_coins' => $formData['referrer_coins'], 'referee_coins' => $formData['referee_coins'], 'status' => 1]);

        User::where('id', $formData['user_id'])->update(['referral_code' => $formData['referral_code']]);



        // send notification to user for referral code
        $users_tokens = User::where('is_deleted', 0)->where('is_active', 1)
            ->where('is_verified', 1)
            ->where('device_token', '!=', null)
            ->where('id', $formData['user_id'])->pluck('device_token');

        $message = 'Your referral code has been generated. Please check your profile.';
        $data = array(
            'title'     => 'Referral Code Created',
            'body'      => $message,
            "image"     => '',
            'merchant'  => 'yes'
        );
        sendPushNotification($users_tokens, 'web', $data);


        return response()->json([
            'status' => 'success',
            'message' => 'Referral code created successfully!',
            'data' => $referral
        ]);
    }

    public function referralSetting()
    {
        $request = Request::all();
    
        $validator = Validator::make($request, [
            'referral_code_expire_time' => 'required|date',
            'referral_code_percent_user' => 'required|numeric|min:0|max:100',
            'referral_code_percent_referrer_user' => 'required|numeric|min:0|max:100',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
    
        $setting = UserReferralCommissionSetting::first();
    
        if ($setting) {
            $setting->update([
                'referral_code_expire_time' => $request['referral_code_expire_time'],
                'referral_code_percent_user' => $request['referral_code_percent_user'],
                'referral_code_percent_referrer_user' => $request['referral_code_percent_referrer_user'],
            ]);
        } else {
            UserReferralCommissionSetting::create([
                'referral_code_expire_time' => $request['referral_code_expire_time'],
                'referral_code_percent_user' => $request['referral_code_percent_user'],
                'referral_code_percent_referrer_user' => $request['referral_code_percent_referrer_user'],
            ]);
        }
    
        return redirect()->back()->with('success', 'Referral settings updated successfully.');
    }
    
}
