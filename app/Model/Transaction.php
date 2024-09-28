<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * Games Model
*/
 
class Transaction extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'payments';
	
	
	
	// public function getImageAttribute($value){
	// 	if(!empty($value) && file_exists(AVATAR_IMAGE_ROOT_PATH.$value)){
	// 		return AVATAR_IMAGE_URL.$value;
	// 	}
	// }

}// end VehicleType class
