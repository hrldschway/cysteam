<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Delivery extends Model
{
    use HasFactory, HasMedia, Loggable;

    protected $fillable = [
        'customer_id',
        'delivered_by',
        'delivered_at',
        'contact_number',
        'address',
        'remarks',
        'is_delivered'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);   
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function deliverer()
    {
        return $this->belongsTo(User::class, 'delivered_by');
    }
    
    /**
     * Register thumbnails media group.
     *
     * @return void
     */
    public function registerMediaGroups()
    {
        $this->addMediaGroup('thumbnails')->performConversions('thumbnail');
    }

    /**
     * Get the images of item.
     *
     * @return void
     */
    public function images()
    {
        return $this->getMedia('images');
    }

    /**
     * Get the thumbnails of item.
     *
     * @return void
     */
    public function thumbnails()
    {
        return $this->getMedia('thumbnails');
    }

    public function carts($searchQuery = '')
    {
        return $this->morphedByMany(Cart::class, 'deliverable')->where(function($query) use($searchQuery) {
            $query->where('reference_number', 'LIKE', '%' . $searchQuery . '%');
                })->orWhereHas('customer', function($query) use($searchQuery) {
                        $query->where('company', 'LIKE', '%' . $searchQuery . '%')
                                ->orWhere('extension_name', 'LIKE', '%' . $searchQuery . '%')
                                    ->orWhere('personnel_name', 'LIKE', '%' . $searchQuery . '%');
                    })->withTimestamps();
    }

    public function scopeSearchDeliveries($query, $searchQuery = null) {
        return $query->where(function($query) use($searchQuery) {
                    $query->whereHas('customer', function($query) use($searchQuery) {
                        $query->where('company', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('personnel_name', 'LIKE', '%' . $searchQuery . '%');
                    })->orWhereHas('deliverer', function($query) use($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
                });
    }

    public function batchDelivery()
    {
        return $this->belongsTo(BatchDelivery::class);
    }
}
