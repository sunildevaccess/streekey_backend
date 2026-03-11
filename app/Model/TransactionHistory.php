<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * TransactionHistory Model
*/
 
class TransactionHistory extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'transactions';
	
	
	
	// public function getImageAttribute($value){
	// 	if(!empty($value) && file_exists(AVATAR_IMAGE_ROOT_PATH.$value)){
	// 		return AVATAR_IMAGE_URL.$value;
	// 	}
	// }


	public function users()
    {
        return $this->belongsTo(User::class, 'user_id')->select('id','email','fullname','username','email','image','user_id'); // Each partner has many transactions[web:1]
    }


	public function streeks()
    {
        return $this->belongsTo(Streeks::class, 'streek_id')->select('id','name','image'); // Each partner has many transactions[web:1]
    }


	public function affiliate()
{
    return $this->belongsTo(AffiliatePartners::class, 'affiliate_id');
}

}// end TransactionHistory class
