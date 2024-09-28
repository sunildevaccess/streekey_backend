<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * Games Model
*/
 
class TeamMember extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'team_member';
	
	
	
	public function getImageAttribute($value){
		if(!empty($value) && file_exists(TEAM_MEMBERS_IMAGE_ROOT_PATH.$value)){
			return TEAM_MEMBERS_IMAGE_URL.$value;
		}
	}

}// end VehicleType class
