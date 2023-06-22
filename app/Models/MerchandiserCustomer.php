<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MerchandiserCustomer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'merchandiser_id',
        'customer_id',
        'last_visit_at'
    ];

    public function scopeSearchMerchandiserCustomers($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->whereHas('merchandiser', function ($query) use ($search) {
                $query->whereHas('user', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
            })->orWhereHas('customer', function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            });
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

    public function merchandiserCustomerItems()
    {
        return $this->hasMany(MerchandiserCustomerItem::class);
    }
}
