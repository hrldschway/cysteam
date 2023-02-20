<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CollateralLandTitle extends Model
{
    use HasFactory, SoftDeletes;

	protected $fillable = [
        'owner',
        'title_number',
        'lot_area',
        'location',
        'zonal_valuation',
        'market_value'
    ];
}
