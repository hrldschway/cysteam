<?php

namespace App\Models;

use App\Models\Presenters\CollateralPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Collateral extends Model
{
    use CollateralPresenter;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'loan_id',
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

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function source()
    {
        return $this->morphTo('source');
    }
}
