<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'asset_category_id',
        'asset_location_id',
        'assign_to',
        'purchase_date',
        'purchase_price',
        'tag',
        'serial_number',
        'manufacturer',
        'model',
        'status',
        'url'
    ];

    public function scopeSearchAssets($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
    }

    public function assetCategory()
    {
        return $this->belongsTo(AssetCategory::class);
    }

    public function assetLocation()
    {
        return $this->belongsTo(AssetLocation::class);
    }

    public function assignTo()
    {
        return $this->belongsTo(Employee::class);
    }

    public function files()
    {
        return $this->morphMany(File::class, 'file');
    }

    public function payable()
    {
        return $this->morphOne(Payable::class, 'partner');
    }
}
