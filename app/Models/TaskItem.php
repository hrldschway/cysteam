<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'task_id',
        'remarks',
        'is_state'
    ];

    public function scopeSearchTaskItems($query, $searchQuery = '')
    {
        return $query->where('description', 'LIKE', '%' . $searchQuery . '%');
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
