<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseInventoryProjection extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'cashflow_template_id',
        'description',
        'date',
        'value',
        'is_confirmed'
    ];

    public function scopeSearchPurchaseInventoryProjections($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->where('description', 'LIKE', '%' . $search . '%');
        });
    }

    public function cashflowTemplate()
    {
        return $this->belongsTo(CashflowTemplate::class);
    }
}
