<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ClaimType extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'title',
        'description'
    ];

    public function scopeSearchClaimTypes($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('title', 'LIKE', '%' . $search . '%')
                          ->orWhere('description', 'LIKE', '%' . $search . '%');
                });
    }

    public function claims()
    {
      return $this->hasMany(Claim::class);
    }
}
