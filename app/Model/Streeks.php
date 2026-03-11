<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * Games Model
*/
 
class Streeks extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'streeks';
	
	
	
	public function getImageAttribute($value){
		if(!empty($value) && file_exists(STREEKS_IMAGE_ROOT_PATH.$value)){
			return STREEKS_IMAGE_URL.$value;
		}else{
			return WEBSITE_FRONT_IMG_URL.'logo.png';

		}
	}

	public function payouts()
	{
		return $this->hasMany(StreekPayout::class, 'streek_id');
	}

}// end VehicleType class
