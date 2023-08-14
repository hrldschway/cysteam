<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;

    protected $casts = [
        'data' => 'array'
    ];

    protected $fillable = [
        'file_id',
        'file_type',
        'source_id',
        'source_type',
        'user_id',
        'name',
        'url',
        'size',
        'data'
    ];

    public function scopeSearchFiles($query, $search = '')
    {
        return $query->where('name', 'LIKE', '%' . $search . '%');
    }

    public function files()
    {
        $this->morphTo();
    }
}
