<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * Coupon Model
*/
 
class Coupon extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'coupon_codes';
	
	
	
	public function getImageAttribute($value){
		if(!empty($value) && file_exists(COUPON_IMAGE_ROOT_PATH.$value)){
			return COUPON_IMAGE_URL.$value;
		}
	}

}// end VehicleType class
