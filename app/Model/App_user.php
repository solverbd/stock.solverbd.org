<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class App_user extends Model
{
    protected $connection = 'mysql4';
    protected $table = 'users';
}
