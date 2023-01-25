<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollateralLandTitle extends Model
{
    use HasFactory;

	protected $fillable = [
        'owner',
        'title_number',
        'lot_area',
        'location',
        'zonal_valuation',
        'market_value'
    ];
}
