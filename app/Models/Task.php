<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'due_date',
        'user_id',
        'notes',
        'state'
    ];

    public function scopeSearchTasks($query, $searchQuery = '')
    {
        return $query->where('title', 'LIKE', '%' . $searchQuery . '%');
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
