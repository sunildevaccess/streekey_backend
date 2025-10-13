<?php
//AdminHousingAmount

namespace App\Model;

use Eloquent, Session;

/**
 * Answers Model
 */

class AdminHousingAmount extends Eloquent
{

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'admin_housing_amount';

	public function streek()
	{
		return $this->belongsTo(Streeks::class, 'streek_id')->select('id','name','entry_fee','maximum_users','paid_position');
	}


	public function users()
	{
		return $this->belongsTo(User::class, 'user_id')->select('id','username','email');
	}
	


}// end VehicleType class
?>