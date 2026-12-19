<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee_attendance extends Model
{
    use HasFactory;
    protected $connection = 'mysql4';
}
