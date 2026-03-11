<?php 
namespace App\Model; 
use Eloquent,Session;

/**
 * Payment Model
*/
 
class Payment extends Eloquent  {

	/**
	 * The database table used by the model.
	 *
	 * @var string
	*/
	protected $table = 'payments';


	protected $fillable = ['user_id'];
	
	
	


}// end Payment class
