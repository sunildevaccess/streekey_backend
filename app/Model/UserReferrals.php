<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * Games Model
*/
 
class UserReferrals extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'user_referrals';

    // Referrer (who shared the code)
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_user_id', 'id');
    }

    // Referred user (who used the code)
    public function referredUser()
    {
        return $this->belongsTo(User::class, 'referred_user_id', 'id');
    }

    /**
     * If your existing code expects getUser(),
     * decide WHICH user you want (usually referrer)
     */
    public function getUser()
    {
        return $this->belongsTo(User::class, 'referrer_user_id', 'id');
    }

    public function referralUsages()
{
    return $this->hasMany(CodeUsesHistory::class, 'code', 'referral_code')
                ->where('code_type', 'referral');
}

public function usedByUser()
{
    return $this->belongsTo(User::class, 'used_by_user_id');
}


}// end VehicleType class
