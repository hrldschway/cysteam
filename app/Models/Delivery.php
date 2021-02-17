<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;

class Delivery extends Model
{
    use HasFactory, HasMedia;

    protected $fillable = [
        'customer_id',
        'delivered_by',
        'delivery_date_at',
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

    public function carts()
    {
        return $this->morphedByMany(Cart::class, 'deliverable')->withTimestamps();
    }
}
