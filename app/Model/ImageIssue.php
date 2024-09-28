<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * ImageIssue Model
*/
 
class ImageIssue extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'resize_image';
	
	
	
	public function getImageAttribute($value){
		if(!empty($value) && file_exists(RESIZE_IMAGE_ROOT_PATH.$value)){
			return RESIZE_IMAGE_URL.$value;
		}
	}

}// end VehicleType class
