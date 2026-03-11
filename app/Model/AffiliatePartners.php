<?php

namespace App\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

use Eloquent, Session;

/**
 * Answers Model
 */

class AffiliatePartners extends Eloquent
{

	use HasFactory , SoftDeletes;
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

	protected $dates = ['deleted_at']; // Optional in latest Laravel
 
}// end VehicleType class