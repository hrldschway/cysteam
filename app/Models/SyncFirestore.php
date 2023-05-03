<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncFirestore extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_id',
        'source_type',
        'event',
        'is_sync',
    ];

    public function source()
    {
        return $this->morphTo();
    }
}
