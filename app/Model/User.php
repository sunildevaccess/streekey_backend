<?php
namespace App\Model; 

use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Eloquent;

class User extends Eloquent implements AuthenticatableContract,
                                    AuthorizableContract,
                                    CanResetPasswordContract
{
    use Authenticatable, Authorizable, CanResetPassword;
	
	
	//protected $dates = ['deleted_at'];

    /**
     * The database table used by the model.
     *
     * @var string
     */


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name','username', 'email', 'password'];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = ['password', 'remember_token'];
    
    
	  /* Scope Function 
	 *
	 * @param null 
	 *
	 * return query
	 */
 
	public function scopeActiveConditions($query){
		return $query->where('is_active',1)->where('is_verified',1);
	}//end ScopeActiveCondition
  
	 /**
	 * hasMany function for bind userLastLogin model 
	 *
	 * @param null 
	 *
	 * return query
	 */
	public function userLastLogin($query){
		return $this->hasMany('App\Model\userLastLogin','user_id');
	}//end userLastLogin

	public function getLicenseAttribute($value = ""){
		if(!empty($value) && file_exists(USER_IMAGE_ROOT_PATH.$value)){
			return USER_IMAGE_URL.$value;
		}
	}

	public function getIdentityFileAttribute($value = ""){
		if(!empty($value) && file_exists(DRIVER_DOCUMENTS_IMAGE_ROOT_PATH.$value)){
			return DRIVER_DOCUMENTS_IMAGE_URL.$value;
		}
	}
 

	// User.php
	public function streekParticipants()
	{
		return $this->hasMany(\App\Model\StreekParticipant::class, 'user_id');
	}

	public function getReferralCode(){
		return $this->hasOne(\App\Model\UserReferralCode::class, 'user_id');
	}

	public function getTranscationHistory(){
		return $this->hasMany(\App\Model\TransactionHistory::class, 'user_id')->where('reason','User Deleted Account');
	}

}
