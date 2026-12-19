<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Investment_profit_distribution extends Model
{
    protected $connection = 'mysql';
    protected $fillable = [
        'company_id',
        'bill_no',
        'profit',
        'company_profit_percentage',
        'investor_profit_percentage',
        'company_profit',
        'investor_profit',
        'user_id',
    ];
}
