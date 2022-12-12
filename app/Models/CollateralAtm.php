<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollateralAtm extends Model
{
    use HasFactory;

	protected $fillable = [
        'bank',
        'account_name',
        'account_number',
        'account_type',
        'card_number',
        'expiration_date',
        'pin'
    ];
}
