<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Eloquent,Session;

class CodeUsesHistory extends Eloquent
{
    use HasFactory;
    protected $table = 'code_usage_histories';

    public function usedByUser()
    {
        return $this->belongsTo(User::class, 'used_by_user_id')->select('id','fullname','username','email');
    }

    public function codeOwner()
    {
        return $this->belongsTo(AffiliatePartners::class, 'code_owner_id');
    }
    public function referrer()
{
    return $this->belongsTo(UserReferrals::class,'code_owner_id', 'referrer_user_id')->with('getUser');
}

}
