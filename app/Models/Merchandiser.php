<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Merchandiser extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'description'
    ];

    public function scopeSearchMerchandisers($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->whereHas('user', function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            })->orWhere('description', 'LIKE', '%' . $search . '%');
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function merchandiserCustomers()
    {
        return $this->hasMany(MerchandiserCustomer::class);
    }

    public function merchandiserPurchaseOrders()
    {
        return $this->hasMany(MerchandiserPurchaseOrder::class);
    }
}
