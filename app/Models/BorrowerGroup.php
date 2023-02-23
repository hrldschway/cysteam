<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BorrowerGroup extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title'
    ];

    public function scopeSearchBorrowerGroups($query, $searchQuery = '')
    {
        return $query->where('title', 'LIKE', '%' . $searchQuery . '%');
    }

    public function borrowers()
    {
        return $this->belongsToMany(Borrower::class)->withTimestamps();
    }
}
