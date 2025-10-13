<?php

namespace App\Model;

use Eloquent, Session;

/**
 * Answers Model
 */

class AffiliatePartners extends Eloquent
{

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'affiliate_partners';


	public function transactions()
    {
        return $this->hasMany(TransactionHistory::class, 'affiliate_id')->whereNotNull('affiliate_code')->with('users'); // Each partner has many transactions[web:1]
    }

}// end VehicleType class