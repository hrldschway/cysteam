<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Optix\Media\HasMedia;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Waybill extends Model
{
    use HasFactory, HasMedia, SoftDeletes, Loggable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'transaction_number',
        'voy_no',
        'carrier',
        'shipper',
        'consignee',
        'origin',
        'destination',
        'mode_of_payment',
        'shipped_date',
        'received_date'
    ];

    /**
     * Accessor for shipped_date attribute.
     *
     * @return void
     */
    public function getShippedDateAttribute($value)
    {
        if(!strpos(request()->route()->getName(), 'edit') !== false) {
            return date('F j, Y', strtotime($value));
        }

        return $value;
    }

    /**
     * Accessor for received_date attribute.
     *
     * @return void
     */
    public function getReceivedDateAttribute($value)
    {
        if(!strpos(request()->route()->getName(), 'edit') !== false) {
            return date('F j, Y', strtotime($value));
        }

        return $value;
    }

    /**
     * Get the packages of the waybill.
     *
     * @return void
     */
    public function packages($searchQuery = '')
    {
        return $this->hasMany(Package::class)
                    ->where(function($query) use($searchQuery) {
                        $query->whereType($searchQuery)
                            ->orWhere('quantity', $searchQuery)
                            ->orWhere('measurement', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('description', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('remarks', 'LIKE', '%' . $searchQuery . '%');
                    });
    }

    /**
     * The inventories that belongs to the waybill.
     *
     * @return void
     */
    public function inventories()
    {
        return $this->belongsToMany(Inventory::class)->withTimestamps();
    }

    /**
     * Local scope for searching waybills.
     *
     * @var $query
     * @var string $searchQuery
     */
    public function scopeSearchWaybills($query, $searchQuery = '')
    {
        return $query->where(function($query) use($searchQuery) {
            $query->whereTransactionNumber($searchQuery)
                ->orWhere('voy_no', $searchQuery)
                ->orWhere('carrier', $searchQuery)
                ->orWhere('shipper', $searchQuery)
                ->orWhere('consignee', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('origin', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('destination', 'LIKE', '%' . $searchQuery . '%');
        });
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
}
