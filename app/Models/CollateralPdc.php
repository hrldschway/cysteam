<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollateralPdc extends Model
{
    use HasFactory;

	protected $fillable = [
        'bank',
        'account_name',
        'account_number',
        'check_number'
    ];
}
