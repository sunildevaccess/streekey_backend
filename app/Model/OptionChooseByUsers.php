<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Eloquent,Session;

class OptionChooseByUsers extends Eloquent
{
    use HasFactory;

    protected $table = 'option_choose_by_users';
}
