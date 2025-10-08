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
use App\Model\ReferralRequestByUsers;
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
    public function referralRequests()
    {
        $DB                    =    ReferralRequestByUsers::with('getUser');
        $searchVariable        =    array();
        $inputGet            =    Request::all();
        if ((Request::all())) {
            $searchData            =    Request::all();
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
                    if ($fieldName == "user_name") {
                        $DB->whereHas('getUser', function ($q) use ($fieldValue) {
                            $q->where("username", 'like', '%' . $fieldValue . '%');
                        });
                    }
                    if ($fieldName == "email") {
                        $DB->whereHas('getUser', function ($q) use ($fieldValue) {
                            $q->where("email", 'like', '%' . $fieldValue . '%');
                        });
                    }
                    if ($fieldName == "status") {
                        $DB->where("referral_requests_by_users.status", (int)$fieldValue);
                    }
                }
                $searchVariable    =    array_merge($searchVariable, array($fieldName => $fieldValue));
            }
        }
        // $DB->where("status", 0);
        $sortBy = (Request::get('sortBy')) ? Request::get('sortBy') : 'created_at';
        $order  = (Request::get('order')) ? Request::get('order')   : 'DESC';
        if (isset($inputGet['paging']) && !empty($inputGet['paging'])) {
            $results = $DB->orderBy($sortBy, $order)->paginate($inputGet['paging']);
        } else {
            $results = $DB->orderBy($sortBy, $order)->paginate(Config::get("Reading.records_per_page"));
        }
        $complete_string        =    Request::query();
        unset($complete_string["sortBy"]);
        unset($complete_string["order"]);
        $query_string            =    http_build_query($complete_string);
        $results->appends(Request::all())->render();

        return  View::make("admin.$this->model.index", compact('results', 'searchVariable', 'sortBy', 'order', 'query_string'));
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
