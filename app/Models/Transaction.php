<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
    'code',
    'customer_name',
    'total',
    'date'
];
}
