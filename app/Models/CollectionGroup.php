<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CollectionGroup extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = ['name', 'customer_id'];

    public function scopeSearchCollectionGroups($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function collectionTransactions()
    {
        return $this->hasMany(CollectionTransaction::class);
    }
}
