<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * Games Model
*/
 
class PaymentRequest extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'payment_requests';
	
		
	public function User(){
		return $this->hasOne(User::class,'id','user_id')->where('is_deleted',0);
	}
	


}// end VehicleType class
