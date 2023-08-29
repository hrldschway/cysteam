<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetMaintenance extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'asset_id',
        'description',
        'start_date',
        'end_date',
        'cost',
        'is_submitted'
    ];

    public function scopeSearchAssetMaintenances($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->where('description', 'LIKE', '%' . $search . '%');
        });
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function payable()
    {
        return $this->morphOne(Payable::class, 'partner');
    }
}
