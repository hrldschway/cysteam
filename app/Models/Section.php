<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Section extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    protected $fillable = ['name'];

    public function items($searchQuery = '')
    {
        return $this->hasMany(Item::class)->where('name', 'LIKE', '%' . $searchQuery . '%');
    }

    public function scopeSearchSections($query, $searchQuery = '')
    {
        return $query->where('name', 'LIKE', '%' . $searchQuery . '%');
    }
}
