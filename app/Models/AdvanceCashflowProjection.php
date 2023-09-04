<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdvanceCashflowProjection extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'cashflow_template_id',
        'date',
		'inventory_withdrawal_date',
        'amount',
        'description',
        'type'
    ];

    public function scopeSearchAdvanceCashflowProjections($query, $search = '')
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
