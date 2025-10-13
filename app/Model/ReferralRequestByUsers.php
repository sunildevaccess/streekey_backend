<?php

namespace App\Model;

use Eloquent, Session;

/**
 * ReferralRequestByUser Model
 *
 */
class ReferralRequestByUsers extends Eloquent
{

    /**
     * Use table
     *
     * @var mixed False or table name
     */
    protected $table = 'referral_requests_by_users'; // match DB table name



    public function getUser(){
        return $this->belongsTo(User::class,'user_id','id');
    }

}
