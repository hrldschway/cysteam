<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collateral extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrower_id',
        'source_id',
        'source_type',
        'collateral_type',
        'product_name',
        'value',
        'serial_number',
        'model_name',
        'model_number',
        'manufactured_date',
        'condition',
        'description'
    ];

    public function collateralType()
    {
        return $this->belongsTo(CollateralType::class);
    }

    public function borrower()
    {
        return $this->belongsTo(Borrower::class);
    }

    public function source()
    {
        return $this->morphTo('source');
    }
}
