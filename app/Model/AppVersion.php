<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Eloquent,Session;

class AppVersion extends Eloquent
{
    use HasFactory;

    protected $table = 'app_version';
}
