<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MerchandiserPurchaseOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'merchandiser_id',
        'customer_id',
        'reference',
        'approved_by',
        'remarks',
        'total'
    ];

    public function scopeSearchMerchandiserPurchaseOrders($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->whereHas('customer', function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            });
    
            if ($search !== '') {
                $query->orWhere(function ($query) use ($search) {
                    $query->whereNotNull('reference')
                        ->where('reference', 'LIKE', '%' . $search . '%');
                })
                ->orWhere(function ($query) use ($search) {
                    $query->whereNotNull('approved_by')
                        ->where('approved_by', 'LIKE', '%' . $search . '%');
                });
            }
        });
    }

    public function merchandiser()
    {
        return $this->belongsTo(Merchandiser::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function merchandiserPurchaseOrderItems()
    {
        return $this->hasMany(MerchandiserPurchaseOrderItem::class);
    }
}
