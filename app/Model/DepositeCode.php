<?php

namespace App\Model;

use Eloquent,Session;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DepositeCode extends Eloquent
{
    use HasFactory , SoftDeletes;

    protected $table = 'deposite_codes';

    protected $fillable = [
        'name',
        'code',
        'bouns_percentage',
        'status',
        'end_date'
    ];

    protected $dates = ['deleted_at']; // Optional in latest Laravel
}
 