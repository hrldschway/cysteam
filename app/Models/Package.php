<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Package extends Model
{
    use HasFactory, Loggable;

    /**
     * Set the fillable columns.
     * 
     * @var array
     */
    protected $fillable = [
        'type',
        'quantity',
        'measurement',
        'description',
        'remarks',
        'waybill_id'
    ];

    /**
     * The waybill that belongs to package.
     * 
     * @return void
     */
    public function waybill()
    {
        return $this->belongsTo(Waybill::class);
    }

    /**
     * Local scope for searching packages.
     * 
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchPackages($query, $searchQuery = '')
    {
        return $query->where(function($query) use($searchQuery) {
            $query->whereQuantity($searchQuery)
                ->orWhere('measurement', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('description', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('remarks', 'LIKE', '%' . $searchQuery . '%')
                ->orWhereHas('waybill', function($query) use($searchQuery) {
                    $query->whereTransactionNumber($searchQuery);
                });
        });
    }
}
