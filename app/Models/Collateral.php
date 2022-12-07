<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collateral extends Model
{
    use HasFactory;

    protected $fillable = [
        'collateral_type_id',
        'borrower_id',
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
}
