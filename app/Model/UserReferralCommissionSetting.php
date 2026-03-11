<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserReferralCommissionSetting extends Model
{
    use HasFactory;

    protected $table = 'user_referral_settings';
    protected $fillable = [
        'referral_code_expire_time',
        'referral_code_percent_user',
        'referral_code_percent_referrer_user'
    ];

}
