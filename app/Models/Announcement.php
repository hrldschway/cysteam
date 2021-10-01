<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'details'
    ];

    public function scopeSearchAnnouncements($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('title', 'LIKE', '%' . $search . '%');
                });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
