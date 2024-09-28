<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * Testimonial Model
*/
 
class Testimonial extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'testimonial';
	
	
	
	public function getImageAttribute($value){
		if(!empty($value) && file_exists(TEAM_MEMBERS_IMAGE_ROOT_PATH.$value)){
			return TEAM_MEMBERS_IMAGE_URL.$value;
		}
	}

}// end Testimonial class
