<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * StreekParticipant Model
*/
 
class StreekParticipant extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'streek_participant';
	
	protected $fillable = [
        'streek_id',
        'user_id',
        'join_coins',  // if joining with coins
        'amount',      // if joining with money
        'status'
    ];
	
	// public function getImageAttribute($value){
	// 	if(!empty($value) && file_exists(COUPON_IMAGE_ROOT_PATH.$value)){
	// 		return COUPON_IMAGE_URL.$value;
	// 	}
	// }

	public function getUsers(){
		return $this->belongsTo(User::class, 'user_id','id')->select('id', 'first_name','last_name','fullname','username','email','image');
	}


	public function getStreek(){
		return $this->belongsTo(Streeks::class, 'streek_id','id')->where('status',6)->select('id', 'name','image','paid_position','status','total_reciece_from_admin_chip','remain_fees','total_join_amount')->with('payouts');
	}

}// end VehicleType class