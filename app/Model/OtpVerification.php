<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * Coupon Model
*/
 
class OtpVerification extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'otp_verifications';

	protected $fillable = [
        'email',
        'otp',
    ];
	
	
	


}// end VehicleType class
