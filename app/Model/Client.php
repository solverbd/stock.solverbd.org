<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $connection = 'mysql';
    protected $table = 'factories';
}
