<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'content',
        'is_published',
        'published_at',
        'posted_by'
    ];

    public function scopeSearchPosts($query, $search = '')
    {
        return $query->where('title', 'LIKE', '%' . $search . '%');
    }

    public function file()
    {
        return $this->morphOne(File::class, 'file');
    }

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function readByUsers()
    {
        return $this->belongsToMany(User::class, 'post_user', 'post_id', 'user_id')
                    ->withPivot('read_at')
                    ->withTimestamps();
    }
}
