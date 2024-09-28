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
	
	
	
	// public function getImageAttribute($value){
	// 	if(!empty($value) && file_exists(COUPON_IMAGE_ROOT_PATH.$value)){
	// 		return COUPON_IMAGE_URL.$value;
	// 	}
	// }

}// end VehicleType class